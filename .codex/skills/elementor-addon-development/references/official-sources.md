# 官方来源优先级

## 必须优先参考

- Elementor 开发者文档仓库：`https://github.com/elementor/elementor-developers-docs`
- Elementor 官方文档站：`https://developers.elementor.com/docs/`
- Elementor 主插件仓库：`https://github.com/elementor/elementor`
- Elementor 主仓库 AI 规则：
  - `https://github.com/elementor/elementor/blob/main/AGENTS.md`
  - `https://github.com/elementor/elementor/blob/main/.github/copilot-instructions.md`
  - `https://github.com/elementor/elementor/tree/main/.github/copilot-instructions`
- Angie SDK：
  - `https://github.com/elementor/angie-sdk`
  - `https://www.npmjs.com/package/@elementor/angie-sdk`

## 开发者文档常用目录

- Addons：`src/addons/`
  - 插件头、目录结构、命名空间、加载、初始化、兼容性、main class。
- Widgets：`src/widgets/`
  - 新增 widget、结构、信息、数据、controls、dependencies、rendering、optimization、output caching。
- Controls：`src/controls/`
  - 自定义 control 的结构、模板、值、设置、资源加载。
- Editor Controls：`src/editor-controls/`
  - 内置 control 类型、responsive、selectors、dynamic content、AI、frontend availability。
- Hooks：`src/hooks/`
  - `elementor/init`、`elementor/loaded`、widget categories、rendering、editor data 保存等。
- Data Structure：`src/data-structure/`
  - 页面内容、widget element、container element、repeaters、responsive data、global styles。

## 判断规则

- 官方文档和当前 Elementor 源码冲突时，以目标 Elementor 版本的源码和 changelog 为准。
- 社区 Skill、博客、旧教程只能作为灵感，不能覆盖官方文档。
- 任何使用内部类、私有模块、未记录 REST 路由或直接 post meta 写入的方案，都必须明确标注风险并给出更稳定的官方 API 方案。
