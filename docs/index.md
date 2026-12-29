---
layout: home

hero:
  name: think-ueditor
  text: UEditor Plus × ThinkPHP 8
  tagline: 内置前端静态资源与安全的后端上传接口，开箱即用的富文本编辑器集成包
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/installation
    - theme: alt
      text: 后端接口
      link: /api/server

features:
  - title: 完整集成
    details: 服务注册、配置复制、路由注册由 ThinkPHP 自动完成，内置 UEditor Plus 4.5.0 前端产物。
  - title: 统一上传管线
    details: 文件上传与 base64 涂鸦共用校验与自定义处理器，轻松接入 OSS、COS、七牛等云存储。
  - title: 安全边界
    details: 扩展名白名单、服务端 MIME 与图片头校验、随机文件名、目录越界防护与可配置鉴权回调。
  - title: SSRF 防护
    details: 远程抓取默认关闭；开启后逐跳校验重定向、固定已校验 IP、限制响应体积并校验图片内容。
  - title: 严格类型
    details: PHP 8.3+ 严格类型、Action 枚举、依赖注入，配套 PHPUnit 与 PHPStan level 8 检查。
  - title: 自动同步上游
    details: GitHub Actions 每日检查 UEditor Plus 正式版并更新资源、版本号与文档站。
---
