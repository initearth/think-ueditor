/*!
 * UEditor Plus 自定义工具栏按钮
 * 注册云上传按钮 fileCloud（前端按钮名统一小写为 filecloud），图标来自 config/ueditor.php 的 toolbar_icons。
 * 在 ueditor.all.js 之后、UE.getEditor() 之前引入；按钮名需同时加入 toolbars 与 toolbarShows。
 *
 * 点击行为：
 *   1. config/ueditor.php 的 file_cloud.url 非空且宿主页面已加载 layui 时，
 *      调用宿主全局 layer.open（也兼容 layui.layer.open）打开 iframe 窗口；
 *   2. url 为空或宿主未加载 layer 时，触发编辑器的 filecloud 事件，由宿主页面监听：
 *        ue.addListener('filecloud', function () { ... });
 */
(function (global) {
    'use strict';

    var UE = global.UE;
    if (!UE || typeof UE.registerUI !== 'function') {
        return;
    }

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
            if (url !== '' && /^(https?:\/\/|\/)/i.test(url)
                && layer && typeof layer.open === 'function') {
                layer.open({
                    type: 2,
                    title: title,
                    shadeClose: shadeClose,
                    shade: shade,
                    area: area,
                    content: url
                });
                return;
            }

            editor.fireEvent('filecloud');
        });

        return button;
    });
})(window);
