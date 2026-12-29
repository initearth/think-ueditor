<?php

declare(strict_types=1);

namespace app\controller;

use app\common\ueditor\Action;
use app\common\ueditor\Catcher;
use app\common\ueditor\Config;
use app\common\ueditor\UploadFile;
use app\common\ueditor\Uploader;
use Initearth\ThinkUeditor\Support\Responder;
use think\file\UploadedFile;
use think\Request;
use think\Response;
use Throwable;

final class UeditorController
{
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
            Action::Image, Action::Scrawl, Action::Video, Action::Audio, Action::File => $this->upload($type->value, $request),
            Action::ListImage, Action::ListFile => $this->lists(substr($type->value, 4), $request),
            Action::CatchImage => $this->catchImages($request),
        };
    }

    private function authorize(Request $request): bool
    {
        $auth = $this->config->get('auth');

        return !is_callable($auth) || $auth($request) === true;
    }

    private function upload(string $type, Request $request): Response
    {
        $field = (string) $this->config->get($type . '.field', 'upfile');
        $file = $this->firstFile($request, $field);

        if ($file === null && $type === 'scrawl') {
            $content = $request->param($field, '');

            return $this->responder->send(
                $this->uploader->uploadScrawl(is_string($content) ? $content : ''),
                $request
            );
        }

        if ($file === null) {
            return $this->responder->state('未找到上传文件', $request);
        }

        $payload = UploadFile::fromUploadedFile($file, $type, (array) $this->config->get($type, []));

        return $this->responder->send($this->uploader->upload($type, $payload), $request);
    }

    private function lists(string $type, Request $request): Response
    {
        $start = max(0, (int) $request->param('start', 0));
        $size = (int) $request->param('size', $this->config->get('manager.' . $type . '.list_size', 20));

        return $this->responder->send($this->uploader->lists($type, $start, $size), $request);
    }

    private function catchImages(Request $request): Response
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

        return $this->responder->send(['state' => 'SUCCESS', 'list' => $list], $request);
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
