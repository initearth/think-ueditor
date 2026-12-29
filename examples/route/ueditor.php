<?php

declare(strict_types=1);

use app\controller\UeditorController;
use think\facade\Route;

$path = config('ueditor.route', '');

if (is_string($path) && $path !== '') {
    Route::rule($path, UeditorController::class . '@index', 'GET|POST')
        ->middleware((array) config('ueditor.middleware', []));
}
