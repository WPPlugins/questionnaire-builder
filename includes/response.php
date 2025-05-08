<?php

/**
 * Handle Questionnaire Response Management
 *
 * This file manages the downloading, viewing, and deleting of user responses 
 * in the WordPress admin panel.
 *
 * @package QuestionnaireBuilder
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Handle the download of questionnaire responses as a CSV file.
 */
function questionnairebuilder_handle_download_responses() {
    if (isset($_GET['questionnairebuilder_download_responses']) && isset($_GET['_wpnonce']) &&
        wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'questionnairebuilder_download_responses')) {
        
        global $wpdb;
        $table_responses = $wpdb->prefix . 'questionnairebuilder_responses';  

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="responses.csv"');

        $output = fopen('php://output', 'w');
       fputcsv($output, [
    __('ID', 'questionnaire-builder'), 
    __('Email', 'questionnaire-builder'),
    __('Question', 'questionnaire-builder'),
    __('Response', 'questionnaire-builder'), 
    __('Submitted At', 'questionnaire-builder')
]);


        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $responses = $wpdb->get_results("SELECT id, email, question, response, submitted_at 
                                 FROM " . esc_sql($table_responses) . " 
                                 ORDER BY submitted_at DESC, id ASC");

       foreach ($responses as $response) {
    fputcsv($output, [
        $response->id,
        $response->email,
        $response->question, 
        $response->response, 
        $response->submitted_at
    ]);
}
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
        fclose($output);
        exit;  
    }
}
add_action('admin_init', 'questionnairebuilder_handle_download_responses');

/**
 * Render the admin page for viewing, downloading, and deleting questionnaire responses.
 *
 * @param string $table_questions Table name for storing questions.
 * @param string $table_responses Table name for storing responses.
 */
