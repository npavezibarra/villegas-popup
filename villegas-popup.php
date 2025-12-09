<?php
/**
 * Plugin Name: Villegas Popup
 * Description: A simple plugin to display a centered overlay popup with a custom message.
 * Version: 1.0
 * Author: Antigravity
 */

if (!defined('ABSPATH')) {
    exit;
}

// Register Settings
function villegas_popup_register_settings()
{
    register_setting('villegas_popup_options_group', 'villegas_popup_message');
}
add_action('admin_init', 'villegas_popup_register_settings');

// Add Admin Menu
function villegas_popup_register_options_page()
{
    add_menu_page(
        'Villegas Popup',
        'Villegas Popup',
        'manage_options',
        'villegas-popup',
        'villegas_popup_options_page_html',
        'dashicons-format-chat'
    );
}
add_action('admin_menu', 'villegas_popup_register_options_page');

// Admin Page HTML
function villegas_popup_options_page_html()
{
    ?>
    <div class="wrap">
        <h1>Villegas Popup Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('villegas_popup_options_group'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Popup Message</th>
                    <td>
                        <?php
                        $content = get_option('villegas_popup_message');
                        wp_editor($content, 'villegas_popup_message', array('textarea_name' => 'villegas_popup_message'));
                        ?>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// Enqueue Scripts and Styles
function villegas_popup_scripts()
{
    wp_enqueue_style('villegas-popup-style', plugin_dir_url(__FILE__) . 'css/style.css');
    wp_enqueue_script('villegas-popup-script', plugin_dir_url(__FILE__) . 'js/script.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'villegas_popup_scripts');

// Display Popup in Footer
function villegas_popup_display()
{
    $message = get_option('villegas_popup_message');
    if (!empty($message)) {
        ?>
        <div id="villegas-popup-overlay" class="villegas-popup-overlay">
            <div class="villegas-popup-content">
                <button id="villegas-popup-close" class="villegas-popup-close">&times;</button>
                <div class="villegas-popup-message">
                    <?php echo wp_kses_post($message); ?>
                </div>
            </div>
        </div>
        <?php
    }
}
add_action('wp_footer', 'villegas_popup_display');
