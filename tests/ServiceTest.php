<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Command\Publish;
use Initearth\ThinkUeditor\Service;
use ReflectionClass;
use ReflectionProperty;
use think\Console;

class ServiceTest extends TestCase
{
    public function testServiceRegistersPublishCommand(): void
    {
        Console::flushStartCallbacks();

        $service = new Service(app());
        $service->boot();

        $callbacks = (new ReflectionProperty(Console::class, 'startCallbacks'))->getValue();
        self::assertCount(1, $callbacks);

        $console = (new ReflectionClass(Console::class))->newInstanceWithoutConstructor();
        (new ReflectionProperty(Console::class, 'app'))->setValue($console, app());
        $callbacks[0]($console);

        $commands = (new ReflectionProperty(Console::class, 'commands'))->getValue($console);
        self::assertInstanceOf(Publish::class, $commands['ueditor:publish']);

        Console::flushStartCallbacks();
    }
}
