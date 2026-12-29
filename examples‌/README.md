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
| `preview-router.php` | 不复制 | 仅用于本地 `php -S` 实时预览，勿用于生产 |

## 接入步骤

1. 安装本包并发布前端静态资源：
   ```bash
   composer require initearth/think-ueditor
   php think ueditor:publish
   ```
2. 示例的文件上传使用 `initearth/think-uploader` 的 `Uploader::uploadResult()`，需安装该依赖；本地开发已通过 Composer `path` 仓库以 `dev-main` 方式引入 `../think-uploader`（即 `D:\AiCode\packagist\think-uploader`）。
3. 按上表复制示例文件到应用中，并启用 `Initearth\ThinkUploader\Service`（Composer 服务发现会自动注册）。
4. 在 `config/ueditor.php` 中配置 `middleware` 或 `auth` 回调，防止接口被匿名调用。
5. 调整 `storage.root` 与 `storage.url`，确保 Web 服务器映射一致且 `public/storage` 不解析 PHP。
6. 访问 `/ueditor-demo.html` 验证编辑器上传功能；也可在项目根目录启动本地预览路由：
   ```bash
   php -S 127.0.0.1:8100 examples/preview-router.php
   ```
   然后打开 `http://127.0.0.1:8100/ueditor-demo.html`。

## 支持的 action

`config`、`uploadimage`、`uploadscrawl`、`uploadvideo`、`uploadaudio`、`uploadfile`、`listimage`、`listfile`、`catchimage`（默认关闭）。

## 文件上传实现

控制器将 `image` / `scrawl` / `video` / `audio` / `file` 的上传统一交给 `Initearth\ThinkUploader\Uploader::uploadResult()`：

- 根据 `config/ueditor.php` 的 `storage.root` 与 `storage.url` 动态声明 `filesystem.disks.ueditor`（`type => initearth`）
- 将 `max_size` 映射为 ThinkPHP `fileSize` 规则，`allow_exts` 映射为 `fileExt` 规则
- 文件写入 `ueditor/{type}/{date}` 目录，由 `think-uploader` 执行扩展名白名单、可执行后缀拦截与文件头 MIME 嗅探
- 将 `UploadResult` 中的 `url` / `name` / `origin_name` / `size` 转换为 UEditor 协议所需的 `state` / `url` / `title` / `original` / `type` / `size`

base64 涂鸦先解码为临时文件，再走同一条 `think-uploader` 上传管线；在线列表与远程抓取仍由 `app/common/ueditor/` 中的 `Uploader`、`LocalStorage`、`Catcher` 提供，涂鸦扩展名白名单来自 `scrawl.allow_exts`。

## 自定义云上传按钮（fileCloud）

`ueditor:publish` 会一并发布 `resources/custom/ueditor-icons.js` 与 `resources/custom/ueditor-buttons.js`，注册 `filecloud` 按钮（图标复用 `insertimage` 的 `\e605`，由 `toolbar_icons.filecloud` 下发，`toolbar_shows.filecloud` 控制显隐）。

`config/ueditor.php` 的 `file_cloud` 配置通过 `fileCloud` 字段下发：

```php
'file_cloud' => [
    'title' => '云上传',
    'url' => '/layer/test/1.html',
    'area' => ['380px', '80%'],
    'shadeClose' => true,
    'shade' => 0.8,
],
```

点击按钮时调用宿主页面已加载的 layui `layer.open({ type: 2, title, shadeClose, shade, area, content })` 打开 iframe；本包不引入 layui。`url` 为空或宿主未加载 `layer` 时降级触发编辑器 `filecloud` 事件。演示页内置了仅用于预览的轻量 `layer.open` 桩，`/layer/test/1.html` 由 `preview-router.php` 提供示例 iframe 页面；宿主页面需将 `'filecloud'` 加入 `toolbars`，详见根 `README.md` 与 `docs/guide/configuration.md`。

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

- 上传由 `think-uploader` 提供扩展名白名单、可执行后缀拦截、文件头 MIME 嗅探与不覆盖写入；列表与远程抓取内置目录 `realpath` 越界校验、公网 IP 校验与 JSONP 回调白名单
- 远程抓取默认关闭，开启后逐跳校验重定向、固定公网 IP、限制响应体积并校验图片内容
- 生产环境务必配置登录鉴权中间件或 `auth` 回调
