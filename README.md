# think-ueditor

UEditor Plus 的 ThinkPHP 8 配置接口包。仅提供一个 `action=config` 配置接口，不内置前端静态资源、不提供上传接口；上传后端以可复制的原生实现示例提供在 `examples/` 目录。

[在线文档](https://initearth.github.io/think-ueditor/) · [GitHub](https://github.com/initearth/think-ueditor)

## 环境要求

- PHP >= 8.4
- ThinkPHP 8.1+
- UEditor Plus 前端产物（自行获取并放入应用的 `public/component/ueditor/`）

## 安装

```bash
composer require initearth/think-ueditor
```

安装后 ThinkPHP 会自动完成：

- 服务注册：`extra.think.services`（注册配置服务与配置接口路由）
- 配置复制：`extra.think.config`，生成 `config/ueditor.php`（已存在则不覆盖）
- 配置接口路由：默认 `/ueditor/server`，仅响应 `action=config`，不处理上传

## 前端使用

自行获取 UEditor Plus 前端产物并放入 `public/component/ueditor/` 后接入：

```html
<script>window.UEDITOR_HOME_URL = '/component/ueditor/';</script>
<script src="/component/ueditor/ueditor.config.js"></script>
<script src="/component/ueditor/ueditor.all.js"></script>

<script id="editor" type="text/plain" style="height:500px"></script>
<script>
var ue = UE.getEditor('editor', {
    serverUrl: '/ueditor/server'
});
</script>
```

`loadConfigFromServer` 为 true 时，前端会请求 `serverUrl?action=config` 获取上传配置，再按配置中的 action 名称发起上传。

## 配置接口

包内 `src/` 仅提供配置接口，不处理任何上传、列表或抓取请求：

| 配置项 | 说明 |
| --- | --- |
| `enable` | 是否启用配置接口，关闭后返回 `{"state":"UEditor 接口已关闭"}` |
| `route` | 接口地址，默认 `/ueditor/server`，留空则不注册路由 |
| `middleware` | 接口路由中间件，用于登录鉴权 |
| `image` / `scrawl` / `video` / `audio` / `file` | 下发给前端的 action、字段名、大小与扩展名白名单 |
| `catcher` / `manager` | 远程抓取与在线管理的前端配置 |
| `toolbar_shows` / `shortcut_menu_shows` | 下发为 `toolbarShows` / `shortcutMenuShows`，控制工具栏与右键菜单显示 |
| `toolbar_icons` / `file_cloud` | 下发为 `toolbarIcons` / `fileCloud`，供宿主自定义按钮脚本使用 |

响应为 UEditor Plus 原生顶层 JSON，附加 `X-Content-Type-Options: nosniff`；跨域请求携带合法 `callback` 时返回 JSONP（仅允许 `[A-Za-z_$][A-Za-z0-9_$]{0,63}`）。嵌套配置递归合并，列表型配置整体替换。

## 上传接口示例

`examples/` 目录提供一套仅依赖 `topthink/framework` 的 ThinkPHP 8 上传接口参考实现，包含控制器、原生 `app/common/ueditor/` 支持类、配置、路由与演示页面。按 `examples/README.md` 的映射表复制到应用中覆盖 `/ueditor/server` 即可使用。

支持的 action：

| action | 说明 |
| --- | --- |
| `config` | 返回完整前端配置 |
| `uploadimage` | 图片上传 |
| `uploadscrawl` | 涂鸦上传，支持文件与 base64 |
| `uploadvideo` | 视频上传 |
| `uploadaudio` | 音频上传 |
| `uploadfile` | 附件上传 |
| `listimage` | 图片列表，参数 `start`、`size` |
| `listfile` | 文件列表，参数 `start`、`size` |
| `catchimage` | 远程图片抓取，参数 `source[]`，默认关闭 |

示例接口包含扩展名白名单、服务端 MIME 与图片头校验、随机文件名、目录越界校验、`auth` 鉴权回调、JSONP 白名单与 SSRF 安全的远程抓取；可通过 `upload_handler` 接入 OSS、COS、七牛等云存储。详见 `examples/README.md`。

## 开发检查

```bash
composer install
composer check
```

`composer check` 依次执行 `composer validate --strict`、PHPUnit 测试与 PHPStan（level 8）静态分析，覆盖配置接口与 `examples/` 中的上传实现。

## 许可证

Apache-2.0，详见 `LICENSE`。UEditor Plus 前端产物版权归 [modstart-lib/ueditor-plus](https://github.com/modstart-lib/ueditor-plus) 作者所有。
