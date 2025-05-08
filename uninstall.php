<?php

/**
 * Plugin Uninstallation Script
 *
 * This file handles the removal of database tables when the plugin is uninstalled.
 *
 * @package QuestionnaireBuilder
 */


if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit; // Exit if accessed directly.
}

global $wpdb;

$table_responses = $wpdb->prefix . 'questionnairebuilder_responses';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
$wpdb->query("DROP TABLE IF EXISTS {$table_responses}");

$table_questions = $wpdb->prefix . 'questionnairebuilder_questions';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared 
$wpdb->query("DROP TABLE IF EXISTS {$table_questions}");

delete_option( 'questionnairebuilder_db_version' );
delete_option( 'questionnairebuilder_enable_email' );

?>