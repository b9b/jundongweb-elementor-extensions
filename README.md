# Jundongweb Elementor Extensions

这是一个 WordPress Elementor 扩展插件的基础框架，按 WordPress 插件规范与 Elementor addon 结构组织。

## 常用命令

预览默认 patch 版本更新：

```bash
python3 tools/bump-plugin-version.py
```

执行默认 patch 版本更新：

```bash
python3 tools/bump-plugin-version.py --apply
```

构建 WordPress 可安装插件包：

```bash
python3 tools/build-plugin-package.py --clean
```

生成的安装包位于 `dist/`，zip 内会包含以 text domain 命名的插件目录。

## GitHub Release

`.github/workflows/release.yml` 会在推送 `v*` tag 时构建插件 zip，并发布到 GitHub Release。发版前先把插件版本更新到目标版本，例如：

```bash
python3 tools/bump-plugin-version.py --set-version 0.2.0 --apply
git tag v0.2.0
git push origin v0.2.0
```
