# Elementor 数据与运维边界

## 默认不要直接写 Elementor 数据

Elementor 页面内容通常存储在 `_elementor_data` 等 post meta 中，但直接修改这些字段很脆弱。默认优先使用：

- Elementor 官方 UI/API。
- 官方 WP-CLI 命令，例如 `wp elementor flush-css`、`wp elementor replace-urls`、`wp elementor library sync/import`、`wp elementor update db`。
- 稳定、公开、可验证的 WordPress API。

## 必须直接写入时

只有用户明确要求批量迁移、模板导入、页面 JSON 修补等任务时，才可考虑直接操作 Elementor JSON 或 post meta。

必须执行：

1. 读取原始数据并备份。
2. 使用 JSON parser 修改，禁止用脆弱字符串拼接改 JSON。
3. 确保 element id 唯一、层级结构合法、widget/container 类型正确。
4. 写回后设置必要 meta，例如 `_elementor_edit_mode=builder`。
5. 刷新 Elementor CSS 缓存。
6. 用前台页面或编辑器打开验证。

## REST 边界

- 不要依赖内部 `elementor/v1` REST 路由作为稳定写入接口。
- 受保护 underscore meta 通过 REST 写入常有权限和注册问题，不应作为默认方案。
- 如需为本插件开放 REST endpoint，按 WordPress REST API 安全规则实现自己的 namespace、schema 和 permission callback。

## 媒体与图片迁移

Elementor JSON 中图片可能引用 URL、attachment id、尺寸和 responsive 设置。不要声称“自动迁移图片”已经完成，除非实际实现了：

- 扫描 JSON 中的图片引用。
- 上传或匹配媒体库附件。
- 重写 attachment id、url 和尺寸字段。
- 验证前台渲染和编辑器可编辑性。
