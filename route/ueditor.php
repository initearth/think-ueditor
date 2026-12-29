<?php

declare(strict_types=1);

use Initearth\ThinkUeditor\Controller\ConfigController;
use think\facade\Route;

$path = config('ueditor.route', '');

if (is_string($path) && $path !== '') {
    Route::rule($path, ConfigController::class . '@index', 'GET|POST')
        ->middleware((array) config('ueditor.middleware', []));
}
