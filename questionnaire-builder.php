<?php

/**
 * Plugin Name: Questionnaire Builder
 * Plugin URI: https://wordpress.org/plugins/questionnaire-builder/
 * Description: A questionnaire plugin for WordPress.
 * Version: 2.1.1
 * Author: samiur6688
 * Author URI: https://profiles.wordpress.org/samiur6688/
 * License: GPLv2 or later
 * Text Domain: questionnaire-builder 
 * Domain Path:/languages/
 * 
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
    // Exit if accessed directly
}
if ( function_exists( 'qb_fs' ) ) {
    qb_fs()->set_basename( false, __FILE__ );
} else {
    if ( !function_exists( 'qb_fs' ) ) {
        // Create a helper function for easy SDK access.
        function qb_fs() {
            global $qb_fs;
            if ( !isset( $qb_fs ) ) {
                // Include Freemius SDK.
                require_once dirname( __FILE__ ) . '/vendor/freemius/start.php';
                $qb_fs = fs_dynamic_init( array(
                    'id'             => '19029',
                    'slug'           => 'questionnaire-builder',
                    'type'           => 'plugin',
                    'public_key'     => 'pk_aea5cc9efd6be60a606b7814a8260',
                    'is_premium'     => false,
                    'premium_suffix' => 'Professional',
                    'has_addons'     => false,
                    'has_paid_plans' => true,
                    'trial'          => array(
                        'days'               => 3,
                        'is_require_payment' => false,
                    ),
                    'menu'           => array(
                        'slug'    => 'questionnairebuilder',
                        'contact' => false,
                    ),
                    'is_live'        => true,
                ) );
            }
            return $qb_fs;
        }

        // Init Freemius.
        qb_fs();
        // Signal that SDK was initiated.
        do_action( 'qb_fs_loaded' );
    }
    // Define plugin version constant
    define( 'QUESTIONNAIREBUILDER_VERSION', '2.1.1' );
    /**
     * Enqueue styles and scripts for the questionnaire shortcode
     */
    function questionnairebuilder_enqueue_shortcode_assets() {
        wp_enqueue_style(
            'questionnairebuilder-shortcode-styles',
            plugin_dir_url( __FILE__ ) . 'assets/css/questionnaire-builder-shortcode.css',
            array(),
            '2.0.0'
        );
        wp_enqueue_script(
            'questionnairebuilder-shortcode-script',
            plugin_dir_url( __FILE__ ) . 'assets/js/questionnaire-builder.js',
            array('wp-i18n'),
            '2.0.0',
            true
        );
    }

    add_action( 'wp_enqueue_scripts', 'questionnairebuilder_enqueue_shortcode_assets' );
    /**
     * Enqueue styles and ThickBox script for the admin interface
     */
    function questionnairebuilder_enqueue_assets() {
        wp_enqueue_style(
            'questionnairebuilder-style',
            plugin_dir_url( __FILE__ ) . 'assets/css/questionnaire-builder.css',
            array(),
            '2.0.0'
        );
        add_thickbox();
    }

    add_action( 'admin_enqueue_scripts', 'questionnairebuilder_enqueue_assets' );
    /**
     * Load the plugin text domain for translation
     */
    function questionnairebuilder_load_textdomain() {
        load_plugin_textdomain( 'questionnaire-builder', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
    }

    add_action( 'plugins_loaded', 'questionnairebuilder_load_textdomain' );
    include_once plugin_dir_path( __FILE__ ) . 'includes/info.php';
    include_once plugin_dir_path( __FILE__ ) . 'includes/display-questions.php';
    include_once plugin_dir_path( __FILE__ ) . 'includes/admin-questions.php';
    include_once plugin_dir_path( __FILE__ ) . 'includes/handle-responses.php';
    include_once plugin_dir_path( __FILE__ ) . 'includes/response.php';
    include_once plugin_dir_path( __FILE__ ) . 'includes/settings.php';
    include_once plugin_dir_path( __FILE__ ) . 'install.php';
    include_once plugin_dir_path( __FILE__ ) . 'uninstall-handler.php';
    include_once plugin_dir_path( __FILE__ ) . 'update.php';
    include_once plugin_dir_path( __FILE__ ) . 'class-questionnaire-builder.php';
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
}