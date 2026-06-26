# Addon 结构与初始化

## Main class

按照 Elementor 开发者文档的 addon main class 思路组织插件：

- 主类只负责基本兼容性检查、注册初始化 hook、加载组件。
- 使用单一入口，避免文件加载时执行重逻辑。
- 依赖 Elementor 的逻辑必须等 Elementor 初始化后再执行，常用入口是 `elementor/init`。
- 如果 Elementor 未安装、未启用或版本不满足要求，应给出明确的管理端提示，而不是 fatal。

## 兼容性检查

至少检查：

- Elementor 是否已加载。
- Elementor 版本是否满足本插件最低要求。
- PHP 和 WordPress 版本是否满足要求。
- 如果依赖 Elementor Pro，必须单独检测，不要假设所有站点都有 Pro。

## 命名与加载

- 使用清晰命名空间，避免污染全局命名空间。
- 类文件与类名保持可推导关系。
- 优先使用 autoload，不要到处 `require_once` 类文件。
- 一个 PHP 文件只放一个 class/interface/trait。
- 管理端、编辑器端、前台端逻辑分层，避免前台加载不必要的管理端代码。

## 与本项目通用插件 Skill 的关系

遇到以下事项时，回到 `.codex/skills/wp-plugin-development/`：

- 插件 header、activation/deactivation/uninstall。
- Settings API、options、自定义表、cron。
- 通用 WordPress 安全、SQL、Ajax、REST。
- 打包、构建、基本目录结构。

Elementor 专属注册、controls、widgets、editor hooks，再回到本 Skill。
