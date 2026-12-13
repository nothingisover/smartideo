# Typembed

[English](readme.txt) · [简体中文](README.zh-CN.md) · 繁體中文

[在 Typer 網誌查看 Typembed 公告和更新](https://7yper.com/tag/Typembed/)

Typembed 為 Typecho 和 WordPress 文章嵌入影片與音訊播放器。在編輯器中將媒體播放頁的完整連結貼在單獨一行即可。兩個版本共用連結解析器、播放器與設定。

在 WordPress 區塊編輯器（6.3 或更新版本）中，插入「Typembed」區塊，貼上媒體連結後選擇「載入預覽」。已發布的區塊會跟隨外掛設定，停用外掛後仍可點擊原始連結。

## 安裝與升級

| 平台 | 安裝 | 升級 |
| --- | --- | --- |
| Typecho | 從 [GitHub Releases](https://github.com/nothingisover/typembed/releases) 下載 `Typembed.zip`，將解壓縮後的 `Typembed` 資料夾放到 `usr/plugins/`，接著在後台啟用外掛。 | 取代原有的 `usr/plugins/Typembed/` 資料夾。外掛會自動讀取既有設定。 |
| WordPress | 從外掛目錄安裝 [Typembed](https://wordpress.org/plugins/smartideo/)，或上傳 `smartideo.zip`，接著啟用外掛。 | 在 WordPress 後台更新現有的 Smartideo 外掛。目錄代稱沿用 `smartideo`，因此會繼續使用原本的更新管道與設定。 |

## 支援的媒體平台

- **影片與直播**包括 YouTube（含 `youtu.be`）、嗶哩嗶哩、Dailymotion、抖音、優酷、騰訊影片、搜狐影片、AcFun、56 影片、Vimeo、TikTok 和 Twitch。
- **音樂與 Podcast** 包括網易雲音樂、QQ 音樂、Spotify、SoundCloud 和 Apple Music。

請使用完整的分享連結。Spotify 支援單曲、專輯、播放清單、藝人、Podcast 單集和節目。SoundCloud 支援曲目和播放清單。Apple Music 支援單曲、專輯和播放清單，試聽由平台提供。

抖音和 TikTok 使用直向播放器。Vimeo 的非公開影片連結應保留分享雜湊。Twitch 支援直播頻道、過往直播和剪輯，並使用網站網域產生播放器。內容欄寬度小於 400px 時會顯示原網站連結。正式網站嵌入 Twitch 需要 HTTPS。

## 播放器設定

- 可選擇響應式版面或固定尺寸，並分別設定桌面與行動裝置的寬度和高度。
- 勾選「於原網站播放」中的平台後，對應的媒體會在原網站開啟。音樂連結在此模式下會顯示為精簡的收聽卡片。升級時，舊版總開關會對應到全選或全部取消勾選。
- 可分別設定桌面與行動裝置的播放提示，並可啟用 YouTube 加強隱私權模式。

Typembed 提供英文、簡體中文和繁體中文。Typecho 跟隨網站語言，網站未設定語言時使用簡體中文。WordPress 前台跟隨網站語言，後台跟隨目前使用者的語言設定。自訂播放提示會依原文儲存。

## 建置與測試

共用的解析器、播放器與設定位於 `src/`，兩套 CMS 的轉接層位於 `platforms/`。兩個安裝套件的功能說明與目前版本的更新記錄也共用 `platforms/` 的文字。

```sh
sh scripts/build.sh typecho dist
sh scripts/build.sh wordpress dist
```

ZIP 檔案和解壓縮後的資料夾會寫入 `dist/`。WordPress 版本使用 Python 3 從 `src/messages.json` 產生翻譯檔案。

```sh
php tests/player.php
php tests/resolve.php
php tests/typecho.php
php tests/wordpress.php
sh tests/packages.sh
```

## 發布

1. 從 Typembed 的發布標籤建置兩個安裝套件，將 `Typembed.zip` 附加至 GitHub Release。
2. 將 `dist/smartideo/` 的內容同步至既有的 Smartideo 儲存庫，保留發布工作流程，移除已被取代的播放器 CSS 和 JavaScript，並記錄 Typembed 的來源標籤或提交。
3. 對照同步後的檔案和安裝套件，檢查版本標頭與穩定版本標籤。對應的 Smartideo 發布標籤會觸發原有的 WordPress.org 部署工作流程。

## 開放原始碼授權

Typembed 依 GNU 通用公共授權條款第 2 版或後續版本（`GPL-2.0-or-later`）散布。詳見 [LICENSE](LICENSE)。
