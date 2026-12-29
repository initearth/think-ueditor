<?php

// UEditor Plus 工具栏图标配置（独立于 config/ueditor.php，且不会被上游资源同步覆盖）。
//
// 键为按钮名，需与 ueditor.config.js 的 toolbars / config/ueditor.php 的 toolbar_shows 一致。
// 支持字段：
//   title        按钮悬浮提示
//   label        文字按钮文案（设置后以文字显示）
//   content      iconfont 码点，例如 "\e628"；默认使用 edui-iconfont
//   font_family  自定义 iconfont 字体名，默认 edui-iconfont
//   image        图标图片 URL（优先于 content）
//   css          追加到 .edui-icon 的额外样式，例如 'color: #1677ff;'
//
// 示例：
//   'bold' => ['content' => "\e628"],
//   'insertsignature' => ['title' => '插入签名', 'content' => "\e9b0"],
//   'customimage' => ['title' => '自定义图片', 'image' => '/static/icons/custom.svg'],

return [
    // 云上传（fileCloud）自定义按钮：使用独立图片图标（由 ueditor:publish 发布到 /component/ueditor/icons/）
    'filecloud' => [
        'title' => '云上传',
        'image' => '/component/ueditor/icons/cloud-upload.svg',
    ],
];
