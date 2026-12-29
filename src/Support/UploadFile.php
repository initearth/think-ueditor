<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Support;

use finfo;
use think\file\UploadedFile;

final readonly class UploadFile
{
    /** @param array<string, mixed> $config */
    public function __construct(
        public string $type,
        public string $originalName,
        public string $extension,
        public string $mimeType,
        public int $size,
        public string $path,
        public array $config,
    ) {
    }

    /** @param array<string, mixed> $config */
    public static function fromUploadedFile(UploadedFile $file, string $type, array $config): self
    {
        $original = self::sanitizeOriginalName($file->getOriginalName());
        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file->getPathname());

        return new self(
            $type,
            $original,
            $extension === '' ? '' : '.' . $extension,
            is_string($mime) ? $mime : 'application/octet-stream',
            (int) $file->getSize(),
            $file->getPathname(),
            $config,
        );
    }

    /** @param array<string, mixed> $config */
    public static function fromRaw(
        string $raw,
        string $type,
        string $extension,
        string $originalName,
        array $config,
        string $path,
    ): self {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($raw);

        return new self(
            $type,
            self::sanitizeOriginalName($originalName),
            $extension,
            is_string($mime) ? $mime : 'application/octet-stream',
            strlen($raw),
            $path,
            $config,
        );
    }

    private static function sanitizeOriginalName(string $name): string
    {
        if (!mb_check_encoding($name, 'UTF-8')) {
            $name = mb_scrub($name, 'UTF-8');
        }

        return preg_replace('/[\x00-\x1F\x7F]/', '', $name) ?? '';
    }
}
