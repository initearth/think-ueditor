<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Support;

use Initearth\ThinkResponse\contract\Formatter as FormatterContract;
use Initearth\ThinkResponse\value\Code;

/**
 * 将 think-response 的统一响应服务适配为 UEditor Plus 原生 JSON 协议。
 *
 * UEditor Plus 直接读取响应顶层的 imageActionName、state、url 等字段，
 * 因此不能套用默认的 status/code/message/data/error 五字段结构。
 */
final readonly class UeditorFormatter implements FormatterContract
{
    /** @return array<string, mixed> */
    public function format(Code $code, string $message, mixed $data = null, mixed $errors = null): array
    {
        if ($code->isFailure()) {
            return ['state' => $message !== '' ? $message : '请求失败'];
        }

        if (is_array($data)) {
            /** @var array<string, mixed> $payload */
            $payload = $data;

            return $payload;
        }

        return ['state' => $message !== '' ? $message : 'SUCCESS'];
    }
}
