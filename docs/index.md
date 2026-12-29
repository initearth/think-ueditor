---
layout: home

hero:
  name: think-ueditor
  text: UEditor Plus × ThinkPHP 8
  tagline: 轻量配置接口包，上传接口以可复制的原生示例提供
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/installation
    - theme: alt
      text: 上传接口示例
      link: /guide/example-upload

features:
  - title: 仅提供配置接口
    details: src/ 只响应 action=config 下发前端配置，支持嵌套配置递归合并，不处理上传请求。
  - title: 零额外依赖
    details: 仅需 topthink/framework，原生 PHP 实现 JSON/JSONP 与安全头，无其他第三方依赖。
  - title: 前端资源自备
    details: 不内置 UEditor Plus 静态资源与发布命令，由应用自行获取并放入 public/component/ueditor。
  - title: 原生上传示例
    details: examples/ 提供完整的 ThinkPHP 8 上传控制器、支持类、配置与路由，按需复制到应用。
  - title: 安全默认
    details: 示例包含扩展名白名单、服务端 MIME 与图片头校验、鉴权回调、JSONP 白名单与 SSRF 防护。
  - title: 云存储友好
    details: 示例的 upload_handler 统一处理文件上传与 base64 涂鸦，便于接入 OSS、COS、七牛。
---
