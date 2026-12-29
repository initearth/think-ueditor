<?php

// 前端配置接口配置：仅用于向 UEditor Plus 下发 config，本包不处理上传请求。
// 上传接口示例见 examples/ 目录。

return [
    // 是否启用配置接口，关闭后返回“UEditor 接口已关闭”
    'enable' => true,

    // 配置接口路由地址，前端 serverUrl 需与此保持一致；设为空字符串则不自动注册路由
    'route' => '/ueditor/server',

    // 接口路由中间件，例如 [\app\middleware\AdminAuth::class]，留空表示不鉴权
    'middleware' => [],

    // 图片上传前端配置（实际上传由应用实现，参见 examples/）
    'image' => [
        'action' => 'uploadimage',
        'field' => 'upfile',
        'max_size' => 10 * 1024 * 1024,
        'allow_exts' => ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.bmp'],
        'insert_align' => 'none',
        'compress_enable' => true,
        'compress_border' => 5000,
    ],

    // 涂鸦上传前端配置
    'scrawl' => [
        'action' => 'uploadscrawl',
        'field' => 'upfile',
        'max_size' => 10 * 1024 * 1024,
        'insert_align' => 'none',
    ],

    // 视频上传前端配置
    'video' => [
        'action' => 'uploadvideo',
        'field' => 'upfile',
        'max_size' => 100 * 1024 * 1024,
        'allow_exts' => ['.mp4', '.webm', '.ogg', '.mov'],
    ],

    // 音频上传前端配置
    'audio' => [
        'action' => 'uploadaudio',
        'field' => 'upfile',
        'max_size' => 50 * 1024 * 1024,
        'allow_exts' => ['.mp3', '.wav', '.ogg', '.m4a'],
    ],

    // 附件上传前端配置
    'file' => [
        'action' => 'uploadfile',
        'field' => 'upfile',
        'max_size' => 50 * 1024 * 1024,
        'allow_exts' => ['.zip', '.rar', '.7z', '.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.txt'],
    ],

    // 远程图片抓取前端配置
    'catcher' => [
        'action' => 'catchimage',
        'field' => 'source',
        'max_size' => 10 * 1024 * 1024,
        'allow_exts' => ['.jpg', '.jpeg', '.png', '.gif', '.webp'],
    ],

    // 在线管理与文件列表前端配置
    'manager' => [
        'image' => [
            'action' => 'listimage',
            'list_size' => 20,
            'allow_exts' => ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.bmp'],
            'insert_align' => 'none',
        ],
        'file' => [
            'action' => 'listfile',
            'list_size' => 20,
            'allow_exts' => ['.zip', '.rar', '.7z', '.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.txt'],
        ],
    ],

    // UEditor Plus 工具栏显示项，例如 ['ai' => true] 显示 AI 按钮
    'toolbar_shows' => [],

    // UEditor Plus 右键菜单显示项
    'shortcut_menu_shows' => [],
];
