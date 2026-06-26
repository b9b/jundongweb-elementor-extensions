# AGENTS.md

## 项目定位

- 本项目是自用的 WordPress Elementor 扩展插件初始化框架。
- 当前插件名称为 `JunDongWeb Elementor Extensions`，主插件入口为 `src/jundongweb-elementor-extensions.php`。
- 当前 PHP 命名空间为 `JunDongWeb\ElementorExtensions`，函数前缀为 `jundongweb_ee`，常量前缀为 `JUNDONGWEB_EE`。
- 本项目不以提交 WordPress.org 插件目录为默认目标；除非用户明确要求，不要引入或执行 WordPress.org 发布审核流程。

## 交流与文档

- 与用户交流必须使用简体中文。
- 在当前项目创建或改写的任何 Markdown 说明必须使用简体中文。
- 任何需要安装的 Skill，如果用户没有特别说明，必须安装在当前项目，不要安装到全局。

## 必须优先使用的 Skill

- 通用 WordPress 插件开发任务必须先阅读并遵循 `.codex/skills/wp-plugin-development/SKILL.md`。
- Elementor addon、widget、control、editor hook、资源加载、Elementor AI 控件、Angie/MCP、页面数据或模板相关任务必须先阅读并遵循 `.codex/skills/elementor-addon-development/SKILL.md`。
- 通过 SSH/rsync 同步 WordPress 文件、主题、插件、内容产物或部署资产时，必须先阅读并遵循 `.codex/skills/wp-ssh-sync/SKILL.md`。
- 上游说明中如果出现 `skills/wp-plugin-development/...`，在本项目中按 `.codex/skills/wp-plugin-development/...` 解析。
- `wp-ssh-sync` 的脚本真实路径是 `.codex/skills/wp-ssh-sync/scripts/sync-directories.sh`。
- 本项目执行同步时不要直接调用 `.codex/skills/wp-ssh-sync/scripts/sync-directories.sh`；必须通过 `tools/wp-ssh-sync-with-version-bump.sh` 先更新版本号。
- 本项目当前只安装了 `wp-plugin-development`、`elementor-addon-development` 和 `wp-ssh-sync`；不要因为上游说明提到其他 Skill 就自动安装。

## Elementor 开发准则

- 开发本插件时必须遵循 Elementor 官方开发者文档推荐方式，优先参考：
  - `https://developers.elementor.com/docs/`
  - `https://github.com/elementor/elementor-developers-docs`
  - `https://github.com/elementor/elementor`
- 依赖 Elementor 的逻辑必须等 Elementor 可用后再执行，优先使用官方 hook 和公开 API。
- 插件必须保留 Elementor、WordPress、PHP 版本兼容性检查；依赖不满足时给出后台提示，不能 fatal。
- 不要默认直接写 `_elementor_data`、受保护 post meta、内部 REST 路由或未记录的数据结构。
- Widget/control 输出必须按上下文转义；读取用户输入时必须 sanitize/validate，涉及操作请求时必须同时检查 nonce 和 capability。

## Widget 与资源加载

- Widget 类放在 `src/includes/widgets/`，一个文件只放一个 class。
- 新增 widget 后，把完整类名加入 `src/includes/plugin.php` 的 `Plugin::WIDGET_CLASSES` 清单。
- Widget 名称使用项目前缀，例如 `jundongweb_ee_brand_card`；CSS class 和资源 handle 使用 `jundongweb-ee` 前缀。
- 前端资源只允许在插件层用 `wp_register_style()` / `wp_register_script()` 注册，不要在全站无条件 `wp_enqueue_style()` 或 `wp_enqueue_script()`。
- Widget 自身通过 Elementor 官方推荐的 `get_style_depends()` / `get_script_depends()` 返回已注册的资源 handle。这样页面未使用某个 widget 时，至少不会加载该 widget 的前端资源。
- 不要在 `render()` 中执行远程 HTTP 请求、慢查询或不可缓存的大计算。

## 插件标识修改工具

