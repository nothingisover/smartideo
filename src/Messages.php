<?php

class Typembed_Messages
{
    public static function typechoLocale($locale)
    {
        $locale = strtolower(str_replace('-', '_', trim((string) $locale)));
        if (in_array($locale, array('zh_tw', 'zh_hk', 'zh_mo', 'zh_hant'), true)) {
            return 'zh_TW';
        }
        if (in_array($locale, array('', 'zh', 'zh_cn', 'zh_sg', 'zh_hans'), true)) {
            return 'zh_CN';
        }
        return 'en_US';
    }

    public static function text($key, $locale)
    {
        if ($locale === null && function_exists('__')) {
            require_once dirname(__DIR__) . '/languages/strings.php';
            return typembed_wordpress_message($key);
        }

        static $messages;
        if ($messages === null) {
            $messages = json_decode(file_get_contents(__DIR__ . '/messages.json'), true);
        }

        $column = array('en_US' => 0, 'zh_CN' => 1, 'zh_TW' => 2);
        return $messages[$key][$column[$locale] ?? 0] ?? $key;
    }
}
