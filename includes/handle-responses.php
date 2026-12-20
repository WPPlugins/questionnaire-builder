<?php

/**
 * Handle Questionnaire Responses
 *
 * This file processes and stores user responses to the questionnaire.
 *
 * @package QuestionnaireBuilder
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Process and store user questionnaire responses.
 */
function questionnairebuilder_handle_responses() {
    global $wpdb;

    $table_questions = $wpdb->prefix . 'questionnairebuilder_questions';
    $table_responses = $wpdb->prefix . 'questionnairebuilder_responses';
	
	$enable_email = get_option( 'questionnairebuilder_enable_email', 0 );

    if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['questionnairebuilder_submit_response'])) {

        if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'questionnairebuilder_submit_response_nonce')) {
            wp_die(esc_html__('Security check failed.', 'questionnaire-builder'));
        }
        
       
    if ( $enable_email ) {
    if ( ! empty( $_POST['questionnairebuilder_email'] ) ) {
        $user_email = sanitize_email( wp_unslash( $_POST['questionnairebuilder_email'] ) );
        if ( ! is_email( $user_email ) ) {
            wp_die( esc_html__( 'Please enter a valid email address.', 'questionnaire-builder' ) );
        }
    } else {
        wp_die( esc_html__( 'Email address is required.', 'questionnaire-builder' ) );
    }
} else {
  
    $user_email = '';
}


        if (!empty($_POST['questionnairebuilder_response']) && is_array($_POST['questionnairebuilder_response'])) {
            $responses = array_map('sanitize_textarea_field', wp_unslash($_POST['questionnairebuilder_response']));

            foreach ($responses as $question_id => $response) {
                $question_id = intval($question_id);

                if (!empty($response)) {
                    /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
                    $question = $wpdb->get_var($wpdb->prepare(
                        "SELECT question FROM " . esc_sql($table_questions) . " WHERE id = %d",
                        $question_id
                    ));

                    if ($question) {
                        /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery */
                        $wpdb->insert(
                            $table_responses,
                            [
                                'question_id'  => $question_id,
                                'question'     => $question,
                                'response'     => $response,
                                'email'        => $user_email,
                                'submitted_at' => current_time('mysql')
                            ],
                            ['%d', '%s', '%s', '%s', '%s']
                        );
                    }
                }
            }
        }

        wp_safe_redirect(add_query_arg('questionnairebuilder_submitted', '1', wp_get_referer()));
        exit;
    }
}