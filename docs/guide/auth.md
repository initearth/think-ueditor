# 鉴权与自定义上传

以下配置位于从 `examples/config/ueditor.php` 复制到应用的 `config/ueditor.php`。生产环境务必为接口配置鉴权，避免被匿名调用。

## 中间件（推荐）

```php
'middleware' => [
    \app\middleware\AdminAuth::class,
],
```

中间件作用于整个 `/ueditor/server` 路由，包括 `config` 请求。

## 授权回调

如果希望放行 `config` 请求、只拦截业务 action，可配置 `auth` 回调：

```php
'auth' => function (\think\Request $request): bool {
    return (bool) session('admin_id');
},
```

回调必须严格返回 `true` 才放行；上传、列表、远程抓取均受此回调保护。返回其他值或抛出异常时按未授权处理，响应 `{"state":"无操作权限"}`。

也可配置为类方法数组，例如 `[\app\common\UeditorAuth::class, 'check']`。

## 自定义上传处理器

通过 `upload_handler` 接入 OSS、COS、七牛等云存储：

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

`UploadFile` 提供 `type`、`originalName`、`extension`、`mimeType`、`size`、`path` 与 `config`。上传与 base64 涂鸦统一经过该处理器；配置后不再执行示例中的本地存储逻辑。处理器抛出的异常会被转换为 `{"state":"自定义上传处理器执行失败"}`。
