/*!
 * UEditor Plus 自定义工具栏按钮
 * 注册云上传按钮 fileCloud（前端按钮名统一小写为 filecloud），图标来自 config/ueditor.php 的 toolbar_icons。
 * 在 ueditor.all.js 之后、UE.getEditor() 之前引入；按钮名需同时加入 toolbars 与 toolbarShows。
 *
 * 点击行为：
 *   1. config/ueditor.php 的 file_cloud.url 非空时，弹出 iframe 对话框加载该地址；
 *   2. url 为空时，触发编辑器的 filecloud 事件，由宿主页面监听：
 *        ue.addListener('filecloud', function () { ... });
 */
(function (global) {
    'use strict';

    var UE = global.UE;
    if (!UE || typeof UE.registerUI !== 'function') {
        return;
    }

    UE.registerUI('filecloud', function (editor, uiName) {
        var opt = editor.options.fileCloud || {};
        var title = opt.title || '云上传';
        var url = typeof opt.url === 'string' ? opt.url.trim() : '';
        var width = Math.max(200, Math.min(1600, Number(opt.width) || 800));
        var height = Math.max(200, Math.min(1200, Number(opt.height) || 500));

        return new UE.ui.Button({
            name: uiName,
            title: title,
            showText: false,
            onclick: function () {
                if (url !== '' && /^(https?:\/\/|\/)/i.test(url)) {
                    new UE.ui.Dialog({
                        iframeUrl: editor.ui.mapUrl(url),
                        editor: editor,
                        name: uiName,
                        title: title,
                        className: 'edui-for-' + uiName,
                        cssRules: 'width:' + width + 'px;height:' + height + 'px;',
                        closeDialog: editor.getLang('closeDialog')
                    }).render();
                    return;
                }

                editor.fireEvent('filecloud');
            }
        });
    });
})(window);
