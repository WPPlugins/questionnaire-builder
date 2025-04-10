<?php

/**
 * Display Questionnaire Form
 *
 * This file retrieves and displays the questionnaire form for users to submit responses.
 *
 * @package QuestionnaireBuilder
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Retrieve and display the questionnaire form for user responses.
 */
function questionnairebuilder_display_questions($table_questions) {
    global $wpdb;

    /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
    $questions = $wpdb->get_results("SELECT * FROM " . esc_sql($table_questions) . " ORDER BY id DESC");

    if (!$questions) {
        return '<p>' . esc_html__('No questions available.', 'questionnaire-builder') . '</p>';
    }

    ob_start();
    ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="questionnaire-builder-form">
        <input type="hidden" name="action" value="questionnairebuilder_submit_response">
        <?php wp_nonce_field('questionnairebuilder_submit_response_nonce'); ?>

        <?php foreach ($questions as $question): ?>
            <label for="questionnaire_response_<?php echo esc_attr($question->id); ?>" class="questionnairebuilder-label">
                <?php echo esc_html($question->question); ?>
            </label>
            <textarea id="questionnaire_response_<?php echo esc_attr($question->id); ?>" 
                      name="questionnairebuilder_response[<?php echo esc_attr($question->id); ?>]" 
                      required maxlength="1000" class="questionnairebuilder-textarea"></textarea>
            <p class="questionnairebuilder-character-limit-warning">
                <?php echo esc_html__('Character limit reached!', 'questionnaire-builder'); ?>
            </p>
        <?php endforeach; ?>

        <input type="submit" name="questionnairebuilder_submit_response" value="<?php echo esc_attr__('Submit Response', 'questionnaire-builder'); ?>" class="questionnairebuilder-submit-button" tabindex="0">
    </form>
    <?php
    return ob_get_clean();
}
?>