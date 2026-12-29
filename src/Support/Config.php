<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Support;

final class Config
{
    /** @var array<string, mixed> */
    private readonly array $values;

    /** @param array<string, mixed> $userConfig */
    public function __construct(array $userConfig = [])
    {
        $default = require dirname(__DIR__, 2) . '/config/ueditor.php';
        $this->values = self::mergeRecursive($default, $userConfig);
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

    public function isEnabled(): bool
    {
        return $this->get('enable', true) === true;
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

            'toolbarShows' => (object) (array) $this->get('toolbar_shows', []),
            'shortcutMenuShows' => (object) (array) $this->get('shortcut_menu_shows', []),
            'toolbarIcons' => (object) (array) $this->get('toolbar_icons', []),
            'fileCloud' => (object) (array) $this->get('file_cloud', []),
        ];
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
