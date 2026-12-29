# 上传接口示例

`examples/` 目录提供一套完整的 ThinkPHP 8 后端上传接口参考实现，不属于包的自动注册内容，可按应用需求复制并改造。

## 文件映射

| 示例文件 | 复制到应用的位置 | 说明 |
| --- | --- | --- |
| `app/controller/UeditorController.php` | `app/controller/UeditorController.php` | 接口控制器 |
| `app/common/ueditor/*.php` | `app/common/ueditor/` | 配置、上传校验、本地存储、涂鸦与远程抓取 |
| `config/ueditor.php` | `config/ueditor.php` | 上传与鉴权配置 |
| `route/ueditor.php` | `route/ueditor.php` | 注册 `/ueditor/server` 路由 |
| `public/ueditor-demo.html` | `public/ueditor-demo.html` | 编辑器演示页 |

复制后执行 `php think ueditor:publish` 发布前端静态资源，并在 `config/ueditor.php` 中配置鉴权与存储目录，然后访问 `/ueditor-demo.html` 验证。

## 常用配置

| 配置 | 说明 |
| --- | --- |
| `enable` | 是否启用接口，默认 `true` |
| `route` | 接口地址，默认 `/ueditor/server`，留空则不注册路由 |
| `middleware` | 路由中间件，用于登录鉴权 |
| `auth` | 授权回调，对除 `config` 之外的所有 action 生效，必须返回 `true` 才放行 |
| `upload_handler` | 自定义上传处理器，统一处理文件与涂鸦 |
| `storage.root` | 存储根目录，留空为 `public/storage` |
| `storage.url` | 资源访问 URL 前缀，默认 `/storage` |
| `storage.date_format` | 按日期分目录的格式，默认 `Ymd` |
| `image.allow_exts` / `image.max_size` | 图片扩展名白名单与最大字节数 |
| `catcher.enable` | 是否开启远程图片抓取，默认关闭 |
| `manager.image.list_size` | 图片列表默认每页条数，请求 `size` 限制在 1~100 |
| `toolbar_shows` / `shortcut_menu_shows` | 经 `config` 接口下发为 `toolbarShows` / `shortcutMenuShows` |

嵌套配置递归合并：关联数组逐键合并，列表（如 `allow_exts`）整体替换。因此只修改 `manager.image.list_size` 不会影响 `manager.file`。

## 自定义云存储

在 `config/ueditor.php` 中配置 `upload_handler`：

```php
'upload_handler' => function (\app\common\ueditor\UploadFile $file): array {
    $url = \app\common\Storage::put($file->type, $file->path);

    return [
        'state' => 'SUCCESS',
        'url' => $url,
        'title' => basename($file->path),
        'original' => $file->originalName,
        'type' => $file->extension,
        'size' => $file->size,
    ];
},
```

`UploadFile` 提供 `type`、`originalName`、`extension`、`mimeType`、`size`、`path` 与 `config`。返回数组必须包含 `state`，成功时包含 `url`。文件上传与 base64 涂鸦统一经过该处理器；处理器异常会被转换为 `{"state":"自定义上传处理器执行失败"}`。

详见[鉴权与自定义上传](./auth.md)、[后端接口](../api/server.md)与[示例 PHP 类](../api/classes.md)。
