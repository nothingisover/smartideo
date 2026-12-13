<?php

class smartideo_admin
{
    public function __construct()
    {
        if (!current_user_can('update_core')) {
            echo '<p>' . esc_html(Typembed_Messages::text('permission_denied', null)) . '</p>';
            return;
        }

        $stored = get_option('smartideo_option');
        $stored = is_array($stored) ? $stored : array();
        $fields = Typembed_Settings::localizedFields(null);
        $current = Typembed_Settings::normalize($stored, 'wordpress');
        if (isset($_POST['smartideo_submit']) && $_POST['smartideo_submit'] === '1') {
            if (empty($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'])) {
                echo '<p>' . esc_html(Typembed_Messages::text('save_retry', null)) . '</p>';
                return;
            }

            $changed = array();
            foreach ($fields as $key => $field) {
                if ($key === 'source_providers' || !isset($_POST[$key]) || !is_string($_POST[$key])) {
                    continue;
                }
                $value = stripslashes($_POST[$key]);
                if ($key !== 'tips_content' && $key !== 'tips_content_mobile') {
                    $value = sanitize_text_field($value);
                }
                if ($field[2] === null || array_key_exists($value, $field[2])) {
                    $changed[$key] = $value;
                }
            }
            $source = Typembed_Settings::submittedSourceProviders($_POST);
            if ($source !== null) {
                $changed['source_providers'] = $source;
            }

            $current = Typembed_Settings::normalize(array_merge($current, $changed), 'wordpress');
            update_option('smartideo_option', $current);
        }

        echo '<div class="wrap"><h1>' . esc_html(Typembed_Messages::text('settings_title', null)) . '</h1>'
            . '<form action="" method="post"><input type="hidden" name="smartideo_submit" value="1" />'
            . '<input type="hidden" name="nonce" value="' . esc_attr(wp_create_nonce()) . '" />'
            . '<table class="form-table" role="presentation"><tbody>';
        foreach ($fields as $key => $field) {
            list($label, , $choices, $description) = $field;
            $id = 'typembed-' . $key;
            $heading = $key === 'source_providers'
                ? esc_html($label)
                : '<label for="' . esc_attr($id) . '">' . esc_html($label) . '</label>';
            echo '<tr><th scope="row">' . $heading . '</th><td>';
            if ($key === 'source_providers') {
                echo '<fieldset><legend class="screen-reader-text">' . esc_html($label) . '</legend>'
                    . '<input type="hidden" name="source_providers_present" value="1" />';
                foreach ($choices as $provider => $choice) {
                    echo '<label style="display:inline-flex;align-items:center;white-space:nowrap"><input type="checkbox" name="source_providers[]" value="' . esc_attr($provider) . '"'
                        . checked(in_array((string) $provider, $current[$key], true), true, false) . ' />'
                        . esc_html($choice) . '</label><br />';
                }
                echo '</fieldset>';
            } elseif ($choices === null) {
                echo '<input type="text" class="regular-text" id="' . esc_attr($id)
                    . '" name="' . esc_attr($key) . '" value="' . esc_attr($current[$key]) . '" />';
            } else {
                echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($key) . '">';
                foreach ($choices as $value => $choice) {
                    echo '<option value="' . esc_attr($value) . '"'
                        . selected($current[$key], (string) $value, false) . '>' . esc_html($choice) . '</option>';
                }
                echo '</select>';
            }
            echo '<p class="description">' . esc_html($description) . '</p></td></tr>';
        }
        echo '</tbody></table><p class="submit"><input type="submit" value="'
            . esc_attr(Typembed_Messages::text('save', null)) . '"'
            . ' class="button button-primary" /></p></form></div>';
    }
}
