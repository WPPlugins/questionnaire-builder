/**
 * JavaScript Functionality for Questionnaire Builder
 * 
 * @package QuestionnaireBuilder
 */

"use strict";

const { __ } = wp.i18n;

// Hide or show character limit message based on number of characters provided.
document.addEventListener('input', function (event) {
    const textarea = event.target.closest('.questionnaire-builder-form textarea[maxlength]');
    if (!textarea) return;

    const maxLength = textarea.getAttribute('maxlength');
    const warning = textarea.nextElementSibling;

    if (!warning) return;

    warning.style.display = (textarea.value.length >= maxLength) ? 'block' : 'none';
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
    document.addEventListener('submit', function(event) {

        const form = event.target.closest('.questionnaire-builder-form');
        if (!form) return;

        const messageDiv = document.getElementById('questionnairebuilder-error-message');
        if (!messageDiv) return;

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