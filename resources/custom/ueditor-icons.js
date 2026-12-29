/*!
 * UEditor Plus 工具栏图标运行时
 * 读取后端 config/ueditor-icons.php 下发的 toolbarIcons，为内置与自定义按钮应用图标样式。
 * 本文件位于 resources/custom/，不会被 UEditor Plus 上游同步覆盖。
 */
(function (global) {
    'use strict';

    var UE = global.UE;
    if (!UE || typeof UE.getEditor !== 'function') {
        return;
    }

    function safeValue(value) {
        return String(value).replace(/["'<>;{}]/g, '');
    }

    function safeUrl(url) {
        var value = safeValue(url).trim();
        if (/^(https?:\/\/|\/)/i.test(value)) {
            return value;
        }
        return '';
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
})(window);
