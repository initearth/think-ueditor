<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;
use think\file\UploadedFile;
use think\Request;

abstract class TestCase extends BaseTestCase
{
    protected string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempDir = sys_get_temp_dir() . '/ueditor_test_' . bin2hex(random_bytes(6));
        mkdir($this->tempDir, 0775, true);
    }

    protected function tearDown(): void
    {
        $this->removeDir($this->tempDir);
        parent::tearDown();
    }

    /**
     * @param array<string, mixed> $params
     * @param array<string, mixed> $files
     */
    protected function makeRequest(array $params = [], array $files = []): Request
    {
        return (new Request())
            ->withServer(['REQUEST_METHOD' => 'POST'])
            ->withGet($params)
            ->withFiles($files);
    }

    protected function samplePng(): string
    {
        return base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==',
            true
        );
    }

    protected function tempUploadedFile(string $content, string $name): UploadedFile
    {
        $path = $this->tempDir . '/upload_' . bin2hex(random_bytes(4));
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, null, null, true);
    }

    protected function removeDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            $item->isDir() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }

        @rmdir($dir);
    }
}
