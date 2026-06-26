---
name: wp-ssh-sync
description: 根据目标项目的本地配置和 SSH 凭据协调 WordPress SSH 同步流程。用于用户要求通过 SSH 和项目内目录映射同步 WordPress 文件、主题、插件、内容产物或部署资产的场景。
---

# wp-ssh-sync

基于目标项目 `.env` 中的目录映射执行 WordPress SSH 同步任务。

## 当前项目覆盖规则

如果目标项目中存在 `tools/wp-ssh-sync-with-version-bump.sh`，必须优先使用该项目入口，不要直接调用 `scripts/sync-directories.sh`。该入口会先执行插件版本号更新，再调用本 Skill 的目录同步脚本。

本项目版本号默认递增最小位，例如 `0.0.1` 更新为 `0.0.2`。除非用户明确要求 `major`、`minor` 或指定版本号，否则同步前版本更新使用 patch 规则。

## 执行规则

- 将目标项目根目录作为凭据、状态、日志、临时文件和生成产物的边界。
- 除非用户明确提供其他安全来源，否则只从目标项目的 `.env` 文件读取连接配置。
- 只使用基于 SSH 的操作。不要发明 REST API、浏览器自动化或后台面板形式的回退路径。
- 真实同步必须使用确定性的内置脚本。通用目录同步入口是 `scripts/sync-directories.sh`；如果目标项目提供了版本更新 wrapper，则以项目 wrapper 为实际入口。
- 当用户要求同步、部署、推送或更新 WordPress 文件到服务器时，直接执行真实同步，不需要先执行 dry-run，也不需要再次请求确认。
- 真实同步默认带 `--delete`，让远端目录严格跟随本地目录；只有用户明确要求保留远端多余文件时，才不要使用 `--delete`。
- 修改远端数据前，简要说明源目录、目标目录、同步方向，以及本次会执行真实同步和默认删除远端多余文件。
- 目录同步时，按顺序读取 `SYNC_MAP_1`、`SYNC_MAP_2`、`SYNC_MAP_3` 等编号映射。每个值必须使用 `local_dir:remote_dir` 格式；本地路径相对目标项目根目录，远端路径相对 `WP_PATH`；任一侧开头的 `/` 仍表示对应根目录下的路径，不表示本机或服务器系统根目录。
- 默认读取目标项目根目录的 `.wp-ssh-sync.ignore` 作为忽略规则文件；如 `.env` 配置了 `SYNC_IGNORE_FILE` 或命令行传入 `--ignore-file`，使用对应文件。忽略规则交给 `rsync --exclude-from` 处理。
- 必要凭据和配置缺失时停止；不要改用 REST API、浏览器后台或其他非 SSH 路径。

## 目标项目配置

至少验证目标项目 `.env` 中的这些配置：

```bash
SSH_HOST=example.com
SSH_PORT=22
SSH_USER=deploy
SSH_KEY_PATH=/Users/you/.ssh/id_ed25519
WP_PATH=/www/wwwroot/example.com
SYNC_MAP_1=/theme1:/theme1
# SYNC_MAP_2=/plugins/my-plugin:/wp-content/plugins/my-plugin
SYNC_IGNORE_FILE=.wp-ssh-sync.ignore
```

## 命令

仅在用户明确要求预演或检查时执行 dry-run：

```bash
scripts/sync-directories.sh --project-root /path/to/target-project
```

当前项目应改用带版本更新的入口执行 dry-run：

```bash
tools/wp-ssh-sync-with-version-bump.sh
```

用户要求同步时，默认直接执行真实同步并删除远端多余文件：

```bash
scripts/sync-directories.sh --project-root /path/to/target-project --apply --delete
```

当前项目应改用带版本更新的入口执行真实同步：

```bash
tools/wp-ssh-sync-with-version-bump.sh --apply --delete
```
