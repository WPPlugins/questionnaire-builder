<?php

/**
 * Plugin Update Script
 *
 * This file handles version checking and triggers necessary updates
 * when the plugin version changes.
 *
 * @package QuestionnaireBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;// Exit if accessed directly
}


function questionnairebuilder_version_update() {
    $installed_version = get_option( 'questionnairebuilder_db_version' );

    if ( ! $installed_version || version_compare( $installed_version, QUESTIONNAIREBUILDER_VERSION, '<' ) ) {
        Questionnaire_Builder::get_instance()->questionnairebuilder_install_plugin();       
    }
	
	  if ( $installed_version !== QUESTIONNAIREBUILDER_VERSION ) {
        update_option( 'questionnairebuilder_db_version', QUESTIONNAIREBUILDER_VERSION );
    }
}
add_action( 'plugins_loaded', 'questionnairebuilder_version_update' );