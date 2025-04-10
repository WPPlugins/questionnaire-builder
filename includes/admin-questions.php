<?php

/**
 * Admin Questions Management
 *
 * This file manages the creation, editing, deletion, and listing of questionnaire questions
 * within the WordPress admin panel.
 *
 * @package QuestionnaireBuilder
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Admin page for managing questionnaire questions.
 *
 * @param string $table_questions The database table name for storing questions.
 */
function questionnairebuilder_admin_questions_page($table_questions)
{
    global $wpdb;

    // Handle single deletion request
    if (isset($_SERVER['REQUEST_METHOD']) && 'GET' === $_SERVER['REQUEST_METHOD']) {
        if (isset($_GET['_wpnonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'questionnairebuilder_delete_question')) {
            $question_id = isset($_GET['delete_question']) ? intval($_GET['delete_question']) : 0;
            if ($question_id > 0) {
                /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
                $deleted = $wpdb->delete($table_questions, ['id' => $question_id], ['%d']);
                if (false !== $deleted) {
                    echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Question deleted successfully!', 'questionnaire-builder') . '</p></div>';
                }
            }
        }
    }

    // Handle delete all questions request
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['questionnairebuilder_delete_all'])) {
        check_admin_referer('questionnairebuilder_delete_all_nonce');
        /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared */
        $wpdb->query("DELETE FROM " . esc_sql($table_questions));
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('All questions deleted successfully!', 'questionnaire-builder') . '</p></div>';
    }

    // Handle edit request
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['questionnairebuilder_edit_question'])) {
        check_admin_referer('questionnairebuilder_edit_question_nonce');

        $question_id = isset($_POST['questionnairebuilder_question_id']) ? intval($_POST['questionnairebuilder_question_id']) : 0;
        $question = isset($_POST['questionnairebuilder_question']) ? sanitize_text_field(wp_unslash($_POST['questionnairebuilder_question'])) : '';

        /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
        $current_question = $wpdb->get_var(
            $wpdb->prepare("SELECT question FROM " . esc_sql($table_questions) . " WHERE id = %d", $question_id)
        );

        if ($current_question !== $question) {
            /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
            $updated = $wpdb->update($table_questions, ['question' => $question], ['id' => $question_id], ['%s', '%d']);

            if (false !== $updated) {
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Question edited successfully!', 'questionnaire-builder') . '</p></div>';
            }
        } else {
            echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html__('No changes were made.', 'questionnaire-builder') . '</p></div>';
        }
    }

    // Handle add request
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['questionnairebuilder_add_question'])) {
        check_admin_referer('questionnairebuilder_add_question_nonce');
        $question = isset($_POST['questionnairebuilder_question']) ? sanitize_text_field(wp_unslash($_POST['questionnairebuilder_question'])) : '';
        /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery */
        $wpdb->insert($table_questions, ['question' => $question], ['%s']);
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Question added successfully!', 'questionnaire-builder') . '</p></div>';
    }

    // Pagination setup
    $per_page = 10;
    $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $offset = ($current_page - 1) * $per_page;

    /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
    $total_questions = $wpdb->get_var("SELECT COUNT(*) FROM " . esc_sql($table_questions));

    /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
    $questions = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM " . esc_sql($table_questions) . " ORDER BY id DESC LIMIT %d OFFSET %d",
            $per_page,
            $offset
        )
    );

    echo '<div class="wrap"><h2>' . esc_html__('Manage Questions', 'questionnaire-builder') . '</h2>';

    echo '<form method="post" style="width: 100%;">';
    wp_nonce_field('questionnairebuilder_add_question_nonce');
    echo '<textarea name="questionnairebuilder_question" aria-label="' . esc_attr__('Write a new question:', 'questionnaire-builder') . '" placeholder="' . esc_attr__('Write a new question here', 'questionnaire-builder') . '" required class="questionnairebuilder-input-margin questionnairebuilder-textarea-full-width"></textarea>';
    echo '<input type="submit" name="questionnairebuilder_add_question" class="button-primary" value="' . esc_attr__('Add Question', 'questionnaire-builder') . '">';
    echo '</form>';

    if (empty($questions)) {
        echo '<div class="notice notice-info is-dismissible"><p>' . esc_html__('No questions are available. Add a new question to get started!', 'questionnaire-builder') . '</p></div>';
    }

    if (!empty($questions)) {
        echo '<form method="post" onsubmit="return confirm(\'' . esc_js(__('Are you sure you want to delete all questions?', 'questionnaire-builder')) . '\');">';
        wp_nonce_field('questionnairebuilder_delete_all_nonce');
        echo '<input type="submit" name="questionnairebuilder_delete_all" class="button-primary questionnairebuilder-button-margin" value="' . esc_attr__('Delete All Questions', 'questionnaire-builder') . '">';
        echo '</form>';
    }

    foreach ($questions as $question) {
        $delete_url = add_query_arg([
            'page' => 'questionnairebuilder_questions',
            'delete_question' => $question->id,
            '_wpnonce' => wp_create_nonce('questionnairebuilder_delete_question'),
        ], admin_url('admin.php'));

        echo '<div class="postbox"><div class="inside">';
        echo '<p><strong>' . esc_html__('ID:', 'questionnaire-builder') . '</strong> ' . esc_html($question->id) . '</p>';
        echo '<p><strong>' . esc_html__('Question:', 'questionnaire-builder') . '</strong> ' . esc_html($question->question) . '</p>';
        echo '<form method="post" class="questionnairebuilder-form-inline">';
        wp_nonce_field('questionnairebuilder_edit_question_nonce');
        echo '<input type="hidden" name="questionnairebuilder_question_id" value="' . esc_attr($question->id) . '">';
        echo '<textarea name="questionnairebuilder_question" required class="questionnairebuilder-input-margin-wide questionnairebuilder-textarea-full-width" aria-label="' . esc_attr__('Edit Question', 'questionnaire-builder') . '">' . esc_textarea($question->question) . '</textarea>';
        echo '<div class="questionnairebuilder-flex-container">';
        echo '<input type="submit" name="questionnairebuilder_edit_question" class="button-primary questionnairebuilder-button-margin" value="' . esc_attr__('Edit', 'questionnaire-builder') . '">';
        echo '<a href="' . esc_url($delete_url) . '" class="button-primary questionnairebuilder-button-margin" onclick="return confirm(\'' . esc_js(__('Are you sure you want to delete this question?', 'questionnaire-builder')) . '\');">' . esc_html__('Delete', 'questionnaire-builder') . '</a>';
        echo '</div></form>';
        echo '</div></div>';
    }

    echo '</tbody></table>';

    // Show Pagination
    $total_pages = ceil($total_questions / $per_page);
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