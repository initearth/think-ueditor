<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests\Example;

use app\common\ueditor\Catcher;
use app\common\ueditor\Config;
use app\common\ueditor\LocalStorage;
use app\common\ueditor\Uploader;
use app\controller\UeditorController;
use Initearth\ThinkUeditor\Support\Responder;
use Initearth\ThinkUeditor\Tests\TestCase;
use think\Container;

abstract class ExampleTestCase extends TestCase
{
    /** @param array<string, mixed> $user */
    protected function makeConfig(array $user = []): Config
    {
        $user['storage'] = ['root' => $this->tempDir, 'url' => '', ...(array) ($user['storage'] ?? [])];

        return new Config($user, $this->tempDir);
    }

    /**
     * @param array<string, mixed> $user
     * @return array{Config, LocalStorage, Uploader, Catcher}
     */
    protected function makeServices(array $user = []): array
    {
        $config = $this->makeConfig($user);
        $storage = new LocalStorage($config);

        return [$config, $storage, new Uploader($config, $storage), new Catcher($config, $storage)];
    }

    /** @param array<string, mixed> $user */
    protected function makeServer(array $user = []): UeditorController
    {
        [$config, , $uploader, $catcher] = $this->makeServices($user);

        return new UeditorController($config, $uploader, $catcher, Container::getInstance()->make(Responder::class));
    }
}
