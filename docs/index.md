---
layout: home

hero:
  name: think-ueditor
  text: UEditor Plus × ThinkPHP 8
  tagline: 内置 UEditor Plus 前端静态资源、配置接口与发布命令，上传接口以可复制示例提供
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/installation
    - theme: alt
      text: 上传接口示例
      link: /guide/example-upload

features:
  - title: 静态资源开箱即用
    details: 内置 UEditor Plus 4.5.0（dist-min）前端产物，一条命令发布到 public/component/ueditor。
  - title: 发布即同步
    details: --force 覆盖并清理上游已删除的过期文件，--target 支持自定义输出目录。
  - title: 配置接口内置
    details: src/ 提供 action=config 配置下发接口与嵌套配置递归合并，不处理上传请求。
  - title: 上传接口仅供参考
    details: examples/ 提供完整的 ThinkPHP 8 上传控制器与配置，按需复制到应用。
  - title: 安全默认
    details: 示例包含扩展名白名单、服务端 MIME 与图片头校验、鉴权回调、JSONP 白名单与 SSRF 防护。
  - title: 云存储友好
    details: 示例的 upload_handler 统一处理文件上传与 base64 涂鸦，便于接入 OSS、COS、七牛。
  - title: 自动同步上游
    details: GitHub Actions 每日检查 UEditor Plus 正式版并更新资源、版本号与文档站。
---
