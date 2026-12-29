# PHP 类与枚举

## 包内类

命名空间：`Initearth\ThinkUeditor\`

- `Service`：绑定 `Support\Config` 单例，加载配置接口路由，注册 `Command\Publish` 命令。
- `Support\Config`：加载 `config/ueditor.php` 并递归合并用户配置；`build(): array` 生成 UEditor Plus 前端配置，`isEnabled(): bool` 判断接口开关。
- `Support\Responder`：`send(array $data, Request $request): Response` 与 `state(string $message, Request $request): Response`，基于 `initearth/think-response` 输出 UEditor Plus 原生 JSON / JSONP 并附加安全头。
- `Support\UeditorFormatter`：实现 `Initearth\ThinkResponse\contract\Formatter`，将统一响应适配为 UEditor Plus 顶层 JSON 协议。
- `Controller\ConfigController`：`index(Request $request): Response`，仅响应 `action=config`，输出 JSON/JSONP。
- `Command\Publish`：`ueditor:publish` 命令，支持 `--force`（覆盖并清理过期文件）与 `--target`（自定义目标目录）。

## 示例上传接口类

将 `examples/app/` 复制到应用后，类位于 `app\` 命名空间：

### `app\controller\UeditorController`

`index(Request $request): Response`：统一入口，依次执行启用检查、action 解析、`auth` 鉴权与分发；顶层捕获异常并输出 UEditor 格式 JSON/JSONP。文件上传与 base64 涂鸦调用 `Initearth\ThinkUploader\Uploader::uploadResult()`，将 `UploadResult` 转换为 UEditor 协议字段；列表与远程抓取仍由 `app\common\ueditor\Uploader` / `Catcher` 提供。

### `app\common\ueditor\Action`

枚举，定义所有受支持的 action：`Config`、`Image`、`Scrawl`、`Video`、`Audio`、`File`、`ListImage`、`ListFile`、`CatchImage`。

### `app\common\ueditor\Config`

不可变配置对象，加载 `examples/config/ueditor.php` 默认配置并与应用配置递归合并，缓存解析结果。

- `get(string $key, mixed $default = null): mixed`
- `resolveAction(string $action): ?Action`
- `storageRoot(): string`、`storageUrl(): string`
- `build(): array`：生成 UEditor Plus 前端配置

### `app\common\ueditor\UploadFile`

只读数据传输对象，由 `fromUploadedFile()` 或 `fromRaw()` 构造，用于 `upload_handler` 回调。详见[鉴权与自定义上传](../guide/auth.md)。

### `app\common\ueditor\Uploader`

- `upload(string $type, UploadFile $file): array`：校验扩展名、大小、MIME/图片头，转交 `upload_handler` 或本地存储
- `uploadScrawl(string $content): array`：解码 base64 涂鸦并走同一上传管线
- `lists(string $type, int $start, int $size): array`：分页查询本地文件列表

### `app\common\ueditor\LocalStorage`

负责相对路径生成、目录创建与 `realpath` 越界校验、文件移动/保存、图片内容与 MIME 校验、文件列表扫描。工具方法：`normalizeExts()`、`extFromMime()`、`isValidImage()`、`isValidImageData()`。

### `app\common\ueditor\Catcher`

SSRF 安全的远程图片抓取器。`fetch(string $url): array` 完成公网 IP 校验、IP 固定、逐跳重定向校验、体积限制与图片内容校验后保存文件；`request()` 与 `resolvePublicIps()` 为可覆写的 `protected` 方法，便于测试。
