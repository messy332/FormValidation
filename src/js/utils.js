/**
 * SHARED UTILITY FUNCTIONS LIBRARY
 * 
 * Purpose: Provides common functionality used across multiple pages
 * Benefits: Reduces code duplication, ensures consistency, easier maintenance
 * 
 * MAIN FEATURES:
 * - Password visibility toggles
 * - Form validation and error handling
 * - Back navigation prevention (security)
 * - Password strength validation
 * - Time formatting utilities
 */

// Create a global Utils object that all pages can access
window.Utils = {
    // ==========================================
    // PASSWORD VISIBILITY TOGGLE FUNCTIONALITY
    // ==========================================
    
    /**
     * Sets up show/hide password functionality for any password field
     * @param {string} toggleButtonId - ID of the clickable eye button
     * @param {string} passwordFieldId - ID of the password input field
     * @param {string|Element} eyeIconSelector - CSS selector or element for the eye icon
     */
    setupPasswordToggle: function (toggleButtonId, passwordFieldId, eyeIconSelector) {
        // Step 1: Get references to the HTML elements we need
        const toggleButton = document.getElementById(toggleButtonId);  // The clickable button
        const passwordField = document.getElementById(passwordFieldId); // The password input field

        // Step 2: Handle different ways to specify the eye icon element
        let eyeIcon;
        if (typeof eyeIconSelector === 'string') {
            // If it's a string, it could be a CSS selector or element ID
            if (eyeIconSelector.startsWith('#') || eyeIconSelector.startsWith('.')) {
                // CSS selector (like "#myIcon" or ".icon-class")
                eyeIcon = document.querySelector(eyeIconSelector);
            } else {
                // Plain ID (like "myIcon")
                eyeIcon = document.getElementById(eyeIconSelector);
            }
        } else {
            // If it's already an element object, use it directly
            eyeIcon = eyeIconSelector;
        }

        // Step 3: Set up the toggle functionality if all elements exist
        if (toggleButton && passwordField && eyeIcon) {
            toggleButton.addEventListener("click", function () {
                // Check current state of password field
                const isHidden = passwordField.type === "password";
                
                // Toggle between hidden and visible
                passwordField.type = isHidden ? "text" : "password";
                
                // Update the eye icon to match the new state
                eyeIcon.src = isHidden
                    ? "../../images/icons/eye.png"        // Open eye (password visible)
                    : "../../images/icons/eye-slash.png"; // Closed eye (password hidden)
            });
        }
    },

    /**
     * Sets up multiple password toggles at once (for forms with multiple password fields)
     * @param {Array} toggleConfigs - Array of config objects with toggleId, fieldId, iconId
     */
    setupMultiplePasswordToggles: function (toggleConfigs) {
        // Loop through each configuration and set up its password toggle
        toggleConfigs.forEach(config => {
            this.setupPasswordToggle(config.toggleId, config.fieldId, config.iconId);
        });
    },

    // Error feedback management
    getOrCreateErrorElement: function (inputElement, suffix = '-feedback') {
        const id = inputElement.id + suffix;
        let errorElement = document.getElementById(id);
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.id = id;
            errorElement.classList.add('field-error');
            inputElement.insertAdjacentElement('afterend', errorElement);
        }
        return errorElement;
    },

    setFieldError: function (inputId, message, suffix = '-feedback') {
        const input = document.getElementById(inputId);
        if (!input) return;
        const errorElement = this.getOrCreateErrorElement(input, suffix);
        errorElement.textContent = message || '';
    },

    clearFieldError: function (inputId, suffix = '-feedback') {
        this.setFieldError(inputId, '', suffix);
    },

    clearMultipleFieldErrors: function (fieldIds, suffix = '-feedback') {
        fieldIds.forEach(id => this.clearFieldError(id, suffix));
    },

    focusFirstError: function (fieldIds, suffix = '-feedback') {
        for (let i = 0; i < fieldIds.length; i++) {
            const errorElement = document.getElementById(fieldIds[i] + suffix);
            if (errorElement && errorElement.textContent.trim() !== '') {
                const input = document.getElementById(fieldIds[i]);
                try {
                    if (input) input.focus({ preventScroll: false });
                } catch (e) { }
                try {
                    errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } catch (e) { }
                break;
            }
        }
    },

    // Back navigation prevention
    preventBackNavigation: function () {
        history.replaceState(null, '', window.location.href);
        for (let i = 0; i < 5; i++) {
            history.pushState(null, '', window.location.href);
        }

        window.addEventListener('popstate', function () {
            history.pushState(null, '', window.location.href);
        });

        document.addEventListener('keydown', function (e) {
            if ((e.altKey && (e.keyCode === 37 || e.keyCode === 39)) ||
                (e.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(e.target.tagName))) {
                e.preventDefault();
                return false;
            }
        });

        window.addEventListener('pageshow', function (e) {
            if (e.persisted) window.location.reload(true);
        });
    },

    // Password validation utilities
    passwordValidation: {
        hasUpper: (password) => /[A-Z]/.test(password),
        hasLower: (password) => /[a-z]/.test(password),
        hasDigit: (password) => /\d/.test(password),
        hasSpecial: (password) => /[\W_]/.test(password),
        hasSpace: (password) => /\s/.test(password),
        isValidLength: (password) => password.length >= 8 && password.length <= 20,

        getPasswordProblems: function (password) {
            const problems = [];
            if (!this.isValidLength(password)) problems.push('8-20 characters');
            if (this.hasSpace(password)) problems.push('no spaces');
            if (!this.hasUpper(password)) problems.push('uppercase letter');
            if (!this.hasLower(password)) problems.push('lowercase letter');
            if (!this.hasDigit(password)) problems.push('digit');
            if (!this.hasSpecial(password)) problems.push('special character');
            return problems;
        },

        isValidPassword: function (password) {
            return this.hasUpper(password) &&
                this.hasLower(password) &&
                this.hasDigit(password) &&
                this.hasSpecial(password) &&
                this.isValidLength(password) &&
                !this.hasSpace(password);
        },

        getPasswordStrength: function (password) {
            if (password.length === 0) return 'Weak';

            const criteriaCount = [
                this.hasUpper(password),
                this.hasLower(password),
                this.hasDigit(password),
                this.hasSpecial(password),
                this.isValidLength(password)
            ].filter(Boolean).length;

            if (criteriaCount >= 5) return 'Strong';
            if (criteriaCount >= 3) return 'Medium';
            return 'Weak';
        }
    },

    // Form validation utilities
    validateField: function (element, validations) {
        if (!element) return null;
        const value = element.value || '';

        for (const validation of validations) {
            if (!validation.test(value)) {
                return validation.msg;
            }
        }
        return null;
    },

    validateForm: function (validationRules, stopAtFirst = false) {
        const errors = [];

        for (const rule of validationRules) {
            const element = rule.el || document.getElementById(rule.id);
            if (!element) continue;

            const errorMessage = this.validateField(element, rule.validations);
            if (errorMessage) {
                errors.push({ el: element, msg: errorMessage });
                if (stopAtFirst) break; // Stop at first error overall
            }
        }

        return errors;
    },

    displayFormErrors: function (errors) {
        errors.forEach((error) => {
            error.el.classList.add('form-error');

            let errorDiv = error.el.parentElement.querySelector('.error-message-' + error.el.id);
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.className = 'error-message-' + error.el.id + ' error-message';
                error.el.parentElement.appendChild(errorDiv);
            }
            errorDiv.textContent = error.msg;
            errorDiv.classList.remove('hidden');

            error.el.oninput = () => {
                error.el.classList.remove('form-error');
                if (errorDiv) errorDiv.classList.add('hidden');
                error.el.oninput = null;
            };
        });

        if (errors.length > 0) {
            errors[0].el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => errors[0].el.focus(), 300);
        }
    },

    // Time formatting utility
    formatMMSS: function (totalSeconds) {
        const sec = Math.max(0, Math.floor(totalSeconds || 0));
        const m = Math.floor(sec / 60);
        const s = sec % 60;
        const mm = String(m).padStart(2, '0');
        const ss = String(s).padStart(2, '0');
        return mm + ':' + ss;
    }
};