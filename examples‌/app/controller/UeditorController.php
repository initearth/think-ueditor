<?php

declare(strict_types=1);

namespace app\controller;

use app\common\ueditor\Action;
use app\common\ueditor\Catcher;
use app\common\ueditor\Config;
use app\common\ueditor\UploadFile;
use app\common\ueditor\Uploader;
use JsonException;
use think\file\UploadedFile;
use think\Request;
use think\Response;
use Throwable;

final class UeditorController
{
    private const CALLBACK_PATTERN = '/^[A-Za-z_$][A-Za-z0-9_$]{0,63}$/';

    /** @var array<string, string> */
    private const HEADERS = [
        'Content-Type' => 'application/json; charset=utf-8',
        'X-Content-Type-Options' => 'nosniff',
    ];

    public function __construct(
        private readonly Config $config,
        private readonly Uploader $uploader,
        private readonly Catcher $catcher,
    ) {
    }

    public function index(Request $request): Response
    {
        try {
            return $this->dispatch($request);
        } catch (Throwable) {
            return $this->send(['state' => '服务器处理失败'], $request);
        }
    }

    private function dispatch(Request $request): Response
    {
        if ($this->config->get('enable', true) !== true) {
            return $this->send(['state' => 'UEditor 接口已关闭'], $request);
        }

        $action = (string) $request->param('action', 'config');
        $type = $action === '' ? Action::Config : $this->config->resolveAction($action);

        if ($type === null) {
            return $this->send(['state' => '未知的 action：' . $action], $request);
        }

        if ($type === Action::Config) {
            return $this->send($this->config->build(), $request);
        }

        if (!$this->authorize($request)) {
            return $this->send(['state' => '无操作权限'], $request);
        }

        return $this->send(match ($type) {
            Action::Image, Action::Scrawl, Action::Video, Action::Audio, Action::File => $this->upload($type->value, $request),
            Action::ListImage, Action::ListFile => $this->lists(substr($type->value, 4), $request),
            Action::CatchImage => $this->catchImages($request),
        }, $request);
    }

    /** @param array<string, mixed> $data */
    private function send(array $data, Request $request): Response
    {
        try {
            $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $json = '{"state":"响应数据编码失败"}';
        }

        $callback = (string) $request->param('callback', '');

        if ($callback !== '' && preg_match(self::CALLBACK_PATTERN, $callback) === 1) {
            return response($callback . '(' . $json . ');', 200, [
                'Content-Type' => 'application/javascript; charset=utf-8',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return response($json, 200, self::HEADERS);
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

        if ($file === null) {
            return $type === 'scrawl'
                ? $this->uploader->uploadScrawl((string) $request->param($field, ''))
                : ['state' => '未找到上传文件'];
        }

        return $this->uploader->upload($type, UploadFile::fromUploadedFile($file, $type, $conf));
    }

    /** @return array<string, mixed> */
    private function lists(string $type, Request $request): array
    {
        $start = max(0, (int) $request->param('start', 0));
        $size = (int) $request->param('size', $this->config->get('manager.' . $type . '.list_size', 20));

        return $this->uploader->lists($type, $start, $size);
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
}
