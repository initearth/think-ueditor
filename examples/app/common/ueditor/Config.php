<?php

declare(strict_types=1);

namespace app\common\ueditor;

final class Config
{
    /** @var array<string, mixed> */
    private readonly array $values;

    /** @var array<string, Action> */
    private readonly array $actions;

    /** @param array<string, mixed> $userConfig */
    public function __construct(array $userConfig = [], private readonly ?string $rootPath = null)
    {
        $default = self::mergeRecursive(self::serverDefaults(), self::frontend());
        $this->values = self::mergeRecursive($default, $userConfig);
        $this->actions = [
            'config' => Action::Config,
            (string) $this->get('image.action') => Action::Image,
            (string) $this->get('scrawl.action') => Action::Scrawl,
            (string) $this->get('video.action') => Action::Video,
            (string) $this->get('audio.action') => Action::Audio,
            (string) $this->get('file.action') => Action::File,
            (string) $this->get('manager.image.action') => Action::ListImage,
            (string) $this->get('manager.file.action') => Action::ListFile,
            (string) $this->get('catcher.action') => Action::CatchImage,
        ];
    }

    /** @return array<string, mixed> */
    public static function frontend(): array
    {
        /** @var array<string, mixed> $config */
        $config = require dirname(__DIR__, 3) . '/config/ueditor.php';

        return $config;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->values;

        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    public function resolveAction(string $action): ?Action
    {
        return $this->actions[$action] ?? null;
    }

    public function storageRoot(): string
    {
        $root = (string) $this->get('storage.root', '');

        if ($root === '') {
            return rtrim($this->basePath(), '/\\') . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'storage';
        }

        $isAbsolute = str_starts_with($root, '/')
            || str_starts_with($root, '\\\\')
            || preg_match('/^[a-zA-Z]:[\\\\\/]/', $root) === 1;

        if ($isAbsolute) {
            return rtrim($root, '/\\');
        }

        return rtrim($this->basePath(), '/\\') . DIRECTORY_SEPARATOR . ltrim($root, '/\\');
    }

    public function storageUrl(): string
    {
        return rtrim((string) $this->get('storage.url', '/storage'), '/');
    }

    /** @return array<string, mixed> */
    public function build(): array
    {
        return [
            'imageActionName' => (string) $this->get('image.action'),
            'imageFieldName' => (string) $this->get('image.field'),
            'imageMaxSize' => (int) $this->get('image.max_size'),
            'imageAllowFiles' => array_values((array) $this->get('image.allow_exts', [])),
            'imageCompressEnable' => (bool) $this->get('image.compress_enable'),
            'imageCompressBorder' => (int) $this->get('image.compress_border'),
            'imageInsertAlign' => (string) $this->get('image.insert_align'),
            'imageUrlPrefix' => '',

            'scrawlActionName' => (string) $this->get('scrawl.action'),
            'scrawlFieldName' => (string) $this->get('scrawl.field'),
            'scrawlMaxSize' => (int) $this->get('scrawl.max_size'),
            'scrawlUrlPrefix' => '',
            'scrawlInsertAlign' => (string) $this->get('scrawl.insert_align'),

            'snapscreenActionName' => (string) $this->get('image.action'),
            'snapscreenUrlPrefix' => '',
            'snapscreenInsertAlign' => 'none',

            'catcherLocalDomain' => [],
            'catcherActionName' => (string) $this->get('catcher.action'),
            'catcherFieldName' => (string) $this->get('catcher.field'),
            'catcherUrlPrefix' => '',
            'catcherMaxSize' => (int) $this->get('catcher.max_size'),
            'catcherAllowFiles' => array_values((array) $this->get('catcher.allow_exts', [])),

            'videoActionName' => (string) $this->get('video.action'),
            'videoFieldName' => (string) $this->get('video.field'),
            'videoUrlPrefix' => '',
            'videoMaxSize' => (int) $this->get('video.max_size'),
            'videoAllowFiles' => array_values((array) $this->get('video.allow_exts', [])),

            'audioActionName' => (string) $this->get('audio.action'),
            'audioFieldName' => (string) $this->get('audio.field'),
            'audioUrlPrefix' => '',
            'audioMaxSize' => (int) $this->get('audio.max_size'),
            'audioAllowFiles' => array_values((array) $this->get('audio.allow_exts', [])),

            'fileActionName' => (string) $this->get('file.action'),
            'fileFieldName' => (string) $this->get('file.field'),
            'fileUrlPrefix' => '',
            'fileMaxSize' => (int) $this->get('file.max_size'),
            'fileAllowFiles' => array_values((array) $this->get('file.allow_exts', [])),

            'imageManagerActionName' => (string) $this->get('manager.image.action'),
            'imageManagerListSize' => (int) $this->get('manager.image.list_size'),
            'imageManagerUrlPrefix' => '',
            'imageManagerInsertAlign' => (string) $this->get('manager.image.insert_align'),
            'imageManagerAllowFiles' => array_values((array) $this->get('manager.image.allow_exts', [])),

            'fileManagerActionName' => (string) $this->get('manager.file.action'),
            'fileManagerUrlPrefix' => '',
            'fileManagerListSize' => (int) $this->get('manager.file.list_size'),
            'fileManagerAllowFiles' => array_values((array) $this->get('manager.file.allow_exts', [])),

            'toolbarShows' => (object) (array) $this->get('toolbarShows', []),
            'shortcutMenuShows' => (object) (array) $this->get('shortcutMenuShows', []),
            'toolbarIcons' => (object) (array) $this->get('toolbarIcons', []),
            'fileCloud' => (object) (array) $this->get('fileCloud', []),
        ];
    }

    /**
     * 服务端 action、鉴权与存储默认配置。
     * examples/config/ueditor.php 与根配置一致，仅描述 UEDITOR_CONFIG 前端项，
     * 因此服务端专属键在此提供默认值，可由应用通过构造参数覆盖。
     *
     * @return array<string, mixed>
     */
    private static function serverDefaults(): array
    {
        return [
            'enable' => true,
            'image' => [
                'action' => 'uploadimage',
                'field' => 'upfile',
                'max_size' => 10 * 1024 * 1024,
                'allow_exts' => ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.bmp'],
                'insert_align' => 'none',
                'compress_enable' => true,
                'compress_border' => 5000,
            ],
            'scrawl' => [
                'action' => 'uploadscrawl',
                'field' => 'upfile',
                'max_size' => 10 * 1024 * 1024,
                'allow_exts' => ['.png', '.jpg', '.jpeg', '.gif', '.webp', '.bmp'],
                'insert_align' => 'none',
            ],
            'video' => [
                'action' => 'uploadvideo',
                'field' => 'upfile',
                'max_size' => 100 * 1024 * 1024,
                'allow_exts' => ['.mp4', '.webm', '.ogg', '.mov'],
            ],
            'audio' => [
                'action' => 'uploadaudio',
                'field' => 'upfile',
                'max_size' => 50 * 1024 * 1024,
                'allow_exts' => ['.mp3', '.wav', '.ogg', '.m4a'],
            ],
            'file' => [
                'action' => 'uploadfile',
                'field' => 'upfile',
                'max_size' => 50 * 1024 * 1024,
                'allow_exts' => ['.zip', '.rar', '.7z', '.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.txt'],
            ],
            'catcher' => [
                'action' => 'catchimage',
                'field' => 'source',
                'max_size' => 10 * 1024 * 1024,
                'allow_exts' => ['.jpg', '.jpeg', '.png', '.gif', '.webp'],
            ],
            'manager' => [
                'image' => [
                    'action' => 'listimage',
                    'list_size' => 20,
                    'allow_exts' => ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.bmp'],
                    'insert_align' => 'none',
                ],
                'file' => [
                    'action' => 'listfile',
                    'list_size' => 20,
                    'allow_exts' => ['.zip', '.rar', '.7z', '.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.txt'],
                ],
            ],
            'storage' => [
                'root' => '',
                'url' => '/storage',
                'date_format' => 'Ymd',
            ],
        ];
    }

    private function basePath(): string
    {
        if ($this->rootPath !== null) {
            return $this->rootPath;
        }

        return app()->getRootPath();
    }

    /**
     * @param array<string, mixed> $base
     * @param array<string, mixed> $override
     * @return array<string, mixed>
     */
    private static function mergeRecursive(array $base, array $override): array
    {
        foreach ($override as $key => $value) {
            if (
                is_array($value)
                && is_array($base[$key] ?? null)
                && !array_is_list($value)
                && !array_is_list($base[$key])
            ) {
                $base[$key] = self::mergeRecursive($base[$key], $value);
                continue;
            }

            $base[$key] = $value;
        }

        return $base;
    }
}
