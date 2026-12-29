<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;
use think\Service as BaseService;

/**
 * 将 UEditor Plus dist（来自 GitHub snapshot dist.zip）与 filecloud 插件发布到应用 public 目录。
 * 目标已存在时不覆盖；删除发布后的文件/标记文件，下次启动会重新发布。
 */
final class Service extends BaseService
{
    private const DIST_MARKER = 'ueditor.all.js';

    public function register(): void
    {
        $assets = dirname(__DIR__) . '/assets';
        $public = rtrim($this->app->getRootPath(), '/\\') . DIRECTORY_SEPARATOR . 'public';

        $this->publishDirectory(
            $assets . '/ueditor',
            $public . DIRECTORY_SEPARATOR . 'component' . DIRECTORY_SEPARATOR . 'ueditor',
            self::DIST_MARKER
        );
        $this->publishFile(
            $assets . '/theme/js/ueditor-buttons.js',
            $public . DIRECTORY_SEPARATOR . 'theme' . DIRECTORY_SEPARATOR . 'ueditor' . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'ueditor-buttons.js'
        );
    }

    private function publishDirectory(string $source, string $target, string $marker): void
    {
        if (is_file($target . DIRECTORY_SEPARATOR . $marker)) {
            return;
        }

        if (!is_dir($source)) {
            throw new RuntimeException('UEditor 静态资源目录缺失：' . $source);
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS)
        );

        /** @var SplFileInfo $item */
        foreach ($iterator as $item) {
            $relative = ltrim(str_replace('\\', '/', substr($item->getPathname(), strlen($source))), '/');
            $dest = $target . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);

            if ($item->isDir()) {
                if (!is_dir($dest) && !@mkdir($dest, 0755, true) && !is_dir($dest)) {
                    throw new RuntimeException('UEditor 目录创建失败：' . $dest);
                }

                continue;
            }

            $this->publishFile($item->getPathname(), $dest);
        }
    }

    private function publishFile(string $source, string $target): void
    {
        if (is_file($target)) {
            return;
        }

        if (!is_file($source)) {
            throw new RuntimeException('UEditor 静态资源缺失：' . $source);
        }

        $content = file_get_contents($source);

        if ($content === false) {
            throw new RuntimeException('UEditor 静态资源读取失败：' . $source);
        }

        $dir = dirname($target);

        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException('UEditor 静态资源目录创建失败：' . $dir);
        }

        if (file_put_contents($target, $content, LOCK_EX) === false) {
            throw new RuntimeException('UEditor 静态资源写入失败：' . $target);
        }
    }
}
