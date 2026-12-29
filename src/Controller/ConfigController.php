<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Controller;

use Initearth\ThinkUeditor\Support\Config;
use Initearth\ThinkUeditor\Support\Responder;
use think\Request;
use think\Response;

final class ConfigController
{
    public function __construct(
        private readonly Config $config,
        private readonly Responder $responder,
    ) {
    }

    public function index(Request $request): Response
    {
        if (!$this->config->isEnabled()) {
            return $this->responder->state('UEditor 接口已关闭', $request);
        }

        return $this->responder->send($this->config->build(), $request);
    }
}
