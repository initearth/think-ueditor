# think-ueditor

UEditor Plus 的 ThinkPHP 8 静态资源集成包，内置前端产物与 `ueditor:publish` 发布命令。上传后端接口以可复制的示例形式提供在 `examples/` 目录。

[在线文档](https://initearth.github.io/think-ueditor/) · [GitHub](https://github.com/initearth/think-ueditor)

## 环境要求

- PHP >= 8.3
- ThinkPHP 8
- UEditor Plus 前端产物版本 4.5.0（dist-min）

## 安装

```bash
composer require initearth/think-ueditor
```

安装后 ThinkPHP 会自动完成：

- 服务注册：`extra.think.services`（注册 `ueditor:publish` 命令）
- 前端静态资源发布：执行 `php think ueditor:publish`

本包不再自动注册上传路由或复制上传配置，上传接口由应用自行实现，可直接复制 `examples/` 中的参考实现。

## 发布静态资源

```bash
php think ueditor:publish
```

默认发布到 `public/vendor/ueditor`，`--force` 覆盖已有文件并清理上游已删除的过期文件，`--target` 指定其他目录。不要直接修改包内 `resources/assets/ueditor`，自动同步会覆盖。

升级包之后重新发布并覆盖：

```bash
composer update initearth/think-ueditor
php think ueditor:publish --force
```

## 前端使用

```html
<script>window.UEDITOR_HOME_URL = '/vendor/ueditor/';</script>
<script src="/vendor/ueditor/ueditor.config.js"></script>
<script src="/vendor/ueditor/ueditor.all.js"></script>

<script id="editor" type="text/plain" style="height:500px"></script>
<script>
var ue = UE.getEditor('editor', {
    serverUrl: '/ueditor/server'
});
</script>
```

`loadConfigFromServer` 为 true 时，前端会请求 `serverUrl?action=config` 获取上传配置，再按配置中的 action 名称发起上传。

## 上传接口示例

`examples/` 目录提供一套完整的 ThinkPHP 8 上传接口参考实现，包含控制器、`app/common/ueditor/` 支持类、配置、路由与演示页面。按 `examples/README.md` 的映射表复制到应用中即可使用。

支持的 action：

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

示例接口包含扩展名白名单、服务端 MIME 与图片头校验、随机文件名、目录越界校验、`auth` 鉴权回调、JSONP 白名单与 SSRF 安全的远程抓取；可通过 `upload_handler` 接入 OSS、COS、七牛等云存储。详见 `examples/README.md`。

## 自动同步上游

`.github/workflows/sync-ueditor.yml` 每天检查 UEditor Plus 的最新正式版 Release，下载 `dist-min.zip`，铺平到 `resources/assets/ueditor`，更新版本号并打同名 tag。Packagist 安装 GitHub App 或配置 webhook 后即可自动收录新版本。

- 不跟随 `snapshot` 快照
- 产物必须提交进 tag 指向的 commit，Composer 不会下载 Release 附件
- 本地适配代码改动但上游未发版时，使用四段式版本，例如 `v4.5.0.1`
- 浏览器缓存问题：资源目录内含 `version.txt`，前端可在 URL 后追加 `?v=4.5.0`

## 开发检查

```bash
composer install
composer check
```

`composer check` 依次执行 `composer validate --strict`、PHPUnit 测试与 PHPStan（level 8）静态分析；测试同时覆盖发布命令与 `examples/` 中的上传接口实现。

## 许可证

Apache-2.0。内置前端产物来自 [modstart-lib/ueditor-plus](https://github.com/modstart-lib/ueditor-plus)，版权归其作者所有，详见 `NOTICE` 与 `LICENSE`。
