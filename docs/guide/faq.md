# 常见问题

## 上传返回“未找到上传文件”

检查前端使用的字段名是否与 `config/ueditor.php` 中对应类型的 `field` 一致（默认 `upfile`）。后端严格按配置的字段名读取，不再回退到其他字段名。

## 上传被 PHP 自身大小限制拦截

若 `upload_max_filesize` 或 `post_max_size` 小于配置中的 `max_size`，ThinkPHP 会抛出上传异常。后端会将其统一转换为 `{"state":"服务器处理失败"}`。请同步调大 `php.ini` 中的限制。

## 远程图片抓取失败并提示“禁止抓取内网地址”

抓取仅允许公网 HTTP/HTTPS 地址，且重定向每一跳都会重新校验 IP。若图片来自内网或本机（如 `127.0.0.1`、`localhost`、私网段），会被拒绝；开发环境请使用本地上传而非远程抓取。

## 配置修改未生效

示例配置会与 `examples/config/ueditor.php` 中的默认配置递归合并，但已在运行中的 PHP 进程（如 Swoole）可能需要重启才能重新读取 `config/ueditor.php`。列表型配置（如 `allow_exts`）会整体替换，不是追加。

## 升级后前端样式异常

静态资源可能残留旧版本文件，执行 `php think ueditor:publish --force` 覆盖并清理过期文件，并在浏览器中强制刷新或更新 URL 中的 `?v=` 参数。
