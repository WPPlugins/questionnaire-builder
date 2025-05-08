<?php

/**
 * Plugin Name: Questionnaire Builder
 * Plugin URI: https://wordpress.org/plugins/questionnaire-builder/
 * Description: A questionnaire plugin for WordPress.
 * Version: 2.0.0
 * Author: samiur6688
 * Author URI: https://profiles.wordpress.org/samiur6688/
 * License: GPLv2 or later
 * Text Domain: questionnaire-builder
 */


if (!defined('ABSPATH')) {
    exit;// Exit if accessed directly
}

// Define plugin version constant
define( 'QUESTIONNAIREBUILDER_VERSION', '2.0.0' );


/**
 * Enqueue styles and scripts for the questionnaire shortcode
 */
function questionnairebuilder_enqueue_shortcode_assets() {
	
   wp_enqueue_style(
    'questionnairebuilder-shortcode-styles',
    plugin_dir_url(__FILE__) . 'assets/css/questionnaire-builder-shortcode.css',
    array(),
    '2.0.0'
);

   wp_enqueue_script(
    'questionnairebuilder-shortcode-script',
    plugin_dir_url(__FILE__) . 'assets/js/questionnaire-builder.js',
    array( 'wp-i18n' ), 
    '2.0.0', 
    true 
);

}
add_action('wp_enqueue_scripts', 'questionnairebuilder_enqueue_shortcode_assets');

/**
 * Enqueue styles and ThickBox script for the admin interface
 */
function questionnairebuilder_enqueue_assets() {
    wp_enqueue_style(
        'questionnairebuilder-style',
        plugin_dir_url(__FILE__) . 'assets/css/questionnaire-builder.css',
        array(),
        '2.0.0'
    );

    add_thickbox();
}
add_action('admin_enqueue_scripts', 'questionnairebuilder_enqueue_assets');

/**
 * Load the plugin text domain for translation
 */
function questionnairebuilder_load_textdomain() {
    load_plugin_textdomain('questionnaire-builder', false, dirname(plugin_basename(__FILE__)) . '/languages/');
}
add_action('plugins_loaded', 'questionnairebuilder_load_textdomain');

include_once plugin_dir_path(__FILE__) . 'includes/info.php';
include_once plugin_dir_path(__FILE__) . 'includes/display-questions.php';
include_once plugin_dir_path(__FILE__) . 'includes/admin-questions.php';
include_once plugin_dir_path(__FILE__) . 'includes/handle-responses.php';
include_once plugin_dir_path(__FILE__) . 'includes/response.php';
include_once plugin_dir_path(__FILE__) . 'includes/settings.php';
include_once plugin_dir_path(__FILE__) . 'install.php';
include_once plugin_dir_path(__FILE__) . 'update.php';
include_once plugin_dir_path(__FILE__) . 'class-questionnaire-builder.php';



/**
 * Plugin activation hook
 */

function questionnairebuilder_activate() {
    Questionnaire_Builder::get_instance()->questionnairebuilder_install_plugin();
  if ( false === get_option( 'questionnairebuilder_db_version' ) ) {
        add_option( 'questionnairebuilder_db_version', QUESTIONNAIREBUILDER_VERSION );
    }
}
register_activation_hook( __FILE__, 'questionnairebuilder_activate' );

?>