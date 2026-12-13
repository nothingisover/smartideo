=== Typembed ===
Contributors: Fens Liu
Tags: video, youtube, player, bilibili, tiktok, smartideo
Requires at least: 3.5.0
Tested up to: 7.2
Stable tag: 3.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Typembed embeds video and audio players in WordPress posts.

== Description ==

[简体中文](https://github.com/nothingisover/typembed/blob/HEAD/README.zh-CN.md) · [繁體中文](https://github.com/nothingisover/typembed/blob/HEAD/README.zh-TW.md)

The ZIP also includes `README.zh-CN.md` and `README.zh-TW.md` for offline reading.

Typembed embeds video and audio players in posts. Paste the full media page URL on its own line in the editor.

= Supported platforms =

- Video and live streams include YouTube, Bilibili, Dailymotion, Douyin, Youku, Tencent Video, Sohu Video, AcFun, 56 Video, Vimeo, TikTok, and Twitch.
- Music and podcasts include NetEase Cloud Music, QQ Music, Spotify, SoundCloud, and Apple Music.

Use full share URLs. Spotify supports tracks, albums, playlists, artists, podcast episodes, and shows. SoundCloud supports tracks and playlists. Apple Music supports songs, albums, and playlists. Preview availability depends on Apple Music.

Douyin and TikTok use portrait players. Keep the share hash for unlisted Vimeo videos. Playback follows Vimeo's privacy and domain restrictions. Twitch supports live channels, past broadcasts, and clips. Twitch embeds on public sites require HTTPS. The player falls back to an original-site link when the content column is narrower than 400px.

= Player settings =

- Choose a responsive or fixed-size layout and set desktop and mobile dimensions separately.
- Select providers under **Play on Original Site** to open their content on the original site. Other providers use embedded players. Music links in original-site mode use compact listening cards.
- Set separate desktop and mobile playback tips and optionally enable YouTube Privacy-Enhanced Mode.
- The settings screen and built-in playback messages support English, Simplified Chinese, and Traditional Chinese and follow the WordPress language settings.

Upgrades keep your settings and custom playback tips. The old global original-site switch maps to all or no platforms. The first save stores the platform selections.

= WordPress block editor =

On WordPress 6.3 or later, add a **Typembed** block, paste a media link, and select **Load Preview**. Published blocks follow the plugin settings. The original link stays clickable if you deactivate the plugin.

= Announcements =

[Typembed announcements and updates on the Typer blog](https://7yper.com/tag/Typembed/)

== Installation ==

1. Search for Typembed under Plugins in the WordPress dashboard, or upload `smartideo.zip`.
2. Activate Typembed.
3. Existing Smartideo installations can upgrade through their usual WordPress update channel. The plugin directory remains `smartideo`, and existing settings carry over.

== Changelog ==

= 3.0.0 =

- Unified the Typecho and WordPress editions under Typembed with shared URL resolution, player rendering, and settings. Existing settings carry over.
- Added Spotify, Vimeo, SoundCloud, Apple Music, TikTok, and Twitch. Both editions support the same platforms and URL formats.
- Added Dailymotion and `youtu.be` support to both editions, fixed `b23.tv` links containing a BV or AV identifier, and made the Douyin portrait player responsive.
- Added per-platform original-site playback and compact listening cards for music in original-site mode.
- Added English, Simplified Chinese, and Traditional Chinese interface translations that follow the CMS language settings.
- Unified transparent embed backgrounds, fixed player CSS in Typecho excerpts, and corrected the mobile width for NetEase Cloud Music.
- Renamed Smartideo to Typembed and kept the `smartideo` update channel.
- Added a dedicated Typembed block with on-demand previews for WordPress 6.3 and later.

For releases 1.0.0 through 2.9.0, see the [original Smartideo changelog in Simplified Chinese](https://github.com/nothingisover/typembed/blob/HEAD/platforms/wordpress/CHANGELOG.zh-CN.md). The ZIP also includes it as `CHANGELOG.zh-CN.md`.
