<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Support\Action;
use Initearth\ThinkUeditor\Support\Config;

class ConfigTest extends TestCase
{
    public function testDefaultsAndActionResolution(): void
    {
        $config = $this->makeConfig();

        self::assertSame('/ueditor/server', $config->get('route'));
        self::assertSame(10 * 1024 * 1024, $config->get('image.max_size'));
        self::assertSame(Action::Image, $config->resolveAction('uploadimage'));
        self::assertSame(Action::ListFile, $config->resolveAction('listfile'));
        self::assertSame(Action::CatchImage, $config->resolveAction('catchimage'));
        self::assertSame(Action::Config, $config->resolveAction('config'));
        self::assertNull($config->resolveAction('image'));
        self::assertNull($config->resolveAction('crawl'));
    }

    public function testNestedConfigIsMergedRecursively(): void
    {
        $config = $this->makeConfig([
            'manager' => ['image' => ['list_size' => 50]],
        ]);

        self::assertSame(50, $config->get('manager.image.list_size'));
        self::assertSame(20, $config->get('manager.file.list_size'));
        self::assertSame('.pdf', $config->get('manager.file.allow_exts.3'));
    }

    public function testListConfigReplacesInsteadOfMerging(): void
    {
        $config = $this->makeConfig([
            'image' => ['allow_exts' => ['.png']],
        ]);

        self::assertSame(['.png'], $config->get('image.allow_exts'));
        self::assertSame(10 * 1024 * 1024, $config->get('image.max_size'));
    }

    public function testStorageRootResolvesRelativeAbsoluteAndDefault(): void
    {
        self::assertSame($this->tempDir, $this->makeConfig()->storageRoot());
        self::assertSame($this->tempDir . DIRECTORY_SEPARATOR . 'uploads', $this->makeConfig(['storage' => ['root' => 'uploads']])->storageRoot());
        self::assertSame(
            $this->tempDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'storage',
            (new Config([], $this->tempDir))->storageRoot()
        );
        self::assertSame('/var/data/ueditor', $this->makeConfig(['storage' => ['root' => '/var/data/ueditor/']])->storageRoot());
    }

    public function testBuildReturnsFrontendConfig(): void
    {
        $build = $this->makeConfig(['toolbar_shows' => ['ai' => true]])->build();

        self::assertSame('uploadimage', $build['imageActionName']);
        self::assertSame('listimage', $build['imageManagerActionName']);
        self::assertSame('catchimage', $build['catcherActionName']);
        self::assertSame([], $build['catcherLocalDomain']);
        self::assertInstanceOf(\stdClass::class, $build['toolbarShows']);
        self::assertTrue($build['toolbarShows']->ai);
    }
}
