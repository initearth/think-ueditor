# 配置文件

本包提供 `config/ueditor.php`（安装时复制到应用配置目录，已存在则不覆盖）、UEditor Plus `dist` 与自动发布到 `public/theme/ueditor/js/ueditor-buttons.js` 的云上传按钮插件。配置键名与 UEditor Plus 的 `ueditor.config.js`（`window.UEDITOR_CONFIG`）一一对应，可直接 `json_encode` 下发，或由应用按需覆盖。

## 主要配置项

| 配置项 | 说明 |
| --- | --- |
| `UEDITOR_HOME_URL` / `UEDITOR_CORS_URL` | 静态资源根路径与跨域资源路径，默认 `/component/ueditor/` |
| `debug` | 是否开启 Debug 模式 |
| `serverUrl` | 服务器统一请求接口路径，默认 `/ueditor/server` |
| `loadConfigFromServer` | 是否从服务器获取配置 |
| `serverHeaders` | 服务器统一请求头信息 |
| `toolbars` | 工具栏按钮分组（83 个内置按钮、`filecloud` 自定义按钮与分隔符） |
| `toolbarShows` | 按按钮名控制工具栏显示（83 个内置按钮 + `filecloud`，逐项中文注释） |
| `imageConfig` / `videoConfig` / `audioConfig` / `formulaConfig` | 插入图片、视频、音频与公式的自定义配置 |
| `uploadServiceEnable` | 是否启用前端自定义上传 |
| `autoSaveEnable` / `autoSaveRestore` / `autoSaveKey` | 自动保存开关与恢复策略 |
| `fullscreen` / `initialContent` / `focus` / `initialStyle` / `indentValue` / `readonly` / `autoClearEmptyNode` / `allHtmlEnabled` | 初始化与内容输出规则 |
| `enableContextMenu` / `shortcutMenu` / `shortcutMenuShows` | 右键快捷菜单与显隐控制 |
| `elementPathEnabled` / `wordCount` / `maximumWords` | 元素路径与字数统计 |
| `autoHeightEnabled` / `minFrameHeight` / `autoFloatEnabled` | 高度与工具栏浮动行为 |
| `catchRemoteImageEnable` | 是否抓取远程图片到本地保存 |
| `autotypeset` | 自动排版参数 |
| `ai` / `aiFunctions` | AI 智能驱动与内置功能项 |
| `allowDivTransToP` / `rgb2Hex` | 默认过滤与产出规则 |
| `toolbarIcons` / `fileCloud` | 本项目扩展：自定义按钮图标与云上传弹窗参数 |

## 函数型配置项

`serverResponsePrepare`、`toolbarCallback`、`uploadServiceUpload`、`imageConfig.selectCallback`、`videoConfig.selectCallback`、`audioConfig.selectCallback`、`tipError`、`ai.driverRequest` 与 `aiFunctions.*.enable` 在 JS 中为函数，无法序列化为 JSON。PHP 配置文件中以注释保留说明，由前端按 UEditor Plus 文档实现。

## 自定义按钮扩展

工具栏图标在 `toolbarIcons` 中配置，键为按钮名：

```php
'toolbarIcons' => [
    'filecloud' => [
        'title' => '云上传',
        'content' => '\\e605',
    ],
],
```

`fileCloud` 默认指向 `/layer/test/1.html`。本包发布的 `public/theme/ueditor/js/ueditor-buttons.js` 同时负责 `toolbarIcons` 图标应用与 `UE.registerUI('filecloud', ...)` 按钮注册，点击时读取 `editor.options.fileCloud` 并调用宿主已加载的 layui `layer.open` 打开 iframe；额外样式可放 `public/theme/ueditor/css/`。本包不引入 layui，目标文件已存在时不覆盖。

上传 action、鉴权与存储等服务端配置不属于 `UEDITOR_CONFIG`，由应用接口实现，参见独立的 `examples/app/common/ueditor/Config.php`。
