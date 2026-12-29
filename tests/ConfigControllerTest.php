<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkResponse\http\JsonResponse;
use Initearth\ThinkUeditor\Controller\ConfigController;
use Initearth\ThinkUeditor\Support\Config;
use Initearth\ThinkUeditor\Support\Responder;
use think\Container;

class ConfigControllerTest extends TestCase
{
    private function makeController(Config $config): ConfigController
    {
        return new ConfigController($config, Container::getInstance()->make(Responder::class));
    }

    public function testConfigActionReturnsFrontendConfig(): void
    {
        $response = $this->makeController(new Config())->index($this->makeRequest(['action' => 'config']));
        $data = json_decode((string) $response->getContent(), true);

        self::assertInstanceOf(JsonResponse::class, $response);
        self::assertSame('application/json; charset=utf-8', $response->getHeader('Content-Type'));
        self::assertSame('nosniff', $response->getHeader('X-Content-Type-Options'));
        self::assertSame('uploadimage', $data['imageActionName']);
        self::assertSame('catchimage', $data['catcherActionName']);
        self::assertArrayNotHasKey('state', $data);
    }

    public function testDisabledConfigEndpoint(): void
    {
        $response = $this->makeController(new Config(['enable' => false]))->index($this->makeRequest());

        self::assertSame(['state' => 'UEditor 接口已关闭'], json_decode((string) $response->getContent(), true));
    }

    public function testJsonpAllowsOnlySafeCallbacks(): void
    {
        $controller = $this->makeController(new Config());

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
        $controller = $this->makeController(new Config(['toolbar_shows' => ["bad\xFF" => true]]));
        $response = $controller->index($this->makeRequest());

        self::assertSame('{"state":"响应数据编码失败"}', (string) $response->getContent());
    }

    public function testUploadActionsAreNotHandledByPackage(): void
    {
        $response = $this->makeController(new Config())->index($this->makeRequest(['action' => 'uploadimage']));

        self::assertSame('uploadimage', json_decode((string) $response->getContent(), true)['imageActionName']);
    }
}
