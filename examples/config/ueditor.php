<?php

// 独立示例项目的 UEditor Plus 配置：同时供 action=config 下发与上传控制器读取。
// 生产环境请配置 middleware / auth 鉴权与 storage 存储路径。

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
        'allow_exts' => ['.png', '.jpg', '.jpeg', '.gif', '.webp', '.bmp'],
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

    // 本地存储配置（留空时保存到 examples/public/storage）
    'storage' => [
        'root' => '',
        'url' => '/storage',
        'date_format' => 'Ymd',
    ],

    // 自定义云上传按钮（fileCloud，前端按钮名统一小写为 filecloud）
    // 随 fileCloud 字段下发，供宿主自定义按钮脚本读取（如调用 layui layer.open 打开 url）
    'file_cloud' => [
        'title' => '云上传',
        'url' => '/layer/test/1.html',
        'area' => ['380px', '80%'],
        'shadeClose' => true,
        'shade' => 0.8,
    ],

    // UEditor Plus 工具栏图标配置，键为按钮名（与 toolbars / toolbar_shows 一致）
    // 支持字段：title 悬浮提示、label 文字文案、content iconfont 码点、font_family 字体名、
    //           image 图标图片 URL（优先于 content）、css 追加到 .edui-icon 的额外样式
    'toolbar_icons' => [
        // 云上传（filecloud）自定义按钮：复用 insertimage 的图标（edui-iconfont \e605）
        'filecloud' => [
            'title' => '云上传',
            'content' => '\\e605',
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
        'fontborder' => false,                    // 字符边框
        'strikethrough' => false,                 // 删除线
        'superscript' => false,                   // 上标
        'subscript' => false,                     // 下标
        'removeformat' => true,                  // 清除格式
        'formatmatch' => true,                   // 格式刷
        'autotypeset' => true,                   // 自动排版
        'blockquote' => false,                    // 引用
        'pasteplain' => false,                    // 纯文本粘贴模式
        'forecolor' => true,                     // 字体颜色
        'backcolor' => false,                     // 背景色
        'insertorderedlist' => false,             // 有序列表
        'insertunorderedlist' => false,           // 无序列表
        'selectall' => true,                     // 全选
        'cleardoc' => false,                      // 清空文档
        'rowspacingtop' => false,                 // 段前距
        'rowspacingbottom' => false,              // 段后距
        'lineheight' => false,                    // 行间距
        'letterspacing' => false,                 // 字间距
        'customstyle' => false,                   // 自定义标题
        'paragraph' => true,                     // 段落格式
        'fontfamily' => true,                    // 字体
        'fontsize' => true,                      // 字号
        'directionalityltr' => false,             // 从左向右输入
        'directionalityrtl' => false,             // 从右向左输入
        'indent' => true,                        // 首行缩进
        'justifyleft' => true,                   // 居左对齐
        'justifycenter' => true,                 // 居中对齐
        'justifyright' => true,                  // 居右对齐
        'justifyjustify' => true,                // 两端对齐
        'touppercase' => false,                   // 字母大写
        'tolowercase' => false,                   // 字母小写
        'link' => false,                          // 超链接
        'unlink' => false,                        // 取消链接
        'anchor' => false,                        // 锚点
        'imagenone' => false,                     // 图片默认（无浮动）
        'imageleft' => false,                     // 图片左浮动
        'imagecenter' => false,                   // 图片居中
        'imageright' => false,                    // 图片右浮动
        'simpleupload' => false,                  // 单图上传
        'insertimage' => false,                   // 多图上传
        'emotion' => false,                       // 表情
        'scrawl' => false,                        // 涂鸦
        'insertvideo' => false,                   // 视频
        'insertaudio' => false,                   // 音频
        'attachment' => false,                    // 附件
        'insertframe' => false,                   // 插入 Iframe
        'insertcode' => false,                    // 插入代码
        'pagebreak' => false,                     // 分页
        'template' => false,                      // 模板
        'background' => false,                    // 背景
        'formula' => false,                       // 公式
        'horizontal' => false,                    // 分隔线
        'date' => false,                          // 日期
        'time' => false,                          // 时间
        'spechars' => false,                      // 特殊字符
        'wordimage' => false,                     // Word 图片转存
        'inserttable' => false,                   // 插入表格
        'deletetable' => false,                   // 删除表格
        'insertparagraphbeforetable' => false,    // 表格前插入行
        'insertrow' => false,                     // 前插入行
        'deleterow' => false,                     // 删除行
        'insertcol' => false,                     // 前插入列
        'deletecol' => false,                     // 删除列
        'mergecells' => false,                    // 合并多个单元格
        'mergeright' => false,                    // 右合并单元格
        'mergedown' => false,                     // 下合并单元格
        'splittocells' => false,                  // 完全拆分单元格
        'splittorows' => false,                   // 拆分成行
        'splittocols' => false,                   // 拆分成列
        'print' => false,                         // 打印
        'preview' => false,                       // 预览
        'searchreplace' => false,                 // 查询替换
        'contentimport' => false,                 // 导入内容
        'ai' => true,                            // AI 智能助手
        'help' => false,                          // 帮助
        'filecloud' => true,                      // 云上传（自定义按钮 fileCloud）
    ],

    // UEditor Plus 右键菜单显示项
    'shortcut_menu_shows' => [],
];
