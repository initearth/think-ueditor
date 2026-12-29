<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Service;
use Initearth\ThinkUeditor\Support\Config;
use ReflectionProperty;
use think\Console;

class ServiceTest extends TestCase
{
    public function testServiceBindsConfigAndRegistersNoCommands(): void
    {
        Console::flushStartCallbacks();

        $service = new Service(app());
        $service->register();
        $service->boot();

        self::assertInstanceOf(Config::class, app()->make(Config::class));
        self::assertSame('/ueditor/server', app()->make(Config::class)->get('route'));

        $callbacks = (new ReflectionProperty(Console::class, 'startCallbacks'))->getValue();
        self::assertCount(0, $callbacks);

        Console::flushStartCallbacks();
    }
}
