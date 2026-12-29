# 安装

## 安装配置接口包

```bash
composer require initearth/think-ueditor
```

安装后 ThinkPHP 会自动完成：

- 服务注册：`extra.think.services`（注册配置服务与配置接口路由）
- 配置复制：`extra.think.config`，生成 `config/ueditor.php`（已存在则不覆盖）
- 配置接口路由：默认 `/ueditor/server`，仅响应 `action=config`，不处理上传

## 准备前端静态资源

本包不内置 UEditor Plus 前端产物，也不提供发布命令。请自行获取 UEditor Plus 前端文件（如官方 `dist` 构建产物），放入应用的 `public/component/ueditor/`，确保可访问 `/component/ueditor/ueditor.config.js` 与 `/component/ueditor/ueditor.all.js`。

上传接口请复制 `examples/` 中的原生参考实现到应用，详见[上传接口示例](./example-upload.md)。

## 开发检查

```bash
composer install
composer check
```

`composer check` 依次执行 `composer validate --strict`、PHPUnit 测试与 PHPStan（level 8）静态分析；测试同时覆盖配置接口与 `examples/` 中的上传接口实现。
