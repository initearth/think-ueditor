/*!
 * UEditor Plus 自定义按钮与图标运行时
 * 在 ueditor.all.js 之后、UE.getEditor() 之前引入：
 *   1. 根据服务端下发的 toolbarIcons 为按钮应用图标与 title/label；
 *   2. 注册 filecloud 按钮，点击时读取 fileCloud 并调用宿主 layui 的 layer.open。
 */
(function (global) {
    'use strict';

    var UE = global.UE;
    if (!UE || typeof UE.getEditor !== 'function' || typeof UE.registerUI !== 'function') {
        return;
    }

    function safeValue(value) {
        return String(value).replace(/["'<>;{}]/g, '');
    }

    function safeUrl(url) {
        var value = safeValue(url).trim();
        return /^(https?:\/\/|\/)/i.test(value) ? value : '';
    }

    function applyIcons(editor) {
        var icons = editor.options && editor.options.toolbarIcons;
        if (!icons || typeof icons !== 'object') {
            return;
        }

        var keys = Object.keys(icons);
        var rules = [];

        for (var i = 0; i < keys.length; i++) {
            var name = keys[i];
            if (!/^[a-zA-Z0-9_]+$/.test(name)) {
                continue;
            }

            var cfg = icons[name];
            if (!cfg || typeof cfg !== 'object') {
                continue;
            }

            var selector = '.edui-default .edui-for-' + name;
            var before = selector + ' .edui-icon:before';
            var icon = selector + ' .edui-icon';
            var image = cfg.image ? safeUrl(cfg.image) : '';
            var content = cfg.content ? safeValue(cfg.content) : '';
            var family = cfg.font_family ? safeValue(cfg.font_family) : 'edui-iconfont';
            var css = cfg.css ? safeValue(cfg.css) : '';

            if (image !== '') {
                rules.push(icon + '{background:url("' + image + '") no-repeat center;background-size:contain;}');
                rules.push(before + '{content:none !important;}');
            } else if (content !== '') {
                rules.push(before + '{content:"' + content + '" !important;font-family:"' + family + '" !important;}');
            }

            if (css !== '') {
                rules.push(icon + '{' + css + '}');
            }

            if (cfg.title || cfg.label) {
                var nodes = document.querySelectorAll(selector + ' .edui-body');
                for (var j = 0; j < nodes.length; j++) {
                    if (cfg.title) {
                        nodes[j].setAttribute('title', safeValue(cfg.title));
                    }
                    if (cfg.label) {
                        var label = nodes[j].querySelector('.edui-label');
                        if (label) {
                            label.textContent = safeValue(cfg.label);
                        }
                    }
                }
            }
        }

        if (rules.length === 0) {
            return;
        }

        var style = document.getElementById('ueditor-custom-icon-style');
        if (!style) {
            style = document.createElement('style');
            style.id = 'ueditor-custom-icon-style';
            document.head.appendChild(style);
        }
        style.textContent = rules.join('\n');
    }

    var original = UE.getEditor;
    UE.getEditor = function () {
        var editor = original.apply(this, arguments);
        var callback = function () {
            applyIcons(editor);
        };

        if (typeof editor.addListener === 'function') {
            editor.addListener('ready', callback);
            editor.addListener('serverConfigLoaded', callback);
        }
        callback();

        return editor;
    };

    UE.registerUI('filecloud', function (editor, uiName) {
        var button = new UE.ui.Button({
            name: uiName,
            title: '云上传',
            showText: false
        });

        // UE.ui.Button 不会自动绑定构造参数中的 onclick，需监听 click 事件；
        // fileCloud 由服务端异步下发，需在点击时再读取 editor.options。
        button.addListener('click', function () {
            var opt = editor.options.fileCloud || {};
            var title = opt.title || '云上传';
            var url = typeof opt.url === 'string' ? opt.url.trim() : '';
            var area = Array.isArray(opt.area) && opt.area.length === 2
                && typeof opt.area[0] === 'string' && opt.area[0] !== ''
                && typeof opt.area[1] === 'string' && opt.area[1] !== ''
                ? opt.area.slice(0, 2)
                : ['380px', '80%'];
            var shadeClose = opt.shadeClose !== false;
            var shade = typeof opt.shade === 'number' && opt.shade >= 0 && opt.shade <= 1
                ? opt.shade
                : 0.8;

            var layer = global.layer || (global.layui && global.layui.layer);
            if (url === '' || !/^(https?:\/\/|\/)/i.test(url)
                || !layer || typeof layer.open !== 'function') {
                return;
            }

            layer.open({
                type: 2,
                title: title,
                shadeClose: shadeClose,
                shade: shade,
                area: area,
                content: url
            });
        });

        return button;
    });
})(window);
