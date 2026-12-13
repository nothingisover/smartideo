<?php

if (!defined('ABSPATH')) {
    exit;
}

function typembed_register_media_block()
{
    wp_register_script(
        'typembed-media-editor',
        plugins_url('blocks/media/editor.js', SMARTIDEO_PATH . '/smartideo.php'),
        array('wp-api-fetch', 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-data', 'wp-element', 'wp-url'),
        SMARTIDEO_VERSION,
        true
    );

    register_block_type(__DIR__, array('render_callback' => 'typembed_render_media_block'));
    add_action('enqueue_block_editor_assets', 'typembed_media_editor_strings');
    add_action('rest_api_init', 'typembed_register_media_preview');
}

function typembed_media_editor_strings()
{
    $strings = array();
    foreach (array('block_url', 'block_invalid', 'block_preview',
        'block_hide_preview', 'block_retry', 'block_error', 'source_providers', 'block_embed_mode') as $key) {
        $strings[$key] = Typembed_Messages::text($key, null);
    }
    $providers = array_map(static function ($provider) {
        return Typembed_Messages::text($provider, null);
    }, Typembed_Resolver::providers());
    $strings['block_description'] = Typembed_Messages::text('block_description', null) . ' ' . sprintf(
        Typembed_Messages::text('block_supported_platforms', null),
        wp_sprintf('%l', $providers)
    );
    wp_localize_script('typembed-media-editor', 'typembedMediaStrings', $strings);
}

function typembed_render_media_block($attributes, $content)
{
    $url = trim($attributes['url'] ?? '');
    $settings = Typembed_Settings::normalize(get_option('smartideo_option'), 'wordpress');
    $media = Typembed_Resolver::resolve($url, 'wordpress', $settings, home_url('/'));

    if ($media === null) {
        return $content;
    }

    return '<div ' . get_block_wrapper_attributes() . '>'
        . Typembed_Player::render($media, $url, $settings, false, null)
        . '</div>';
}

function typembed_register_media_preview()
{
    register_rest_route('typembed/v1', '/preview', array(
        'methods' => WP_REST_Server::READABLE,
        'callback' => 'typembed_get_media_preview',
        'permission_callback' => function () {
            return current_user_can('edit_posts') || current_user_can('edit_pages');
        },
        'args' => array(
            'url' => array('required' => true, 'type' => 'string', 'maxLength' => 2048),
            'render' => array('type' => 'boolean', 'default' => false),
        ),
    ));
}

function typembed_get_media_preview($request)
{
    $url = trim($request['url']);
    $settings = Typembed_Settings::normalize(get_option('smartideo_option'), 'wordpress');
    $media = Typembed_Resolver::resolve($url, 'wordpress', $settings, home_url('/'));

    if ($media === null) {
        return new WP_Error('typembed_unsupported_url', Typembed_Messages::text('block_invalid', null), array('status' => 400));
    }

    $result = array(
        'provider' => Typembed_Messages::text($media['provider'], null),
        'sourceMode' => in_array($media['provider'], $settings['source_providers'], true),
    );
    if ($request['render']) {
        $result['html'] = Typembed_Player::render($media, $url, $settings, false, null);
    }

    return rest_ensure_response($result);
}
