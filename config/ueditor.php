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
        'fullscreen' => true,                    // 全屏
        'source' => true,                        // 源代码
        'undo' => true,                          // 撤销
        'redo' => true,                          // 重做
        'bold' => true,                          // 加粗
        'italic' => true,                        // 斜体
        'underline' => true,                     // 下划线
        'fontborder' => true,                    // 字符边框
        'strikethrough' => true,                 // 删除线
        'superscript' => true,                   // 上标
        'subscript' => true,                     // 下标
        'removeformat' => true,                  // 清除格式
        'formatmatch' => true,                   // 格式刷
        'autotypeset' => true,                   // 自动排版
        'blockquote' => true,                    // 引用
        'pasteplain' => true,                    // 纯文本粘贴模式
        'forecolor' => true,                     // 字体颜色
        'backcolor' => true,                     // 背景色
        'insertorderedlist' => true,             // 有序列表
        'insertunorderedlist' => true,           // 无序列表
        'selectall' => true,                     // 全选
        'cleardoc' => true,                      // 清空文档
        'rowspacingtop' => true,                 // 段前距
        'rowspacingbottom' => true,              // 段后距
        'lineheight' => true,                    // 行间距
        'letterspacing' => true,                 // 字间距
        'customstyle' => true,                   // 自定义标题
        'paragraph' => true,                     // 段落格式
        'fontfamily' => true,                    // 字体
        'fontsize' => true,                      // 字号
        'directionalityltr' => true,             // 从左向右输入
        'directionalityrtl' => true,             // 从右向左输入
        'indent' => true,                        // 首行缩进
        'justifyleft' => true,                   // 居左对齐
        'justifycenter' => true,                 // 居中对齐
        'justifyright' => true,                  // 居右对齐
        'justifyjustify' => true,                // 两端对齐
        'touppercase' => true,                   // 字母大写
        'tolowercase' => true,                   // 字母小写
        'link' => true,                          // 超链接
        'unlink' => true,                        // 取消链接
        'anchor' => true,                        // 锚点
        'imagenone' => true,                     // 图片默认（无浮动）
        'imageleft' => true,                     // 图片左浮动
        'imagecenter' => true,                   // 图片居中
        'imageright' => true,                    // 图片右浮动
        'simpleupload' => true,                  // 单图上传
        'insertimage' => true,                   // 多图上传
        'emotion' => true,                       // 表情
        'scrawl' => true,                        // 涂鸦
        'insertvideo' => true,                   // 视频
        'insertaudio' => true,                   // 音频
        'attachment' => true,                    // 附件
        'insertframe' => true,                   // 插入 Iframe
        'insertcode' => true,                    // 插入代码
        'pagebreak' => true,                     // 分页
        'template' => true,                      // 模板
        'background' => true,                    // 背景
        'formula' => true,                       // 公式
        'horizontal' => true,                    // 分隔线
        'date' => true,                          // 日期
        'time' => true,                          // 时间
        'spechars' => true,                      // 特殊字符
        'wordimage' => true,                     // Word 图片转存
        'inserttable' => true,                   // 插入表格
        'deletetable' => true,                   // 删除表格
        'insertparagraphbeforetable' => true,    // 表格前插入行
        'insertrow' => true,                     // 前插入行
        'deleterow' => true,                     // 删除行
        'insertcol' => true,                     // 前插入列
        'deletecol' => true,                     // 删除列
        'mergecells' => true,                    // 合并多个单元格
        'mergeright' => true,                    // 右合并单元格
        'mergedown' => true,                     // 下合并单元格
        'splittocells' => true,                  // 完全拆分单元格
        'splittorows' => true,                   // 拆分成行
        'splittocols' => true,                   // 拆分成列
        'print' => true,                         // 打印
        'preview' => true,                       // 预览
        'searchreplace' => true,                 // 查询替换
        'contentimport' => true,                 // 导入内容
        'ai' => true,                            // AI 智能助手
        'help' => true,                          // 帮助
    ],

    // UEditor Plus 右键菜单显示项
    'shortcut_menu_shows' => [],
];
