<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Support\Config;

class ConfigTest extends TestCase
{
    public function testDefaults(): void
    {
        $config = new Config();

        self::assertSame('/ueditor/server', $config->get('route'));
        self::assertTrue($config->isEnabled());
        self::assertSame(10 * 1024 * 1024, $config->get('image.max_size'));
        self::assertSame('uploadimage', $config->get('image.action'));
        self::assertArrayNotHasKey('storage', $config->build());
    }

    public function testNestedConfigIsMergedRecursively(): void
    {
        $config = new Config(['manager' => ['image' => ['list_size' => 50]]]);

        self::assertSame(50, $config->get('manager.image.list_size'));
        self::assertSame(20, $config->get('manager.file.list_size'));
        self::assertSame('.pdf', $config->get('manager.file.allow_exts.3'));
    }

    public function testListConfigReplacesInsteadOfMerging(): void
    {
        $config = new Config(['image' => ['allow_exts' => ['.png']]]);

        self::assertSame(['.png'], $config->get('image.allow_exts'));
        self::assertSame(10 * 1024 * 1024, $config->get('image.max_size'));
    }

    public function testBuildReturnsFrontendConfig(): void
    {
        $build = (new Config(['toolbar_shows' => ['ai' => true]]))->build();

        self::assertSame('uploadimage', $build['imageActionName']);
        self::assertSame('uploadimage', $build['snapscreenActionName']);
        self::assertSame('listimage', $build['imageManagerActionName']);
        self::assertSame('catchimage', $build['catcherActionName']);
        self::assertSame([], $build['catcherLocalDomain']);
        self::assertInstanceOf(\stdClass::class, $build['toolbarShows']);
        self::assertTrue($build['toolbarShows']->ai);
    }

    public function testToolbarIconsAreExposed(): void
    {
        $build = (new Config(['toolbar_icons' => ['insertsignature' => ['title' => '插入签名']]]))->build();

        self::assertInstanceOf(\stdClass::class, $build['toolbarIcons']);
        self::assertSame('插入签名', $build['toolbarIcons']->insertsignature['title']);
    }

    public function testFileCloudConfigIsExposed(): void
    {
        $build = (new Config([
            'file_cloud' => ['title' => '云文件', 'url' => '/cloud'],
            'toolbar_shows' => ['filecloud' => true],
        ]))->build();

        self::assertInstanceOf(\stdClass::class, $build['fileCloud']);
        self::assertSame('/cloud', $build['fileCloud']->url);
        self::assertTrue((new Config())->build()['toolbarShows']->filecloud);
    }

    public function testDisabledState(): void
    {
        self::assertFalse((new Config(['enable' => false]))->isEnabled());
    }
}
