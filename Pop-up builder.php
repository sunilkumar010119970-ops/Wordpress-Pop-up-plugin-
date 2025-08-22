<?php
/**
 * Plugin Name: WordPress Pop-Up Builder
 * Plugin URI: https://example.com/popup-builder
 * Description: A powerful pop-up builder plugin for WordPress with drag & drop functionality.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * Text Domain: popup-builder
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('POPUP_BUILDER_VERSION', '1.0.0');
define('POPUP_BUILDER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('POPUP_BUILDER_PLUGIN_PATH', plugin_dir_path(__FILE__));

// Include the main class
require_once POPUP_BUILDER_PLUGIN_PATH . 'includes/class-popup-builder.php';

// Initialize the plugin
function popup_builder_init() {
    $plugin = new Popup_Builder();
    $plugin->run();
}

popup_builder_init();

// Activation hook
register_activation_hook(__FILE__, 'popup_builder_activate');
function popup_builder_activate() {
    // Set default options
    add_option('popup_builder_default_settings', array(
        'width' => '400px',
        'animation' => 'fade',
        'trigger' => 'time-delay',
        'delay' => 5
    ));
    
    // Create database table for popups
    global $wpdb;
    $table_name = $wpdb->prefix . 'popup_builder';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        title varchar(255) NOT NULL,
        content text NOT NULL,
        settings text NOT NULL,
        status varchar(20) DEFAULT 'draft',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'popup_builder_deactivate');
function popup_builder_deactivate() {
    // Clean up if needed
}
