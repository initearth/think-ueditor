<?php

declare(strict_types=1);

namespace app\controller;

use app\common\ueditor\Action;
use app\common\ueditor\Catcher;
use app\common\ueditor\Config;
use app\common\ueditor\UploadFile;
use app\common\ueditor\Uploader;
use Initearth\ThinkUploader\Filesystem as ThinkFilesystem;
use Initearth\ThinkUploader\Uploader as ThinkUploader;
use Initearth\ThinkUploader\Value\UploadResult;
use Initearth\ThinkUeditor\Support\Responder;
use think\Container;
use think\file\UploadedFile;
use think\Request;
use think\Response;
use Throwable;

final class UeditorController
{
    private const DISK = 'ueditor';

    public function __construct(
        private readonly Config $config,
        private readonly Uploader $uploader,
        private readonly Catcher $catcher,
        private readonly Responder $responder,
    ) {
    }

    public function index(Request $request): Response
    {
        try {
            return $this->dispatch($request);
        } catch (Throwable) {
            return $this->responder->state('服务器处理失败', $request);
        }
    }

    private function dispatch(Request $request): Response
    {
        if ($this->config->get('enable', true) !== true) {
            return $this->responder->state('UEditor 接口已关闭', $request);
        }

        $action = (string) $request->param('action', 'config');
        $type = $action === '' ? Action::Config : $this->config->resolveAction($action);

        if ($type === null) {
            return $this->responder->state('未知的 action：' . $action, $request);
        }

        if ($type === Action::Config) {
            return $this->responder->send($this->config->build(), $request);
        }

        if (!$this->authorize($request)) {
            return $this->responder->state('无操作权限', $request);
        }

        return match ($type) {
            Action::Image, Action::Scrawl, Action::Video, Action::Audio, Action::File => $this->responder->send(
                $this->upload($type->value, $request),
                $request
            ),
            Action::ListImage, Action::ListFile => $this->responder->send(
                $this->lists(substr($type->value, 4), $request),
                $request
            ),
            Action::CatchImage => $this->responder->send($this->catchImages($request), $request),
        };
    }

    private function authorize(Request $request): bool
    {
        $auth = $this->config->get('auth');

        return !is_callable($auth) || $auth($request) === true;
    }

    /** @return array<string, mixed> */
    private function upload(string $type, Request $request): array
    {
        $conf = (array) $this->config->get($type, []);
        $field = (string) ($conf['field'] ?? 'upfile');
        $file = $this->firstFile($request, $field);

        if ($file === null && $type === 'scrawl') {
            return $this->uploadScrawl($request);
        }

        if ($file === null) {
            return ['state' => '未找到上传文件'];
        }

        $custom = $this->customUpload($type, $conf, $file);

        if ($custom !== null) {
            return $custom;
        }

        $result = $this->thinkUploader($request)->uploadResult(
            $field,
            self::DISK,
            $this->uploadRules($conf),
            $this->uploadOptions($type)
        );

        return $this->toUeditorPayload($result, $conf);
    }

    /** @return array<string, mixed> */
    private function uploadScrawl(Request $request): array
    {
        $conf = (array) $this->config->get('scrawl', []);
        $field = (string) ($conf['field'] ?? 'upfile');
        $content = trim((string) $request->param($field, ''));
        $max = (int) ($conf['max_size'] ?? 0);

        if ($max > 0 && strlen($content) > (int) ceil($max * 4 / 3) + 1024) {
            return ['state' => '文件大小超出限制'];
        }

        if (preg_match('/^data:image\/([a-zA-Z0-9.+-]+);base64,(.+)$/s', $content, $match) === 1) {
            $ext = '.' . strtolower($match[1]);
            $raw = base64_decode($match[2], true);
        } else {
            $ext = '.png';
            $raw = base64_decode($content, true);
        }

        if ($raw === false || $raw === '') {
            return ['state' => '涂鸦数据解析失败'];
        }

        if ($max > 0 && strlen($raw) > $max) {
            return ['state' => '文件大小超出限制'];
        }

        $tmp = tempnam(sys_get_temp_dir(), 'ueditor_');

        if ($tmp === false) {
            return ['state' => '临时文件创建失败'];
        }

        $named = $tmp . $ext;

        if (!@rename($tmp, $named)) {
            @unlink($tmp);

            return ['state' => '临时文件创建失败'];
        }

        try {
            if (file_put_contents($named, $raw, LOCK_EX) !== strlen($raw)) {
                return ['state' => '临时文件写入失败'];
            }

            $mime = match (strtolower($ext)) {
                '.jpg', '.jpeg' => 'image/jpeg',
                '.gif' => 'image/gif',
                '.webp' => 'image/webp',
                default => 'image/png',
            };
            $scrawlRequest = $request->withFiles([$field => [
                'name' => 'scrawl' . $ext,
                'type' => $mime,
                'tmp_name' => $named,
                'error' => 0,
                'size' => strlen($raw),
            ]]);
            $custom = $this->customUpload('scrawl', $conf, null, $raw, $named);

            if ($custom !== null) {
                return $custom;
            }

            $result = $this->thinkUploader($scrawlRequest)->uploadResult(
                $field,
                self::DISK,
                $this->uploadRules($conf),
                $this->uploadOptions('scrawl')
            );

            return $this->toUeditorPayload($result, $conf);
        } finally {
            @unlink($named);
        }
    }

