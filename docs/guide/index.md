# 简介

`initearth/think-ueditor` 是 [UEditor Plus](https://github.com/modstart-lib/ueditor-plus) 的 ThinkPHP 8 集成包，内置前端产物、配置接口（`action=config`）与发布命令；上传后端接口以可复制的示例形式提供在 `examples/` 目录，由应用自行掌控。

## 能力一览

- 内置 `action=config` 配置接口，自动复制 `config/ueditor.php` 并注册 `/ueditor/server` 路由
- 自动注册 `ueditor:publish` 命令，一键发布前端资源到 `public/component/ueditor`
- `--force` 覆盖并清理上游已删除的过期文件，`--target` 支持自定义输出目录
- `examples/` 提供完整的 ThinkPHP 8 上传控制器、支持类、配置、路由与演示页面
- 示例支持图片、涂鸦、视频、音频、附件上传，以及图片/文件列表与远程图片抓取
- 示例上传与涂鸦统一走校验与 `upload_handler`，便于对接 OSS、COS、七牛等云存储
- 示例包含服务端 MIME 与图片头校验、随机文件名、目录 `realpath` 越界校验、`auth` 鉴权与 SSRF 防护
- 基于 `initearth/think-response` 统一响应服务输出 UEditor Plus 原生 JSON / JSONP
- 全量 PHP 8.4+ 严格类型，配套 PHPUnit 测试与 PHPStan level 8 分析

## 环境要求

- PHP >= 8.4（`Publish` 命令仅需基础扩展；示例上传接口需要 `fileinfo`、`json`、`mbstring`、`curl`）
- ThinkPHP 8.1+
- `initearth/think-response` ^9.0（随包依赖自动安装）
- 前端产物：UEditor Plus 4.5.0（`dist-min`）

## 文档导航

- [安装与发布](./installation.md)：Composer 安装、发布静态资源、开发检查
- [配置接口](./configuration.md)：`action=config`、配置项与 JSONP
- [前端接入](./frontend.md)：编辑器初始化与工具栏控制
- [上传接口示例](./example-upload.md)：复制示例文件与配置说明
- [鉴权与自定义上传](./auth.md)：中间件、`auth` 回调与 `upload_handler`
- [安全检查](./security.md)：示例内置安全机制与部署建议
- [常见问题](./faq.md)
- [示例后端接口](../api/server.md) 与 [示例 PHP 类](../api/classes.md)
