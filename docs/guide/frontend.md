# 前端接入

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

`loadConfigFromServer` 为 `true` 时，前端会请求 `serverUrl?action=config` 获取上传配置，再按配置中的 action 名称与字段名发起上传。

## 工具栏与右键菜单

后端 `config/ueditor.php` 中的 `toolbar_shows` 与 `shortcut_menu_shows` 会作为 `toolbarShows` / `shortcutMenuShows` 下发给前端：

```php
'toolbar_shows' => ['ai' => true],
'shortcut_menu_shows' => ['ai' => false],
```

也可以在前端初始化时直接配置：

```js
var ue = UE.getEditor('editor', {
    serverUrl: '/ueditor/server',
    toolbarShows: { ai: true }
});
```

## 浏览器缓存

资源目录内含 `version.txt`，前端可在 URL 后追加版本号参数规避缓存：

```html
<script src="/component/ueditor/ueditor.all.js?v=4.5.0"></script>
```
