# 配置

配置文件位于 `config/ueditor.php`，每个配置项均有中文说明。

## 常用配置

| 配置 | 说明 |
| --- | --- |
| `enable` | 是否启用后端接口，默认 `true` |
| `route` | 后端接口地址，默认 `/ueditor/server`，留空则不注册路由 |
| `middleware` | 接口路由中间件，用于登录鉴权 |
| `auth` | 授权回调，对除 `config` 之外的所有 action 生效，必须返回 `true` 才放行 |
| `upload_handler` | 自定义上传处理器，统一处理文件与涂鸦 |
| `storage.root` | 存储根目录，留空为 `public/storage` |
| `storage.url` | 资源访问 URL 前缀，默认 `/storage` |
| `storage.date_format` | 按日期分目录的格式，默认 `Ymd` |
| `image.allow_exts` | 图片允许的扩展名 |
| `image.max_size` | 图片最大字节数 |
| `catcher.enable` | 是否开启远程图片抓取，默认关闭 |
| `manager.image.list_size` | 图片列表默认每页条数，请求 `size` 限制在 1~100 |
| `toolbar_shows` | 工具栏显示项，经 `config` 接口下发为 `toolbarShows` |
| `shortcut_menu_shows` | 右键菜单显示项，下发为 `shortcutMenuShows` |

## 嵌套配置递归合并

配置会与包内默认配置递归合并：关联数组逐键合并，列表（如 `allow_exts`）整体替换。因此只需覆盖需要调整的键，例如只修改 `manager.image.list_size` 不会影响 `manager.file`：

```php
return [
    'manager' => [
        'image' => ['list_size' => 50],
    ],
];
```

## 读取配置

```php
config('ueditor.image.max_size');
```
