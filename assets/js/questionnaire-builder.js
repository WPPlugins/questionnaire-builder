/**
 * JavaScript Functionality for Questionnaire Builder
 * 
 * @package QuestionnaireBuilder
 */

"use strict";

// Hide or show character limit message based on number of characters provided.

document.querySelectorAll('.questionnaire-builder-form textarea[maxlength]').forEach((textarea) => {
    const maxLength = textarea.getAttribute('maxlength');
    const warning = textarea.nextElementSibling;

    textarea.addEventListener('input', function () {
        if (this.value.length >= maxLength) {
            warning.style.display = 'block';
        } else {
            warning.style.display = 'none';
        }
    });
});

//Apply default styling to the submit button if no styles are explicitly set.

document.addEventListener("DOMContentLoaded", function () {
    let button = document.querySelector(".questionnairebuilder-submit-button");
    if (button) {
        let computedStyle = window.getComputedStyle(button);
        if (computedStyle.backgroundColor === "rgba(0, 0, 0, 0)") { 
            button.style.backgroundColor = "#0073aa"; 
            button.style.color = "#fff";
        }
    }
});