# think-ueditor

UEditor Plus 的 ThinkPHP 8 **配置文件包**。本包仅提供 `config/ueditor.php`，通过 `extra.think.config` 安装时复制到应用，不包含任何 PHP 代码、上传接口或前端静态资源。

[在线文档](https://initearth.github.io/think-ueditor/) · [GitHub](https://github.com/initearth/think-ueditor)

## 环境要求

- PHP >= 8.4
- ThinkPHP 8.1+（由宿主应用提供）

## 安装

```bash
composer require initearth/think-ueditor
```

安装后 ThinkPHP 通过 `extra.think.config` 自动复制 `config/ueditor.php` 到应用配置目录（已存在则不覆盖）。应用需自行实现 `action=config` 下发与上传等接口，或参考独立的 `examples/` 项目。

## 配置项

| 配置项 | 说明 |
| --- | --- |
| `enable` / `route` / `middleware` | 接口开关、路由地址与中间件（由应用实现读取） |
| `image` / `scrawl` / `video` / `audio` / `file` | 各上传类型的 action、字段名、大小与扩展名白名单 |
| `catcher` / `manager` | 远程抓取与在线管理配置 |
| `toolbar_shows` / `shortcut_menu_shows` | 工具栏与右键菜单显示项 |
| `toolbar_icons` / `file_cloud` | 自定义按钮图标与云上传弹窗参数 |

## 独立示例项目

`examples/` 是与本 Composer 包完全隔离的独立项目：

- `initearth/think-uploader`：`dev-main`，通过 `path` 仓库引入 `../../think-uploader`（`D:\AiCode\packagist\think-uploader`），文件上传与 base64 涂鸦调用 `Uploader::uploadResult()`
- `initearth/think-response`：`^9.0`，统一响应构建，配合 `UeditorFormatter` / `Responder` 输出 UEditor Plus 原生顶层 JSON/JSONP
- 前端静态资源位于 `examples/public/component/ueditor`（UEditor Plus 4.5.0 `dist` 与自定义按钮脚本）

```bash
cd examples
composer install
php -S 127.0.0.1:8100 preview-router.php
```

访问 `http://127.0.0.1:8100/ueditor-demo.html`。详见 `examples/README.md`。

## 开发检查

```bash
composer check
```

依次执行 `composer validate --strict` 与 `php -l config/ueditor.php`。

## 许可证

Apache-2.0，详见 `LICENSE`。UEditor Plus 前端产物版权归 [modstart-lib/ueditor-plus](https://github.com/modstart-lib/ueditor-plus) 作者所有。
