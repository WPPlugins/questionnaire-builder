<?php

/**
 * Plugin Uninstallation Script
 *
 * This file handles the removal of database tables and options when the plugin is uninstalled.
 *
 * @package QuestionnaireBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;// Exit if accessed directly
}

/**
 * Remove tables and options
 */
function questionnairebuilder_uninstall_cleanup() {
    global $wpdb;
    $table_responses = esc_sql( $wpdb->prefix . 'questionnairebuilder_responses' );
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    $wpdb->query( "DROP TABLE IF EXISTS {$table_responses}" );
    $table_questions = esc_sql( $wpdb->prefix . 'questionnairebuilder_questions' );
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    $wpdb->query( "DROP TABLE IF EXISTS {$table_questions}" );
    delete_option( 'questionnairebuilder_db_version' );
    delete_option( 'questionnairebuilder_enable_email' );
}

// Hook cleanup function to Freemius uninstall event
if ( function_exists( 'qb_fs' ) ) {
    qb_fs()->add_action( 'after_uninstall', 'questionnairebuilder_uninstall_cleanup' );
}