# PHP 类与枚举

命名空间：`Initearth\ThinkUeditor\`

## `Service`

注册 `Support\Config` 单例（传入应用根路径与 `config('ueditor')`），注册 `Command\Publish` 命令，并在 `route` 非空时加载路由文件。其余服务由 ThinkPHP 容器自动解析。

## `Controller\Server`

`index(Request $request): Response`：统一入口，依次执行启用检查、action 解析、`auth` 鉴权与分发；顶层捕获异常并输出 UEditor 格式 JSON/JSONP。

## `Support\Action`

枚举，定义所有受支持的 action：`Config`、`Image`、`Scrawl`、`Video`、`Audio`、`File`、`ListImage`、`ListFile`、`CatchImage`。

## `Support\Config`

不可变配置对象，加载包内默认配置并与用户配置递归合并，缓存解析结果。

- `get(string $key, mixed $default = null): mixed`
- `resolveAction(string $action): ?Action`
- `storageRoot(): string`、`storageUrl(): string`
- `build(): array`：生成 UEditor Plus 前端配置

## `Support\UploadFile`

只读数据传输对象，由 `fromUploadedFile()` 或 `fromRaw()` 构造，用于 `upload_handler` 回调。详见 [自定义上传](../guide/custom-upload.md)。

## `Support\Uploader`

- `upload(string $type, UploadFile $file): array`：校验扩展名、大小、MIME/图片头，转交 `upload_handler` 或本地存储
- `uploadScrawl(string $content): array`：解码 base64 涂鸦并走同一上传管线
- `lists(string $type, int $start, int $size): array`：分页查询本地文件列表

## `Support\LocalStorage`

负责相对路径生成、目录创建与 `realpath` 越界校验、文件移动/保存、图片内容与 MIME 校验、文件列表扫描。工具方法：`normalizeExts()`、`extFromMime()`、`isValidImage()`、`isValidImageData()`。

## `Support\Catcher`

SSRF 安全的远程图片抓取器。`fetch(string $url): array` 完成公网 IP 校验、IP 固定、逐跳重定向校验、体积限制与图片内容校验后保存文件；`request()` 与 `resolvePublicIps()` 为可覆写的 `protected` 方法，便于测试。

## `Command\Publish`

`ueditor:publish` 命令，支持 `--force`（覆盖并清理过期文件）与 `--target`（自定义目标目录）。
