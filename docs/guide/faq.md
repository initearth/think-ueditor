# 常见问题

## 安装后没有接口和静态资源

本包仅提供 `config/ueditor.php` 配置文件，不包含 PHP 接口代码、服务注册或前端静态资源。请自行实现 `action=config` 与上传等接口，或运行仓库中的 `examples/` 独立项目作为参考。

## 配置文件未生成

ThinkPHP 通过 `extra.think.config` 在安装时复制 `config/ueditor.php`；若应用已存在同名文件则不会覆盖，请手动检查应用配置目录。

## 配置修改未生效

已在运行中的 PHP 进程（如 Swoole）可能需要重启才能重新读取 `config/ueditor.php`。应用若做配置合并，嵌套关联数组逐键合并，列表型配置（如 `toolbars`、`aiFunctions`）整体替换，不是追加。

## 前端样式异常

前端静态资源由应用自行维护，请确认已完整放入 `public/component/ueditor/`，并在浏览器中强制刷新或更新 URL 中的 `?v=` 参数。
