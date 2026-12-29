<?php

declare(strict_types=1);

use Initearth\ThinkResponse\Service as ResponseService;
use Initearth\ThinkUploader\Service as UploaderService;
use think\App;
use think\Config;
use think\Container;

require dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/vendor/topthink/framework/src/helper.php';

$app = new App(dirname(__DIR__));
Container::setInstance($app);
$app->instance('app', $app);

$config = new Config(dirname(__DIR__));
$config->set(['ueditor' => require dirname(__DIR__) . '/config/ueditor.php']);
$app->instance('config', $config);
(new ResponseService($app))->register();
(new UploaderService($app))->register();

$examples = glob(dirname(__DIR__) . '/examples*/app');

if (is_array($examples)) {
    foreach ($examples as $dir) {
        foreach (glob($dir . '/common/ueditor/*.php') ?: [] as $file) {
            require_once $file;
        }

        foreach (glob($dir . '/controller/*Controller.php') ?: [] as $file) {
            require_once $file;
        }
    }
}
