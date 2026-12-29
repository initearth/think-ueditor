# 安装与发布

## 安装

```bash
composer require initearth/think-ueditor
```

安装后 ThinkPHP 会自动完成：

- 服务注册：`extra.think.services`（注册配置服务与 `ueditor:publish` 命令）
- 配置复制：`extra.think.config`，生成 `config/ueditor.php`（已存在则不覆盖）
- 配置接口路由：默认 `/ueditor/server`，仅响应 `action=config`，不处理上传
- 依赖的 `initearth/think-response` 自动注册统一响应服务（不会接管宿主异常处理器）

上传接口请复制 `examples/` 中的参考实现到应用。

## 发布静态资源

```bash
php think ueditor:publish
```

默认发布到 `public/component/ueditor`。可用选项：

| 选项 | 说明 |
| --- | --- |
| `--force`, `-f` | 覆盖已有文件，并清理上游已移除的过期文件与空目录 |
| `--target`, `-t` | 指定其他发布目标目录 |

升级包之后重新发布并覆盖：

```bash
composer update initearth/think-ueditor
php think ueditor:publish --force
```

不要直接修改包内 `resources/assets/ueditor`，自动同步会覆盖。

## 开发检查

```bash
composer install
composer check
```

`composer check` 依次执行 `composer validate --strict`、PHPUnit 测试与 PHPStan（level 8）静态分析；测试同时覆盖 `Publish` 命令与 `examples/` 中的上传接口实现。
