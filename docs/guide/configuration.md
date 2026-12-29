# 配置接口

`src/` 内置一个轻量的 UEditor Plus 配置接口，仅响应 `action=config`，不处理上传、列表或远程抓取请求。

安装时 ThinkPHP 会自动复制 `config/ueditor.php`（已存在则不覆盖），并注册默认路由 `/ueditor/server`。

| 配置项 | 说明 |
| --- | --- |
| `enable` | 是否启用配置接口，关闭后返回 `{"state":"UEditor 接口已关闭"}` |
| `route` | 接口地址，默认 `/ueditor/server`，留空则不注册路由 |
| `middleware` | 接口路由中间件，用于登录鉴权 |
| `image` | 图片 action、字段名、最大字节数、扩展名白名单、对齐与压缩选项 |
| `scrawl` | 涂鸦 action、字段名、最大字节数与对齐方式 |
| `video` / `audio` / `file` | 视频、音频、附件的 action、字段名、大小与扩展名白名单 |
| `catcher` | 远程抓取 action、字段名、大小与扩展名白名单 |
| `manager` | 图片/文件列表的 action、每页条数与扩展名白名单 |
| `toolbar_shows` | 下发为 `toolbarShows`，按按钮名控制工具栏显示 |
| `shortcut_menu_shows` | 下发为 `shortcutMenuShows`，按按钮名控制右键菜单显示 |
| `toolbar_icons` | 下发为 `toolbarIcons`，向宿主自定义图标脚本提供按钮图标配置 |
| `file_cloud` | 下发为 `fileCloud`，向宿主自定义按钮脚本提供云上传弹窗参数 |

## 响应与 JSONP

响应由 `ConfigController` 原生构建为 UEditor Plus 要求的顶层 JSON，不套用额外的包装字段：

- 默认返回 `application/json; charset=utf-8`，附加 `X-Content-Type-Options: nosniff`
- 跨域请求携带合法 `callback` 时返回 `callback(...);` 与 `application/javascript; charset=utf-8`
- 回调仅允许 `[A-Za-z_$][A-Za-z0-9_$]{0,63}`，兼容 UEditor Plus 的 `bd__editor__*` 回调
- 编码失败（如非法 UTF-8）时降级返回 `{"state":"响应数据编码失败"}`

## 工具栏图标与自定义按钮

工具栏图标在 `config/ueditor.php` 的 `toolbar_icons` 中配置，由配置接口以 `toolbarIcons` 字段下发。键为按钮名，支持 `title`、`label`、`content`（iconfont 码点）、`font_family`、`image` 与 `css`：

```php
'toolbar_icons' => [
    'insertsignature' => [
        'title' => '插入签名',
        'content' => '\\e9b0',
    ],
],
```

`file_cloud` 配置（`title` / `url` / `area` / `shadeClose` / `shade`）以 `fileCloud` 下发，`toolbar_shows.filecloud` 控制显隐。本包不提供 `ueditor-icons.js`、`ueditor-buttons.js` 或 layui；自定义按钮脚本与图标运行时由宿主页面自行实现，例如用 `UE.registerUI('filecloud', ...)` 读取 `editor.options.fileCloud` 并调用宿主已加载的 `layer.open({ type: 2, title, shadeClose, shade, area, content })` 打开 `file_cloud.url`。

## 配置合并

嵌套关联数组递归合并，列表（如 `allow_exts`）整体替换。例如只修改 `manager.image.list_size` 不会影响 `manager.file`：

```php
return [
    'manager' => [
        'image' => ['list_size' => 50],
    ],
];
```

上传与列表的实际处理逻辑由应用实现，参见[上传接口示例](./example-upload.md)。
