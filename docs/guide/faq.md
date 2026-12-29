# 常见问题

## 配置接口返回“UEditor 接口已关闭”

检查应用 `config/ueditor.php` 的 `enable` 是否为 `true`。安装时配置文件已存在则不会被覆盖，请手动确认当前生效的配置。

## 配置修改未生效

配置会与包内默认配置递归合并，但已在运行中的 PHP 进程（如 Swoole）可能需要重启才能重新读取 `config/ueditor.php`。列表型配置（如 `allow_exts`）会整体替换，不是追加。

## JSONP 请求返回普通 JSON

仅当 `callback` 参数匹配 `[A-Za-z_$][A-Za-z0-9_$]{0,63}` 时才返回 JSONP，例如 UEditor Plus 使用的 `bd__editor__*` 回调；其他值一律按普通 JSON 返回，并附带 `X-Content-Type-Options: nosniff`。

## 前端样式异常

前端静态资源由应用自行维护，请确认已完整放入 `public/component/ueditor/`，并在浏览器中强制刷新或更新 URL 中的 `?v=` 参数。

## 上传请求返回配置而不是上传结果

本包只响应 `action=config`，不处理上传、列表或远程抓取请求。请由应用自行实现对应的上传接口，并将前端 `serverUrl` 指向该接口；若需从同一地址按 action 分发，请在应用中覆盖 `/ueditor/server` 路由。
