---
layout: home

hero:
  name: think-ueditor
  text: UEditor Plus × ThinkPHP 8
  tagline: 轻量配置接口包，仅下发 action=config 前端配置
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/installation
    - theme: alt
      text: 配置接口
      link: /guide/configuration

features:
  - title: 仅提供配置接口
    details: src/ 只响应 action=config 下发前端配置，支持嵌套配置递归合并，不处理上传请求。
  - title: 零额外依赖
    details: 仅需 topthink/framework，原生 PHP 实现 JSON/JSONP 与安全头，无其他第三方依赖。
  - title: 前端资源自备
    details: 不内置 UEditor Plus 静态资源与发布命令，由应用自行获取并放入 public/component/ueditor。
  - title: 安全响应
    details: 'JSONP 回调白名单、X-Content-Type-Options: nosniff 与非法 UTF-8 编码失败兜底。'
---
