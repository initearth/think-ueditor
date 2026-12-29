<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Support;

use Initearth\ThinkResponse\enums\ResponseCode;
use Initearth\ThinkResponse\http\JsonResponse;
use Initearth\ThinkResponse\Response as ThinkResponse;
use Initearth\ThinkResponse\support\formatting\ResponseFactory;
use Initearth\ThinkResponse\value\ResponseConfig;
use JsonException;
use think\Request;
use think\Response;

/**
 * 基于 think-response 的统一响应出口，输出 UEditor Plus 可识别的 JSON / JSONP。
 */
final class Responder
{
    private const CALLBACK_PATTERN = '/^[A-Za-z_$][A-Za-z0-9_$]{0,63}$/';

    /** @var array<string, mixed> */
    private const JSON_OPTIONS = [
        'json_encode_param' => JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
    ];

    /** @var array<string, string> */
    private const HEADERS = [
        'Content-Type' => 'application/json; charset=utf-8',
        'X-Content-Type-Options' => 'nosniff',
    ];

    private readonly ThinkResponse $response;

    public function __construct(ResponseFactory $responses, ResponseConfig $config)
    {
        $this->response = new ThinkResponse(new UeditorFormatter(), $responses, $config);
    }

    /** @param array<string, mixed> $data */
    public function send(array $data, Request $request): Response
    {
        try {
            $jsonResponse = $this->response->success(
                $data,
                '',
                ResponseCode::SUCCESS,
                self::HEADERS,
                self::JSON_OPTIONS
            );

            return $this->deliver($jsonResponse, $request);
        } catch (JsonException) {
            return $this->state('响应数据编码失败', $request);
        }
    }

    public function state(string $message, Request $request): Response
    {
        try {
            $jsonResponse = $this->response->success(
                ['state' => $message],
                '',
                ResponseCode::SUCCESS,
                self::HEADERS,
                self::JSON_OPTIONS
            );

            return $this->deliver($jsonResponse, $request);
        } catch (JsonException) {
            return response('{"state":"响应数据编码失败"}', 200, [
                'Content-Type' => 'application/json; charset=utf-8',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }
    }

    private function deliver(JsonResponse $response, Request $request): Response
    {
        try {
            $json = $response->getContent();
        } catch (JsonException) {
            return response('{"state":"响应数据编码失败"}', 200, self::HEADERS);
        }

        $callback = (string) $request->param('callback', '');

        if ($callback !== '' && preg_match(self::CALLBACK_PATTERN, $callback) === 1) {
            return response($callback . '(' . $json . ');', $response->getCode(), [
                'Content-Type' => 'application/javascript; charset=utf-8',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return $response;
    }
}
