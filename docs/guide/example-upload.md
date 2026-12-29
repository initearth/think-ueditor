# 上传接口示例

`examples/` 目录提供一套仅依赖 `topthink/framework` 的 ThinkPHP 8 后端上传接口原生参考实现，不属于包的自动注册内容，可按应用需求复制并改造。

## 文件映射

| 示例文件 | 复制到应用的位置 | 说明 |
| --- | --- | --- |
| `app/controller/UeditorController.php` | `app/controller/UeditorController.php` | 接口控制器 |
| `app/common/ueditor/*.php` | `app/common/ueditor/` | 配置、上传校验、本地存储、涂鸦与远程抓取 |
| `config/ueditor.php` | `config/ueditor.php` | 上传与鉴权配置 |
| `route/ueditor.php` | `route/ueditor.php` | 注册 `/ueditor/server` 路由 |
| `public/ueditor-demo.html` | `public/ueditor-demo.html` | 编辑器演示页 |
| `preview-router.php` | 不复制 | 仅用于本地 `php -S` 预览 |

复制后自行准备 UEditor Plus 前端资源放入 `public/component/ueditor/`，覆盖 `/ueditor/server` 路由，并在 `config/ueditor.php` 中配置鉴权与存储目录，然后访问 `/ueditor-demo.html` 验证。也可在项目根目录启动本地预览路由：

```bash
php -S 127.0.0.1:8100 examples/preview-router.php
```

启动前需将 UEditor Plus 前端文件放入 `examples/public/component/ueditor/`。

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
| `scrawl.allow_exts` / `scrawl.max_size` | 涂鸦扩展名白名单与最大字节数 |
| `catcher.enable` | 是否开启远程图片抓取，默认关闭 |
| `manager.image.list_size` | 图片列表默认每页条数，请求 `size` 限制在 1~100 |
| `toolbar_shows` / `shortcut_menu_shows` | 经 `config` 接口下发为 `toolbarShows` / `shortcutMenuShows` |

嵌套配置递归合并：关联数组逐键合并，列表（如 `allow_exts`）整体替换。因此只修改 `manager.image.list_size` 不会影响 `manager.file`。

## 原生上传实现

示例控制器的文件上传（`uploadimage`、`uploadscrawl`、`uploadvideo`、`uploadaudio`、`uploadfile`）统一由 `app\common\ueditor\Uploader` 处理：

- 仅依赖 `topthink/framework` 与 PHP 基础扩展，无额外 Composer 依赖
- `UploadFile::fromUploadedFile()` 使用 `finfo` 嗅探文件头 MIME 并清洗原始文件名
- `Uploader::validate()` 按类型校验 `allow_exts` 白名单、`max_size`、可执行 MIME 与图片内容
- `LocalStorage::save()` 写入 `ueditor/{type}/{date}` 目录，随机文件名且不覆盖已有文件
- base64 涂鸦由 `Uploader::uploadScrawl()` 解码后复用同一条校验与存储管线；在线列表与远程抓取由 `LocalStorage` 与 `Catcher` 提供
- 响应由控制器原生输出 JSON / JSONP，带回调白名单与 `X-Content-Type-Options: nosniff`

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
