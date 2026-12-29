<?php

declare(strict_types=1);

namespace app\common\ueditor;

use finfo;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;

final class LocalStorage
{
    private const IMAGE_TYPES = [
        '.jpg' => [IMAGETYPE_JPEG, 'image/jpeg'],
        '.jpeg' => [IMAGETYPE_JPEG, 'image/jpeg'],
        '.png' => [IMAGETYPE_PNG, 'image/png'],
        '.gif' => [IMAGETYPE_GIF, 'image/gif'],
        '.webp' => [IMAGETYPE_WEBP, 'image/webp'],
        '.bmp' => [IMAGETYPE_BMP, 'image/bmp'],
    ];

    private const MIME_EXTENSIONS = [
        'image/jpeg' => '.jpg',
        'image/png' => '.png',
        'image/gif' => '.gif',
        'image/webp' => '.webp',
        'image/bmp' => '.bmp',
    ];

    private const MAX_SCAN_FILES = 5000;
    private const MAX_LIST_SIZE = 100;

    public function __construct(private readonly Config $config)
    {
    }

    /**
     * @param array<int|string, mixed> $exts
     * @return list<string>
     */
    public static function normalizeExts(array $exts): array
    {
        $result = [];

        foreach ($exts as $ext) {
            $normalized = '.' . strtolower(ltrim((string) $ext, '.'));

            if ($normalized !== '.' && !in_array($normalized, $result, true)) {
                $result[] = $normalized;
            }
        }

        return $result;
    }

    public static function extFromMime(string $mime): string
    {
        $mime = strtolower(trim(explode(';', $mime, 2)[0]));

        return self::MIME_EXTENSIONS[$mime] ?? '';
    }

    public static function mimeFromExt(string $ext): string
    {
        return self::IMAGE_TYPES[$ext][1] ?? 'application/octet-stream';
    }

    public static function isValidImage(string $path, string $ext, ?string $mime = null): bool
    {
        $expected = self::IMAGE_TYPES[$ext] ?? null;

        if ($expected === null || !is_file($path)) {
            return false;
        }

        $mime ??= (new finfo(FILEINFO_MIME_TYPE))->file($path);

        if ($mime !== $expected[1]) {
            return false;
        }

        $info = @getimagesize($path);

        return $info !== false && $info[2] === $expected[0];
    }

    public static function isValidImageData(string $data, string $ext): bool
    {
        $expected = self::IMAGE_TYPES[$ext] ?? null;

        if ($expected === null || $data === '') {
            return false;
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($data);

        if ($mime !== $expected[1]) {
            return false;
        }

        $info = @getimagesizefromstring($data);

        return $info !== false && $info[2] === $expected[0];
    }

    public function relativePath(string $type): string
    {
        $format = (string) $this->config->get('storage.date_format', 'Ymd');

        if (preg_match('/^[A-Za-z0-9_\-\/]+$/', $format) !== 1 || str_contains($format, '..')) {
            $format = 'Ymd';
        }

        return 'ueditor/' . $type . '/' . date($format);
    }

    /** @param array<string, mixed> $conf */
    public function url(array $conf, string $relative, string $name): string
    {
        return $this->prefix($conf) . '/' . $relative . '/' . $name;
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public function save(UploadFile $file, array $extra = []): array
    {
        $relative = $this->relativePath($file->type);
        $dir = $this->directory($relative);
        $name = date('His') . '_' . bin2hex(random_bytes(8)) . $file->extension;
        $target = $dir . DIRECTORY_SEPARATOR . $name;

        if (is_uploaded_file($file->path)) {
            $saved = @move_uploaded_file($file->path, $target);
        } elseif (@rename($file->path, $target)) {
            $saved = true;
        } else {
            $saved = @copy($file->path, $target);

            if ($saved) {
                @unlink($file->path);
            }
        }

        if (!$saved || !is_file($target)) {
            @unlink($target);

            return ['state' => '文件保存失败'];
        }

        @chmod($target, 0644);

        return [
            'state' => 'SUCCESS',
            'url' => $this->url($file->config, $relative, $name),
            'title' => $name,
            'original' => $file->originalName,
            'type' => $file->extension,
            'size' => $file->size,
            ...$extra,
        ];
    }

    /** @return array<string, mixed> */
    public function listFiles(string $type, int $start, int $size): array
    {
        $start = max(0, $start);
        $size = min(max(1, $size), self::MAX_LIST_SIZE);
        $conf = (array) $this->config->get('manager.' . $type, []);
        $allow = self::normalizeExts((array) ($conf['allow_exts'] ?? []));
        $root = rtrim($this->config->storageRoot(), '/\\');
        $dir = $root . DIRECTORY_SEPARATOR . 'ueditor' . DIRECTORY_SEPARATOR . $type;
        $prefix = $this->prefix($conf);
        $files = [];
        $scanned = 0;

        if (is_dir($dir)) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $item) {
                if (!$item->isFile() || $item->isLink()) {
                    continue;
                }

                $ext = '.' . strtolower($item->getExtension());

                if ($allow !== [] && !in_array($ext, $allow, true)) {
                    continue;
                }

                $relative = ltrim(str_replace('\\', '/', substr($item->getPathname(), strlen($root))), '/');
                $files[] = [
                    'url' => $prefix . '/' . $relative,
                    'mtime' => $item->getMTime(),
                ];

                if (++$scanned >= self::MAX_SCAN_FILES) {
                    break;
                }
            }
        }

        usort($files, static fn (array $a, array $b) => ($b['mtime'] <=> $a['mtime']) ?: strcmp($a['url'], $b['url']));

        return [
            'state' => 'SUCCESS',
            'list' => array_slice($files, $start, $size),
            'start' => $start,
            'total' => count($files),
        ];
    }

    private function directory(string $relative): string
    {
        $root = $this->config->storageRoot();
        $dir = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);

        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException('上传目录创建失败：' . $dir);
        }

        $realRoot = realpath($root);
        $realDir = realpath($dir);

        if ($realRoot === false || $realDir === false || !str_starts_with($realDir, $realRoot . DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('上传目录超出存储根目录');
        }

        return $dir;
    }

    /** @param array<string, mixed> $conf */
    private function prefix(array $conf): string
    {
        $prefix = rtrim((string) ($conf['url_prefix'] ?? ''), '/');

        return $prefix !== '' ? $prefix : $this->config->storageUrl();
    }
}