- 插件标识的当前来源真相记录在 `tools/plugin-identity.json`。
- 使用 `tools/rename-plugin-identifiers.py` 快速修改插件名称、text domain、命名空间、函数前缀、常量前缀、widget 分类、资源 handle 前缀和主插件文件名。
- 默认只 dry-run，不写文件；只有带 `--apply` 时才会实际修改。
- 查看当前标识：

```bash
python3 tools/rename-plugin-identifiers.py --show-current
```

- 示例：把框架改为新的插件标识，先预览：

```bash
python3 tools/rename-plugin-identifiers.py \
  --plugin-name "New Elementor Extensions" \
  --text-domain new-elementor-extensions \
  --php-namespace 'NewVendor\ElementorExtensions' \
  --php-package NewVendor_Elementor_Extensions \
  --function-prefix new_ee \
  --constant-prefix NEW_EE \
  --widget-category new-elementor \
  --asset-handle-prefix new-ee
```

- 确认 dry-run 输出符合预期后，再追加 `--apply` 执行真实修改。

## 版本号规则

- 插件版本号以主插件文件 header 的 `Version` 和对应版本常量为准，二者必须保持一致。
- 默认版本递增规则是更新最小位：`0.0.1` 更新到 `0.0.2`。
- 使用 `wp-ssh-sync` 执行同步之前，必须先更新插件版本号；本项目用 `tools/wp-ssh-sync-with-version-bump.sh` 作为唯一同步入口来强制执行该规则。
- 如果用户没有明确要求 `major` 或 `minor`，版本更新默认使用 `patch`。
- 单独预览版本更新：

```bash
python3 tools/bump-plugin-version.py
```

- 单独真实更新版本：

```bash
python3 tools/bump-plugin-version.py --apply
```

- 指定版本号：

```bash
python3 tools/bump-plugin-version.py --set-version 0.2.0 --apply
```

## 打包与 GitHub Release

- WordPress 插件安装包必须从 `src/` 构建，不要把 `.codex/`、`tools/`、`.github/`、`dist/` 或项目配置文件打进插件 zip。
- 使用 `tools/build-plugin-package.py` 构建 WordPress 可安装的 zip；zip 内必须有一个以 text domain 命名的顶层目录。
- 构建脚本会同时生成 `dist/SHA256SUMS`，用于校验 Release 资产。
- 本地构建：

```bash
python3 tools/build-plugin-package.py --clean
```

- GitHub Release 工作流位于 `.github/workflows/release.yml`。仓库推送 `v*` tag 时，工作流会校验 tag 版本与插件 header 版本一致，然后构建 zip 并发布到 GitHub Release。
- 发版前应先把插件版本更新到目标版本，例如 `0.2.0`，再创建并推送 `v0.2.0` tag。

## SSH 同步安全边界

- 使用 `wp-ssh-sync` 时，当前项目根目录是 `.env`、忽略规则、日志和临时文件的边界。
- 同步入口必须使用：

```bash
tools/wp-ssh-sync-with-version-bump.sh
```

- 当用户要求同步、部署、推送或更新 WordPress 文件到服务器时，直接执行真实同步，不需要先执行 dry-run，也不需要再次请求确认。
- 默认执行 `--apply --delete`，让远端目录严格跟随本地目录；只有用户明确要求保留远端多余文件时，才不要使用 `--delete`。
- `tools/wp-ssh-sync-with-version-bump.sh` 会先执行 patch 版本更新，即使后续同步是 dry-run；这是为了保证“每次使用 wp-ssh-sync 执行同步之前先更新版本号”的规则可机械执行。

## 修改后的验证

- PHP 语法检查：

```bash
find src -name '*.php' -print0 | xargs -0 -n1 php -l
```

- 插件入口检测：

```bash
node .codex/skills/wp-plugin-development/scripts/detect_plugins.mjs
```

- 标识修改工具 dry-run 检查：

```bash
python3 tools/rename-plugin-identifiers.py --plugin-name "New Elementor Extensions"
```

- 版本号工具 dry-run 检查：

```bash
python3 tools/bump-plugin-version.py
```

- 插件安装包构建：

```bash
python3 tools/build-plugin-package.py --clean
```
