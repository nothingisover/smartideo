<?php
/*
Plugin Name: Typembed
Plugin URI: https://7yper.com/3639
Description: Embed video and music players in WordPress posts with Typembed.
Version: 3.0.0
Stable tag: 3.0.0
Author: Fens Liu
Author URI: https://7yper.com/3639
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
Text Domain: smartideo
Domain Path: /languages
*/

define('SMARTIDEO_VERSION', '3.0.0');
define('SMARTIDEO_URL', plugins_url('', __FILE__));
define('SMARTIDEO_PATH', dirname( __FILE__ ));

require_once dirname(__FILE__) . '/src/Resolver.php';
require_once dirname(__FILE__) . '/src/Player.php';

$smartideo = new smartideo();

class smartideo{
    private $edit = false;
    private $option = array();
    public function __construct(){
        if(is_admin()){
            add_action('admin_menu', array($this, 'admin_menu'));
            $this->edit = true;
        }

        $this->option = Typembed_Settings::normalize(get_option('smartideo_option'), 'wordpress');

        add_action('wp_enqueue_scripts', array($this, 'smartideo_scripts'));
        add_action('init', array($this, 'load_textdomain'));
        add_action('init', array($this, 'register_media_block'));

        wp_embed_unregister_handler('youku');
        wp_embed_unregister_handler('tudou');
        wp_embed_unregister_handler('56com');
        wp_embed_unregister_handler('youtube');

        foreach (Typembed_Resolver::wordpressHandlers() as $id => $pattern) {
            $provider = substr($id, strlen('smartideo_'));
            wp_embed_register_handler($id, $pattern, array($this, 'smartideo_embed_handler_' . $provider));
        }
    }

    public function smartideo_embed_handler_youtube( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('youtube', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_b23( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('b23', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_bilibili( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('bilibili', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_douyin( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('douyin', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_youku( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('youku', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_qq( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('qq', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_sohu( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('sohu', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_acfun( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('acfun', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_56( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('56', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_music163( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('music163', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_musicqq( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('musicqq', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_dailymotion( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('dailymotion', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_spotify( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('spotify', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_vimeo( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('vimeo', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_soundcloud( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('soundcloud', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_applemusic( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('applemusic', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_tiktok( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('tiktok', $matches, $attr, $url, $rawattr);
    }

    public function smartideo_embed_handler_twitch( $matches, $attr, $url, $rawattr ) {
        return $this->embed_media('twitch', $matches, $attr, $url, $rawattr);
    }

    private function embed_media($handler, $matches, $attr, $url, $rawattr){
        $media = Typembed_Resolver::resolve($url, 'wordpress', $this->option, home_url('/'));
        if ($media === null) {
            return false;
        }

        // Preserve the normalized capture that existing filters receive.
        if (isset($matches[0])) {
            $matches[0] = ltrim($matches[0], " \t\r\n");
        }
        if (in_array($handler, array('bilibili', 'youku', 'qq', '56'), true)) {
            if (isset($matches['video_id1']) && $matches['video_id1'] !== '') {
                $matches['video_id'] = $matches['video_id1'];
            } elseif (isset($matches['video_id2']) && $handler !== 'bilibili') {
                $matches['video_id'] = $matches['video_id2'];
            }
        }

        $embed = Typembed_Player::render($media, $url, $this->option, $this->edit, null);
        return apply_filters('embed_' . $handler, $embed, $matches, $attr, $url, $rawattr);
    }

    public function smartideo_scripts(){
        // Compatibility handles for themes that declare plugin assets as dependencies.
        wp_register_style('smartideo_css', false);
        wp_register_script('smartideo_js', false);
        wp_enqueue_style('smartideo_css');
        wp_enqueue_script('smartideo_js');
    }

    public function load_textdomain(){
        load_plugin_textdomain('smartideo', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }

    public function register_media_block(){
        global $wp_version;
        if (version_compare($wp_version, '6.3', '>=')) {
            require_once SMARTIDEO_PATH . '/blocks/media/block.php';
            typembed_register_media_block();
        }
    }

    public function admin_menu(){
        $title = Typembed_Messages::text('settings_title', null);
        add_plugins_page($title, $title, 'manage_options', 'smartideo_settings', array($this, 'admin_settings'));
    }

    public function admin_settings(){
        require_once dirname(__FILE__) . '/smartideo-admin.php';
        new smartideo_admin();
    }
}
