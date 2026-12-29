<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Controller\Server;
use Initearth\ThinkUeditor\Service;
use Initearth\ThinkUeditor\Support\Catcher;
use Initearth\ThinkUeditor\Support\Config;
use Initearth\ThinkUeditor\Support\LocalStorage;
use Initearth\ThinkUeditor\Support\Uploader;

class ServiceTest extends TestCase
{
    public function testContainerResolvesAllDependencies(): void
    {
        config(['ueditor' => ['storage' => ['root' => $this->tempDir, 'url' => '']]]);

        $service = new Service(app());
        $service->register();

        self::assertSame($this->tempDir, app()->make(Config::class)->storageRoot());
        self::assertInstanceOf(LocalStorage::class, app()->make(LocalStorage::class));
        self::assertInstanceOf(Uploader::class, app()->make(Uploader::class));
        self::assertInstanceOf(Catcher::class, app()->make(Catcher::class));
        self::assertInstanceOf(Server::class, app()->make(Server::class));

        app()->delete(Config::class);
        app()->delete(Server::class);
    }
}
