# 上传接口示例

本目录提供一个可复制到 ThinkPHP 8 应用中的 UEditor Plus 后端上传接口示例。包本身内置前端静态资源、`action=config` 配置接口与 `ueditor:publish` 命令（默认发布到 `public/component/ueditor`），不处理上传请求。

## 目录说明

| 示例文件 | 复制到应用的位置 | 说明 |
| --- | --- | --- |
| `app/controller/UeditorController.php` | `app/controller/UeditorController.php` | 接口控制器，处理 `config` 与全部上传/列表 action |
| `app/common/ueditor/*.php` | `app/common/ueditor/` | 配置读取、上传校验、本地存储、涂鸦与远程抓取实现 |
| `config/ueditor.php` | `config/ueditor.php` | 上传与鉴权配置 |
| `route/ueditor.php` | `route/ueditor.php` | 注册 `/ueditor/server` 路由并绑定中间件 |
| `public/ueditor-demo.html` | `public/ueditor-demo.html` | 编辑器接入示例页 |

## 接入步骤

1. 安装本包并发布前端静态资源：
   ```bash
   composer require initearth/think-ueditor
   php think ueditor:publish
   ```
2. 按上表复制示例文件到应用中。
3. 在 `config/ueditor.php` 中配置 `middleware` 或 `auth` 回调，防止接口被匿名调用。
4. 调整 `storage.root` 与 `storage.url`，确保 Web 服务器映射一致且 `public/storage` 不解析 PHP。
5. 访问 `/ueditor-demo.html` 验证编辑器上传功能。

## 支持的 action

`config`、`uploadimage`、`uploadscrawl`、`uploadvideo`、`uploadaudio`、`uploadfile`、`listimage`、`listfile`、`catchimage`（默认关闭）。

## 自定义云存储

在 `config/ueditor.php` 中配置 `upload_handler`，签名：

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

文件上传与 base64 涂鸦统一经过该处理器；配置后不再执行示例中的本地存储逻辑。

## 安全说明

- 示例内置扩展名白名单、服务端 MIME 与图片头校验、随机文件名、目录 `realpath` 越界校验、JSONP 回调白名单
- 远程抓取默认关闭，开启后逐跳校验重定向、固定公网 IP、限制响应体积并校验图片内容
- 生产环境务必配置登录鉴权中间件或 `auth` 回调
