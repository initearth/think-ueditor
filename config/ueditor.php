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

    // UEditor Plus 工具栏显示项，true 显示、false 隐藏（与 ueditor.config.js 的 toolbars 按钮名一一对应）
    'toolbar_shows' => [
        'fullscreen' => true,
        'source' => true,
        'undo' => true,
        'redo' => true,
        'bold' => true,
        'italic' => true,
        'underline' => true,
        'fontborder' => true,
        'strikethrough' => true,
        'superscript' => true,
        'subscript' => true,
        'removeformat' => true,
        'formatmatch' => true,
        'autotypeset' => true,
        'blockquote' => true,
        'pasteplain' => true,
        'forecolor' => true,
        'backcolor' => true,
        'insertorderedlist' => true,
        'insertunorderedlist' => true,
        'selectall' => true,
        'cleardoc' => true,
        'rowspacingtop' => true,
        'rowspacingbottom' => true,
        'lineheight' => true,
        'letterspacing' => true,
        'customstyle' => true,
        'paragraph' => true,
        'fontfamily' => true,
        'fontsize' => true,
        'directionalityltr' => true,
        'directionalityrtl' => true,
        'indent' => true,
        'justifyleft' => true,
        'justifycenter' => true,
        'justifyright' => true,
        'justifyjustify' => true,
        'touppercase' => true,
        'tolowercase' => true,
        'link' => true,
        'unlink' => true,
        'anchor' => true,
        'imagenone' => true,
        'imageleft' => true,
        'imagecenter' => true,
        'imageright' => true,
        'simpleupload' => true,
        'insertimage' => true,
        'emotion' => true,
        'scrawl' => true,
        'insertvideo' => true,
        'insertaudio' => true,
        'attachment' => true,
        'insertframe' => true,
        'insertcode' => true,
        'pagebreak' => true,
        'template' => true,
        'background' => true,
        'formula' => true,
        'horizontal' => true,
        'date' => true,
        'time' => true,
        'spechars' => true,
        'wordimage' => true,
        'inserttable' => true,
        'deletetable' => true,
        'insertparagraphbeforetable' => true,
        'insertrow' => true,
        'deleterow' => true,
        'insertcol' => true,
        'deletecol' => true,
        'mergecells' => true,
        'mergeright' => true,
        'mergedown' => true,
        'splittocells' => true,
        'splittorows' => true,
        'splittocols' => true,
        'print' => true,
        'preview' => true,
        'searchreplace' => true,
        'contentimport' => true,
        'ai' => true,
        'help' => true,
    ],

    // UEditor Plus 右键菜单显示项
    'shortcut_menu_shows' => [],
];
