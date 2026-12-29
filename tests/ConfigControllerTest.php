<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Controller\ConfigController;
use Initearth\ThinkUeditor\Support\Config;

class ConfigControllerTest extends TestCase
{
    public function testConfigActionReturnsFrontendConfig(): void
    {
        $response = (new ConfigController(new Config()))->index($this->makeRequest(['action' => 'config']));
        $data = json_decode((string) $response->getContent(), true);

        self::assertSame('application/json; charset=utf-8', $response->getHeader('Content-Type'));
        self::assertSame('nosniff', $response->getHeader('X-Content-Type-Options'));
        self::assertSame('uploadimage', $data['imageActionName']);
        self::assertSame('catchimage', $data['catcherActionName']);
        self::assertArrayNotHasKey('state', $data);
    }

    public function testDisabledConfigEndpoint(): void
    {
        $response = (new ConfigController(new Config(['enable' => false])))->index($this->makeRequest());

        self::assertSame(['state' => 'UEditor 接口已关闭'], json_decode((string) $response->getContent(), true));
    }

    public function testJsonpAllowsOnlySafeCallbacks(): void
    {
        $controller = new ConfigController(new Config());

        $valid = $controller->index($this->makeRequest(['callback' => 'bd__editor__1abc']));
        self::assertSame('application/javascript; charset=utf-8', $valid->getHeader('Content-Type'));
        self::assertStringStartsWith('bd__editor__1abc({"imageActionName"', (string) $valid->getContent());

        foreach (['alert(1)', 'UE.callback_1', 'a.b'] as $callback) {
            $invalid = $controller->index($this->makeRequest(['callback' => $callback]));
            self::assertSame('application/json; charset=utf-8', $invalid->getHeader('Content-Type'));
        }
    }

    public function testInvalidUtf8ConfigFallsBackSafely(): void
    {
        $controller = new ConfigController(new Config(['toolbar_shows' => ["bad\xFF" => true]]));
        $response = $controller->index($this->makeRequest());

        self::assertSame('{"state":"响应数据编码失败"}', (string) $response->getContent());
    }

    public function testUploadActionsAreNotHandledByPackage(): void
    {
        $response = (new ConfigController(new Config()))->index($this->makeRequest(['action' => 'uploadimage']));

        self::assertSame('uploadimage', json_decode((string) $response->getContent(), true)['imageActionName']);
    }
}
