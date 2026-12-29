<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Command;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use think\console\Command;
use think\console\input\Option;

final class Publish extends Command
{
    protected function configure(): void
    {
        $this->setName('ueditor:publish')
            ->addOption('force', 'f', Option::VALUE_NONE, '覆盖已存在的静态资源并清理过期文件')
            ->addOption('target', 't', Option::VALUE_REQUIRED, '发布目标目录，默认 public/component/ueditor')
            ->setDescription('发布 UEditor Plus 静态资源到 public/component/ueditor');
    }

    protected function handle(): void
    {
        $source = dirname(__DIR__, 2) . '/resources/assets/ueditor';
        $custom = dirname(__DIR__, 2) . '/resources/custom';
        $target = rtrim((string) ($this->input->getOption('target') ?: $this->app->getRootPath() . 'public/component/ueditor'), '/\\');

        if ($target === '' || preg_match('/^[a-zA-Z]:$/', $target) === 1) {
            $this->output->error('发布目标目录无效：' . $target);

            return;
        }

        if (!is_dir($source)) {
            $this->output->error("静态资源不存在：{$source}");

            return;
        }

        $force = (bool) $this->input->getOption('force');

        try {
            $count = $this->copyDir($source, $target, $force);
            if (is_dir($custom)) {
                $count += $this->copyDir($custom, $target, $force);
            }
            $pruned = $force ? $this->prune([$source, $custom], $target) : 0;
        } catch (RuntimeException $e) {
            $this->output->error($e->getMessage());

            return;
        }

        $message = "UEditor Plus 已发布到 {$target}（{$count} 个文件";

        if ($pruned > 0) {
            $message .= "，清理 {$pruned} 个过期文件";
        }

        $this->output->writeln('<info>' . $message . '）</info>');
    }

    private function copyDir(string $src, string $dst, bool $force): int
    {
        if (!is_dir($dst) && !@mkdir($dst, 0755, true) && !is_dir($dst)) {
            throw new RuntimeException("目标目录创建失败：{$dst}");
        }

        $count = 0;

        foreach (scandir($src) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $from = $src . DIRECTORY_SEPARATOR . $item;
            $to = $dst . DIRECTORY_SEPARATOR . $item;

            if (is_link($from)) {
                continue;
            }

            if (is_dir($from)) {
                $count += $this->copyDir($from, $to, $force);
                continue;
            }

            if (!is_file($from) || (!$force && is_file($to))) {
                continue;
            }

            if (!@copy($from, $to)) {
                throw new RuntimeException("静态资源复制失败：{$from}");
            }

            $count++;
        }

        return $count;
    }

    /** @param list<string> $sources */
    private function prune(array $sources, string $dst): int
    {
        $keep = [];
        foreach ($sources as $src) {
            if (is_dir($src)) {
                $keep = array_merge($keep, $this->collectFiles($src, ''));
            }
        }
        $removed = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dst, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isLink()) {
                continue;
            }

            $relative = ltrim(str_replace('\\', '/', substr($item->getPathname(), strlen($dst))), '/');

            if ($item->isDir()) {
                if (count(scandir($item->getPathname()) ?: []) <= 2) {
                    @rmdir($item->getPathname());
                }

                continue;
            }

            if (!in_array($relative, $keep, true) && @unlink($item->getPathname())) {
                $removed++;
            }
        }

        return $removed;
    }

    /** @return list<string> */
    private function collectFiles(string $dir, string $prefix): array
    {
        $files = [];

        foreach (scandir($dir) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $path = $dir . DIRECTORY_SEPARATOR . $item;

            if (is_link($path)) {
                continue;
            }

            $relative = $prefix === '' ? $item : $prefix . '/' . $item;

            if (is_dir($path)) {
                $files = array_merge($files, $this->collectFiles($path, $relative));
                continue;
            }

            if (is_file($path)) {
                $files[] = $relative;
            }
        }

        return $files;
    }
}