    /** @return array<string, mixed> */
    private function lists(string $type, Request $request): array
    {
        $start = max(0, (int) $request->param('start', 0));
        $size = (int) $request->param('size', $this->config->get('manager.' . $type . '.list_size', 20));

        return $this->uploader->lists($type, $start, $size);
    }

    /**
     * @param array<string, mixed> $conf
     * @return array<string, mixed>|null
     */
    private function customUpload(
        string $type,
        array $conf,
        ?UploadedFile $file = null,
        string $raw = '',
        string $tmp = ''
    ): ?array {
        $handler = $this->config->get('upload_handler');

        if (!is_callable($handler)) {
            return null;
        }

        if ($type === 'scrawl') {
            $payload = UploadFile::fromRaw($raw, $type, pathinfo($tmp, PATHINFO_EXTENSION) ?: '.png', 'scrawl.png', $conf, $tmp);
        } else {
            if (!$file instanceof UploadedFile) {
                return ['state' => '未找到上传文件'];
            }

            $payload = UploadFile::fromUploadedFile($file, $type, $conf);
        }

        try {
            $result = $handler($payload);
        } catch (Throwable) {
            return ['state' => '自定义上传处理器执行失败'];
        }

        if (!is_array($result) || !isset($result['state']) || !is_string($result['state'])) {
            return ['state' => '自定义上传处理器返回格式错误'];
        }

        return $result;
    }

    /** @return array<string, mixed> */
    private function catchImages(Request $request): array
    {
        $field = (string) $this->config->get('catcher.field', 'source');
        $sources = $request->param($field, []);

        if (!is_array($sources)) {
            $sources = [$sources];
        }

        $list = [];

        foreach (array_slice($sources, 0, 10) as $url) {
            if (is_string($url) && $url !== '') {
                $list[] = $this->catcher->fetch($url);
            }
        }

        return ['state' => 'SUCCESS', 'list' => $list];
    }

    private function firstFile(Request $request, string $field): ?UploadedFile
    {
        $file = $request->file($field);

        if (is_array($file)) {
            $file = reset($file);
        }

        return $file instanceof UploadedFile ? $file : null;
    }

    private function thinkUploader(Request $request): ThinkUploader
    {
        $appConfig = Container::getInstance()->make('config');
        $filesystem = is_array($appConfig->get('filesystem')) ? (array) $appConfig->get('filesystem') : [];
        $disks = is_array($filesystem['disks'] ?? null) ? $filesystem['disks'] : [];
        $disks[self::DISK] = [
            'type' => 'initearth',
            'root' => $this->config->storageRoot(),
            'url' => $this->config->storageUrl(),
        ];
        $filesystem['disks'] = $disks;
        $appConfig->set(['filesystem' => $filesystem]);

        return new ThinkUploader(
            $appConfig,
            $request,
            filesystem: new ThinkFilesystem(Container::getInstance()->get('app')),
        );
    }

    /** @return array<string, mixed> */
    private function uploadOptions(string $type): array
    {
        $format = (string) ($this->config->get('storage.date_format', 'Ymd'));

        return [
            'directory' => 'ueditor/' . $type . '/' . date($format !== '' ? $format : 'Ymd'),
            'name_rule' => static fn (): string => bin2hex(random_bytes(8)),
        ];
    }

    /**
     * @param array<string, mixed> $conf
     * @return array<string, mixed>
     */
    private function uploadRules(array $conf): array
    {
        $rules = [];
        $maxSize = (int) ($conf['max_size'] ?? 0);

        if ($maxSize > 0) {
            $rules['fileSize'] = $maxSize;
        }

        $exts = [];

        foreach ((array) ($conf['allow_exts'] ?? []) as $ext) {
            if (is_string($ext) && $ext !== '') {
                $exts[] = ltrim(strtolower($ext), '.');
            }
        }

        if ($exts !== []) {
            $rules['fileExt'] = implode(',', $exts);
        }

        return $rules;
    }

    /**
     * @param array<string, mixed> $conf
     * @return array<string, mixed>
     */
    private function toUeditorPayload(UploadResult $result, array $conf): array
    {
        if (!$result->success) {
            return ['state' => $result->message];
        }

        $data = $result->data;

        if (isset($data['files']) && is_array($data['files'])) {
            $first = reset($data['files']);
            if (is_array($first)) {
                /** @var array<string, mixed> $data */
                $data = $first;
            }
        }

        $name = (string) ($data['name'] ?? '');
        $url = (string) ($data['url'] ?? '');
        $prefix = rtrim((string) ($conf['url_prefix'] ?? ''), '/');

        if ($prefix !== '' && $url !== '' && !str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            $url = $prefix . '/' . ltrim($url, '/');
        }

        return [
            'state' => 'SUCCESS',
            'url' => $url,
            'title' => $name,
            'original' => (string) ($data['origin_name'] ?? $name),
            'type' => '.' . strtolower(pathinfo($name, PATHINFO_EXTENSION)),
            'size' => (int) ($data['size'] ?? 0),
        ];
    }
}
