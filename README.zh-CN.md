# Typembed

[English](readme.txt) · 简体中文 · [繁體中文](README.zh-TW.md)

[在 Typer 博客查看 Typembed 公告和更新](https://7yper.com/tag/Typembed/)

Typembed 为 Typecho 和 WordPress 文章嵌入视频和音频播放器。在编辑器里单独一行粘贴媒体播放页的完整链接即可。两个版本共用链接解析器、播放器和设置。

在 WordPress 区块编辑器（6.3 或更高版本）中，插入「Typembed」区块，粘贴媒体链接后选择「加载预览」。已发布的区块跟随插件设置，停用插件后仍可点击原链接。

## 安装与升级

| 平台 | 安装 | 升级 |
| --- | --- | --- |
| Typecho | 从 [GitHub Releases](https://github.com/nothingisover/typembed/releases) 下载 `Typembed.zip`，将解压得到的 `Typembed` 目录放进 `usr/plugins/`，然后在后台启用插件。 | 替换原有的 `usr/plugins/Typembed/` 目录。插件会自动读取已有设置。 |
| WordPress | 从插件目录安装 [Typembed](https://wordpress.org/plugins/smartideo/)，或上传 `smartideo.zip`，然后启用插件。 | 在 WordPress 后台更新现有 Smartideo 插件。目录标识沿用 `smartideo`，因此仍使用原有更新渠道和设置。 |

## 支持的媒体平台

- **视频和直播**包括 YouTube（含 `youtu.be`）、哔哩哔哩、Dailymotion、抖音、优酷、腾讯视频、搜狐视频、AcFun、56 视频、Vimeo、TikTok 和 Twitch。
- **音乐和播客**包括网易云音乐、QQ 音乐、Spotify、SoundCloud 和 Apple Music。

请使用完整的分享链接。Spotify 支持单曲、专辑、歌单、艺人、单集播客和播客节目。SoundCloud 支持曲目和播放列表。Apple Music 支持单曲、专辑和歌单，试听由平台提供。

抖音和 TikTok 使用竖屏播放器。Vimeo 的非公开视频链接应保留分享哈希。Twitch 支持直播频道、回放和剪辑，并使用站点域名生成播放器。内容栏宽度小于 400px 时会显示源站链接。正式站嵌入 Twitch 需要 HTTPS。

## 播放器设置

- 可选择响应式或固定尺寸布局，并分别设置桌面和移动端宽高。
- 勾选「源站播放」中的平台后，相应的媒体会在源站打开。音乐链接在此模式下显示为紧凑的收听卡片。升级时，旧版总开关会映射为全选或全不选。
- 可分别设置桌面和移动端播放提示，并可开启 YouTube 隐私增强模式。

Typembed 提供英文、简体中文和繁体中文。Typecho 跟随站点语言，站点未设语言时使用简体中文。WordPress 前台跟随站点语言，后台跟随当前用户的语言设置。自定义播放提示按原文保存。

## 构建与测试

共享解析器、播放器和设置位于 `src/`，两套 CMS 适配层位于 `platforms/`。两个安装包的功能介绍和当前版本更新记录也共用 `platforms/` 中的文案。

```sh
sh scripts/build.sh typecho dist
sh scripts/build.sh wordpress dist
```

ZIP 和对应的解压目录都位于 `dist/`。WordPress 构建使用 Python 3 从 `src/messages.json` 生成翻译文件。

```sh
php tests/player.php
php tests/resolve.php
php tests/typecho.php
php tests/wordpress.php
sh tests/packages.sh
```

## 发布

1. 从 Typembed 的发行标签构建两个安装包，将 `Typembed.zip` 附到 GitHub Release。
2. 将 `dist/smartideo/` 的内容同步到现有 Smartideo 仓库，保留发布工作流，移除已被替代的播放器 CSS 和 JavaScript，并记录 Typembed 的来源标签或提交。
3. 对照同步后的文件和安装包，核对版本头及稳定版本标签。对应的 Smartideo 发行标签会触发原有的 WordPress.org 发布工作流。

## 开源协议

Typembed 按 GNU 通用公共许可证第 2 版或后续版本（`GPL-2.0-or-later`）分发。详见 [LICENSE](LICENSE)。
