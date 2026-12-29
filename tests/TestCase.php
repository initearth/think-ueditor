<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;
use think\Request;

abstract class TestCase extends BaseTestCase
{
    /** @param array<string, mixed> $params */
    protected function makeRequest(array $params = []): Request
    {
        return (new Request())
            ->withServer(['REQUEST_METHOD' => 'GET'])
            ->withGet($params);
    }
}
