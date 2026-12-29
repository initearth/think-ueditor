<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Command\Publish;
use ReflectionProperty;
use think\console\Input;
use think\console\Output;
use think\console\output\driver\Buffer;

class PublishTest extends TestCase
{
    public function testDefaultPublishPath(): void
    {
        $command = new Publish();

        self::assertStringContainsString('public/component/ueditor', $command->getDescription());
        self::assertStringContainsString('public/component/ueditor', $command->getDefinition()->getOption('target')->getDescription());
    }

    public function testPublishCopiesOnlyWhenNeededOrForced(): void
    {
        $target = $this->tempDir . '/public/component/ueditor';
        $first = $this->runPublish(['--target' => $target]);
        $total = $this->countFiles($target);

        self::assertGreaterThan(0, $total);
        self::assertStringContainsString("{$total} 个文件", $first);
        self::assertFileExists($target . '/ueditor.config.js');
        self::assertFileExists($target . '/ueditor-icons.js');

        $second = $this->runPublish(['--target' => $target]);
        self::assertStringContainsString('（0 个文件）', $second);

        mkdir($target . '/stale_dir');
        file_put_contents($target . '/stale_dir/old.js', 'x');

        $forced = $this->runPublish(['--target' => $target, '--force' => true]);
        self::assertStringContainsString("{$total} 个文件，清理 1 个过期文件", $forced);
        self::assertFileDoesNotExist($target . '/stale_dir/old.js');
        self::assertDirectoryDoesNotExist($target . '/stale_dir');
        self::assertFileExists($target . '/ueditor-icons.js');
    }

    /** @param array<string, string|bool> $args */
    private function runPublish(array $args): string
    {
        $command = new Publish();
        $command->setApp(app());
        $tokens = [];

        foreach ($args as $name => $value) {
            $tokens[] = '--' . ltrim($name, '-');

            if ($value !== true) {
                $tokens[] = (string) $value;
            }
        }

        $input = new Input($tokens);

        $output = new Output('buffer');
        $command->run($input, $output);

        $property = new ReflectionProperty(Output::class, 'handle');
        /** @var Buffer $driver */
        $driver = $property->getValue($output);

        return $driver->fetch();
    }

    private function countFiles(string $dir): int
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
        );
        $count = 0;

        foreach ($iterator as $item) {
            if ($item->isFile()) {
                $count++;
            }
        }

        return $count;
    }
}
