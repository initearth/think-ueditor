---
layout: home

hero:
  name: think-ueditor
  text: UEditor Plus × ThinkPHP 8
  tagline: 仅提供 config/ueditor.php 配置文件，示例项目完全隔离
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/installation
    - theme: alt
      text: 配置文件
      link: /guide/configuration

features:
  - title: 只有配置文件
    details: 本包仅提供 config/ueditor.php，安装时复制到应用，不含 PHP 代码与上传接口。
  - title: 零额外依赖
    details: 主包不依赖任何第三方 Composer 包，由宿主应用自行实现接口逻辑。
  - title: 独立示例项目
    details: examples/ 独立使用 think-uploader 与 think-response，前端资源位于 public/component/ueditor。
---
