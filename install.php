<?php

/**
 * Plugin Installation Script
 *
 * This file handles the creation of database tables required for the plugin.
 *
 * @package QuestionnaireBuilder
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Create necessary database tables for the plugin.
 */
function questionnairebuilder_install() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $table_questions = $wpdb->prefix . 'questionnairebuilder_questions';
    $table_responses = $wpdb->prefix . 'questionnairebuilder_responses';

    maybe_create_table($table_questions, "CREATE TABLE {$table_questions} (
        id MEDIUMINT(9) NOT NULL AUTO_INCREMENT,
        question TEXT NOT NULL,
        PRIMARY KEY (id)
    ) {$wpdb->get_charset_collate()};");

    maybe_create_table($table_responses, "CREATE TABLE {$table_responses} (
        id MEDIUMINT(9) NOT NULL AUTO_INCREMENT,
        question_id MEDIUMINT(9) NOT NULL,
        question TEXT NOT NULL,
        response TEXT NOT NULL,
        submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) {$wpdb->get_charset_collate()};");
}
?>