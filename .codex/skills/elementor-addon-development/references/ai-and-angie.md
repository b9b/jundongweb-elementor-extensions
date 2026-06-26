# Elementor AI、Angie 与 MCP

## Elementor Editor AI Controls

Elementor 开发者文档的 `src/editor-controls/ai.md` 说明了 control 的 `ai` 参数。开发 widget controls 时：

- text、textarea、WYSIWYG、code、media 等 control 可按官方文档启用或禁用 AI 按钮。
- ID、CSS class、selector、内部 key、精确配置值这类字段通常不应启用 AI。
- code control 需要明确 `language`，必要时通过 `ai.language` 覆盖 AI 生成类型。
- media control 的 AI 能力只适合受支持的图片场景，不要假设所有媒体类型都支持。

## Angie SDK

Angie SDK 是 Elementor 官方提供的 MCP SDK，用于让 WordPress 插件把能力暴露给 Angie AI Assistant。它不是 Codex/Claude Skill。

只有用户明确要求“接入 Angie / MCP / 让 Elementor AI 调用本插件能力”时，才考虑引入：

- npm 包：`@elementor/angie-sdk`
- 官方仓库：`https://github.com/elementor/angie-sdk`
- 官方示例：`https://github.com/elementor/angie-acf-mcp`

## Angie/MCP 设计边界

- MCP tool 必须代表真实用户意图，不要把内部实现细节暴露成工具。
- tool 名称、description、input schema 要清晰稳定。
- 所有写操作必须在 WordPress 后端做 nonce、capability、sanitize 和 validate。
- Angie 只是调用通道，不替代插件自身的权限控制。
- 前端 MCP server 可以调用插件 REST/Ajax 后端，但后端必须独立安全。
- 不要在未确认需求时安装 Angie SDK 或创建 MCP server。
