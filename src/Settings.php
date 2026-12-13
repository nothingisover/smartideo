<?php

require_once __DIR__ . '/Messages.php';
require_once __DIR__ . '/Resolver.php';

class Typembed_Settings
{
    public static function fields()
    {
        $toggle = array('0' => 'off', '1' => 'on');
        $providers = Typembed_Resolver::providers();

        return array(
            'layout' => array('responsive', array('responsive' => 'responsive', 'fixed' => 'fixed')),
            'width' => array('100%', null),
            'height' => array('500px', null),
            'mobile_width' => array('100%', null),
            'mobile_height' => array('250px', null),
            'source_providers' => array(array(), array_combine($providers, $providers)),
            'tips_status' => array('0', $toggle),
            'tips_content' => array('', null),
            'tips_content_mobile' => array('', null),
            'youtube_nocookie' => array('0', $toggle),
        );
    }

    public static function localizedFields($locale)
    {
        $fields = array();
        foreach (self::fields() as $key => $field) {
            list($default, $choices) = $field;
            if ($choices !== null) {
                foreach ($choices as $value => $label) {
                    $choices[$value] = Typembed_Messages::text($label, $locale);
                }
            }
            $fields[$key] = array(
                Typembed_Messages::text($key, $locale),
                $default,
                $choices,
                Typembed_Messages::text($key . '_help', $locale),
            );
        }
        return $fields;
    }

    public static function normalize($stored, $cms)
    {
        $stored = is_array($stored) ? $stored : array();
        if ($cms === 'wordpress') {
            foreach (array('mobile_width' => 'width_mobile', 'mobile_height' => 'height_mobile') as $key => $old) {
                if (!isset($stored[$key]) && isset($stored[$old])) {
                    $stored[$key] = $stored[$old];
                }
            }
        }

        $fields = self::fields();
        $settings = array();
        foreach ($fields as $key => $field) {
            $settings[$key] = isset($stored[$key]) && is_scalar($stored[$key]) ? trim((string) $stored[$key]) : $field[0];
        }

        $settings['source_providers'] = self::sourceProviders($stored);
        foreach (array('tips_status', 'youtube_nocookie') as $key) {
            $settings[$key] = $settings[$key] === '1' ? '1' : '0';
        }
        foreach (array('width', 'height', 'mobile_width', 'mobile_height') as $key) {
            if (!self::isDimension($settings[$key])) {
                $settings[$key] = $fields[$key][0];
            } elseif (strtolower($settings[$key]) === 'auto') {
                $settings[$key] = 'auto';
            }
        }

        if (!in_array($settings['layout'], array('responsive', 'fixed'), true) || !isset($stored['layout'])) {
            if ($cms === 'wordpress') {
                $settings['layout'] = isset($stored['response']) && (string) $stored['response'] === '0'
                    ? 'fixed' : 'responsive';
            } elseif ((isset($stored['width']) || isset($stored['height'])) && self::customAspectRatio($settings) === null) {
                $settings['layout'] = 'fixed';
                $width = $settings['width'];
                $mobile = $settings['mobile_width'];
                if ($width !== 'auto' && $mobile !== 'auto' && $width !== $mobile) {
                    $settings['mobile_width'] = 'min(' . self::cssLength($width) . ', ' . self::cssLength($mobile) . ')';
                } elseif ($mobile === 'auto') {
                    $settings['mobile_width'] = $width;
                }
            } else {
                $settings['layout'] = 'responsive';
            }
        }
        return $settings;
    }

    public static function sourceProviders($settings)
    {
        $providers = Typembed_Resolver::providers();
        if (!array_key_exists('source_providers', $settings)) {
            return in_array($settings['jump_play'] ?? null, array('1', 1, true), true) ? $providers : array();
        }

        $selected = $settings['source_providers'];
        if (!is_array($selected)) {
            return array();
        }
        // Use the resolver's order and discard unknown, duplicate or malformed values.
        return array_values(array_filter($providers, function ($provider) use ($selected) {
            return in_array($provider, $selected, true);
        }));
    }

    public static function submittedSourceProviders($submitted)
    {
        if (array_key_exists('source_providers', $submitted)
            || ($submitted['source_providers_present'] ?? null) === '1') {
            // A rendered checkbox group submits no values when all boxes are clear.
            return self::sourceProviders(array('source_providers' => $submitted['source_providers'] ?? array()));
        }
        return isset($submitted['jump_play']) ? self::sourceProviders($submitted) : null;
    }

    public static function customAspectRatio($settings)
    {
        $width = $settings['width'];
        $height = $settings['height'];
        return is_numeric($width) && is_numeric($height) && $width > 0 && $height > 0
            ? $width . '/' . $height : null;
    }

    public static function cssLength($value)
    {
        return is_numeric($value) ? $value . 'px' : $value;
    }

    private static function isDimension($value)
    {
        $unit = 'px|em|rem|ex|ch|in|cm|mm|q|pt|pc|lh|rlh|[sld]?v(?:w|h|min|max)';
        $functions = 'calc|min|max|clamp';
        return preg_match('/^(?:\d+(?:\.\d+)?(?:%|' . $unit . ')?|auto)$/iD', $value)
            || preg_match('/^(?:' . $functions . ')\((?:' . $functions . '|' . $unit . '|[0-9.%+*\/(), \-])+\)$/iD', $value);
    }
}
