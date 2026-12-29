# 安全检查

以下机制均属于 `examples/` 中的上传接口参考实现，复制到应用后可按需调整。

## 示例内置机制

- **扩展名白名单**：各类型独立配置 `allow_exts`，禁止 `php`、`phtml` 等可执行类型
- **内容校验**：图片与涂鸦额外校验服务端 MIME 与 `getimagesize` 图片类型，防止伪造扩展名
- **文件名随机化**：`date('His')` + 8 字节随机数，避免覆盖与路径猜测
- **目录越界防护**：存储目录创建后经 `realpath` 校验，确保位于 `storage.root` 内；`date_format` 仅允许安全字符
- **授权回调**：`auth` 保护除 `config` 外的所有 action
- **JSONP 白名单**：回调仅允许纯标识符（最长 64 字符），响应带 `X-Content-Type-Options: nosniff`
- **列表边界**：`start >= 0`，`size` 限制在 1~100，最多扫描 5000 个文件，跳过软链接
- **错误隔离**：PHP 上传错误、处理器异常与未预期异常均转为 UEditor 格式 `state`，不泄露堆栈或路径

## 远程图片抓取

`catcher.enable` 默认关闭。开启后：

- 仅允许公网 HTTP/HTTPS 地址，拒绝带用户名密码的 URL 与内网/保留 IP（含 IPv6）
- 所有 DNS 解析结果均为公网 IP 才放行；通过 `CURLOPT_RESOLVE` 固定已校验 IP，防止 DNS 重绑定
- 手动处理重定向（最多 3 次），每一跳重新校验协议、主机与 IP，阻止跳转到内网
- 依据 `Content-Length` 与流式写入回调限制响应体积
- 依据 `Content-Type` 与图片内容校验，合格后才写入本地存储

## 部署建议

- 生产环境为接口配置登录鉴权中间件或 `auth` 回调
- 确保 `public/storage` 不解析 PHP，Web 服务器应关闭该目录的脚本执行
- 如不需要远程抓取，保持 `catcher.enable => false`
