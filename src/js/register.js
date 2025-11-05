// First page Validations

// References to all the element
// These variables store references to HTML form fields so we can validate them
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

// Import Validation Functions
// Check if validation library is loaded
if (!window.Validation) {
    throw new Error('Validation library not loaded. Ensure validation/validation.js is included before register.js');
}

// Import all the validation functions we need for registration
// These functions check for various input errors and formatting issues
const disable_spaces = window.Validation.disable_spaces;                           // Prevents spaces in certain fields
const digit = window.Validation.digit;                                             // Checks for numbers
const consecutive_letters = window.Validation.consecutive_letters;                 // Finds repeated letters (aaa, bbb)
const words_words = window.Validation.words_words;                                 // Validates word patterns
const words_nospace = window.Validation.words_nospace;                             // Checks words without spaces
const lead_space = window.Validation.lead_space;                                   // Finds leading spaces
const trailing_space = window.Validation.trailing_space;                           // Finds trailing spaces
const double_space = window.Validation.double_space;                               // Finds double spaces
const repeat_seq = window.Validation.repeat_seq;                                   // Finds repeated sequences
const word_number = window.Validation.word_number;                                 // Validates word-number combinations
const cons_spaces = window.Validation.cons_spaces;                                 // Checks consecutive spaces
const prev_char = window.Validation.prev_char;                                     // Validates previous character
const each_char = window.Validation.each_char;                                     // Validates each character
const bet_letter = window.Validation.bet_letter;                                   // Validates between letters
const consecutive_special = window.Validation.consecutive_special;                 // Finds consecutive special chars
const start_with_lowercase = window.Validation.start_with_lowercase;               // Checks lowercase start
const middle_lowercase = window.Validation.middle_lowercase;                       // Checks middle lowercase
const spaces_only = window.Validation.spaces_only;                                 // Detects spaces-only input
const reserved_word = window.Validation.reserved_word;                             // Checks for reserved words
const caps = window.Validation.caps;                                               // Validates capitalization
const valid_email = window.Validation.valid_email;                                 // Email format validation
const email_double_at = window.Validation.email_double_at;                         // Checks for double @ symbols
const username_format = window.Validation.username_format;                         // Username format rules
const consecutive_chars = window.Validation.consecutive_chars;                     // Consecutive character check
const username_consecutive_underscore = window.Validation.username_consecutive_underscore; // Double underscores
const username_start_underscore = window.Validation.username_start_underscore;     // Username starts with _
const username_end_underscore = window.Validation.username_end_underscore;         // Username ends with _
const username_start_digits = window.Validation.username_start_digits;             // Username starts with numbers
const username_common_patterns = window.Validation.username_common_patterns;       // Common username patterns

