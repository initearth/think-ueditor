<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor;

use Initearth\ThinkUeditor\Command\Publish;
use Initearth\ThinkUeditor\Support\Config;
use think\Service as BaseService;

final class Service extends BaseService
{
    public function register(): void
    {
        $this->app->bind(Config::class, static fn (): Config => new Config(
            [
                ...(array) config('ueditor', []),
                'toolbar_icons' => (array) config('ueditor_icons', []),
            ],
        ));
    }

    public function boot(): void
    {
        $this->commands([
            Publish::class,
        ]);

        $path = config('ueditor.route', '/ueditor/server');

        if (is_string($path) && $path !== '') {
            $this->loadRoutesFrom(__DIR__ . '/../route/ueditor.php');
        }
    }
}
