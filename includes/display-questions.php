<?php

/**
 * Display Questionnaire Form
 *
 * This file retrieves and displays the questionnaire form for users to submit responses.
 *
 * @package QuestionnaireBuilder
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
    // Exit if accessed directly
}
/**
 * Retrieve and display the questionnaire form for user responses.
 */
function questionnairebuilder_display_questions(  $table_questions  ) {
    global $wpdb;
    /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
    $questions = $wpdb->get_results( "SELECT * FROM " . esc_sql( $table_questions ) . " ORDER BY id DESC" );
    if ( !$questions ) {
        return '<p>' . esc_html__( 'No questions available.', 'questionnaire-builder' ) . '</p>';
    }
    $enable_email = get_option( 'questionnairebuilder_enable_email', 0 );
    $maxlength = 1000;
    ob_start();
    ?>
    <form method="post" action="<?php 
    echo esc_url( admin_url( 'admin-post.php' ) );
    ?>" class="questionnaire-builder-form">
        <input type="hidden" name="action" value="questionnairebuilder_submit_response">
        <?php 
    wp_nonce_field( 'questionnairebuilder_submit_response_nonce' );
    ?>
		
	<?php 
    if ( $enable_email ) {
        ?>
    <label for="questionnairebuilder_email" class="questionnairebuilder-label">
        <?php 
        echo esc_html__( 'Your Email', 'questionnaire-builder' );
        ?>
    </label>
	
    <input type="email" id="questionnairebuilder_email" name="questionnairebuilder_email" class="questionnairebuilder-email-field" required />
	
    <?php 
    }
    ?>


        <?php 
    foreach ( $questions as $question ) {
        ?>
    <label for="questionnaire_response_<?php 
        echo esc_attr( $question->id );
        ?>" class="questionnairebuilder-label">
        <?php 
        echo esc_html( $question->question );
        ?>
    </label>
<textarea id="questionnaire_response_<?php 
        echo esc_attr( $question->id );
        ?>"
          name="questionnairebuilder_response[<?php 
        echo esc_attr( $question->id );
        ?>]"
          required
          maxlength="<?php 
        echo esc_attr( $maxlength );
        ?>"
          class="questionnairebuilder-textarea"
          <?php 
        if ( qb_fs()->can_use_premium_code__premium_only() && !empty( $textarea_height ) ) {
            ?>
              style="<?php 
            echo esc_attr( 'height:' . $textarea_height . 'px;' );
            ?>"
          <?php 
        }
        ?>
></textarea>


    <p class="questionnairebuilder-character-limit-warning">
        <?php 
        echo esc_html__( 'Character limit reached!', 'questionnaire-builder' );
        ?>
    </p>
<?php 
    }
    ?>


        <input type="submit" name="questionnairebuilder_submit_response" value="<?php 
    echo esc_attr__( 'Submit Response', 'questionnaire-builder' );
    ?>" class="questionnairebuilder-submit-button" tabindex="0">
		
		<div id="questionnairebuilder-error-message" style="display:none; margin-bottom: 15px; color: red;"></div>


		
    </form>
    <?php 
    return ob_get_clean();
}
