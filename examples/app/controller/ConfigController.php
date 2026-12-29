<?php

declare(strict_types=1);

namespace app\controller;

use app\common\ueditor\Config;
use JsonException;
use think\Response;

final readonly class ConfigController
{
    private const HEADERS = [
        'Content-Type' => 'application/javascript; charset=utf-8',
        'X-Content-Type-Options' => 'nosniff',
    ];

    public function __construct(private Config $config)
    {
    }

    /** 将 UEDITOR_CONFIG 前端配置输出为可直接加载的 JS */
    public function index(): Response
    {
        try {
            $json = json_encode(
                $this->config->frontend(),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR
            );
        } catch (JsonException) {
            return response('window.UEDITOR_CONFIG = window.UEDITOR_CONFIG || {};', 200, self::HEADERS);
        }

        return response(
            'window.UEDITOR_CONFIG = Object.assign(window.UEDITOR_CONFIG || {}, ' . $json . ');',
            200,
            self::HEADERS
        );
    }
}