// Prevent navigation Back
function preventBackNavigation() {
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
}
// Apply back navigation prevention
preventBackNavigation();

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

    // Password Visibility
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
        console.log('Password field found, setting up event listeners');
        password_field.addEventListener('input', () => {
            console.log('Password input event triggered, value length:', password_field.value.length);
            // Clear password taken flag when user starts typing
            window.passwordTaken = false;
            const errorDiv = password_field.parentElement.querySelector('.error-message-' + password_field.id);
            if (errorDiv) {
                errorDiv.textContent = '';
                errorDiv.classList.add('hidden');
            }
            password_field.classList.remove('form-error');
            // Show password strength
            passWord();
            // Also check password match if confirm password has value
            if (re_password_field && re_password_field.value.length > 0) {
                checkPasswordMatch();
            }
        });
        // Trigger when the password Strength show
        password_field.addEventListener('focus', () => {
            // console.log('Password field focused');
            passWord();
        });

        // Add a test function to window for debugging
        // window.testPasswordDisplay = function () {
        //     password_field.value = 'Test123!';
        //     passWord();
        //     console.log('Test password set and validation triggered');
        // };
        //     console.log('Password event listeners set up successfully');
        // } else {
        //     console.error('Password field not found!');
    }

    // Add event listener for confirm password field
    if (re_password_field) {
        re_password_field.addEventListener('input', checkPasswordMatch);
    }

    // Function to populate fields from session data when returning from second page
    async function populateFieldsFromSession() {
        try {
            const response = await fetch("../db/db_register.php?get_session=1");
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
                    calculateAge();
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

    // Utility function to calculate age from birthdate
    function calculateAgeFromDate(birthdate) {
        const today = new Date();
        let age = today.getFullYear() - birthdate.getFullYear();
        const monthDiff = today.getMonth() - birthdate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthdate.getDate())) {
            age -= 1;
        }
        return age;
    }

    // Automatic Calculate the age in the readonly input field
    function calculateAge() {
        const birthdateInput = document.getElementById('birthdate');
        const ageInput = document.getElementById('age');
        const birthdate = new Date(birthdateInput.value);
        ageInput.value = calculateAgeFromDate(birthdate);
    }
    window.calculateAge = calculateAge;

    // Password Validation Function
    const passwordValidation = {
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

        // Password Strength
        getPasswordStrength: function (password) {
            if (password.length === 0) return 'Weak';
            const criteriaCount = [
                this.hasUpper(password),
                this.hasLower(password),
                this.hasDigit(password),
                this.hasSpecial(password),
                this.isValidLength(password)
            ].filter(Boolean).length;
            // Must meet atleast 5 in the criteria
            if (criteriaCount >= 5) return 'Strong';
            // Must meet atleast 3 in the criteria
            if (criteriaCount >= 3) return 'Medium';
            return 'Weak';
        }
    };

    function isValidPassword(password) {
        return passwordValidation.isValidPassword(password);
    }

    function checkPasswordStrength(password) {
        return passwordValidation.getPasswordStrength(password);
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
        // Password Match
        if (passwordField.value === confirmPasswordField.value) {
            matchMessage.textContent = 'Passwords match.';
            matchMessage.className = 'password-match success';
            return true;
        }
        // Password do not match 
        else {
            matchMessage.textContent = 'Passwords do not match!';
            matchMessage.className = 'password-match error';
            return false;
        }
    }

    // Password validation function
    function passWord() {
        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('re_password');
        // "initialize in making the div or the helper of the div
        let strengthMessage = document.getElementById('password-strength-feedback');
        let matchMessage = document.getElementById('password-match-feedback');

        if (!passwordField) return false;
        const password = passwordField.value;

        // Create strength message element if it doesn't exist
        if (!strengthMessage && passwordField.parentElement) {
            const strengthDiv = document.createElement('div');

            // creating the id of the element 
            strengthDiv.id = 'password-strength-feedback';
            // Showing what is missing on the tailwind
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

                // Always show missing requirements while typing
                const missingReqs = passwordValidation.getPasswordProblems(password);
                if (missingReqs.length > 0) {
                    displayText += ` Missing: ${missingReqs.join(', ')}`;
                }
                // DOM Document Object Model how the js interacts with the HTML elements 
                strengthMessage.textContent = displayText;
                strengthMessage.className = className;
                strengthMessage.style.display = 'block';
                strengthMessage.style.visibility = 'visible';
                strengthMessage.style.fontSize = '0.875rem';
                strengthMessage.style.marginTop = '0.25rem';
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
        event.preventDefault(); // Stop page reload without checking the submission form

        // Clear previous inline errors and styles
        // Find all the elements with classes staring with error-message
        const prevErrors = form.querySelectorAll('[class^="error-message-"]');
        prevErrors.forEach(n => n.remove());

        form.querySelectorAll('input, select, textarea').forEach((el) => {
            // Remove the error validation all fields
            el.classList.remove('form-error');
            // Remove the old error validation to the new validation
            el.oninput = null;
        });

        // Validation checks for first page fields only
        // id as the string identifier, el as the DOM element from the const id nameEl, validations as the array validation objects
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
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => prev_char.test(val), msg: 'First Name must only contain letters, hyphens, or apostrophes.' },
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
                    { test: (val) => val.trim() === '' || !consecutive_letters.test(val), msg: 'Middle Initial must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => val.trim() === '' || val.trim().length === 1, msg: 'Middle Initial must be 1 character long.' },
                    { test: (val) => val.trim() === '' || /^[A-Z]$/.test(val.trim()), msg: 'Middle Initial must be a single uppercase letter.' },
                    { test: (val) => val.trim() === '' || !word_number.test(val), msg: 'Middle Name must not contain numbers written as words.' },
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
                    { test: (val) => prev_char.test(val), msg: 'Last Name must only contain letters, hyphens, or apostrophes.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'Last Name must be 2-15 characters long.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => words_words.test(val), msg: 'Each word must start with a capital letter followed by lowercase letters.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Last Name must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !word_number.test(val), msg: 'Last Name must not contain numbers written as words.' },
                    { test: (val) => !each_char.test(val), msg: 'Each word must be at least 2 characters.' },
                    { test: (val) => !bet_letter.test(val), msg: 'Hyphens and apostrophes must be between letters.' },
                    { test: (val) => val.trim().split(/\s+/).length <= 3, msg: 'Last Name must contain no more than 3 words.' },
                    { test: (val) => !/^[-']/.test(val.trim()), msg: 'Last Name must not start with hyphen or apostrophe.' },
                    { test: (val) => !/[-']$/.test(val.trim()), msg: 'Last Name must not end with hyphen or apostrophe.' },
                    { test: (val) => !consecutive_special.test(val), msg: 'Last Name must not contain consecutive hyphens or apostrophes.' },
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
                    { test: (val) => val.trim() === '' || !disable_spaces.test(val), msg: 'Extension Name cannot contain spaces.' },
                    { test: (val) => val.trim() === '' || !digit.test(val), msg: 'Extension Name must not contain digits.' },
                    { test: (val) => val.trim() === '' || !cons_spaces.test(val), msg: 'Extension Name must not contain multiple consecutive spaces.' },
                    { test: (val) => val.trim() === '' || !consecutive_letters.test(val), msg: 'Extension Name must not contain more than 2 consecutive duplicate letters.' },
                   // Check format first (period required)
                    {
                        test: (val) => {
                            const trimmed = val.trim();
                            const upperVal = trimmed.toUpperCase();
                            
                            if (['JR', 'SR'].includes(upperVal)) {
                                return false; // Missing period
                            }
                            return true;
                        },
                        msg: 'Jr. and Sr. must have a period at the end.'
                    },
                    // Then check capitalization
                    {
                        test: (val) => {
                            const trimmed = val.trim();
                            const upperVal = trimmed.toUpperCase();
                            
                            if (['JR.', 'SR.'].includes(upperVal)) {
                                return ['Jr.', 'Sr.'].includes(trimmed);
                            }
                            return true;
                        },
                        msg: 'Jr. and Sr. must start with uppercase followed by lowercase.'
                    },
                    {
                        test: (val) => {
                            const trimmed = val.trim();
                            return !/^(i{1,3}|i[vx]|x|vi{0,3})$/i.test(trimmed) || /^(I{1,3}|I[VX]|X|VI{0,3})$/.test(trimmed);
                        },
                        msg: 'Roman numerals I-X must be uppercase.'
                    },
                    { test: (val) => val.trim() === '' || ['Jr.', 'Sr.', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'].includes(val), msg: 'Please enter a valid extension (Jr., Sr., or Roman numerals I-X)' },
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
                            return calculateAgeFromDate(birthdate) >= 18;
                        },
                        msg: 'You must be at least 18 years old above to register.'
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
                        msg: 'You must be at least 18 years old above to register.'
                    },
                    {
                        test: (val) => {
                            const age = parseInt(val); // Convert input to a number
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
                    { test: (val) => !lead_space.test(val), msg: 'Email must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Email must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Email must not contain double spaces.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Email must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Email must not be a repeated sequence.' },
                    { test: (val) => !/^\./.test(val), msg: 'Email cannot start with a dot.' },
                    { test: (val) => /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(val) || !val.includes('@'), msg: 'Email contains invalid characters. Only letters, numbers, dots, hyphens, and underscores are allowed.' },
                    { test: (val) => val.includes('@'), msg: 'Email must contain an @ symbol.' },
                    { test: (val) => !email_double_at.test(val), msg: 'Email must contain only one @ symbol.' },
                    { test: (val) => !/\.@/.test(val), msg: 'Email cannot have a dot directly before @.' },
                    { test: (val) => !/@\./.test(val), msg: 'Email cannot have a dot directly after @.' },
                    {
                        test: (val) => {
                            if (!val.includes('@')) return true; // Skip this check if no @ symbol
                            const parts = val.split('@');
                            if (parts.length !== 2) return true; // Skip if multiple @ symbols
                            return parts[0].length >= 3 && parts[0].length <= 64;
                        },
                        msg: 'Email username part (before @) must be between 3 and 64 characters.'
                    },
                    {
                        test: (val) => {
                            if (!val.includes('@')) return true; // Skip this check if no @ symbol
                            const parts = val.split('@');
                            if (parts.length !== 2) return true; // Skip if multiple @ symbols
                            return parts[1].length >= 2; // Domain must have at least 2 characters
                        },
                        msg: 'Email domain part (after @) must have at least 2 characters.'
                    },
                    {
                        test: (val) => valid_email.test(val),
                        msg: 'Please enter a valid email from gmail.com or csucc.edu.ph domain.'
                    },
                    { test: (val) => !cons_spaces.test(val), msg: 'Email must not contain multiple consecutive spaces.' },
                ]
            },
            {
                id: 'username', el: usernameEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'User Name is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'User Name must not contain only spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'User Name cannot contain spaces.' },
                    { test: (val) => !lead_space.test(val), msg: 'User Name must not contain leading spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'User Name must not be a repeated sequence.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'User Name must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'Username must be 2-15 characters long.' },
                    { test: (val) => username_format.test(val), msg: 'User Name can only contain letters, digits, and underscores.' },
                    { test: (val) => /^[A-Z]/.test(val), msg: 'User Name must start with a capital letter.' },
                    // Second check: No capital letters after the first character
                    { test: (val) => /^[A-Z][^A-Z]*$/.test(val), msg: 'User Name cannot have capital letters after the first character.' },
                    // Third check: After first capital, only lowercase, digits, underscores allowed
                    { test: (val) => /^[A-Z][a-z0-9_]*$/.test(val),msg: 'User Name must contain only lowercase letters, digits, or underscores after the first letter.'},
                    { test: (val) => !username_start_underscore.test(val), msg: 'User Name cannot start with an underscore.' },
                    { test: (val) => !username_end_underscore.test(val), msg: 'User Name cannot end with an underscore.' },
                    { test: (val) => !username_consecutive_underscore.test(val), msg: 'User Name cannot contain consecutive underscores.' },
                    // { test: (val) => !consecutive_chars.test(val), msg: 'User Name cannot contain more than 2 consecutive identical characters.' },
                    { test: (val) => !trailing_space.test(val), msg: 'User Name must not contain trailing spaces.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'User Name cannot be a reserved word.' },
                    { test: (val) => !username_start_digits.test(val), msg: 'User Name cannot start with a digit.' },
                    { test: (val) => !username_common_patterns.test(val), msg: 'User Name is too common. Please choose a unique username.' },
                ]
            },
            {
                id: 'password', el: passwordEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Password is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Password must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Password must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Password must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Password must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Password cannot contain spaces.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Password must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'Password cannot contain more than 2 consecutive identical characters.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Password cannot be a common or reserved word.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Password cannot be all the same character.' },
                    { test: (val) => !/^(12345|password|qwerty|abc123|letmein|welcome)/i.test(val), msg: 'Password is too common. Please choose a stronger password.' },
                ]
            },
            {
                id: 're-password', el: re_passwordEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Confirm Password is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Confirm Password must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Confirm Password must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Confirm Password must not contain leading spaces.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Confirm Password must not contain more than 2 consecutive duplicate letters.' },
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

        // Validate all fields and collect ALL errors
        let errors = [];
        for (let i = 0; i < checks.length; i++) {
            const rule = checks[i]; // Get one field obj
            const el = rule.el || document.getElementById(rule.id); // Get DOM element
            if (!el) continue; // Skip if not found

            const raw = (el.value || ''); // Get input value

            if (rule.validations) {
                for (const v of rule.validations) { // loop through each validation
                    if (!v.test(raw)) { // if validation fails
                        errors.push({ el, msg: v.msg }); // Add to errors array 
                        break; // Only first error per field, but continue to next field
                    }
                }
            }
        }

        // If there are errors, display ALL of them
        if (errors.length > 0) {
            errors.forEach((error) => { // loop through each field that has a failsed validation
                error.el.classList.add('form-error');

                // Creating a message container
                let errorDiv = error.el.parentElement.querySelector('.error-message-' + error.el.id); // look for the existing error
                // Not found create another error-message
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'error-message-' + error.el.id + ' error-message';
                    error.el.parentElement.appendChild(errorDiv);
                }

                // Show the error message
                errorDiv.textContent = error.msg;
                errorDiv.classList.remove('hidden');

                // When user started typing clear the error message
                error.el.oninput = () => {
                    error.el.classList.remove('form-error');
                    if (errorDiv) errorDiv.classList.add('hidden');
                    error.el.oninput = null;
                };
            });

            // Focus on the first error field ans scroll to the first field with error
            errors[0].el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => errors[0].el.focus(), 300);
            return;
        }

        // Check Email is Taken
        // Check for duplicate email, username, or password before proceeding
        if (window.emailTaken) { // If email was found to exist in database
            const emailEl = document.getElementById('email'); // Get the email input field
            if (emailEl) { // Make sure the element exists
                emailEl.classList.add('form-error'); // Add red border styling to input
                emailEl.focus(); // Put cursor in the email field
                // Look for existing error message div using the naming pattern
                let errorDiv = emailEl.parentElement.querySelector('.error-message-' + emailEl.id);
                if (!errorDiv) { // If no error div exists, create one
                    errorDiv = document.createElement('div'); // Create new div element
                    errorDiv.className = 'error-message-' + emailEl.id + ' error-message'; // Set CSS classes
                    emailEl.parentElement.appendChild(errorDiv); // Add div after the input field
                }
                errorDiv.textContent = 'Email already exists. Please use a different email.'; // Set error message
                errorDiv.classList.remove('hidden'); // Make error message visible
            }
            return; // Stop form submission - don't continue
        }

        // Check Username is Taken
        if (window.usernameTaken) { // If username was found to exist in database
            const usernameEl = document.getElementById('username'); // Get the username input field
            if (usernameEl) { // Make sure the element exists
                usernameEl.classList.add('form-error'); // Add red border styling to input
                usernameEl.focus(); // Put cursor in the username field
                // Look for existing error message div using the naming pattern
                let errorDiv = usernameEl.parentElement.querySelector('.error-message-' + usernameEl.id);
                if (!errorDiv) { // If no error div exists, create one
                    errorDiv = document.createElement('div'); // Create new div element
                    errorDiv.className = 'error-message-' + usernameEl.id + ' error-message'; // Set CSS classes
                    usernameEl.parentElement.appendChild(errorDiv); // Add div after the input field
                }
                errorDiv.textContent = 'Username already taken. Please choose another.'; // Set error message
                errorDiv.classList.remove('hidden'); // Make error message visible
            }
            return; // Stop form submission - don't continue
        }

        // Check Password is Taken
        if (window.passwordTaken) { // If password was found to exist in database
            const passwordEl = document.getElementById('password'); // Get the password input field
            if (passwordEl) { // Make sure the element exists
                passwordEl.classList.add('form-error'); // Add red border styling to input
                passwordEl.focus(); // Put cursor in the password field
                // Look for existing error message div using the naming pattern
                let errorDiv = passwordEl.parentElement.querySelector('.error-message-' + passwordEl.id);
                if (!errorDiv) { // If no error div exists, create one
                    errorDiv = document.createElement('div'); // Create new div element
                    errorDiv.className = 'error-message-' + passwordEl.id + ' error-message'; // Set CSS classes
                    passwordEl.parentElement.appendChild(errorDiv); // Add div after the input field
                }
                errorDiv.textContent = 'Password already taken.'; // Set error message
                errorDiv.classList.remove('hidden'); // Make error message visible
            }
            return; // Stop form submission - don't continue
        }

        // First page only - store in session and redirect to second page 
        const formData = new FormData(form); // Create form data object from all form inputs
        // Add store_session parameter to formData
        formData.append('store_session', '1'); // Tell PHP to store data in session (not database yet)
        try {
            const response = await fetch("../db/db_register.php", { // Send data to PHP file
                method: "POST", // Use POST method to send data
                body: formData // Send the form data
            });
            const result = await response.json(); // Convert PHP response to JavaScript object
            if (result.status === "success") { // If PHP says data was stored successfully
                // Redirect to second page after store the data from the register first page
                window.location.href = "con_registration.php";
            } else {
                alert("Error: " + (result.message || "Failed to store registration data"));
            }
        } catch (error) {
            alert("Error: " + error.message);
        }
    });

    // Utility function to handle existence check using the same error system as form validation
    function checkExistence(fieldName, value, checkParam, existsMessage, flagName, onExists = null) {
        const element = document.getElementById(fieldName); // Get the input field element
        if (!element) return; // Exit if element doesn't exist
        // Use the same error div naming convention as form validation
        let errorDiv = element.parentElement.querySelector('.error-message-' + fieldName); // Look for existing error div
        if (value === '') { // If input field is empty
            if (errorDiv) { // If error div exists
                errorDiv.textContent = ''; // Clear error message
                errorDiv.classList.add('hidden'); // Hide error div
            }
            element.classList.remove('form-error'); // Remove red border from input
            window[flagName] = false; // Set flag to false (not taken)
            return; // Exit function - no need to check empty value
        }
        const formData = new FormData(); // Create form data to send to server
        formData.append(fieldName, value); // Add the field value (email/username/password)
        formData.append(checkParam, '1'); // Add check parameter (check_email, check_username, etc.)

        fetch('../db/db_register.php', { // Send request to PHP file
            method: 'POST', // Use POST method
            body: formData // Send the form data
        })
            .then(async (response) => { // When server responds
                const raw = await response.text(); // Get response as text
                try { return JSON.parse(raw); } catch (_) { throw new Error(raw); } // Convert to JSON
            })
            .then(data => { // When JSON is ready
                if (data && (data.error || data.exists)) { // If server says it exists or there's an error
                    const message = data.error || existsMessage; // Use server message or default message
                    // Create error div if it doesn't exist (using same system as form validation)
                    if (!errorDiv) { // If no error div exists yet
                        errorDiv = document.createElement('div'); // Create new div element
                        errorDiv.className = 'error-message-' + fieldName + ' error-message'; // Set CSS classes
                        element.parentElement.appendChild(errorDiv); // Add div after input field
                    }
                    errorDiv.textContent = message; // Set error message text
                    errorDiv.classList.remove('hidden'); // Make error message visible
                    element.classList.add('form-error'); // Add red border to input
                    window[flagName] = true; // Set flag to true (taken/exists)
                    if (onExists) onExists(); // Run callback function if provided (like hiding password strength)
                } else { // If server says it's available (doesn't exist)
                    if (errorDiv) { // If error div exists
                        errorDiv.textContent = ''; // Clear error message
                        errorDiv.classList.add('hidden'); // Hide error div
                    }
                    element.classList.remove('form-error'); // Remove red border from input
                    window[flagName] = false; // Set flag to false (not taken/available)
                }
            })
            .catch(error => { // If there's a network or server error
                if (errorDiv) { // If error div exists
                    errorDiv.textContent = ''; // Clear error message
                    errorDiv.classList.add('hidden'); // Hide error div
                }
                element.classList.remove('form-error'); // Remove red border from input
                window[flagName] = false; // Set flag to false (assume available on error)
            });
    }

    // Check Email Exist
    document.getElementById('email').addEventListener('blur', function () {
        checkExistence('email', this.value.trim(), 'check_email', 'Email already exists.', 'emailTaken');
    });
    // Clear email flag when user starts typing
    // This will always run when the user input a email address
    document.getElementById('email').addEventListener('input', function () {
        window.emailTaken = false;
        // Display the error validation text
        // the this is the email input element
        const errorDiv = this.parentElement.querySelector('.error-message-' + this.id);
        // Automatically Hide the text if the user retype another emailaddress
        if (errorDiv) {
            errorDiv.textContent = '';
            errorDiv.classList.add('hidden');
        }
        this.classList.remove('form-error');
    });

    // Check Username Exist
    document.getElementById('username').addEventListener('blur', function () {
        checkExistence('username', this.value.trim(), 'check_username', 'Username already taken.', 'usernameTaken');
    });
    // Clear username flag when user starts typing
    document.getElementById('username').addEventListener('input', function () {
        window.usernameTaken = false;
        const errorDiv = this.parentElement.querySelector('.error-message-' + this.id);
        if (errorDiv) {
            errorDiv.textContent = '';
            errorDiv.classList.add('hidden');
        }
        this.classList.remove('form-error');
    });

    // Check Password Exist
    document.getElementById('password').addEventListener('blur', function () {
        checkExistence('password', this.value.trim(), 'check_password', 'Password already taken.', 'passwordTaken', () => {
            const strengthEl = document.getElementById('password-strength-feedback');
            // This will show the password strength
            if (strengthEl) {
                strengthEl.textContent = '';
                strengthEl.classList.add('hidden');
            }
        });
    });
});