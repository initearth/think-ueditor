# think-ueditor

UEditor Plus 的 ThinkPHP 8 **配置与前端资源包**。内置 UEditor Plus `dist`（来自 GitHub snapshot `dist.zip`）与 `filecloud` 按钮插件，通过 ThinkPHP 服务自动发布到应用 `public/` 目录；不包含上传接口或 layui。

[在线文档](https://initearth.github.io/think-ueditor/) · [GitHub](https://github.com/initearth/think-ueditor)

## 环境要求

- PHP >= 8.4
- ThinkPHP 8.1+（由宿主应用提供）

## 安装

```bash
composer require initearth/think-ueditor
```

安装后 ThinkPHP 通过 `extra.think.config` 复制 `config/ueditor.php` 到应用配置目录，并通过 `extra.think.services` 注册 `Initearth\ThinkUeditor\Service`，自动发布：

- `assets/ueditor/`（GitHub snapshot `dist.zip`）→ `public/component/ueditor/`
- `assets/theme/js/ueditor-buttons.js`（`filecloud` 插件）→ `public/theme/ueditor/js/ueditor-buttons.js`

已存在的文件不覆盖；删除目标文件或 `public/component/ueditor/ueditor.all.js` 后，下次启动会重新发布。应用需自行实现 `action=config` 下发、上传接口及宿主 layui 的加载（本包不引入 layui），或参考独立的 `examples/` 项目。

## 配置项

配置键名与 UEditor Plus 4.5.0 的 `ueditor.config.js`（`UEDITOR_CONFIG`）一一对应，主要分组如下：

| 配置项 | 说明 |
| --- | --- |
| `UEDITOR_HOME_URL` / `UEDITOR_CORS_URL` / `serverUrl` | 静态资源根路径、跨域资源路径与统一接口地址 |
| `debug` / `loadConfigFromServer` / `serverHeaders` | 调试开关、服务端配置加载与统一请求头 |
| `toolbars` / `toolbarShows` | 83 个内置按钮与 `filecloud` 自定义按钮的分组、逐项显隐开关 |
| `shortcutMenu` / `shortcutMenuShows` | 右键快捷菜单项与显隐开关 |
| `imageConfig` / `videoConfig` / `audioConfig` / `formulaConfig` | 插入图片/视频/音频/公式配置 |
| `uploadServiceEnable` / `autoSaveEnable` / `ai` / `aiFunctions` | 自定义上传、自动保存与 AI 智能配置 |
| `autotypeset` / `wordCount` / `maximumWords` / `catchRemoteImageEnable` | 自动排版、字数统计与远程图片抓取 |
| `fullscreen` / `initialContent` / `focus` / `readonly` | 初始化全屏、初始内容、焦点与只读 |
| `toolbarIcons` / `fileCloud` | 本项目扩展：自定义按钮图标与云上传弹窗参数 |

函数型配置项（如 `serverResponsePrepare`、`toolbarCallback`、`uploadServiceUpload`、`tipError`）在 PHP 中以注释说明，由前端实现；上传 action、鉴权与存储等服务端配置由应用接口实现，参见 `examples/app/common/ueditor/Config.php`。

## 独立示例项目

`examples/` 是与本 Composer 包完全隔离的独立项目：

- `initearth/think-uploader`：`dev-main`，通过 `path` 仓库引入 `../../think-uploader`（`D:\AiCode\packagist\think-uploader`），文件上传与 base64 涂鸦调用 `Uploader::uploadResult()`
- `initearth/think-response`：`^9.0`，统一响应构建，配合 `UeditorFormatter` / `Responder` 输出 UEditor Plus 原生顶层 JSON/JSONP
- 前端静态资源：`examples/public/component/ueditor`（UEditor Plus `dist`）与 `examples/public/theme/ueditor/js/ueditor-buttons.js`（`filecloud` 插件），CSS 扩展放 `examples/public/theme/ueditor/css/`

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

依次执行 `composer validate --strict` 与 `config/ueditor.php`、`src/Service.php` 的语法检查。

## 许可证

Apache-2.0，详见 `LICENSE`。UEditor Plus 前端产物版权归 [modstart-lib/ueditor-plus](https://github.com/modstart-lib/ueditor-plus) 作者所有。
