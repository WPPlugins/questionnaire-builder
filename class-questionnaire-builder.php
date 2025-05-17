<?php

/**
 * Main Plugin Class
 *
 * This file defines the core plugin class that handles the questionnaire functionality,
 * including database interactions, admin menu setup, and shortcode handling.
 *
 * @package QuestionnaireBuilder
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
    // Exit if accessed directly
}
class Questionnaire_Builder {
    private static $instance = null;

    private $table_questions;

    private $table_responses;

    /**
     * Retrieve the singleton instance of the class.
     *
     * @return Questionnaire_Builder
     */
    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor: Initializes the plugin by setting up database table names,
     * registering admin menu pages, handling shortcodes, and processing responses.
     */
    private function __construct() {
        global $wpdb;
        $this->table_questions = $wpdb->prefix . 'questionnairebuilder_questions';
        $this->table_responses = $wpdb->prefix . 'questionnairebuilder_responses';
        add_action( 'admin_menu', [$this, 'questionnairebuilder_admin_menu'] );
        add_action( 'admin_menu', [$this, 'questionnairebuilder_remove_duplicate_submenu'], 99 );
        add_shortcode( 'questionnairebuilder_form', [$this, 'questionnairebuilder_get_form'] );
        add_action( 'admin_post_questionnairebuilder_submit_response', [$this, 'questionnairebuilder_store_responses'] );
        add_action( 'admin_post_nopriv_questionnairebuilder_submit_response', [$this, 'questionnairebuilder_store_responses'] );
    }

    /**
     * Triggers the installation function for setting up database tables.
     */
    public function questionnairebuilder_install_plugin() {
        questionnairebuilder_install();
    }

    /**
     * Registers the plugin's admin menu and submenu pages in the WordPress dashboard.
     */
    public function questionnairebuilder_admin_menu() {
        add_menu_page(
            'Questionnaire Builder',
            'Questionnaire Builder',
            'manage_options',
            'questionnairebuilder',
            [$this, 'questionnairebuilder_how_to_use_page']
        );
        add_submenu_page(
            'questionnairebuilder',
            'Info',
            'Info',
            'manage_options',
            'questionnairebuilder_how_to_use',
            [$this, 'questionnairebuilder_how_to_use_page']
        );
        add_submenu_page(
            'questionnairebuilder',
            'Questionnaire',
            'Questionnaire',
            'manage_options',
            'questionnairebuilder_questions',
            [$this, 'questionnairebuilder_admin_page']
        );
        add_submenu_page(
            'questionnairebuilder',
            'Responses',
            'Responses',
            'manage_options',
            'questionnairebuilder_responses',
            [$this, 'questionnairebuilder_responses_page']
        );
        add_submenu_page(
            'questionnairebuilder',
            'Settings',
            'Settings',
            'manage_options',
            'questionnairebuilder_settings',
            [$this, 'questionnairebuilder_settings_page']
        );
    }

    /**
     * Displays the 'How to Use' page in the admin panel.
     */
    public function questionnairebuilder_how_to_use_page() {
        questionnairebuilder_info();
    }

    /**
     * Displays the questionnaire management page in the admin panel.
     */
    public function questionnairebuilder_admin_page() {
        questionnairebuilder_admin_questions_page( $this->table_questions );
    }

    /**
     * Handles displaying the questionnaire form for users via a shortcode.
     *
     * @return string The HTML content of the questionnaire form.
     */
    public function questionnairebuilder_get_form() {
        return questionnairebuilder_display_questions( $this->table_questions );
    }

    /**
     * Processes user responses to the questionnaire and stores them in the database.
     */
    public function questionnairebuilder_store_responses() {
        questionnairebuilder_handle_responses( $this->table_questions, $this->table_responses );
    }

    /**
     * Displays the responses page in the admin panel where admins can view user responses.
     */
    public function questionnairebuilder_responses_page() {
        questionnairebuilder_render_responses_page( $this->table_questions, $this->table_responses );
    }

    /**
     * Displays the settings page in the admin panel.
     */
    public function questionnairebuilder_settings_page() {
        questionnairebuilder_settings_page();
    }

    /**
     * Displays the Pro Settings page in the admin panel.
     */
    public function questionnairebuilder_pro_settings_page() {
        questionnairebuilder_render_pro_settings_page();
    }

    /**
     * Removes duplicate submenu
     */
    public function questionnairebuilder_remove_duplicate_submenu() {
        remove_submenu_page( 'questionnairebuilder', 'questionnairebuilder' );
    }

}

Questionnaire_Builder::get_instance();