function questionnairebuilder_render_responses_page($table_questions, $table_responses) {
    global $wpdb;
    
    // Handle deletion of all responses
    if (isset($_POST['questionnairebuilder_delete_all_responses'])) {
        check_admin_referer('questionnairebuilder_delete_all_responses_nonce');

        /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
        $wpdb->query("DELETE FROM " . esc_sql($table_responses));

        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('All responses deleted successfully!', 'questionnaire-builder') . '</p></div>';
    }

    // Handle single deletion request
    if (isset($_GET['delete_submission'], $_GET['_wpnonce'])) {
        $nonce = sanitize_text_field(wp_unslash($_GET['_wpnonce'])); 
        if (wp_verify_nonce($nonce, 'questionnairebuilder_delete_submission')) {
            $submitted_at = sanitize_text_field(wp_unslash($_GET['delete_submission'])); 

            /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
            $wpdb->delete("{$table_responses}", ['submitted_at' => $submitted_at], ['%s']);

            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Submission deleted successfully!', 'questionnaire-builder') . '</p></div>';
        }
    }
    
    // Pagination setup
    $per_page = 10;
    $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $offset = ($current_page - 1) * $per_page;

    /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
    $total_submissions = $wpdb->get_var("SELECT COUNT(DISTINCT submitted_at) FROM " . esc_sql($table_responses));
    
   /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
$responses = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT id, question, response, email, submitted_at 
         FROM " . esc_sql($table_responses) . " 
         ORDER BY submitted_at DESC, id ASC
         LIMIT %d OFFSET %d",
        $per_page,
        $offset
    )
);


    if (!$responses) {
        echo '<div class="wrap"><h2>' . esc_html__('User Responses', 'questionnaire-builder') . '</h2>';
        echo '<div class="notice notice-info is-dismissible"><p>' . esc_html__('No responses found.', 'questionnaire-builder') . '</p></div>';
        echo '</div>';
        return;
    }

    echo '<div class="wrap"><h2>' . esc_html__('User Responses', 'questionnaire-builder') . '</h2>';
    
    if ($total_submissions > 0) {
        echo '<div class="questionnairebuilder-controls">';
        
        echo '<form method="post" class="questionnairebuilder-form">';
        wp_nonce_field('questionnairebuilder_delete_all_responses_nonce');
        echo '<input type="submit" name="questionnairebuilder_delete_all_responses" 
                 class="button-primary questionnairebuilder-delete-all-button" 
                 value="' . esc_attr__('Delete All Responses', 'questionnaire-builder') . '" 
                 onclick="return confirm(\'' . esc_js(__('Are you sure you want to delete all responses?', 
                 'questionnaire-builder')) . '\');">';
        echo '</form>';

        $download_url = add_query_arg([
            'page' => 'questionnairebuilder_responses',
            'questionnairebuilder_download_responses' => '1',
            '_wpnonce' => wp_create_nonce('questionnairebuilder_download_responses'),
        ], admin_url('admin.php'));

        echo '<a href="' . esc_url($download_url) . '" 
                class="button-primary questionnairebuilder-download-button">' . 
                esc_html__('Download All Responses', 'questionnaire-builder') . '</a>';
        echo '</div>';
    }
    
    $grouped_responses = [];
    foreach ($responses as $response) {
        $grouped_responses[$response->submitted_at][] = $response;
    }

    foreach ($grouped_responses as $timestamp => $group) {
        $delete_url = add_query_arg([
            'page' => 'questionnairebuilder_responses',
            'delete_submission' => urlencode($timestamp),
            '_wpnonce' => wp_create_nonce('questionnairebuilder_delete_submission'),
        ], admin_url('admin.php'));

        echo '<div class="postbox questionnairebuilder-postbox">';
        echo '<h3>' . esc_html__('Submission Time:', 'questionnaire-builder') . ' ' . esc_html($timestamp) . '</h3>';

        $modal_id = 'questionnairebuilder-thickbox-' . md5($timestamp);
        echo '<a href="#TB_inline?width=600&height=400&inlineId=' . esc_attr($modal_id) . '" 
                class="thickbox button-primary questionnairebuilder-view-button">' . 
                esc_html__('View Submission', 'questionnaire-builder') . '</a>';

        echo '<a href="' . esc_url($delete_url) . '" 
                class="button-primary questionnairebuilder-delete-button" 
                onclick="return confirm(\'' . esc_js(__('Are you sure you want to delete this submission?', 
                'questionnaire-builder')) . '\');">' . 
                esc_html__('Delete Submission', 'questionnaire-builder') . '</a>';

        // Modal content
        echo '<div id="' . esc_attr($modal_id) . '" class="questionnairebuilder-modal">';
        echo '<h1 class="questionnairebuilder-modal-title">' . 
                esc_html__('Submission Details', 'questionnaire-builder') . '</h1>';
        echo '<div class="questionnairebuilder-question-answer-container">';
        foreach ($group as $response) {
			
			 
    if (!empty($response->email)) {
        echo '<p><strong>' . esc_html__('Email Address:', 'questionnaire-builder') . '</strong> ' . 
                esc_html($response->email) . '</p>';
    }
			
            echo '<h2 class="questionnairebuilder-response-question">' . 
                    esc_html($response->question) . '</h2>';
            echo '<h3 class="questionnairebuilder-response-answer">' . 
                    esc_html($response->response) . '</h3>';
        }
        echo '</div>';    
        echo '</div>'; 
        echo '</div>'; 
    }
    
    // Show pagination
    $total_pages = ceil($total_submissions / $per_page);
    if ($total_pages > 1) {
        echo '<div class="tablenav"><div class="tablenav-pages">';
        echo wp_kses_post(paginate_links([
            'base'      => add_query_arg('paged', '%#%'),
            'format'    => '',
            'prev_text' => __('« Previous', 'questionnaire-builder'),
            'next_text' => __('Next »', 'questionnaire-builder'),
            'total'     => $total_pages,
            'current'   => $current_page,
        ]));
        echo '</div></div>';
    }

    echo '</div>';
}
?>