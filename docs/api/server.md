# 后端接口

包内 `src/Controller/ConfigController.php` 仅提供 `config` action（见[配置接口](../guide/configuration.md)），不处理上传。以下完整接口契约为 `examples/app/controller/UeditorController.php` 的示例实现。默认路由为 `/ueditor/server`（由 `examples/route/ueditor.php` 注册），支持 `GET|POST`。请求通过 `action` 参数分发，action 名称可在配置中自定义。

| action | 说明 |
| --- | --- |
| `config` | 返回完整前端配置 |
| `uploadimage` | 图片上传 |
| `uploadscrawl` | 涂鸦上传，支持文件与 base64 |
| `uploadvideo` | 视频上传 |
| `uploadaudio` | 音频上传 |
| `uploadfile` | 附件上传 |
| `listimage` | 图片列表，参数 `start`、`size` |
| `listfile` | 文件列表，参数 `start`、`size` |
| `catchimage` | 远程图片抓取，参数 `source[]`，默认关闭 |

所有 action 均通过 `Action` 枚举精确匹配；旧版别名（如 `image`、`crawl`、`listImage`）与未知 action 一律返回 `{"state":"未知的 action：..."}`。

## 响应格式

成功上传：

```json
{
  "state": "SUCCESS",
  "url": "/storage/ueditor/image/20261107/120000_ab12cd34ef.jpg",
  "title": "120000_ab12cd34ef.jpg",
  "original": "photo.jpg",
  "type": ".jpg",
  "size": 123456
}
```

失败时 `state` 为具体错误信息，HTTP 状态码仍为 200。异常与 PHP 上传错误同样转换为 `state`，不返回 HTML 错误页。

文件列表响应包含 `state`、`list`（`url` 与 `mtime`）、`start`、`total`；远程抓取响应包含 `state` 与 `list`（每项含 `state`、`source`，成功时另有 `url` 等字段）。

## JSONP

跨域请求携带合法 `callback` 参数时返回 `callback(...);` 与 `application/javascript; charset=utf-8`；回调仅允许 `[A-Za-z_$][A-Za-z0-9_$]{0,63}`，与 UEditor Plus 的 `bd__editor__*` 回调兼容。
