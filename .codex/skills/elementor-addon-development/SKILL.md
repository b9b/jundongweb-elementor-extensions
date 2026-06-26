---
name: elementor-addon-development
description: "Use when developing this project's Elementor addon/plugin features: addon bootstrap, Elementor compatibility checks, widget classes, controls, editor-control AI options, hooks, assets, rendering, template/data handling, or Angie/MCP integration. Enforces official Elementor developer documentation and Elementor repository agent rules before writing or refactoring Elementor-specific code."
---

# Elementor Addon Development

## 核心原则

此 Skill 只处理 Elementor 特有开发规则。通用 WordPress 插件架构、安全、Settings API、cron、打包等事项，先读取并遵循 `.codex/skills/wp-plugin-development/`。

开发本项目的 Elementor 扩展时，必须优先遵循 Elementor 官方开发者文档和 Elementor 主仓库 AI 协作规则；不要凭记忆发明内部 API、私有 REST 路由或未验证的数据结构。

## 工作流程

1. 先判断任务类型：
   - 插件入口、兼容性、初始化、命名空间：读取 `references/official-sources.md` 和 `references/addon-patterns.md`。
   - Widget、Controls、渲染、资源依赖：读取 `references/official-sources.md` 和 `references/widget-and-control-patterns.md`。
   - Elementor AI 控件、Angie、MCP：读取 `references/official-sources.md` 和 `references/ai-and-angie.md`。
   - 需要修改 Elementor 页面数据、模板 JSON 或 `_elementor_data`：读取 `references/data-and-operations.md`。
2. 对照当前仓库已有结构，优先扩展现有模式；只有确实需要时才新增抽象。
3. 所有 Elementor 功能必须在 Elementor 可用后注册或执行，优先使用官方 hooks 和公开 API。
4. 输出 HTML、属性、URL、JSON、脚本数据时，按 WordPress/Elementor 安全规则转义；接收输入时做 nonce、capability、sanitize 和 validate。
5. 完成后运行当前仓库已有的检查命令；如果还没有测试环境，至少说明缺口，并给出可复现的手动验证路径。

## 禁止默认做法

- 不要默认直接写 `_elementor_data`、受保护 post meta 或内部 `elementor/v1` REST 路由。
- 不要为了让功能“跑起来”跳过 Elementor 是否安装、是否初始化、版本是否兼容的检查。
- 不要把 WordPress.org 插件目录发布审核当成默认目标；这是自用插件。
- 不要自动安装新的 Skill、npm 包、Composer 包或 Angie SDK，除非用户明确确认。

## 交付前检查

- Elementor 初始化顺序正确：依赖 Elementor 的代码挂在 `elementor/init` 或官方文档指定 hook 之后。
- Widget/control 命名、分类、依赖、渲染和资产加载符合官方文档。
- 管理端、编辑器端、前台端资源区分清楚，没有在不需要的页面全局加载重资源。
- 安全基线完成：ABSPATH guard、nonce、capability、sanitize、escape、`$wpdb->prepare()`。
- 如果通过 WP-CLI 修改 Elementor 数据，先备份，再写入，最后刷新 Elementor CSS 缓存。
