# UEditor Plus 上传接口示例（独立项目）

本目录是与 `initearth/think-ueditor` Composer 包**完全隔离**的独立示例项目。主包提供 `config/ueditor.php` 与自动发布的 `ueditor-buttons.js` 按钮扩展，不承担接口实现与 UEditor 主程序；本目录自行管理依赖、上传接口与前端资源。

## 依赖

| 依赖 | 说明 |
| --- | --- |
| `initearth/think-uploader` `dev-main` | 本地 `path` 仓库 `../../think-uploader`（`D:\AiCode\packagist\think-uploader`），文件上传与 base64 涂鸦统一调用 `Uploader::uploadResult()` |
| `initearth/think-response` `^9.0` | 统一响应服务，配合 `app\common\ueditor\UeditorFormatter` 输出 UEditor Plus 原生顶层 JSON/JSONP |
| `topthink/framework` `^8.1` | ThinkPHP 框架 |

主包 `initearth/think-ueditor` 提供 `config/ueditor.php` 与自动发布的 `ueditor-buttons.js`，安装时复制到宿主应用；本示例自带同款配置与按钮脚本副本，不反向依赖主包。

## 目录结构

| 文件 | 说明 |
| --- | --- |
| `app/controller/UeditorController.php` | 统一入口，处理 `config` 与全部上传/列表/抓取 action |
| `app/controller/ConfigController.php` | 将 `config/ueditor.php` 输出为 `/ueditor/config.php` 的 JS 响应 |
| `app/common/ueditor/*.php` | 服务端默认配置、`LocalStorage` 存储与列表、远程抓取与响应适配；服务端 action / 存储默认值在 `Config::serverDefaults()` |
| `config/ueditor.php` | 与根包一致的 UEditor Plus 4.5.0 `UEDITOR_CONFIG` 前端配置 |
| `route/ueditor.php` | 按 `serverUrl` 注册接口路由（可选 `middleware`），并注册 `/ueditor/config.php` |
| `public/component/ueditor/` | UEditor Plus `dist` 静态资源（来自 GitHub snapshot `dist.zip`） |
| `public/theme/ueditor/js/` | `filecloud` 自定义插件 `ueditor-buttons.js` |
| `public/theme/ueditor/css/` | 插件扩展样式目录（当前无需额外 CSS） |
| `public/component/layui/` | layui 2.14.0 框架，供演示页调用 `layer.open` |
| `public/ueditor-demo.html` | 编辑器接入演示页 |
| `preview-router.php` | 仅用于本地 `php -S` 预览，勿用于生产 |

## 快速运行

```bash
cd examples
composer install
php -S 127.0.0.1:8100 preview-router.php
```

访问 `http://127.0.0.1:8100/ueditor-demo.html`。也可在项目根目录执行 `php -S 127.0.0.1:8100 examples/preview-router.php`。

## 实现要点

- 文件上传与涂鸦调用 `Initearth\ThinkUploader\Uploader::uploadResult()`，动态声明 `filesystem.disks.ueditor`（`type => initearth`），将 `max_size`/`allow_exts` 映射为 `fileSize`/`fileExt` 规则，写入 `ueditor/{type}/{date}` 目录
- 响应由 `initearth/think-response` 构建，经 `UeditorFormatter` 与 `Responder` 适配为 UEditor 顶层 JSON/JSONP，保留回调白名单与 `X-Content-Type-Options: nosniff`
- 静态资源位于 `public/component/ueditor`（UEditor Plus `dist`），自定义插件位于 `public/theme/ueditor/js/ueditor-buttons.js`，layui 位于 `public/component/layui`；演示页加载 layui 后暴露 `window.layer`，`/ueditor/config.php` 将 `config/ueditor.php` 合并进 `window.UEDITOR_CONFIG`，插件负责图标与 `filecloud` 按钮并调用 `layer.open` 打开 `fileCloud.url`（主 Composer 包不引入 layui）

## 安全说明

生产环境务必配置登录鉴权中间件或 `auth` 回调；确保 `public/storage` 不解析 PHP；远程图片抓取默认关闭，开启后启用公网 IP 校验、重定向逐跳校验与响应体积限制。
