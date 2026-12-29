# 前端接入

将 UEditor Plus 前端产物放入应用的 `public/component/ueditor/` 后接入：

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

`config/ueditor.php` 可在 `ueditor.config.js` 之后、`ueditor.all.js` 之前以 `window.UEDITOR_CONFIG = Object.assign(window.UEDITOR_CONFIG || {}, <?= json_encode($config) ?>);` 注入，使 `toolbars`、`toolbarShows`、`toolbarIcons`、`fileCloud` 等由 PHP 配置统一控制。`loadConfigFromServer` 为 `true` 时，前端还会请求 `serverUrl?action=config` 获取上传 action 与动态显隐配置。本包只提供 `config/ueditor.php`，接口实现由应用自行完成（可参照 `examples/` 独立项目）。

## 工具栏与右键菜单

`config/ueditor.php` 中的 `toolbarShows` 与 `shortcutMenuShows` 与 `ueditor.config.js` 键名一致，可直接下发：

```php
'toolbarShows' => ['ai' => true],
'shortcutMenuShows' => ['ai' => false],
```

也可以在前端初始化时直接配置：

```js
var ue = UE.getEditor('editor', {
    serverUrl: '/ueditor/server',
    toolbarShows: { ai: true }
});
```

包内已提供 `public/theme/ueditor/js/ueditor-buttons.js`（单文件包含 `toolbarIcons` 图标运行时与 `filecloud` 按钮注册），在 `ueditor.all.js` 之后引入即可；额外样式放在 `public/theme/ueditor/css/`。宿主页面需自行加载 layui 并提供 `window.layer`。

## 浏览器缓存

前端可在资源 URL 后追加版本号参数规避缓存：

```html
<script src="/component/ueditor/ueditor.all.js?v=4.5.0"></script>
```
