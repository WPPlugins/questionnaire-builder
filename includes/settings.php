<?php
/**
 * Plugin Setting Page
 * 
 * This file renders the plugin settings page.
 *
 * @package QuestionnaireBuilder
 */

if (!defined('ABSPATH')) {
    exit;// Exit if accessed directly
}

/**
 * Display the settings page
 */

function questionnairebuilder_settings_page() {
    
    if ( isset( $_POST['questionnairebuilder_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['questionnairebuilder_settings_nonce'] ) ), 'save_questionnairebuilder_settings' ) ) {

        
		$enable_email = isset( $_POST['questionnairebuilder_enable_email'] ) ? 1 : 0;
       
		update_option( 'questionnairebuilder_enable_email', $enable_email );

        echo '<div class="updated"><p>' . esc_html__( 'Settings saved.', 'questionnaire-builder' ) . '</p></div>';
    }

   
  
	$enable_email = get_option( 'questionnairebuilder_enable_email', 0 );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Questionnaire Settings', 'questionnaire-builder' ); ?></h1>
        <form method="post">
            <?php wp_nonce_field( 'save_questionnairebuilder_settings', 'questionnairebuilder_settings_nonce' ); ?>
            <table class="form-table">
               
				<tr>
    <th scope="row">
        <label for="questionnairebuilder_enable_email"><?php esc_html_e( 'Enable Email Field', 'questionnaire-builder' ); ?></label>
    </th>
    <td>
        <input name="questionnairebuilder_enable_email" type="checkbox" id="questionnairebuilder_enable_email" value="1" <?php checked( $enable_email, 1 ); ?> />
        <p class="description"><?php esc_html_e( 'Show an email field before displaying questions.', 'questionnaire-builder' ); ?></p>
    </td>
</tr>

            </table>
			
            <?php submit_button( __( 'Save Settings', 'questionnaire-builder' ) ); ?>
        </form>
    </div>
    <?php
}
?>