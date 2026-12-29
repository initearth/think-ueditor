# 简介

`initearth/think-ueditor` 是 [UEditor Plus](https://github.com/modstart-lib/ueditor-plus) 的 ThinkPHP 8 集成包，内置前端静态资源与后端接口，无需自行搭建上传服务。

## 能力一览

- 自动注册服务、复制 `config/ueditor.php`、注册 `/ueditor/server` 路由
- 支持图片、涂鸦、视频、音频、附件上传，以及图片/文件列表与远程图片抓取
- 上传与涂鸦统一走校验与 `upload_handler`，便于对接云存储
- 图片与涂鸦校验服务端 MIME 与图片头，文件名随机化，目录经 `realpath` 越界校验
- `auth` 回调保护所有非 `config` action，可配合中间件实现登录鉴权
- 嵌套配置递归合并，JSONP 回调白名单，列表分页边界限制
- 全量 PHP 8.3+ 严格类型，配套 45 个 PHPUnit 测试与 PHPStan level 8 分析

## 环境要求

- PHP >= 8.3（需 `fileinfo`、`json`、`mbstring`、`curl` 扩展）
- ThinkPHP 8.1+
- 前端产物：UEditor Plus 4.5.0（`dist-min`）

## 文档导航

- [安装与发布](./installation.md)：Composer 安装、发布静态资源、开发检查
- [配置](./configuration.md)：配置项说明与递归合并规则
- [前端接入](./frontend.md)：编辑器初始化与工具栏控制
- [鉴权](./auth.md)：中间件与 `auth` 回调
- [自定义上传](./custom-upload.md)：`UploadFile` 处理器
- [安全检查](./security.md)：内置安全机制与部署建议
- [后端接口](../api/server.md) 与 [PHP 类与枚举](../api/classes.md)
