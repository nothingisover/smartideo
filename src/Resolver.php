<?php

/**
 * Recognizes media URLs and builds player URLs without CMS dependencies.
 */
class Typembed_Resolver
{
    // This order also determines the order of WordPress's native handlers.
    private static $patterns = array(
        'youtube' => '~^https?://(?:www\.youtube\.com/watch\?(?:[^#&]+&)*v=|youtu\.be/)(?<video_id>[a-z0-9_=\-]+)(?=$|[/?&#])~i',
        'b23' => '~^https?://b23\.tv/(BV[a-z0-9]+|av\d+)(?=$|[/?#])~i',
        'bilibili' => '~^https?://www\.bilibili\.com/video/(?:av(?=\d+(?:$|[/?#]))|BV)(?:(?<video_id1>[a-z0-9_\-]+)/(?:index_|#page=)(?<video_id2>\d+)(?=$|[/?#]|\.(?:html)(?:$|[/?#]))|(?<video_id>[a-z0-9_\-]+)(?=$|[/?#]))~i',
        'douyin' => '~^https?://www\.douyin\.com/(?:[a-z]+\?(?:[^#&]+&)*modal_id=(?<video_id>\d+)|video/(?<video_id2>\d+))(?=$|[/?&#])~i',
        'youku' => '~^https?://v\.youku\.com/(?:v_show/id_(?<video_id1>[a-z0-9_=\-]+)(?:\.html)?|video\?(?:[^#&]+&)*vid=(?<video_id2>[a-z0-9_=\-]+))(?=$|[/?&#])~i',
        'qq' => '~^https?://v\.qq\.com/(?:[a-z0-9_./\-]+\?(?:[^#&]+&)*vid=(?<video_id1>[a-z0-9_=\-]+)|[a-z0-9/]+/(?<video_id2>[a-z0-9_=\-]+)(?:\.html)?)(?=$|[/?&#])~i',
        'sohu' => '~^https?://my\.tv\.sohu\.com/(?:pl|us)/\d+/(?<video_id>\d+)(?=$|[/?#]|\.(?:shtml|html)(?:$|[/?#]))~i',
        'acfun' => '~^https?://www\.acfun\.(?:tv|cn)/v/ac(?<video_id>\d+)(?=$|[/?#])~i',
        '56' => '~^https?://(?:www\.)?56\.com/[a-z0-9]+/(?:play_album-aid-\d+_vid-(?<video_id1>[a-z0-9_=\-]+)|v_(?<video_id2>[a-z0-9_=\-]+))(?=$|[/?#]|\.html(?:$|[/?#]))~i',
        'music163' => '~^https?://music\.163\.com/(?:#/)?song(?:\?(?:[^#&]+&)*id=(?<video_id>\d+)|/(?<video_id2>\d+))(?=$|[/?&#])~i',
        'musicqq' => '~^https?://y\.qq\.com/n/(?:ryqq|yqq)/(?:songDetail|song)/(?<video_id>\d+)(?:\.html)?(?=$|[/?#])~i',
        'dailymotion' => '~^https?://www\.dailymotion\.com/video/(?<video_id>[a-z0-9_=\-]+)(?=$|[/?#])~i',
        'spotify' => '~^https?://open\.spotify\.com/(?:intl-[a-z]{2}(?:-[a-z]{2})?/)?(?:embed/)?(?<kind>track|album|playlist|artist|episode|show)/(?<video_id>[a-z0-9]{22})/?(?=$|[?#])~i',
        'vimeo' => '~^https?://(?:(?:www\.)?vimeo\.com/|player\.vimeo\.com/video/)(?<video_id>\d+)(?:/(?<hash>[a-z0-9]+))?/?(?=$|[?#])~i',
        'soundcloud' => '~^https?://(?:(?:www|m)\.)?soundcloud\.com/(?<artist>[a-z0-9_-]+)/(?:(?<set>sets)/)?(?<slug>[a-z0-9_-]+)/?(?=$|[?#])~i',
        'applemusic' => '~^https?://(?:embed\.)?music\.apple\.com/(?<path>[a-z]{2}/(?<kind>album|song|playlist)/(?:[a-z0-9%._-]+/)?(?<video_id>pl\.[a-z0-9-]+|\d+))/?(?=$|[?#])~i',
        'tiktok' => '~^https?://(?:www\.)?tiktok\.com/(?:@[a-z0-9_.-]+/(?:video|photo)|player/v1)/(?<video_id>\d+)/?(?=$|[?#])~i',
        'twitch' => '~^https?://(?:(?:www\.)?twitch\.tv/(?:videos/(?<vod>\d+)|[a-z0-9_]+/clip/(?<channel_clip>[a-z0-9_-]+)|(?<channel>[a-z0-9_]+))|clips\.twitch\.tv/(?<clip>[a-z0-9_-]+))/?(?=$|[?#])~i',
    );

