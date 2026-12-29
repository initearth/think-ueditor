# 配置文件

本包仅提供 `config/ueditor.php`，安装时复制到应用配置目录（已存在则不覆盖）。文件中的所有配置项均为数据定义，由应用或独立示例项目 `examples/` 读取并实现对应接口。

| 配置项 | 说明 |
| --- | --- |
| `enable` | 接口开关，由应用实现读取 |
| `route` | 接口地址，默认 `/ueditor/server` |
| `middleware` | 接口路由中间件，用于登录鉴权 |
| `image` | 图片 action、字段名、最大字节数、扩展名白名单、对齐与压缩选项 |
| `scrawl` | 涂鸦 action、字段名、最大字节数、扩展名白名单与对齐方式 |
| `video` / `audio` / `file` | 视频、音频、附件的 action、字段名、大小与扩展名白名单 |
| `catcher` | 远程抓取 action、字段名、大小与扩展名白名单 |
| `manager` | 图片/文件列表的 action、每页条数与扩展名白名单 |
| `toolbar_shows` | 按按钮名控制工具栏显示（83 个内置按钮逐项注释） |
| `shortcut_menu_shows` | 按按钮名控制右键菜单显示 |
| `toolbar_icons` | 按钮图标配置，支持 `title`、`label`、`content`、`font_family`、`image`、`css` |
| `file_cloud` | 云上传按钮参数（`title` / `url` / `area` / `shadeClose` / `shade`） |

## 工具栏图标与自定义按钮

工具栏图标在 `toolbar_icons` 中配置，键为按钮名：

```php
'toolbar_icons' => [
    'insertsignature' => [
        'title' => '插入签名',
        'content' => '\\e9b0',
    ],
],
```

`file_cloud` 默认指向 `/layer/test/1.html`，示例项目中的 `ueditor-buttons.js` 通过 `UE.registerUI('filecloud', ...)` 读取 `fileCloud` 配置并调用宿主已加载的 layui `layer.open` 打开 iframe；本包不包含任何按钮脚本或 layui。

## 配置合并

应用加载配置时，嵌套关联数组可递归合并，列表（如 `allow_exts`）整体替换。例如只修改 `manager.image.list_size` 不会影响 `manager.file`：

```php
return [
    'manager' => [
        'image' => ['list_size' => 50],
    ],
];
```

`action=config` 下发、JSONP 白名单与上传处理均由应用实现，可参照 `examples/` 独立项目。
