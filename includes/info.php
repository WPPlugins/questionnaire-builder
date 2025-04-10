<?php

/**
 * Information Page for Plugin Usage
 *
 * This file provides instructions on how to use the Questionnaire Builder plugin.
 *
 * @package QuestionnaireBuilder
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Display the information page for using the Questionnaire Builder plugin.
 */
function questionnairebuilder_info() {
    echo '<div class="wrap"><h1>How to Use - Questionnaire Builder</h1>';
    echo '<p>Welcome to the Questionnaire Builder plugin! Follow these steps to create and manage questionnaires:</p>';
    echo '<ol>
            <li><strong>Create Questions:</strong> Go to the "Questionnaire" menu and add your questions.</li>
            <li><strong>Embed in Pages:</strong> Use the shortcode <code>[questionnairebuilder_form]</code> to display the questionnaire on any page.</li>
            <li><strong>View Responses:</strong> Check the "Responses" section to see user submissions.</li>
          </ol>';
    echo '</div>';
}
?>