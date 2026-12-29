<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor;

use Initearth\ThinkUeditor\Command\Publish;
use think\Service as BaseService;

final class Service extends BaseService
{
    public function boot(): void
    {
        $this->commands([
            Publish::class,
        ]);
    }
}
