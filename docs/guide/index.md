# 简介

`initearth/think-ueditor` 是 [UEditor Plus](https://github.com/modstart-lib/ueditor-plus) 的 ThinkPHP 8 配置接口包。`src/` 仅提供 `action=config` 配置下发接口；前端静态资源由应用自行准备，上传后端接口以可复制的原生示例形式提供在 `examples/` 目录。

## 能力一览

- 内置 `action=config` 配置接口，自动复制 `config/ueditor.php` 并注册 `/ueditor/server` 路由
- 仅依赖 `topthink/framework`，原生输出 UEditor Plus JSON / JSONP 并附加安全头
- 支持嵌套配置递归合并，自定义工具栏显示、图标与右键菜单配置
- `examples/` 提供完整的 ThinkPHP 8 上传控制器、支持类、配置、路由与演示页面
- 示例支持图片、涂鸦、视频、音频、附件上传，以及图片/文件列表与远程图片抓取
- 示例上传与涂鸦统一走校验与 `upload_handler`，便于对接 OSS、COS、七牛等云存储
- 示例包含服务端 MIME 与图片头校验、随机文件名、目录 `realpath` 越界校验、`auth` 鉴权与 SSRF 防护
- 全量 PHP 8.4+ 严格类型，配套 PHPUnit 测试与 PHPStan level 8 分析

## 环境要求

- PHP >= 8.4（配置接口仅需 `json`；示例上传接口需要 `fileinfo`、`json`、`mbstring`、`curl`）
- ThinkPHP 8.1+
- 前端产物：由应用自行获取 UEditor Plus 并放入 `public/component/ueditor/`

## 文档导航

- [安装](./installation.md)：Composer 安装、前端资源准备与开发检查
- [配置接口](./configuration.md)：`action=config`、配置项与 JSONP
- [前端接入](./frontend.md)：编辑器初始化与工具栏控制
- [上传接口示例](./example-upload.md)：复制示例文件与配置说明
- [鉴权与自定义上传](./auth.md)：中间件、`auth` 回调与 `upload_handler`
- [安全检查](./security.md)：示例内置安全机制与部署建议
- [常见问题](./faq.md)
- [示例后端接口](../api/server.md) 与 [示例 PHP 类](../api/classes.md)