    public static function providers()
    {
        $providers = self::$patterns;
        unset($providers['b23']); // b23.tv resolves to Bilibili.
        return array_map('strval', array_keys($providers));
    }

    public static function wordpressHandlers()
    {
        $handlers = array();
        foreach (self::$patterns as $provider => $pattern) {
            // Match shortcode padding without including it in the legacy captures.
            $pattern = str_replace('$', '[ \t\r\n]*$', $pattern);
            $handlers['smartideo_' . $provider] = substr($pattern, 0, 2) . '[ \t\r\n]*' . substr($pattern, 2);
        }
        return $handlers;
    }

    public static function resolve($url, $platform, $options = array(), $siteUrl = null)
    {
        if (!is_string($url)) {
            return null;
        }
        $url = trim($url, " \t\r\n");
        if (preg_match('/[\x00-\x20\x7F]/', $url)) {
            return null;
        }

        // Keep the CMS argument for callers of the existing resolver interface.
        foreach (self::$patterns as $provider => $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return self::player((string) $provider, $matches, $url, $options, $siteUrl);
            }
        }
        return null;
    }

    private static function player($provider, $matches, $source, $options, $siteUrl)
    {
        $scheme = 'https://';
        $type = 'video';

        switch ($provider) {
            case 'b23':
            case 'bilibili':
                if ($provider === 'b23') {
                    $id = $matches[1];
                    $page = 1;
                } else {
                    $id = self::capture($matches, 'video_id1', 'video_id');
                    $id = (stripos($matches[0], '/video/av') !== false ? 'av' : 'BV') . $id;
                    $page = isset($matches['video_id2']) ? max(1, (int) $matches['video_id2']) : 1;
                    $query = parse_url($source, PHP_URL_QUERY);
                    if (!empty($query) && preg_match('/(?:^|&)p=(\d+)(?:&|$)/', $query, $part)) {
                        $page = max(1, (int) $part[1]);
                    }
                }
                $isAv = strncasecmp($id, 'av', 2) === 0;
                $aid = $isAv ? substr($id, 2) : '0';
                $bvid = $isAv ? '' : 'BV' . substr($id, 2);
                $url = "https://player.bilibili.com/player.html?aid={$aid}&bvid={$bvid}&page={$page}&autoplay=0";
                $provider = 'bilibili';
                break;
            case 'youtube':
                $host = !empty($options['youtube_nocookie']) ? 'www.youtube-nocookie.com' : 'www.youtube.com';
                $url = $scheme . $host . '/embed/' . $matches['video_id'];
                break;
            case 'douyin':
                $id = self::capture($matches, 'video_id', 'video_id2');
                $url = $scheme . 'open.douyin.com/player/video?vid=' . $id . '&autoplay=0';
                break;
            case 'youku':
                $id = self::capture($matches, 'video_id1', 'video_id2');
                $url = $scheme . 'player.youku.com/embed/' . $id;
                break;
            case 'qq':
                $id = self::capture($matches, 'video_id1', 'video_id2');
                $url = $scheme . 'v.qq.com/iframe/player.html?vid=' . $id . '&auto=0';
                break;
            case 'sohu':
                $url = $scheme . 'tv.sohu.com/upload/static/share/share_play.html#' . $matches['video_id'] . '_0_0_9001_0';
                break;
            case 'acfun':
                $url = 'https://www.acfun.cn/player/ac' . $matches['video_id'];
                break;
            case '56':
                $id = self::capture($matches, 'video_id1', 'video_id2');
                $url = $scheme . 'www.56.com/iframe/' . $id;
                break;
            case 'music163':
                $type = 'music';
                $id = self::capture($matches, 'video_id', 'video_id2');
                $url = $scheme . 'music.163.com/outchain/player?type=2&id=' . $id . '&auto=0&height=90';
                break;
            case 'musicqq':
                $type = 'music';
                $url = $scheme . 'i.y.qq.com/n2/m/outchain/player/index.html?songid=' . $matches['video_id'] . '&songtype=0';
                break;
            case 'dailymotion':
                $url = 'https://www.dailymotion.com/embed/video/' . $matches['video_id'];
                break;
            case 'spotify':
                $kind = strtolower($matches['kind']);
                return array(
                    'provider' => $provider,
                    'embed_url' => $scheme . 'open.spotify.com/embed/' . $kind . '/' . $matches['video_id'],
                    'media_type' => 'music',
                    'height' => in_array($kind, array('track', 'episode'), true) ? '152px' : '352px',
                );
            case 'vimeo':
                $hash = !empty($matches['hash']) ? $matches['hash'] : self::queryValue($source, 'h', '[a-zA-Z0-9]+');
                $url = $scheme . 'player.vimeo.com/video/' . $matches['video_id'] . ($hash === '' ? '' : '?h=' . $hash);
                break;
            case 'soundcloud':
                $set = !empty($matches['set']);
                if (in_array(strtolower($matches['artist']), array('charts', 'discover', 'search', 'you', 'upload', 'settings', 'pages', 'stations', 'tags'), true)) {
                    return null;
                }
                $share = $scheme . 'soundcloud.com/' . $matches['artist'] . '/' . ($set ? 'sets/' : '') . $matches['slug'];
                return array(
                    'provider' => $provider,
                    'embed_url' => $scheme . 'w.soundcloud.com/player/?url=' . rawurlencode($share) . '&auto_play=false',
                    'media_type' => 'music',
                    'height' => $set ? '450px' : '166px',
                );
            case 'applemusic':
                $kind = strtolower($matches['kind']);
                if (($kind === 'playlist') !== (stripos($matches['video_id'], 'pl.') === 0)) {
                    return null;
                }
                $track = $kind === 'album' ? self::queryValue($source, 'i', '\d+') : '';
                return array(
                    'provider' => $provider,
                    'embed_url' => $scheme . 'embed.music.apple.com/' . $matches['path'] . ($track === '' ? '' : '?i=' . $track),
                    'media_type' => 'music',
                    'height' => ($kind === 'song' || $track !== '') ? '175px' : '450px',
                );
            case 'tiktok':
                return array(
                    'provider' => $provider,
                    'embed_url' => $scheme . 'www.tiktok.com/player/v1/' . $matches['video_id'] . '?autoplay=0',
                    'media_type' => 'video',
                    'portrait' => array(325, 578),
                );
            case 'twitch':
                $url = self::twitchUrl($matches, $siteUrl);
                if ($url === null) {
                    return null;
                }
                break;
        }

        return array('provider' => $provider, 'embed_url' => $url, 'media_type' => $type);
    }

    private static function capture($matches, $primary, $fallback)
    {
        return isset($matches[$primary]) && $matches[$primary] !== '' ? $matches[$primary] : $matches[$fallback];
    }

    private static function queryValue($url, $key, $pattern)
    {
        $query = parse_url($url, PHP_URL_QUERY);
        return $query && preg_match('/(?:^|&)' . $key . '=(' . $pattern . ')(?:&|$)/', $query, $matches) ? $matches[1] : '';
    }

    private static function twitchUrl($matches, $siteUrl)
    {
        $host = is_string($siteUrl) ? parse_url($siteUrl, PHP_URL_HOST) : null;
        if (!$host || !preg_match('/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)*$/iD', $host)) {
            return null;
        }
        $channel = strtolower($matches['channel'] ?? '');
        if (in_array($channel, array('directory', 'downloads', 'search', 'settings', 'subscriptions', 'inventory', 'videos', 'clips', 'wallet'), true)) {
            return null;
        }
        $parent = '&parent=' . rawurlencode(strtolower($host)) . '&autoplay=false';
        $clip = !empty($matches['channel_clip']) ? $matches['channel_clip'] : ($matches['clip'] ?? '');
        if ($clip !== '') {
            return 'https://clips.twitch.tv/embed?clip=' . $clip . $parent;
        }
        $target = !empty($matches['vod']) ? 'video=v' . $matches['vod'] : 'channel=' . $channel;
        return 'https://player.twitch.tv/?' . $target . $parent;
    }
}
