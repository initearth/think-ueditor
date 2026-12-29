# 自定义上传

在 `config/ueditor.php` 中配置 `upload_handler`，即可将文件转存到 OSS、COS、七牛等云存储：

```php
'upload_handler' => function (\Initearth\ThinkUeditor\Support\UploadFile $file): array {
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

## UploadFile 属性

| 属性 | 类型 | 说明 |
| --- | --- | --- |
| `type` | `string` | 业务类型：`image`、`scrawl`、`video`、`audio`、`file` |
| `originalName` | `string` | 清洗后的原始文件名（合法 UTF-8，无控制字符） |
| `extension` | `string` | 小写扩展名，含前导点，如 `.png` |
| `mimeType` | `string` | 服务端 `finfo` 检测出的 MIME 类型 |
| `size` | `int` | 文件字节数 |
| `path` | `string` | 可读的文件路径（上传临时文件或解码后的涂鸦临时文件） |
| `config` | `array` | 该类型的配置数组 |

返回数组必须包含 `state`，成功时包含 `url`。配置后不再执行本地存储逻辑；扩展名、大小和内容校验仍在调用处理器之前执行。

文件上传与 base64 涂鸦统一走此处理器。处理器抛出的异常会被捕获并转换为 `{"state":"自定义上传处理器执行失败"}`。
