<?php

declare(strict_types=1);

use Initearth\ThinkUeditor\Controller\Server;
use think\facade\Route;

$path = config('ueditor.route', '');

if (is_string($path) && $path !== '') {
    Route::rule($path, Server::class . '@index', 'GET|POST')
        ->middleware((array) config('ueditor.middleware', []));
}
