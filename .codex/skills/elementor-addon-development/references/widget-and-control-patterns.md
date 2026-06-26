# Widget 与 Control 开发规则

## Widget

开发 Elementor widget 时，优先查阅官方 `src/widgets/` 文档。实现时遵循：

- 继承官方推荐的 widget 基类。
- 明确定义 widget 名称、标题、图标、分类和关键字。
- 将 controls 注册放在官方生命周期方法中，不在构造或文件加载时做重逻辑。
- 渲染前读取 settings，按输出上下文转义。
- 不要在 `render()` 中执行慢查询、远程 HTTP 请求或不可缓存的大计算。
- JS template、PHP render、前台 handler 之间保持职责清晰。

## Controls

开发或使用 controls 时，优先查阅官方 `src/editor-controls/` 和 `src/controls/` 文档。

- 使用 Elementor 已有 control 类型，只有现有 control 无法表达交互时才创建自定义 control。
- control 名称、label、description 要让编辑器用户看得懂。
- responsive control 使用官方响应式规则和 `_tablet` / `_mobile` 数据形态。
- selectors 必须指向当前 widget 的稳定 wrapper，不要依赖脆弱的 DOM 层级。
- media、URL、WYSIWYG、code、repeater 等复杂 control 必须按官方数据结构读写。

## 资源加载

- 编辑器资源只在 Elementor 编辑器需要时加载。
- 前台资源只在 widget 实际渲染或官方推荐 hook 中加载。
- 使用 `get_script_depends()`、`get_style_depends()` 或官方推荐机制声明 widget 资源依赖。
- 不要在全站无条件 enqueue 大型 JS/CSS。

## 渲染安全

- 文本：`esc_html()` 或允许 HTML 时使用 `wp_kses_post()`。
- 属性：`esc_attr()`。
- URL：`esc_url()`。
- JSON / JS 数据：`wp_json_encode()`。
- 富文本允许范围必须明确，不要直接 echo 用户输入。
