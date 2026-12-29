<?php

declare(strict_types=1);

/**
 * 本地预览路由：仅用于 php -S 预览 examples/ 中的上传接口示例，请勿用于生产环境。
 * 启动：php -S 127.0.0.1:8100 examples/preview-router.php
 */

use app\common\ueditor\Catcher;
use app\common\ueditor\Config;
use app\common\ueditor\LocalStorage;
use app\common\ueditor\Uploader;
use app\controller\UeditorController;
use Initearth\ThinkResponse\Service as ResponseService;
use Initearth\ThinkUploader\Service as UploaderService;
use Initearth\ThinkUeditor\Support\Responder;
use think\App;
use think\Config as ThinkConfig;
use think\Container;
use think\Request;

$exampleDir = __DIR__;
$rootDir = dirname($exampleDir);
$assetDir = $rootDir . '/resources/assets/ueditor';
$customDir = $rootDir . '/resources/custom';
$storageDir = $exampleDir . '/public/storage';

require_once $rootDir . '/vendor/autoload.php';
require_once $rootDir . '/vendor/topthink/framework/src/helper.php';

foreach (glob($exampleDir . '/app/common/ueditor/*.php') ?: [] as $file) {
    require_once $file;
}

require_once $exampleDir . '/app/controller/UeditorController.php';

$config = new Config([
    'storage' => [
        'root' => $storageDir,
        'url' => '/storage',
    ],
], $exampleDir);

$app = new App($rootDir);
Container::setInstance($app);
$app->instance('app', $app);
$thinkConfig = new ThinkConfig($rootDir);
$thinkConfig->set(['ueditor' => require $exampleDir . '/config/ueditor.php']);
$app->instance('config', $thinkConfig);
(new ResponseService($app))->register();
(new UploaderService($app))->register();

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
    $relative = substr($path, strlen('/component/ueditor/'));
    if ($relative === 'ueditor-icons.js' || $relative === 'ueditor-buttons.js') {
        return $serveFile($customDir, $relative);
    }

    return $serveFile($assetDir, $relative);
}

if (str_starts_with($path, '/storage/')) {
    return $serveFile($storageDir, substr($path, strlen('/storage/')));
}

// file_cloud.url 默认指向的 iframe 演示页，仅用于本地预览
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
<p>实际项目中请在 <code>config/ueditor.php</code> 的 <code>file_cloud.url</code> 配置您的云上传页面。</p>
</body>
</html>
HTML;

    return true;
}

return false;
