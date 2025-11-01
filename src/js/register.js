// DOM Elements
const firstnameEl = document.getElementById('first_name');
const middlenameEl = document.getElementById('middle_initial');
const lastnameEl = document.getElementById('last_name');
const extensionEl = document.getElementById('extension_name');
const sexEl = document.getElementById('sex');
const birthdateEl = document.getElementById('birthdate');
const ageEl = document.getElementById('age');
const emailEl = document.getElementById('email');
const usernameEl = document.getElementById('username');
const passwordEl = document.getElementById('password');
const re_passwordEl = document.getElementById('re_password');

// Password validation regex patterns
const passwordRegex = {
    hasUpper: /[A-Z]/,
    hasLower: /[a-z]/,
    hasDigit: /\d/,
    hasSpecial: /[\W_]/,
    hasLetter: /[A-Za-z]/,
    hasOnlyLetters: /^[A-Za-z]+$/,
    hasLettersAndNumbers: /^[A-Za-z0-9]+$/
};

// Password validation helper functions
const passwordValidation = {
    hasUpper: (password) => passwordRegex.hasUpper.test(password),
    hasLower: (password) => passwordRegex.hasLower.test(password),
    hasDigit: (password) => passwordRegex.hasDigit.test(password),
    hasSpecial: (password) => passwordRegex.hasSpecial.test(password),
    hasLetter: (password) => passwordRegex.hasLetter.test(password),
    hasOnlyLetters: (password) => passwordRegex.hasOnlyLetters.test(password),
    hasLettersAndNumbers: (password) => passwordRegex.hasLettersAndNumbers.test(password) && passwordValidation.hasDigit(password) && passwordValidation.hasLetter(password),
    isValidLength: (password) => password.length >= 8 && password.length <= 20
};

if (!window.Validation) {
    throw new Error('Validation library not loaded. Ensure validation/validation.js is included before register.js');
}

// Import validation functions used in first page only
const disable_spaces = window.Validation.disable_spaces;
const digit = window.Validation.digit;
const consecutive_letters = window.Validation.consecutive_letters;
const words_words = window.Validation.words_words;
const words_nospace = window.Validation.words_nospace;
const lead_space = window.Validation.lead_space;
const trailing_space = window.Validation.trailing_space;
const double_space = window.Validation.double_space;
const repeat_seq = window.Validation.repeat_seq;
const word_number = window.Validation.word_number;
const cons_spaces = window.Validation.cons_spaces;
const prev_char = window.Validation.prev_char;
const each_char = window.Validation.each_char;
const bet_letter = window.Validation.bet_letter;
const consecutive_special = window.Validation.consecutive_special;
const start_with_lowercase = window.Validation.start_with_lowercase;
const middle_lowercase = window.Validation.middle_lowercase;
const spaces_only = window.Validation.spaces_only;
const reserved_word = window.Validation.reserved_word;
const caps = window.Validation.caps;
const valid_email = window.Validation.valid_email;
const email_double_at = window.Validation.email_double_at;
const username_format = window.Validation.username_format;
const consecutive_chars = window.Validation.consecutive_chars;
const username_consecutive_underscore = window.Validation.username_consecutive_underscore;
const username_start_underscore = window.Validation.username_start_underscore;
const username_end_underscore = window.Validation.username_end_underscore;
const username_start_digits = window.Validation.username_start_digits;
const username_common_patterns = window.Validation.username_common_patterns;

// Back Navigation Prevention
(function () {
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
})();

