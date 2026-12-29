<?php

declare(strict_types=1);

/**
 * UEditor Plus 4.5.0 完整前端配置（与 examples/public/component/ueditor/ueditor.config.js 的 UEDITOR_CONFIG 对齐）。
 *
 * 本包仅提供配置文件，安装时由 ThinkPHP 复制到应用 config/ueditor.php（已存在则不覆盖）。
 * 键名与前端 ueditor.config.js 保持一致，可直接 json_encode 下发或由应用按需覆盖。
 * 函数型配置项（serverResponsePrepare、toolbarCallback、uploadServiceUpload、selectCallback、
 * tipError、ai.driverRequest、aiFunctions.*.enable 等）不可序列化为 JSON，仅以注释说明，由前端实现。
 * 上传 action、鉴权与存储等服务端配置由应用接口实现，参见 examples/config/ueditor.php。
 */

return [
    // 资源文件根路径，如果你的页面不是放在根目录下，请注意修改这个路径；通常可配置为静态资源 CDN
    'UEDITOR_HOME_URL' => '/component/ueditor/',
    // 需要能跨域的静态资源请求，主要用于弹窗页面等静态资源
    'UEDITOR_CORS_URL' => '/component/ueditor/',

    // 是否开启 Debug 模式
    'debug' => false,

    // 服务器统一请求接口路径
    'serverUrl' => '/ueditor/server',

    // 从服务器获取配置
    'loadConfigFromServer' => true,

    // 服务器统一请求头信息，会在所有请求中带上该信息
    'serverHeaders' => [],

    // serverResponsePrepare: function (res) { return res; } —— 服务器返回参数统一转换方法，由前端定义

    // 工具栏上的所有功能按钮和下拉框，可以在实例化编辑器时重新定义
    'toolbars' => [
        [
            'fullscreen',                     // 全屏
            'source',                         // 源代码
            '|',
            'undo',                           // 撤销
            'redo',                           // 重做
            '|',
            'bold',                           // 加粗
            'italic',                         // 斜体
            'underline',                      // 下划线
            'fontborder',                     // 字符边框
            'strikethrough',                  // 删除线
            'superscript',                    // 上标
            'subscript',                      // 下标
            'removeformat',                   // 清除格式
            'formatmatch',                    // 格式刷
            'autotypeset',                    // 自动排版
            'blockquote',                     // 引用
            'pasteplain',                     // 纯文本粘贴模式
            '|',
            'forecolor',                      // 字体颜色
            'backcolor',                      // 背景色
            'insertorderedlist',              // 有序列表
            'insertunorderedlist',            // 无序列表
            'selectall',                      // 全选
            'cleardoc',                       // 清空文档
            '|',
            'rowspacingtop',                  // 段前距
            'rowspacingbottom',               // 段后距
            'lineheight',                     // 行间距
            'letterspacing',                  // 字间距
            '|',
            'customstyle',                    // 自定义标题
            'paragraph',                      // 段落格式
            'fontfamily',                     // 字体
            'fontsize',                       // 字号
            '|',
            'directionalityltr',              // 从左向右输入
            'directionalityrtl',              // 从右向左输入
            'indent',                         // 首行缩进
            '|',
            'justifyleft',                    // 居左对齐
            'justifycenter',                  // 居中对齐
            'justifyright',                   // 居右对齐
            'justifyjustify',                 // 两端对齐
            '|',
            'touppercase',                    // 字母大写
            'tolowercase',                    // 字母小写
            '|',
            'link',                           // 超链接
            'unlink',                         // 取消链接
            'anchor',                         // 锚点
            '|',
            'imagenone',                      // 图片默认
            'imageleft',                      // 图片左浮动
            'imagecenter',                    // 图片居中
            'imageright',                     // 图片右浮动
            '|',
            'simpleupload',                   // 单图上传
            'insertimage',                    // 多图上传
            'emotion',                        // 表情
            'scrawl',                         // 涂鸦
            'insertvideo',                    // 视频
            'insertaudio',                    // 音频
            'attachment',                     // 附件
            'insertframe',                    // 插入 Iframe
            'insertcode',                     // 插入代码
            'pagebreak',                      // 分页
            'template',                       // 模板
            'background',                     // 背景
            'formula',                        // 公式
            '|',
            'horizontal',                     // 分隔线
            'date',                           // 日期
            'time',                           // 时间
            'spechars',                       // 特殊字符
            'wordimage',                      // Word 图片转存
            '|',
            'inserttable',                    // 插入表格
            'deletetable',                    // 删除表格
            'insertparagraphbeforetable',     // 表格前插入行
            'insertrow',                      // 前插入行
            'deleterow',                      // 删除行
            'insertcol',                      // 前插入列
            'deletecol',                      // 删除列
            'mergecells',                     // 合并多个单元格
            'mergeright',                     // 右合并单元格
            'mergedown',                      // 下合并单元格
            'splittocells',                   // 完全拆分单元格
            'splittorows',                    // 拆分成行
            'splittocols',                    // 拆分成列
            '|',
            'print',                          // 打印
            'preview',                        // 预览
            'searchreplace',                  // 查询替换
            '|',
            'contentimport',                  // 导入内容
            'ai',                             // AI 智能助手
            'help',                           // 帮助
        ],
    ],

    // 动态选项配置，可由后端配置接口返回，动态控制 toolbars 的功能（true 显示、false 隐藏）
    'toolbarShows' => [
        'fullscreen' => true,                    // 全屏
        'source' => true,                        // 源代码
        'undo' => true,                          // 撤销
        'redo' => true,                          // 重做
        'bold' => true,                          // 加粗
        'italic' => false,                        // 斜体
        'underline' => true,                     // 下划线
        'fontborder' => false,                   // 字符边框
        'strikethrough' => false,                // 删除线
        'superscript' => false,                  // 上标
        'subscript' => false,                    // 下标
        'removeformat' => true,                  // 清除格式
        'formatmatch' => false,                   // 格式刷
        'autotypeset' => true,                   // 自动排版
        'blockquote' => false,                   // 引用
        'pasteplain' => false,                   // 纯文本粘贴模式
        'forecolor' => true,                     // 字体颜色
        'backcolor' => false,                    // 背景色
        'insertorderedlist' => false,            // 有序列表
        'insertunorderedlist' => false,          // 无序列表
        'selectall' => false,                     // 全选
        'cleardoc' => false,                     // 清空文档
        'rowspacingtop' => false,                // 段前距
        'rowspacingbottom' => false,             // 段后距
        'lineheight' => false,                   // 行间距
        'letterspacing' => false,                // 字间距
        'customstyle' => false,                  // 自定义标题
        'paragraph' => false,                     // 段落格式
        'fontfamily' => false,                    // 字体
        'fontsize' => true,                      // 字号
        'directionalityltr' => false,            // 从左向右输入
        'directionalityrtl' => false,            // 从右向左输入
        'indent' => false,                        // 首行缩进
        'justifyleft' => true,                   // 居左对齐
        'justifycenter' => true,                 // 居中对齐
        'justifyright' => true,                  // 居右对齐
        'justifyjustify' => false,                // 两端对齐
        'touppercase' => false,                  // 字母大写
        'tolowercase' => false,                  // 字母小写
        'link' => false,                         // 超链接
        'unlink' => false,                       // 取消链接
        'anchor' => false,                       // 锚点
        'imagenone' => true,                     // 图片默认（无浮动）
        'imageleft' => false,                    // 图片左浮动
        'imagecenter' => true,                   // 图片居中
        'imageright' => false,                   // 图片右浮动
        'simpleupload' => false,                 // 单图上传
        'insertimage' => false,                  // 多图上传
        'emotion' => false,                      // 表情
        'scrawl' => false,                       // 涂鸦
        'insertvideo' => false,                  // 视频
        'insertaudio' => false,                  // 音频
        'attachment' => false,                   // 附件
        'insertframe' => false,                  // 插入 Iframe
        'insertcode' => false,                   // 插入代码
        'pagebreak' => false,                    // 分页
        'template' => false,                     // 模板
        'background' => false,                   // 背景
        'formula' => false,                      // 公式
        'horizontal' => false,                   // 分隔线
        'date' => false,                         // 日期
        'time' => false,                         // 时间
        'spechars' => false,                     // 特殊字符
        'wordimage' => false,                    // Word 图片转存
        'inserttable' => false,                  // 插入表格
        'deletetable' => false,                  // 删除表格
        'insertparagraphbeforetable' => false,   // 表格前插入行
        'insertrow' => false,                    // 前插入行
        'deleterow' => false,                    // 删除行
        'insertcol' => false,                    // 前插入列
        'deletecol' => false,                    // 删除列
        'mergecells' => false,                   // 合并多个单元格
        'mergeright' => false,                   // 右合并单元格
        'mergedown' => false,                    // 下合并单元格
        'splittocells' => false,                 // 完全拆分单元格
        'splittorows' => false,                  // 拆分成行
        'splittocols' => false,                  // 拆分成列
        'print' => false,                        // 打印
        'preview' => false,                      // 预览
        'searchreplace' => true,                 // 查询替换
        'contentimport' => true,                 // 导入内容
        'ai' => true,                            // AI 智能助手
        'help' => false,                         // 帮助
        'filecloud' => true,                     // 云上传（自定义按钮）
    ],

    // toolbarCallback: function (cmd, editor) {} —— 自定义工具栏按钮点击，返回 true 表示已处理并阻止默认事件

    // 自定义上传功能
    'uploadServiceEnable' => false,
    // uploadServiceUpload: function (type, file, callback, option) {} —— 自定义上传函数，由前端定义

    // 插入图片自定义配置（selectCallback 为前端函数）
    'imageConfig' => [
        'disableUpload' => false,
        'disableOnline' => false,
        'selectCallback' => null,
    ],

    // 插入视频配置（selectCallback 为前端函数）
    'videoConfig' => [
        'disableUpload' => false,
        'selectCallback' => null,
    ],

    // 插入音频配置（selectCallback 为前端函数）
    'audioConfig' => [
        'disableUpload' => false,
        'selectCallback' => null,
    ],

    // 公式配置
    'formulaConfig' => [
        'imageUrlTemplate' => 'https://r.latexeasy.com/image.svg?{}',
        'editorMode' => 'live',
        'editorLiveServer' => 'https://latexeasy.com',
    ],

    // 自动保存
    'autoSaveEnable' => true,
    'autoSaveRestore' => false,
    'autoSaveKey' => null,

    // 初始化编辑器的内容
    'initialContent' => '',
    // 初始化时，是否让编辑器获得焦点
    'focus' => false,
    // 编辑区自定义样式
    'initialStyle' => '',
    // 首行缩进距离
    'indentValue' => '2em',
    // 编辑器初始化结束后，编辑区域是否是只读的
    'readonly' => false,
    // getContent 时，是否删除空的 inlineElement 节点
    'autoClearEmptyNode' => true,
    // 编辑器初始化时即全屏，默认关闭
    'fullscreen' => false,
    // 提交到后台的数据是否包含整个 html 字符串
    'allHtmlEnabled' => false,

    // 打开右键菜单功能
    'enableContextMenu' => true,

    // 快捷菜单
    'shortcutMenu' => [
        'ai',                // AI 智能
        'bold',              // 加粗
        'italic',            // 斜体
        'underline',         // 下划线
        'strikethrough',     // 删除线
        'fontborder',        // 字符边框
        'forecolor',         // 字体颜色
        'backcolor',         // 背景色
        'imagenone',         // 图片默认
        'imageleft',         // 图片左浮动
        'imagecenter',       // 图片居中
        'imageright',        // 图片右浮动
        'insertimage',       // 插入图片
        'formula',           // 公式
    ],

    // 动态选项配置，可由后端配置接口返回，动态控制 shortcutMenu 的功能
    'shortcutMenuShows' => [],

    // 是否启用元素路径
    'elementPathEnabled' => true,
    // 是否开启字数统计
    'wordCount' => true,
    // 允许的最大字符数
    'maximumWords' => 10000,
    // 可以最多撤销退回的次数
    'maxUndoCount' => 20,
    // 当输入的字符数超过该值时，保存一次现场
    'maxInputCount' => 1,
    // 是否自动长高
    'autoHeightEnabled' => true,
    // 编辑器最小高度
    'minFrameHeight' => 220,
    // 是否保持 toolbar 的位置不动
    'autoFloatEnabled' => true,
    // 浮动时工具栏距离浏览器顶部的高度，用于某些具有固定头部的页面
    'topOffset' => 0,
    // 编辑器底部距离工具栏高度（如果参数大于等于编辑器高度，则设置无效）
    'toolbarTopOffset' => 0,
    // 设置远程图片是否抓取到本地保存
    'catchRemoteImageEnable' => true,

    // 自动排版参数
    'autotypeset' => [
        'mergeEmptyline' => true,         // 合并空行
        'removeClass' => true,            // 去掉冗余的 class
        'removeEmptyline' => false,       // 去掉空行
        'textAlign' => 'left',            // 段落的排版方式，可以是 left,right,center,justify
        'imageBlockLine' => 'center',     // 图片的浮动方式：center,left,right,none
        'pasteFilter' => false,           // 根据规则过滤粘贴进来的内容
        'clearFontSize' => false,         // 去掉所有的内嵌字号
        'clearFontFamily' => false,       // 去掉所有的内嵌字体
        'removeEmptyNode' => false,       // 去掉空节点
        'removeTagNames' => ['div' => 1], // 可以去掉的标签
        'indent' => false,                // 行首缩进
        'indentValue' => '2em',           // 行首缩进的大小
        'bdc2sb' => false,                // 全角转半角
        'tobdc' => false,                 // 半角转全角
    ],

    // AI 智能相关配置（driverRequest 为前端自定义函数，留待前端实现）
    'ai' => [
        'driver' => 'OpenAi',
        'driverConfig' => [
            'url' => '',
            'key' => '',
            'model' => '',
        ],
    ],
    'aiFunctions' => [
        [
            'name' => 'translate',
            'text' => '<i class="edui-iconfont edui-icon-translate"></i> 翻译',
            'systemPrompt' => '你是一个专业的翻译专家，擅长在中文和英文之间进行准确、自然的翻译。请将提供的文本翻译成目标语言，保持原文的含义、语气和上下文。只返回翻译后的内容，不要添加任何额外说明。',
            'prompt' => '{selectText}',
        ],
        [
            'name' => 'continueWrite',
            'text' => '<i class="edui-iconfont edui-icon-continue-write"></i> 续写',
            'systemPrompt' => '你是一个优秀的内容创作者，能够根据用户选中的文本进行自然流畅的续写。请续写内容，使其与原有文本无缝衔接，并保持一致的风格和主题。只返回续写后的内容，不要添加任何额外说明。',
            'prompt' => '{selectText}',
        ],
        [
            'name' => 'summarize',
            'text' => '<i class="edui-iconfont edui-icon-text-shrink"></i> 简化内容',
            'systemPrompt' => '你是一个内容简化专家，能够将复杂的内容用简单易懂的语言表达出来。请简化提供的文本，使其更易理解，同时保留核心信息。只返回简化后的内容，不要添加任何额外说明。',
            'prompt' => '{selectText}',
        ],
        [
            'name' => 'extend',
            'text' => '<i class="edui-iconfont edui-icon-text-extend"></i> 丰富内容',
            'systemPrompt' => '你是一个内容扩展专家，能够将简短的内容进行扩展，增加细节和描述，使其更加丰富。请扩展提供的文本，添加相关细节、例子或解释，以增强内容的深度和吸引力。只返回扩展后的内容，不要添加任何额外说明。',
            'prompt' => '{selectText}',
        ],
        [
            'name' => 'optimizeWhole',
            'text' => '<i class="edui-iconfont edui-icon-robot"></i> 优化整篇内容',
            'systemPrompt' => '你是一个专业的写作优化专家，擅长提升文章的整体质量和可读性。请对提供的整篇文章进行润色和优化，包括但不限于：语法修正、结构调整、逻辑梳理、表达优化。确保文章流畅、清晰、有吸引力，同时保持原文的核心内容、意图和风格不变。可以适当添加Emoji表情来增强可读性，但不要过度使用。输出必须是有效的HTML内容（body部分），不要包含<html>或<body>标签本身，也不要添加任何额外的说明或注释。',
            'prompt' => '{html}',
            'param' => [
                'showInsert' => false,
                'showReplace' => false,
                'showReplaceAll' => true,
            ],
        ],
    ],

    // 允许进入编辑器的 div 标签自动变成 p 标签
    'allowDivTransToP' => true,
    // 默认产出的数据中的 color 自动从 rgb 格式变成 16 进制格式
    'rgb2Hex' => true,

    // tipError: function (msg, param) {} —— 错误提示方法，由前端定义

    // ---------------------------------------------------------------------
    // 以下为本项目扩展配置（非 UEDITOR_CONFIG 原生项），供宿主自定义按钮使用
    // ---------------------------------------------------------------------

    // 自定义云上传按钮参数（fileCloud，前端按钮名统一小写为 filecloud）
    'fileCloud' => [
        'title' => '云上传',
        'url' => '/layer/test/1.html',
        'area' => ['380px', '80%'],
        'shadeClose' => true,
        'shade' => 0.8,
    ],

    // 工具栏图标配置，键为按钮名（与 toolbars / toolbarShows 一致）
    // 支持字段：title、label、content（iconfont 码点）、font_family、image、css
    'toolbarIcons' => [
        // 云上传（filecloud）自定义按钮：复用 insertimage 的图标（edui-iconfont \e605）
        'filecloud' => [
            'title' => '云上传',
            'content' => '\\e605',
        ],
    ],
];
