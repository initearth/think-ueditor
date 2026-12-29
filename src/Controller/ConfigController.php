<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Controller;

use Initearth\ThinkUeditor\Support\Config;
use JsonException;
use think\Request;
use think\Response;

final class ConfigController
{
    private const CALLBACK_PATTERN = '/^[A-Za-z_$][A-Za-z0-9_$]{0,63}$/';

    /** @var array<string, string> */
    private const HEADERS = [
        'Content-Type' => 'application/json; charset=utf-8',
        'X-Content-Type-Options' => 'nosniff',
    ];

    public function __construct(
        private readonly Config $config,
    ) {
    }

    public function index(Request $request): Response
    {
        if (!$this->config->isEnabled()) {
            return $this->send(['state' => 'UEditor 接口已关闭'], $request);
        }

        return $this->send($this->config->build(), $request);
    }

    /** @param array<string, mixed> $data */
    private function send(array $data, Request $request): Response
    {
        try {
            $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $json = '{"state":"响应数据编码失败"}';
        }

        $callback = (string) $request->param('callback', '');

        if ($callback !== '' && preg_match(self::CALLBACK_PATTERN, $callback) === 1) {
            return response($callback . '(' . $json . ');', 200, [
                'Content-Type' => 'application/javascript; charset=utf-8',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return response($json, 200, self::HEADERS);
    }
}