document.addEventListener("DOMContentLoaded", () => {
    // Check if returning from second page with session data
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('edit') === '1') {
        // User is returning from second page to edit, populate fields from session
        populateFieldsFromSession();
    }

    // Resolve username input after DOM is ready and clear validity on input
    const username = document.getElementById('username');
    if (username) {
        username.addEventListener('input', () => username.setCustomValidity(''));
    }

    // Toggle Password Visibility
    const password_field = document.getElementById("password");
    const re_password_field = document.getElementById("re_password");
    const toggleButtons = document.querySelectorAll('#togglePassword');

    const bindToggle = (btn, input) => {
        if (!btn || !input) return;
        const icon = btn.querySelector('img');
        btn.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            if (icon) icon.src = show ? "../../images/icons/eye.png" : "../../images/icons/eye-slash.png";
        });
    };

    if (toggleButtons.length > 0) {
        bindToggle(toggleButtons[0], password_field);
        if (toggleButtons.length > 1) {
            bindToggle(toggleButtons[1], re_password_field);
        }
    }

    if (password_field) {
        console.log('✅ Password field found, setting up event listeners');

        password_field.addEventListener('input', () => {
            console.log('Password input event triggered, value length:', password_field.value.length);
            passWord();
            // Also check password match if confirm password has value
            if (re_password_field && re_password_field.value.length > 0) {
                checkPasswordMatch();
            }
        });

        // Also trigger on focus to show strength indicator
        password_field.addEventListener('focus', () => {
            console.log('Password field focused');
            passWord();
        });

        // Add a test function to window for debugging
        window.testPasswordDisplay = function () {
            password_field.value = 'Test123!';
            passWord();
            console.log('Test password set and validation triggered');
        };

        console.log('Password event listeners set up successfully');
    } else {
        console.error('❌ Password field not found!');
    }

    // Add event listener for confirm password field
    if (re_password_field) {
        re_password_field.addEventListener('input', checkPasswordMatch);
    }

    // Function to populate fields from session data when returning from second page
    async function populateFieldsFromSession() {
        try {
            const response = await fetch("../db/get_registration_session.php");
            const result = await response.json();

            if (result.status === "success" && result.data) {
                const data = result.data;

                // Populate form fields
                if (data.first_name) document.getElementById('first_name').value = data.first_name;
                if (data.middle_initial) document.getElementById('middle_initial').value = data.middle_initial;
                if (data.last_name) document.getElementById('last_name').value = data.last_name;
                if (data.extension_name) document.getElementById('extension_name').value = data.extension_name;
                if (data.sex) document.getElementById('sex').value = data.sex;
                if (data.birthdate) {
                    document.getElementById('birthdate').value = data.birthdate;
                    calculateAge(); // Recalculate age
                }
                if (data.email) document.getElementById('email').value = data.email;
                if (data.username) document.getElementById('username').value = data.username;
                if (data.password) document.getElementById('password').value = data.password;
                if (data.re_password) document.getElementById('re_password').value = data.re_password;

                // Trigger password validation if password exists
                if (data.password) {
                    passWord();
                }
            }
        } catch (error) {
            console.error('Error loading session data:', error);
        }
    }

    // Automatic Calculate the age in the readonly input field
    function calculateAge() {
        const birthdateInput = document.getElementById('birthdate');
        const ageInput = document.getElementById('age');
        const birthdate = new Date(birthdateInput.value);
        const today = new Date();
        let age = today.getFullYear() - birthdate.getFullYear();
        const monthDiff = today.getMonth() - birthdate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthdate.getDate())) {
            age -= 1;
        }
        ageInput.value = age;
    }
    window.calculateAge = calculateAge;

    // Function to validate password rules
    function isValidPassword(password) {
        const valid = passwordValidation.hasUpper(password) &&
            passwordValidation.hasLower(password) &&
            passwordValidation.hasDigit(password) &&
            passwordValidation.hasSpecial(password) &&
            passwordValidation.isValidLength(password);
        return valid;
    }

    // Function to check password strength
    function checkPasswordStrength(password) {
        if (password.length === 0) return 'Weak';

        const hasUpper = passwordValidation.hasUpper(password);
        const hasLower = passwordValidation.hasLower(password);
        const hasDigit = passwordValidation.hasDigit(password);
        const hasSpecial = passwordValidation.hasSpecial(password);
        const validLength = passwordValidation.isValidLength(password);

        // Count criteria met
        let criteriaCount = 0;
        if (hasUpper) criteriaCount++;
        if (hasLower) criteriaCount++;
        if (hasDigit) criteriaCount++;
        if (hasSpecial) criteriaCount++;
        if (validLength) criteriaCount++;

        console.log('Password criteria:', { hasUpper, hasLower, hasDigit, hasSpecial, validLength, criteriaCount });

        // Determine strength based on criteria met
        if (criteriaCount >= 5) {
            return 'Strong';
        } else if (criteriaCount >= 3) {
            return 'Medium';
        } else {
            return 'Weak';
        }
    }

    // Function to check if passwords match
    function checkPasswordMatch() {
        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('re_password');
        const matchMessage = document.getElementById('password-match-feedback');
        if (!passwordField || !confirmPasswordField || !matchMessage) return false;

        if (passwordField.value.length === 0 || confirmPasswordField.value.length === 0) {
            matchMessage.textContent = '';
            matchMessage.className = 'password-match hidden';
            return false;
        }

        if (passwordField.value === confirmPasswordField.value) {
            matchMessage.textContent = 'Passwords match.';
            matchMessage.className = 'password-match success';
            return true;
        } else {
            matchMessage.textContent = 'Passwords do not match!';
            matchMessage.className = 'password-match error';
            return false;
        }
    }

    // Password validation function
    function passWord() {
        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('re_password');
        let strengthMessage = document.getElementById('password-strength-feedback');
        let matchMessage = document.getElementById('password-match-feedback');

        if (!passwordField) return false;

        const password = passwordField.value;

        // Create strength message element if it doesn't exist
        if (!strengthMessage && passwordField.parentElement) {
            const strengthDiv = document.createElement('div');
            strengthDiv.id = 'password-strength-feedback';
            strengthDiv.className = 'password-help';
            passwordField.parentElement.appendChild(strengthDiv);
            strengthMessage = strengthDiv;
        }

        // Create match message element if it doesn't exist
        if (!matchMessage && confirmPasswordField && confirmPasswordField.parentElement) {
            const matchDiv = document.createElement('div');
            matchDiv.id = 'password-match-feedback';
            matchDiv.className = 'password-match';
            confirmPasswordField.parentElement.appendChild(matchDiv);
            matchMessage = matchDiv;
        }

        // If server says password is taken, hide strength indicator
        if (window.passwordTaken) {
            if (strengthMessage) {
                strengthMessage.textContent = '';
                strengthMessage.className = 'password-help hidden';
            }
            return false;
        }

        // Always show password strength and requirements
        if (password.length > 0) {
            const strength = checkPasswordStrength(password);
            const isValid = isValidPassword(password);

            if (strengthMessage) {
                let displayText = `Password strength: ${strength}`;
                let className = `password-help ${strength.toLowerCase()}`;

                if (!isValid) {
                    const missingReqs = [];
                    if (!passwordValidation.isValidLength(password)) missingReqs.push('8-20 characters');
                    if (!passwordValidation.hasUpper(password)) missingReqs.push('uppercase letter');
                    if (!passwordValidation.hasLower(password)) missingReqs.push('lowercase letter');
                    if (!passwordValidation.hasDigit(password)) missingReqs.push('digit');
                    if (!passwordValidation.hasSpecial(password)) missingReqs.push('special character');

                    if (missingReqs.length > 0) {
                        displayText += ` | Missing: ${missingReqs.join(', ')}`;
                    }
                }

                strengthMessage.textContent = displayText;
                strengthMessage.className = className;
                strengthMessage.style.display = 'block';
                strengthMessage.style.visibility = 'visible';
                strengthMessage.style.fontSize = '12px';
                strengthMessage.style.marginTop = '4px';
                strengthMessage.style.fontWeight = '500';

                // Set color based on strength
                if (strength === 'Strong') {
                    strengthMessage.style.color = '#198754'; // Green
                } else if (strength === 'Medium') {
                    strengthMessage.style.color = '#FFA500'; // Orange
                } else {
                    strengthMessage.style.color = '#dc3545'; // Red
                }

                console.log('Password strength updated:', strength, 'Valid:', isValid, 'Text:', displayText);
            }
        } else {
            if (strengthMessage) {
                strengthMessage.textContent = '';
                strengthMessage.className = 'password-help hidden';
                strengthMessage.style.display = 'none';
            }
        }

        // Always enable confirm password field
        if (confirmPasswordField) {
            confirmPasswordField.disabled = false;
        }

        // Check if passwords match
        if (confirmPasswordField && confirmPasswordField.value.length > 0) {
            checkPasswordMatch();
        }

        return isValidPassword(password);
    }

    // Form submission for first page - validate and store in session
    const form = document.getElementById("form-reg");
    if (!form) return;

    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        // Clear previous inline errors and styles
        const prevErrors = form.querySelectorAll('[class^="error-message-"]');
        prevErrors.forEach(n => n.remove());
        form.querySelectorAll('input, select, textarea').forEach((el) => {
            el.classList.remove('form-error');
            el.oninput = null;
        });

        // Validation checks for first page fields only
        const checks = [
            {
                id: 'firstname', el: firstnameEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'First Name is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'First Name must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'First Name must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'First Name must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'First Name must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'First Name must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'First Name must not contain multiple consecutive spaces.' },
                    { test: (val) => !digit.test(val), msg: 'First Name must not contain digits.' },
                    { test: (val) => prev_char.test(val), msg: 'First Name must only contain letters, single space, hyphens, or apostrophes.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'First Name must be 2-15 characters long.' },
                    { test: (val) => words_words.test(val), msg: 'Each word must start with a capital letter followed by lowercase letters.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'First Name must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !word_number.test(val), msg: 'First Name must not contain numbers written as words.' },
                    { test: (val) => !each_char.test(val), msg: 'Each word must be at least 2 characters.' },
                    { test: (val) => !bet_letter.test(val), msg: 'Hyphens and apostrophes must be between letters.' },
                    { test: (val) => val.trim().split(/\s+/).length <= 3, msg: 'First Name must contain no more than 3 words.' },
                    { test: (val) => !/^[-']/.test(val.trim()), msg: 'First Name must not start with hyphen or apostrophe.' },
                    { test: (val) => !/[-']$/.test(val.trim()), msg: 'First Name must not end with hyphen or apostrophe.' },
                    { test: (val) => !consecutive_special.test(val), msg: 'First Name must not contain consecutive hyphens or apostrophes.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First Name must start with a capital letter.' },
                    { test: (val) => !middle_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'First Name cannot be a reserved word.' },
                    { test: (val) => /^[\p{L}\s'-]+$/u.test(val), msg: 'First Name contains invalid characters.' },
                    { test: (val) => !caps.test(val), msg: 'Only the first letter of each word should be capitalized.' },
                ]
            },
            {
                id: 'middleinitial', el: middlenameEl,
                validations: [
                    { test: (val) => val === '' || !spaces_only.test(val), msg: 'Middle Name must not contain only spaces.' },
                    { test: (val) => val.trim() === '' || !repeat_seq.test(val), msg: 'Middle Name must not be a repeated sequence.' },
                    { test: (val) => val.trim() === '' || !lead_space.test(val), msg: 'Middle Name must not contain leading spaces.' },
                    { test: (val) => val.trim() === '' || !trailing_space.test(val), msg: 'Middle Name must not contain trailing spaces.' },
                    { test: (val) => val.trim() === '' || !double_space.test(val), msg: 'Middle Name must not contain double spaces.' },
                    { test: (val) => val.trim() === '' || !cons_spaces.test(val), msg: 'Middle Name must not contain multiple consecutive spaces.' },
                    { test: (val) => val.trim() === '' || !digit.test(val), msg: 'Middle Name must not contain digits.' },
                    { test: (val) => val.trim() === '' || prev_char.test(val), msg: 'Middle Name must only contain letters, single space, hyphens, or apostrophes.' },
                    { test: (val) => val.trim() === '' || (val.trim().length >= 2 && val.trim().length <= 15), msg: 'Middle Name must be 2-15 characters long.' },
                    { test: (val) => val.trim() === '' || words_words.test(val), msg: 'Each word must start with a capital letter followed by lowercase letters.' },
                    { test: (val) => val.trim() === '' || !consecutive_letters.test(val), msg: 'Middle Name must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => val.trim() === '' || !word_number.test(val), msg: 'Middle Name must not contain numbers written as words.' },
                    { test: (val) => val.trim() === '' || !each_char.test(val), msg: 'Each word must be at least 2 characters.' },
                    { test: (val) => val.trim() === '' || !bet_letter.test(val), msg: 'Hyphens and apostrophes must be between letters.' },
                    { test: (val) => val.trim() === '' || !/^[-']/.test(val.trim()), msg: 'Middle Name must not start with hyphen or apostrophe.' },
                    { test: (val) => val.trim() === '' || !/[-']$/.test(val.trim()), msg: 'Middle Name must not end with hyphen or apostrophe.' },
                    { test: (val) => val.trim() === '' || !consecutive_special.test(val), msg: 'Middle Name must not contain consecutive hyphens or apostrophes.' },
                    { test: (val) => val.trim() === '' || !start_with_lowercase.test(val), msg: 'Middle Name must start with a capital letter.' },
                    { test: (val) => val.trim() === '' || !middle_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => val.trim() === '' || !reserved_word.test(val.trim()), msg: 'Middle Name cannot be a reserved word.' },
                    { test: (val) => val.trim() === '' || /^[\p{L}\s'-]+$/u.test(val), msg: 'Middle Name contains invalid characters.' },
                    { test: (val) => val.trim() === '' || !caps.test(val), msg: 'Only the first letter of each word should be capitalized.' },
                ]
            },
            {
                id: 'lastname', el: lastnameEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Last Name is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Last Name must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Last Name must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Last Name must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Last Name must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Last Name must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Last Name must not contain multiple consecutive spaces.' },
                    { test: (val) => !digit.test(val), msg: 'Last Name must not contain digits.' },
                    { test: (val) => prev_char.test(val), msg: 'Last Name must only contain letters, single space, hyphens, or apostrophes.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'Last Name must be 2-15 characters long.' },
                    { test: (val) => words_words.test(val), msg: 'Each word must start with a capital letter followed by lowercase letters.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Last Name must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !word_number.test(val), msg: 'Last Name must not contain numbers written as words.' },
                    { test: (val) => !each_char.test(val), msg: 'Each word must be at least 2 characters.' },
                    { test: (val) => !bet_letter.test(val), msg: 'Hyphens and apostrophes must be between letters.' },
                    { test: (val) => val.trim().split(/\s+/).length <= 3, msg: 'Last Name must contain no more than 3 words.' },
                    { test: (val) => !/^[-']/.test(val.trim()), msg: 'Last Name must not start with hyphen or apostrophe.' },
                    { test: (val) => !/[-']$/.test(val.trim()), msg: 'Last Name must not end with hyphen or apostrophe.' },
                    { test: (val) => !consecutive_special.test(val), msg: 'Last Name must not contain consecutive hyphens or apostrophes.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Last Name must start with a capital letter.' },
                    { test: (val) => !middle_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Last Name cannot be a reserved word.' },
                    { test: (val) => /^[\p{L}\s'-]+$/u.test(val), msg: 'Last Name contains invalid characters.' },
                    { test: (val) => !caps.test(val), msg: 'Only the first letter of each word should be capitalized.' },
                ]
            },
            {
                id: 'extensionName', el: extensionEl,
                validations: [
                    { test: (val) => val === '' || !spaces_only.test(val), msg: 'Extension Name must not contain only spaces.' },
                    { test: (val) => val.trim() === '' || !repeat_seq.test(val), msg: 'Extension Name must not be a repeated sequence.' },
                    { test: (val) => val.trim() === '' || !lead_space.test(val), msg: 'Extension Name must not contain leading spaces.' },
                    { test: (val) => val.trim() === '' || !trailing_space.test(val), msg: 'Extension Name must not contain trailing spaces.' },
                    { test: (val) => val.trim() === '' || !double_space.test(val), msg: 'Extension Name must not contain double spaces.' },
                    { test: (val) => val.trim() === '' || !cons_spaces.test(val), msg: 'Extension Name must not contain multiple consecutive spaces.' },
                    { test: (val) => val.trim() === '' || ['Jr.', 'Sr.', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'].includes(val), msg: 'Invalid Extension Name.' },
                ]
            },
            {
                id: 'sex', el: sexEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Sex is required.' },
                    { test: (val) => val.trim() !== '' && ['Male', 'Female'].includes(val), msg: 'Please select a valid Sex.' },
                ]
            },
            {
                id: 'birthdate', el: birthdateEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Birthdate is required.' },
                    {
                        test: (val) => {
                            if (!val) return false;
                            const birthdate = new Date(val);
                            return !isNaN(birthdate.getTime());
                        },
                        msg: 'Please enter a valid date.'
                    },
                    {
                        test: (val) => {
                            if (!val) return false;
                            const birthdate = new Date(val);
                            const today = new Date();
                            return birthdate <= today;
                        },
                        msg: 'Birthdate cannot be in the future.'
                    },
                    {
                        test: (val) => {
                            if (!val) return false;
                            const birthdate = new Date(val);
                            const today = new Date();
                            const maxAge = 120;
                            let age = today.getFullYear() - birthdate.getFullYear();
                            return age <= maxAge;
                        },
                        msg: 'Please enter a valid birthdate.'
                    },
                    {
                        test: (val) => {
                            if (!val) return false;
                            const birthdate = new Date(val);
                            const today = new Date();
                            let age = today.getFullYear() - birthdate.getFullYear();
                            const monthDiff = today.getMonth() - birthdate.getMonth();
                            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthdate.getDate())) {
                                age -= 1;
                            }
                            return age >= 18;
                        },
                        msg: 'You must be at least 18 years old to register.'
                    }
                ]
            },
            {
                id: 'age', el: ageEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Age is required.' },
                    {
                        test: (val) => {
                            const age = parseInt(val);
                            return !isNaN(age) && age > 0;
                        },
                        msg: 'Age must be a valid number.'
                    },
                    {
                        test: (val) => {
                            const age = parseInt(val);
                            return age >= 18;
                        },
                        msg: 'You must be at least 18 years old to register.'
                    },
                    {
                        test: (val) => {
                            const age = parseInt(val);
                            return age <= 120;
                        },
                        msg: 'Please enter a valid age.'
                    }
                ]
            },
            {
                id: 'email', el: emailEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Email is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Email must not contain only spaces.' },
                    { test: (val) => val.includes('@'), msg: 'Email must contain an @ symbol.' },
                    { test: (val) => !email_double_at.test(val), msg: 'Email must contain only one @ symbol.' },
                    { test: (val) => !lead_space.test(val), msg: 'Email must not contain leading spaces.' },
                    {
                        test: (val) => {
                            const parts = val.split('@');
                            return parts.length === 2 && parts[0].length >= 3 && parts[0].length <= 64;
                        },
                        msg: 'Email must be between 3 and 64 characters.'
                    },
                    {
                        test: (val) => valid_email.test(val),
                        msg: 'Please enter a valid email from gmail.com or csucc.edu.ph domain.'
                    },
                    { test: (val) => !/\.@/.test(val), msg: 'Email cannot have a dot directly before @.' },
                    { test: (val) => !/@\./.test(val), msg: 'Email cannot have a dot directly after @.' },
                    { test: (val) => !/^\./.test(val), msg: 'Email cannot start with a dot.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Email must not be a repeated sequence.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Email must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Email must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Email must not contain multiple consecutive spaces.' },
                ]
            },
            {
                id: 'username', el: usernameEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'User Name is required.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'User Name cannot contain spaces.' },
                    { test: (val) => !lead_space.test(val), msg: 'User Name must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'User Name must not contain trailing spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'User Name must not be a repeated sequence.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'Username must be 2-15 characters long.' },
                    { test: (val) => words_nospace.test(val), msg: 'Each word must start with a capital letter followed by lowercase letters.' },
                    { test: (val) => username_format.test(val), msg: 'User Name can only contain letters, digits, and underscores.' },
                    { test: (val) => !username_start_underscore.test(val), msg: 'User Name cannot start with an underscore.' },
                    { test: (val) => !username_end_underscore.test(val), msg: 'User Name cannot end with an underscore.' },
                    { test: (val) => !username_consecutive_underscore.test(val), msg: 'User Name cannot contain consecutive underscores.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'User Name cannot contain more than 2 consecutive identical characters.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'User Name cannot be a reserved word.' },
                    { test: (val) => !username_start_digits.test(val), msg: 'User Name cannot start with a digit.' },
                    { test: (val) => !username_common_patterns.test(val), msg: 'User Name is too common. Please choose a unique username.' },
                ]
            },
            {
                id: 'password', el: passwordEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Password is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Password must not contain any spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Password must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Password must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Password must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Password cannot contain spaces.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'Password cannot contain more than 2 consecutive identical characters.' },
                    { test: (val) => passwordValidation.isValidLength(val), msg: 'Password must be 8-20 characters long.' },
                    { test: (val) => passwordValidation.hasUpper(val), msg: 'Password must include at least one uppercase letter.' },
                    { test: (val) => passwordValidation.hasLower(val), msg: 'Password must include at least one lowercase letter.' },
                    { test: (val) => passwordValidation.hasDigit(val), msg: 'Password must include at least one digit.' },
                    { test: (val) => passwordValidation.hasSpecial(val), msg: 'Password must include at least one special character.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Password cannot be a common or reserved word.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Password cannot be all the same character.' },
                    { test: (val) => !/^(12345|password|qwerty|abc123|letmein|welcome)/i.test(val), msg: 'Password is too common. Please choose a stronger password.' },
                ]
            },
            {
                id: 're-password', el: re_passwordEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Confirm Password is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Confirm Password must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Confirm Password must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Confirm Password must not contain leading spaces.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'Confirm Password cannot contain more than 2 consecutive identical characters.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Confirm Password must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Confirm Password cannot contain spaces.' },
                    { test: (val) => val.length >= 8 && val.length <= 20, msg: 'Confirm Password must be 8-20 characters long.' },
                    // Ensure password field has value first
                    {
                        test: (val) => {
                            const passwordField = document.getElementById('password');
                            return passwordField && passwordField.value.length > 0;
                        },
                        msg: 'Please enter your password first before confirming.'
                    },
                    // Password match (MOST IMPORTANT)
                    {
                        test: (val) => {
                            const passwordField = document.getElementById('password');
                            if (!passwordField || passwordField.value.length === 0) return true;
                            return val === passwordField.value;
                        },
                        msg: 'Passwords do not match!'
                    },
                ]
            }
        ];

        let errors = [];

        // Validate all fields
        for (let i = 0; i < checks.length; i++) {
            const rule = checks[i];
            const el = rule.el || document.getElementById(rule.id);
            if (!el) continue;

            const raw = (el.value || '');

            if (rule.validations) {
                for (const v of rule.validations) {
                    if (!v.test(raw)) {
                        errors.push({ el, msg: v.msg });
                        break;
                    }
                }
            }
        }

        // If there are errors, display them
        if (errors.length > 0) {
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

            errors[0].el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => errors[0].el.focus(), 300);
            return;
        }

        // // Check for duplicate flags
        // if (window.emailTaken) {
        //     const emailEl = document.getElementById('email');
        //     if (emailEl) emailEl.focus();
        //     alert('Email already exists. Please use a different email.');
        //     return;
        // }
        // if (window.usernameTaken) {
        //     const userEl = document.getElementById('username');
        //     if (userEl) userEl.focus();
        //     alert('Username already taken. Please choose another.');
        //     return;
        // }
        // if (window.passwordTaken) {
        //     const passEl = document.getElementById('password');
        //     if (passEl) passEl.focus();
        //     alert('Password already taken. Please choose another.');
        //     return;
        // }

        // Ensure age is populated
        // try {
        //     const b = document.getElementById('birthdate')?.value;
        //     const ageElLocal = document.getElementById('age');
        //     if (b && ageElLocal && !ageElLocal.value) {
        //         const bd = new Date(b);
        //         const td = new Date();
        //         let ageNum = td.getFullYear() - bd.getFullYear();
        //         const md = td.getMonth() - bd.getMonth();
        //         if (md < 0 || (md === 0 && td.getDate() < bd.getDate())) ageNum--;
        //         ageElLocal.value = ageNum;
        //     }
        // } catch (_) { }

        // First page only - store in session and redirect to second page
        const formData = new FormData(form);

        try {
            const response = await fetch("../db/store_registration_session.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (result.status === "success") {
                // Redirect to second page
                window.location.href = "con_registration.php";
            } else {
                alert("Error: " + (result.message || "Failed to store registration data"));
            }
        } catch (error) {
            alert("Error: " + error.message);
        }
    });

    // CHECK EXIST EMAIL
    document.getElementById('email').addEventListener('blur', function () {
        const email = this.value.trim();
        let emailFeedback = document.getElementById('email-feedback');

        if (!emailFeedback) {
            emailFeedback = document.createElement('div');
            emailFeedback.id = 'email-feedback';
            emailFeedback.className = 'text-sm mt-1 font-medium';
            this.parentElement.appendChild(emailFeedback);
        }

        if (email === '') {
            emailFeedback.textContent = '';
            emailFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
            window.emailTaken = false;
            return;
        }

        const formData = new FormData();
        formData.append('email', email);
        formData.append('check_email', '1');

        fetch('../db/db_register.php', {
            method: 'POST',
            body: formData
        })
            .then(async (response) => {
                const raw = await response.text();
                try { return JSON.parse(raw); } catch (_) { throw new Error(raw); }
            })
            .then(data => {
                emailFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
                if (data && data.error) {
                    emailFeedback.textContent = data.error;
                    emailFeedback.classList.add('text-red-500');
                    window.emailTaken = true;
                } else if (data && data.exists) {
                    emailFeedback.textContent = 'Email already exists.';
                    emailFeedback.classList.add('text-red-500');
                    window.emailTaken = true;
                } else {
                    emailFeedback.textContent = '';
                    window.emailTaken = false;
                }
            })
            .catch(error => {
                emailFeedback.textContent = '';
                emailFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
            });
    });

    // CHECK EXIST USER NAME
    document.getElementById('username').addEventListener('blur', function () {
        const username = this.value.trim();
        let usernameFeedback = document.getElementById('username-feedback');

        if (!usernameFeedback) {
            usernameFeedback = document.createElement('div');
            usernameFeedback.id = 'username-feedback';
            usernameFeedback.className = 'text-sm mt-1 font-medium';
            this.parentElement.appendChild(usernameFeedback);
        }

        if (username === '') {
            usernameFeedback.textContent = '';
            usernameFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
            window.usernameTaken = false;
            return;
        }

        const formData = new FormData();
        formData.append('username', username);
        formData.append('check_username', '1');

        fetch('../db/db_register.php', {
            method: 'POST',
            body: formData
        })
            .then(async (response) => {
                const raw = await response.text();
                try { return JSON.parse(raw); } catch (_) { throw new Error(raw); }
            })
            .then(data => {
                usernameFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
                if (data && data.exists) {
                    usernameFeedback.textContent = 'Username already taken.';
                    usernameFeedback.classList.add('text-red-500');
                    window.usernameTaken = true;
                } else {
                    usernameFeedback.textContent = '';
                    window.usernameTaken = false;
                }
            })
            .catch(error => {
                usernameFeedback.textContent = '';
                usernameFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
            });
    });

    // CHECK EXIST PASSWORD
    document.getElementById('password').addEventListener('blur', function () {
        const password = this.value.trim();
        let passwordFeedback = document.getElementById('password-feedback');

        if (!passwordFeedback) {
            passwordFeedback = document.createElement('div');
            passwordFeedback.id = 'password-feedback';
            passwordFeedback.className = 'text-sm mt-1 font-medium';
            this.parentElement.appendChild(passwordFeedback);
        }

        if (password === '') {
            passwordFeedback.textContent = '';
            passwordFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
            window.passwordTaken = false;
            return;
        }

        const formData = new FormData();
        formData.append('password', password);
        formData.append('check_password', '1');

        fetch('../db/db_register.php', {
            method: 'POST',
            body: formData
        })
            .then(async (response) => {
                const raw = await response.text();
                try { return JSON.parse(raw); } catch (_) { throw new Error(raw); }
            })
            .then(data => {
                passwordFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
                if (data && data.exists) {
                    passwordFeedback.textContent = 'Password already taken.';
                    passwordFeedback.classList.add('text-red-500');
                    window.passwordTaken = true;
                    const strengthEl = document.getElementById('password-strength-feedback');
                    if (strengthEl) {
                        strengthEl.textContent = '';
                        strengthEl.classList.add('hidden');
                    }
                } else {
                    passwordFeedback.textContent = '';
                    window.passwordTaken = false;
                    const strengthEl = document.getElementById('password-strength-feedback');
                    if (strengthEl) {
                        strengthEl.classList.remove('hidden');
                        if (typeof passWord === 'function') passWord();
                    }
                }
            })
            .catch(error => {
                passwordFeedback.textContent = '';
                passwordFeedback.classList.remove('error', 'success', 'text-red-500', 'text-green-500');
            });
    });
});