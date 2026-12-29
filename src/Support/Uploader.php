<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Support;

use RuntimeException;
use Throwable;

final class Uploader
{
    private const MAX_LIST_SIZE = 100;

    private const FORBIDDEN_MIMES = [
        'application/x-httpd-php',
        'application/x-php',
        'application/x-httpd-php-source',
        'text/html',
        'text/x-php',
    ];

    public function __construct(
        private readonly Config $config,
        private readonly LocalStorage $storage,
    ) {
    }

    /** @return array<string, mixed> */
    public function upload(string $type, UploadFile $file): array
    {
        $error = $this->validate($file);

        if ($error !== null) {
            return ['state' => $error];
        }

        $handler = $this->config->get('upload_handler');

        if (is_callable($handler)) {
            try {
                $result = $handler($file);
            } catch (Throwable) {
                return ['state' => '自定义上传处理器执行失败'];
            }

            if (!is_array($result) || !isset($result['state']) || !is_string($result['state'])) {
                return ['state' => '自定义上传处理器返回格式错误'];
            }

            return $result;
        }

        try {
            return $this->storage->save($file);
        } catch (RuntimeException) {
            return ['state' => '上传目录创建失败'];
        }
    }

    /** @return array<string, mixed> */
    public function uploadScrawl(string $content): array
    {
        $conf = (array) $this->config->get('scrawl', []);
        $content = trim($content);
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

        try {
            if (file_put_contents($tmp, $raw, LOCK_EX) !== strlen($raw)) {
                return ['state' => '临时文件写入失败'];
            }

            $file = UploadFile::fromRaw($raw, 'scrawl', $ext, 'scrawl' . $ext, $conf, $tmp);

            return $this->upload('scrawl', $file);
        } finally {
            @unlink($tmp);
        }
    }

    /** @return array<string, mixed> */
    public function lists(string $type, int $start, int $size): array
    {
        return $this->storage->listFiles($type, max(0, $start), min(max(1, $size), self::MAX_LIST_SIZE));
    }

    private function validate(UploadFile $file): ?string
    {
        $allow = LocalStorage::normalizeExts((array) ($file->config['allow_exts'] ?? []));

        if ($file->extension === '' || ($allow !== [] && !in_array($file->extension, $allow, true))) {
            return '不允许的文件类型';
        }

        $max = (int) ($file->config['max_size'] ?? 0);

        if ($max > 0 && $file->size > $max) {
            return '文件大小超出限制';
        }

        if ($file->size <= 0 || !is_file($file->path)) {
            return '上传文件为空';
        }

        if (in_array($file->type, ['image', 'scrawl'], true)) {
            return LocalStorage::isValidImage($file->path, $file->extension, $file->mimeType)
                ? null
                : '文件不是有效的图片';
        }

        if (in_array($file->mimeType, self::FORBIDDEN_MIMES, true) || str_starts_with($file->mimeType, 'text/x-php')) {
            return '不允许的文件类型';
        }

        return null;
    }
}
