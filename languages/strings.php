<?php

// Generated from src/messages.json. Edit the shared catalog.
function typembed_wordpress_message($key)
{
    switch ($key) {
        case 'settings_title':
            return __('Typembed Settings', 'smartideo');
        case 'block_description':
            return __('Embed a video or audio link with Typembed.', 'smartideo');
        case 'block_supported_platforms':
            return __('Supported platforms: %s', 'smartideo');
        case 'block_url':
            return __('Media URL', 'smartideo');
        case 'block_invalid':
            return __('This link is not supported by Typembed.', 'smartideo');
        case 'block_preview':
            return __('Load Preview', 'smartideo');
        case 'block_hide_preview':
            return __('Hide Preview', 'smartideo');
        case 'block_retry':
            return __('Retry', 'smartideo');
        case 'block_error':
            return __('Could not load the preview. Please try again.', 'smartideo');
        case 'block_embed_mode':
            return __('Embedded Player', 'smartideo');
        case 'plugin_description':
            return __('Embed video and music players in WordPress posts with Typembed.', 'smartideo');
        case 'layout':
            return __('Player Layout', 'smartideo');
        case 'layout_help':
            return __('Fixed size uses the dimensions below. Responsive players use 16:9 by default, or the ratio of the desktop dimensions when both are unitless numbers.', 'smartideo');
        case 'responsive':
            return __('Responsive', 'smartideo');
        case 'fixed':
            return __('Fixed Size', 'smartideo');
        case 'off':
            return __('Off', 'smartideo');
        case 'on':
            return __('On', 'smartideo');
        case 'width':
            return __('Desktop Width', 'smartideo');
        case 'width_help':
            return __('For example: 800, 800px, or 100%.', 'smartideo');
        case 'height':
            return __('Desktop Height', 'smartideo');
        case 'height_help':
            return __('Used for fixed sizes and custom aspect ratios.', 'smartideo');
        case 'mobile_width':
            return __('Mobile Width', 'smartideo');
        case 'mobile_width_help':
            return __('Used when the viewport is 768px wide or less.', 'smartideo');
        case 'mobile_height':
            return __('Mobile Height', 'smartideo');
        case 'mobile_height_help':
            return __('Sets the height in fixed mode and the maximum height when using a custom aspect ratio.', 'smartideo');
        case 'source_providers':
            return __('Play on Original Site', 'smartideo');
        case 'source_providers_help':
            return __('Select platforms to open on their original sites. Unselected platforms use embedded players.', 'smartideo');
        case 'tips_status':
            return __('Playback Tips', 'smartideo');
        case 'tips_status_help':
            return __('Show the device-specific tip below the player or the link to the original site.', 'smartideo');
        case 'tips_content':
            return __('Desktop Tip', 'smartideo');
        case 'tips_content_help':
            return __('Optional. Clicking the tip opens the original site.', 'smartideo');
        case 'tips_content_mobile':
            return __('Mobile Tip', 'smartideo');
        case 'tips_content_mobile_help':
            return __('Optional. Shown when the viewport is 768px wide or less.', 'smartideo');
        case 'youtube_nocookie':
            return __('YouTube Privacy-Enhanced Mode', 'smartideo');
        case 'youtube_nocookie_help':
            return __('Use youtube-nocookie.com when enabled.', 'smartideo');
        case 'invalid_setting':
            return __('Choose a valid setting.', 'smartideo');
        case 'save_error':
            return __('Could not save the player settings.', 'smartideo');
        case 'save_retry':
            return __('Could not save settings. Please try again.', 'smartideo');
        case 'permission_denied':
            return __('You do not have permission to change these settings.', 'smartideo');
        case 'save':
            return __('Save', 'smartideo');
        case 'play_original':
            return __('Watch on the original site', 'smartideo');
        case 'listen_original':
            return __('Listen on the original site', 'smartideo');
        case 'player_title':
            /* translators: %s: Name of the media provider. */
            return __('%s player', 'smartideo');
        case 'youtube':
            return __('YouTube', 'smartideo');
        case 'bilibili':
            return __('Bilibili', 'smartideo');
        case 'dailymotion':
            return __('Dailymotion', 'smartideo');
        case 'douyin':
            return __('Douyin', 'smartideo');
        case 'youku':
            return __('Youku', 'smartideo');
        case 'qq':
            return __('Tencent Video', 'smartideo');
        case 'sohu':
            return __('Sohu Video', 'smartideo');
        case 'acfun':
            return __('AcFun', 'smartideo');
        case '56':
            return __('56 Video', 'smartideo');
        case 'music163':
            return __('NetEase Cloud Music', 'smartideo');
        case 'musicqq':
            return __('QQ Music', 'smartideo');
        case 'spotify':
            return __('Spotify', 'smartideo');
        case 'vimeo':
            return __('Vimeo', 'smartideo');
        case 'soundcloud':
            return __('SoundCloud', 'smartideo');
        case 'applemusic':
            return __('Apple Music', 'smartideo');
        case 'tiktok':
            return __('TikTok', 'smartideo');
        case 'twitch':
            return __('Twitch', 'smartideo');
        default:
            return $key;
    }
}
