<?php
/**
 * Plugin Installation Script
 *
 * This file handles the creation of database tables required for the plugin.
 *
 * @package QuestionnaireBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Create necessary database tables for the plugin.
 */
function questionnairebuilder_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset_collate = $wpdb->get_charset_collate();
	$table_questions = $wpdb->prefix . 'questionnairebuilder_questions';
	$table_responses = $wpdb->prefix . 'questionnairebuilder_responses';

	$questions_sql = "CREATE TABLE $table_questions (
		id MEDIUMINT(9) NOT NULL AUTO_INCREMENT,
		question TEXT NOT NULL,
		PRIMARY KEY (id)
	) $charset_collate;";

	$responses_sql = "CREATE TABLE $table_responses (
		id MEDIUMINT(9) NOT NULL AUTO_INCREMENT,
		question_id MEDIUMINT(9) NOT NULL,
		question TEXT NOT NULL,
		response TEXT NOT NULL,
		email VARCHAR(255) NOT NULL DEFAULT '',
		submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id)
	) $charset_collate;";

	dbDelta( $questions_sql );
	dbDelta( $responses_sql );
}
?>