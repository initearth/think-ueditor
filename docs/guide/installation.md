# 安装

## 安装配置文件包

```bash
composer require initearth/think-ueditor
```

安装后 ThinkPHP 通过 `composer.json` 的 `extra.think.config` 自动完成：

- 复制 `config/ueditor.php` 到应用配置目录（已存在则不覆盖）
- 不注册服务、不注册路由；除 ThinkPHP 框架外不引入第三方依赖

应用需自行实现 `action=config` 下发与上传等接口，可参考仓库中完全隔离的 `examples/` 独立项目。

## 运行独立示例项目

```bash
cd examples
composer install
php -S 127.0.0.1:8100 preview-router.php
```

示例项目使用 `initearth/think-uploader`（`dev-main`，path 仓库 `../../think-uploader`）、`initearth/think-response` 统一响应，前端静态资源位于 `examples/public/component/ueditor`。

## 开发检查

```bash
composer check
```

依次执行 `composer validate --strict` 与 `php -l config/ueditor.php`。
