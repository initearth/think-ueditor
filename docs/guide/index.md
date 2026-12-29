# 简介

`initearth/think-ueditor` 是 [UEditor Plus](https://github.com/modstart-lib/ueditor-plus) 的 ThinkPHP 8 **配置与前端资源包**。安装时由 ThinkPHP 复制 `config/ueditor.php`，并通过服务自动把 UEditor Plus `dist` 发布到 `public/component/ueditor/`、把 `filecloud` 按钮插件发布到 `public/theme/ueditor/js/`；上传接口与 layui 不属于本包。

`examples/` 提供完全隔离的独立示例项目，使用 `initearth/think-uploader`、`initearth/think-response`，并将静态资源放在 `public/component/ueditor`。

## 环境要求

- PHP >= 8.4
- ThinkPHP 8.1+（由宿主应用提供）

## 文档导航

- [安装](./installation.md)：Composer 安装与配置复制
- [配置文件](./configuration.md)：`config/ueditor.php` 配置项说明
- [前端接入](./frontend.md)：编辑器初始化与工具栏控制
- [常见问题](./faq.md)
