/**
 * JavaScript Functionality for Questionnaire Builder
 * 
 * @package QuestionnaireBuilder
 */

"use strict";

const { __ } = wp.i18n;

// Hide or show character limit message based on number of characters provided.
document.querySelectorAll('.questionnaire-builder-form textarea[maxlength]').forEach((textarea) => {
    const maxLength = textarea.getAttribute('maxlength');
    const warning = textarea.nextElementSibling;

    textarea.addEventListener('input', function () {
        warning.style.display = (this.value.length >= maxLength) ? 'block' : 'none';
    });
});

document.addEventListener("DOMContentLoaded", function () {

    // Apply default styling to the submit button if no styles are explicitly set.
    let button = document.querySelector(".questionnairebuilder-submit-button");
    if (button) {
        let computedStyle = window.getComputedStyle(button);
        if (computedStyle.backgroundColor === "rgba(0, 0, 0, 0)") { 
            button.style.backgroundColor = "#0073aa"; 
            button.style.color = "#fff";
        }
    }

    // Email validation check on form submit
    const form = document.querySelector('.questionnaire-builder-form');
    const messageDiv = document.getElementById('questionnairebuilder-error-message');

    form.addEventListener('submit', function(event) {
        messageDiv.style.display = 'none';
        messageDiv.innerText = '';

        let hasError = false;

        const emailField = form.querySelector('#questionnairebuilder_email');
        if (emailField) {
            const email = emailField.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (email === '') {
                hasError = true;
                messageDiv.innerText = __('Email address is required.', 'questionnaire-builder');
            } else if (!emailRegex.test(email)) {
                hasError = true;
                messageDiv.innerText = __('Please enter a valid email address.', 'questionnaire-builder');
            }
        }

        if (hasError) {
            event.preventDefault();
            messageDiv.style.display = 'block';
        }
    });

});