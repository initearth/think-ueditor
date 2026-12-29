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

## 响应与 JSONP

响应由 `initearth/think-response` 的 `Response` 服务统一构建；`Support\UeditorFormatter` 将其业务码与消息映射为 UEditor Plus 的顶层 JSON 字段，避免五字段包装破坏前端配置读取。

- 默认返回 `application/json; charset=utf-8`，附加 `X-Content-Type-Options: nosniff`
- 跨域请求携带合法 `callback` 时返回 `callback(...);` 与 `application/javascript; charset=utf-8`
- 回调仅允许 `[A-Za-z_$][A-Za-z0-9_$]{0,63}`，兼容 UEditor Plus 的 `bd__editor__*` 回调

## 工具栏图标配置

工具栏图标在 `config/ueditor.php` 的 `toolbar_icons` 中配置，由配置接口以 `toolbarIcons` 字段下发。键为按钮名，支持 `title`、`label`、`content`（iconfont 码点）、`font_family`、`image` 与 `css`；既可为内置按钮覆盖图标，也可为通过 `UE.registerUI` 注册的自定义按钮提供图标：

```php
'toolbar_icons' => [
    'insertsignature' => [
        'title' => '插入签名',
        'content' => '\\e9b0',
    ],
],
```

`ueditor:publish` 同时发布包内 `resources/custom/ueditor-icons.js` 与 `resources/custom/ueditor-buttons.js` 到 `public/component/ueditor/`。两者位于上游产物目录之外，不会被 `sync-ueditor.yml` 覆盖，也不会被 `--force` 清理。

## 自定义云上传按钮（fileCloud）

包内已提供 `filecloud` 云上传自定义按钮（UEditor 前端会把工具栏按钮名转为小写，因此配置键统一为 `filecloud`），默认复用 `insertimage` 的图标（`edui-iconfont` 码点 `\e605`）：

- `config/ueditor.php` 的 `file_cloud` 配置（`title` / `url` / `area` / `shadeClose` / `shade`）通过 `fileCloud` 字段下发；`toolbar_shows.filecloud` 控制显隐，`url` 即 `layer.open` 打开的 iframe 地址
- `config/ueditor.php` 的 `toolbar_icons.filecloud` 通过 `content` 复用 `insertimage` 图标，也可改为自有 `image` 图片或 `content` 码点
- `ueditor-buttons.js` 通过 `UE.registerUI('filecloud', ...)` 注册按钮：点击后调用宿主页面已加载的 layui `layer.open({ type: 2, title, shadeClose, shade, area, content })`；本包不引入 layui。`url` 为空或宿主未加载 `layer` 时降级触发编辑器 `filecloud` 事件
- 宿主页面需自行加载 layui（暴露全局 `layer` 或 `layui.layer`），将 `'filecloud'` 加入 `toolbars`（可克隆 `UEDITOR_CONFIG.toolbars` 后追加），并按如下顺序引入脚本：

```html
<script src="/path/to/layui.js"></script>
<script>
layui.use(function () {
    window.layer = layui.layer;
});
</script>
<script src="/component/ueditor/ueditor.config.js"></script>
<script src="/component/ueditor/ueditor.all.js"></script>
<script src="/component/ueditor/ueditor-icons.js"></script>
<script src="/component/ueditor/ueditor-buttons.js"></script>
<script>
var toolbars = UEDITOR_CONFIG.toolbars.map(function (row) { return row.slice(); });
toolbars[toolbars.length - 1].push('filecloud');
var ue = UE.getEditor('editor', { serverUrl: '/ueditor/server', toolbars: toolbars });
ue.addListener('filecloud', function () {
    // 未配置 url 或未加载 layer 时的降级处理
});
</script>
```

示例页 `examples/public/ueditor-demo.html` 可直接参考。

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
