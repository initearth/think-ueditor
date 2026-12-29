# 上传接口示例

本目录提供一个可复制到 ThinkPHP 8 应用中的 UEditor Plus 后端上传接口示例，仅依赖 `topthink/framework`，使用原生 PHP 与 `app/common/ueditor/` 中的类实现上传、列表与远程抓取。主包 `src/` 仅提供 `action=config` 配置接口，不处理上传请求，也不内置前端静态资源。

## 目录说明

| 示例文件 | 复制到应用的位置 | 说明 |
| --- | --- | --- |
| `app/controller/UeditorController.php` | `app/controller/UeditorController.php` | 接口控制器，处理 `config` 与全部上传/列表 action |
| `app/common/ueditor/*.php` | `app/common/ueditor/` | 配置读取、上传校验、本地存储、涂鸦与远程抓取实现 |
| `config/ueditor.php` | `config/ueditor.php` | 上传与鉴权配置 |
| `route/ueditor.php` | `route/ueditor.php` | 注册 `/ueditor/server` 路由并绑定中间件 |
| `public/ueditor-demo.html` | `public/ueditor-demo.html` | 编辑器接入示例页 |
| `preview-router.php` | 不复制 | 仅用于本地 `php -S` 实时预览，勿用于生产 |

## 接入步骤

1. 安装配置接口包并发布配置文件：
   ```bash
   composer require initearth/think-ueditor
   ```
2. 自行获取 UEditor Plus 前端产物并放到应用的 `public/component/ueditor/`（本包不再内置静态资源与 `ueditor:publish` 命令）。
3. 按上表复制示例文件到应用中，用示例路由覆盖 `/ueditor/server`，使该地址由上传控制器处理。
4. 在 `config/ueditor.php` 中配置 `middleware` 或 `auth` 回调，防止接口被匿名调用。
5. 调整 `storage.root` 与 `storage.url`，确保 Web 服务器映射一致且 `public/storage` 不解析 PHP。
6. 访问 `/ueditor-demo.html` 验证编辑器上传功能；也可在项目根目录启动本地预览路由：
   ```bash
   php -S 127.0.0.1:8100 examples/preview-router.php
   ```
   启动前需将 UEditor Plus 前端文件放入 `examples/public/component/ueditor/`，然后打开 `http://127.0.0.1:8100/ueditor-demo.html`。

## 支持的 action

`config`、`uploadimage`、`uploadscrawl`、`uploadvideo`、`uploadaudio`、`uploadfile`、`listimage`、`listfile`、`catchimage`（默认关闭）。

## 文件上传实现

控制器将 `image` / `scrawl` / `video` / `audio` / `file` 的上传统一交给 `app\common\ueditor\Uploader`：

- `UploadFile::fromUploadedFile()` 使用 `finfo` 嗅探文件头 MIME，并清洗原始文件名
- `Uploader::validate()` 校验 `allow_exts` 扩展名白名单、`max_size` 大小限制、可执行 MIME 拦截与图片内容校验
- `LocalStorage::save()` 写入 `ueditor/{type}/{date}` 目录并使用随机文件名，避免覆盖与路径穿越
- base64 涂鸦由 `Uploader::uploadScrawl()` 解码为临时文件后复用同一条校验与存储管线
- 在线列表与远程抓取仍由 `LocalStorage` 与 `Catcher` 提供，响应输出包含 JSONP 回调白名单与 `X-Content-Type-Options: nosniff`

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

## 自定义前端按钮

`config/ueditor.php` 中的 `file_cloud`、`toolbar_icons`、`toolbar_shows`、`shortcut_menu_shows` 随 `action=config` 下发为 `fileCloud`、`toolbarIcons`、`toolbarShows`、`shortcutMenuShows`。自定义按钮脚本（例如通过 `UE.registerUI()` 注册 `filecloud` 并调用宿主 layui 的 `layer.open` 打开 `file_cloud.url`）以及 layui 本身均由宿主页面自行实现，本包不提供。

## 安全说明

- 上传内置扩展名白名单、可执行后缀与 MIME 拦截、图片内容校验、随机文件名与不覆盖写入；列表与远程抓取内置目录 `realpath` 越界校验、公网 IP 校验与 JSONP 回调白名单
- 远程抓取默认关闭，开启后逐跳校验重定向、固定公网 IP、限制响应体积并校验图片内容
- 生产环境务必配置登录鉴权中间件或 `auth` 回调
