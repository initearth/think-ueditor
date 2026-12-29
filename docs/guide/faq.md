# 常见问题

## 安装后没有接口和静态资源

本包提供 `config/ueditor.php`、UEditor Plus `dist` 与 `ueditor-buttons.js`（`filecloud` 按钮及图标运行时），不包含上传接口或 layui。ThinkPHP 服务把 `dist` 发布到 `public/component/ueditor/`、把插件发布到 `public/theme/ueditor/js/`（样式目录 `public/theme/ueditor/css/`）；请自行实现 `action=config` 与上传等接口，或运行仓库中的 `examples/` 独立项目作为参考。

## 配置文件未生成

ThinkPHP 通过 `extra.think.config` 在安装时复制 `config/ueditor.php`；若应用已存在同名文件则不会覆盖，请手动检查应用配置目录。

## 配置修改未生效

已在运行中的 PHP 进程（如 Swoole）可能需要重启才能重新读取 `config/ueditor.php`。应用若做配置合并，嵌套关联数组逐键合并，列表型配置（如 `toolbars`、`aiFunctions`）整体替换，不是追加。

## 前端样式异常

前端静态资源由应用自行维护，请确认已完整放入 `public/component/ueditor/`，并在浏览器中强制刷新或更新 URL 中的 `?v=` 参数。
