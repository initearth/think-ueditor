<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkResponse\enums\ResponseCode;
use Initearth\ThinkResponse\enums\ResponseIntent;
use Initearth\ThinkResponse\http\JsonResponse;
use Initearth\ThinkResponse\value\Code;
use Initearth\ThinkUeditor\Support\Responder;
use Initearth\ThinkUeditor\Support\UeditorFormatter;
use think\Container;

class ResponderTest extends TestCase
{
    public function testSendUsesThinkResponseJsonResponse(): void
    {
        $responder = Container::getInstance()->make(Responder::class);
        $response = $responder->send(['state' => 'SUCCESS', 'url' => '/a/b.png'], $this->makeRequest());

        self::assertInstanceOf(JsonResponse::class, $response);
        self::assertSame(200, $response->getCode());
        self::assertSame('application/json; charset=utf-8', $response->getHeader('Content-Type'));
        self::assertSame('nosniff', $response->getHeader('X-Content-Type-Options'));
        self::assertSame('{"state":"SUCCESS","url":"/a/b.png"}', (string) $response->getContent());
    }

    public function testStateUsesThinkResponseAndPreservesUeditorProtocol(): void
    {
        $responder = Container::getInstance()->make(Responder::class);
        $response = $responder->state('无操作权限', $this->makeRequest());

        self::assertInstanceOf(JsonResponse::class, $response);
        self::assertSame('{"state":"无操作权限"}', (string) $response->getContent());
    }

    public function testFormatterMapsUnifiedCodesToUeditorPayload(): void
    {
        $formatter = new UeditorFormatter();

        self::assertSame(
            ['imageActionName' => 'uploadimage'],
            $formatter->format(Code::forIntent(ResponseCode::SUCCESS, ResponseIntent::SUCCESS), '', ['imageActionName' => 'uploadimage'])
        );
        self::assertSame(
            ['state' => '请求失败'],
            $formatter->format(Code::forIntent(ResponseCode::SERVER_ERROR, ResponseIntent::FAIL), '', null)
        );
    }

    public function testJsonpAndInvalidUtf8Fallback(): void
    {
        $responder = Container::getInstance()->make(Responder::class);

        $jsonp = $responder->send(['state' => 'SUCCESS'], $this->makeRequest(['callback' => 'cb_1']));
        self::assertSame('application/javascript; charset=utf-8', $jsonp->getHeader('Content-Type'));
        self::assertSame('cb_1({"state":"SUCCESS"});', (string) $jsonp->getContent());

        $fallback = $responder->send(['state' => "bad\xFF"], $this->makeRequest());
        self::assertSame('{"state":"响应数据编码失败"}', (string) $fallback->getContent());
    }
}
