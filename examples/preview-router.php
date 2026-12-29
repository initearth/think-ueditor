<?php

declare(strict_types=1);

/**
 * 本地预览路由：仅用于 php -S 预览 examples 独立项目，请勿用于生产环境。
 * 启动：php -S 127.0.0.1:8100 examples/preview-router.php
 */

use app\common\ueditor\Catcher;
use app\common\ueditor\Config;
use app\common\ueditor\LocalStorage;
use app\common\ueditor\Responder;
use app\common\ueditor\Uploader;
use app\controller\UeditorController;
use Initearth\ThinkResponse\Service as ResponseService;
use Initearth\ThinkUploader\Service as UploaderService;
use think\App;
use think\Config as ThinkConfig;
use think\Container;
use think\Request;

$exampleDir = __DIR__;
$assetDir = $exampleDir . '/public/component/ueditor';
$layuiDir = $exampleDir . '/public/component/layui';
$storageDir = $exampleDir . '/public/storage';

require_once $exampleDir . '/vendor/autoload.php';
require_once $exampleDir . '/vendor/topthink/framework/src/helper.php';

$app = new App($exampleDir);
Container::setInstance($app);
$app->instance('app', $app);
$thinkConfig = new ThinkConfig($exampleDir);
$thinkConfig->set([
    'ueditor' => require $exampleDir . '/config/ueditor.php',
    'filesystem' => ['disks' => []],
]);
$app->instance('config', $thinkConfig);
(new ResponseService($app))->register();
(new UploaderService($app))->register();

$config = new Config([], $exampleDir);
$storage = new LocalStorage($config);
$controller = new UeditorController(
    $config,
    new Uploader($config, $storage),
    new Catcher($config, $storage),
    $app->make(Responder::class)
);

$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

$serveFile = static function (string $root, string $relative): bool {
    $file = realpath($root . '/' . ltrim($relative, '/'));
    $base = realpath($root);

    if ($file === false || $base === false || !str_starts_with($file, $base . DIRECTORY_SEPARATOR) || !is_file($file)) {
        return false;
    }

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mime = match ($ext) {
        'html' => 'text/html; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'css' => 'text/css; charset=utf-8',
        'json', 'txt' => 'text/plain; charset=utf-8',
        'svg' => 'image/svg+xml',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
        'png' => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'bmp' => 'image/bmp',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'pdf' => 'application/pdf',
        default => 'application/octet-stream',
    };

    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');
    readfile($file);

    return true;
};

if ($path === '/ueditor/config.js') {
    $frontend = require $exampleDir . '/config/ueditor.php';
    $json = json_encode(
        $frontend,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
    );
    header('Content-Type: application/javascript; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo 'window.UEDITOR_CONFIG = Object.assign(window.UEDITOR_CONFIG || {}, ' . $json . ');';

    return true;
}

if ($path === '/ueditor/server') {
    $request = (new Request())
        ->withServer($_SERVER)
        ->withGet($_GET)
        ->withPost($_POST)
        ->withFiles($_FILES);

    $response = $controller->index($request);
    http_response_code($response->getCode());

    foreach ($response->getHeader() as $name => $value) {
        header($name . ': ' . $value);
    }

    echo $response->getContent();

    return true;
}

if ($path === '/' || $path === '/ueditor-demo.html') {
    return $serveFile($exampleDir . '/public', 'ueditor-demo.html');
}

if (str_starts_with($path, '/component/ueditor/')) {
    return $serveFile($assetDir, substr($path, strlen('/component/ueditor/')));
}

if (str_starts_with($path, '/component/layui/')) {
    return $serveFile($layuiDir, substr($path, strlen('/component/layui/')));
}

if (str_starts_with($path, '/storage/')) {
    return $serveFile($storageDir, substr($path, strlen('/storage/')));
}

// fileCloud.url 默认指向的 iframe 演示页
if ($path === '/layer/test/1.html') {
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo <<<'HTML'
<!DOCTYPE html>
<html lang="zh-CN">
<head><meta charset="UTF-8"><title>云上传 iframe 示例</title></head>
<body style="font-family:system-ui,sans-serif;padding:16px">
<h2 style="font-size:16px">云上传窗口示例</h2>
<p>此页面由 <code>examples/preview-router.php</code> 提供，用于演示 <code>layer.open</code> 打开的 iframe 地址。</p>
<p>实际项目中请在 <code>config/ueditor.php</code> 的 <code>fileCloud.url</code> 配置您的云上传页面。</p>
</body>
</html>
HTML;

    return true;
}

return false;
