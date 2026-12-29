# 简介

`initearth/think-ueditor` 是 [UEditor Plus](https://github.com/modstart-lib/ueditor-plus) 的 ThinkPHP 8 配置接口包。`src/` 仅提供 `action=config` 配置下发接口；前端静态资源与上传后端接口均由应用自行准备。

## 能力一览

- 内置 `action=config` 配置接口，自动复制 `config/ueditor.php` 并注册 `/ueditor/server` 路由
- 仅依赖 `topthink/framework`，原生输出 UEditor Plus 顶层 JSON / JSONP 并附加安全头
- 支持嵌套配置递归合并，自定义工具栏显示、图标与右键菜单配置
- 全量 PHP 8.4+ 严格类型，配套 PHPUnit 测试与 PHPStan level 8 分析

## 环境要求

- PHP >= 8.4，需启用 `json`、`mbstring`
- ThinkPHP 8.1+
- 前端产物：由应用自行获取 UEditor Plus 并放入 `public/component/ueditor/`

## 文档导航

- [安装](./installation.md)：Composer 安装、前端资源准备与开发检查
- [配置接口](./configuration.md)：`action=config`、配置项、响应与 JSONP
- [前端接入](./frontend.md)：编辑器初始化与工具栏控制
- [常见问题](./faq.md)
