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
const purokEl = document.getElementById('purok');
const barangayEl = document.getElementById('barangay');
const cityEl = document.getElementById('city');
const provinceEl = document.getElementById('province');
const counrtyEl = document.getElementById('counrty');
const zipcodeEl = document.getElementById('zipcode');
const auth1El = document.getElementById('auth1');
const auth2El = document.getElementById('auth2');
const auth3El = document.getElementById('auth3');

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
const disable_spaces = /\s/;
const digit = /\d/; // Prevent digits
const consecutive_letters = /([A-Za-z])\1{2}/; // Avoid more than 2 identical consecutive letters
const words_words = /^[A-Z][a-z'-]*(\s[A-Z][a-z'-]*)*$/; // Starts with capital letter, followed by lowercase
const lead_space = /^\s/; // Prevent spaces at the start
const trailing_space = / $/; // Prevent spaces at the end
const double_space = /  /; // Prevent double spaces
const repeat_seq = /^([A-Za-z]{2,})\1+$/; // Prevent repeated sequences like "aaaa" or "abab"
const letter_number = /^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z0-9]+$/;
const word_number = /\b(one|two|three|four|five|six|seven|eight|nine|ten)\b/i; // Prevent numbers written as words
const cons_spaces = /\s{2,}/; // Prevent multiple spaces between words
const prev_char = /^[A-Za-z\s'-]+$/; // Prevent special characters other than hyphen or apostrophe
const each_char = /\b[A-Za-z]{1}\b/; // Finds single-character words
const bet_letter = /(^[-'])|([-']$)|([-']{2,})/;
const consecutive_special = /[-']{2,}/; // Multiple consecutive hyphens/apostrophes
const start_with_lowercase = /^[a-z]/; // Starts with lowercase
const middle_lowercase = /\s[a-z]/; // Word starts with lowercase after space
const spaces_only = /^\s+$/;
const reserved_word = /^(test|admin|user|unknown|undefined|null)$/i;
const caps = /[A-Z]{2,}/; // Multiple consecutive capital letters
const valid_email = /^(?!.*(.)\1{2})(?!.*\s{2})[a-zA-Z0-9._%+\-]+@(gmail\.com|csucc\.edu\.ph)$/;

const email_format = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Basic email format
const email_double_at = /@.*@/; // No multiple @ symbols

const username_format = /^[a-zA-Z0-9_]+$/; // Only letters, digits, and underscore
const username_letter_digit = /^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z0-9_]+$/; // Must have both letters and digits
// const username_consecutive_chars = /(.)\1{2,}/; // No more than 2 consecutive identical characters
const username_consecutive_underscore = /_{2,}/; // No consecutive underscores
const username_start_underscore = /^_/; // Cannot start with underscore
const username_end_underscore = /_$/; // Cannot end with underscore
const username_only_digits = /^\d+$/; // Cannot be only digits
const username_start_digits = /^\d/; // Cannot be start digits
const username_only_letters = /^[a-zA-Z]+$/; // Cannot be only letters
const username_common_patterns = /^(user\d+|admin\d+|test\d+)$/i; // Prevent user1, admin123, test5, etc.

// Early back button trap: run ASAP to avoid navigating back
(function () {
    try {
        history.replaceState(null, '', window.location.href);
        history.pushState(null, '', window.location.href);
        window.addEventListener('popstate', function () {
            history.pushState(null, '', window.location.href);
        });
    } catch (e) { /* ignore */ }
})();
// Enhanced Browser History Management - Prevent Back Navigation
function preventBackNavigation() {
    // Clear any existing history state
    history.replaceState(null, '', window.location.href);

    // Push multiple dummy states to prevent back navigation
    for (let i = 0; i < 10; i++) {
        history.pushState(null, '', window.location.href);
    }

    // Listen for popstate events (back/forward button clicks)
    window.addEventListener('popstate', function (event) {
        // Prevent going back by pushing the current state again
        history.pushState(null, '', window.location.href);

        // Optional: Show a message to the user
        // alert('Navigation back is not allowed from this page.');
    });
    // Prevent page navigation using keyboard shortcuts
    document.addEventListener('keydown', function (event) {
        // Prevent Alt+Left Arrow (back)
        if (event.altKey && event.keyCode === 37) {
            event.preventDefault();
            event.stopPropagation();
            return false;
        }
        // Prevent Alt+Right Arrow (forward)
        if (event.altKey && event.keyCode === 39) {
            event.preventDefault();
            event.stopPropagation();
            return false;
        }
        // Prevent Backspace key navigation (when not in input fields)
        if (event.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(event.target.tagName)) {
            event.preventDefault();
            event.stopPropagation();
            return false;
        }
    });
}
// Detect page show events (back/forward navigation or page cache restore)
window.addEventListener('pageshow', function (event) {
    if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
        // Page was loaded from cache or via back/forward button
        window.location.reload(true); // Force reload
    }
});
// Detect beforeunload to handle browser refresh/close
window.addEventListener('beforeunload', function (event) {
    // Clear any session storage that might interfere
    sessionStorage.removeItem('cameFromLink');
});
// Initialize back navigation prevention
preventBackNavigation();

// Show and Hide the Password 
document.addEventListener("DOMContentLoaded", () => {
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
        password_field.addEventListener('input', passWord);
    }

    // Add event listener for confirm password field
    if (re_password_field) {
        re_password_field.addEventListener('input', checkPasswordMatch);
    }

    // Automatic Calculate the age in the readmeonly input field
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
        // if (age < 18) {
        //     errorMsg('You are underage and cannot proceed with the registration.');
        //     errorMsg.age = true;
        // } else {
        //     resetError('age');
        // }
    }
    window.calculateAge = calculateAge;

    // Function to validate password rules
    function isValidPassword(password) {
        return passwordValidation.hasUpper(password) &&
            passwordValidation.hasLower(password) &&
            passwordValidation.hasDigit(password) &&
            passwordValidation.hasSpecial(password) &&
            passwordValidation.isValidLength(password);
    }
    // Function to check password strength
    function checkPasswordStrength(password) {
        if (password.length === 0) return 'Weak';
        if (passwordValidation.hasUpper(password) && passwordValidation.hasLower(password) && passwordValidation.hasSpecial(password) && passwordValidation.hasDigit(password)) {
            return 'Strong';// Strong: Must have uppercase, lowercase, special character, and number
        }
        else if (passwordValidation.hasLettersAndNumbers(password)) {
            return 'Medium';// Medium: Must have letters and numbers only
        }
        else if (passwordValidation.hasOnlyLetters(password)) {
            return 'Weak';// Weak: Letters only
        }
        else {
            return 'Weak';// Default to Weak for anything else
        }
    }
    // Function to check if passwords match
    function checkPasswordMatch() {
        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('re_password');
        const matchMessage = document.getElementById('password-match-feedback');
        if (!passwordField || !confirmPasswordField || !matchMessage) return false;
        // If either field is empty, don't show match message
        if (passwordField.value.length === 0 || confirmPasswordField.value.length === 0) {
            matchMessage.textContent = '';
            matchMessage.className = 'password-match hidden';
            return false;
        }
        if (passwordField.value === confirmPasswordField.value) {
            //     matchMessage.textContent = 'Passwords do not match!';
            //     matchMessage.className = 'password-match error';
            //     return false;
            // } else {
            matchMessage.textContent = 'Passwords match.';
            matchMessage.className = 'password-match success';
            return true;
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

        // Always show password strength and requirements
        if (password.length > 0) {
            const strength = checkPasswordStrength(password);
            const isValid = isValidPassword(password);
            if (strengthMessage) {
                if (!isValid) {
                    const missingReqs = [];
                    if (!passwordValidation.isValidLength(password)) missingReqs.push('8-20 characters');
                    if (!passwordValidation.hasUpper(password)) missingReqs.push('uppercase letter');
                    if (!passwordValidation.hasLower(password)) missingReqs.push('lowercase letter');
                    if (!passwordValidation.hasDigit(password)) missingReqs.push('digit');
                    if (!passwordValidation.hasSpecial(password)) missingReqs.push('special character');

                    strengthMessage.textContent = `Missing: ${missingReqs.join(', ')}`;
                    strengthMessage.className = 'password-help error';
                } else {
                    strengthMessage.textContent = `Password strength: ${strength}`;
                    strengthMessage.className = `password-help ${strength.toLowerCase()}`;
                }
            }
        } else {
            if (strengthMessage) {
                strengthMessage.textContent = '';
                strengthMessage.className = 'password-help hidden';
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
        // Return validation result
        return isValidPassword(password);
    }


    // Using the API for the formRegistration
    const form = document.getElementById("form-reg");
    if (!form) return;
    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        // Clear previous inline errors and styles to avoid duplicates
        const prevErrors = form.querySelectorAll('[class^="error-message-"]');
        prevErrors.forEach(n => n.remove());
        form.querySelectorAll('input, select, textarea').forEach((el) => {
            el.classList.remove('form-error');
            el.oninput = null;
        });
        const checks = [
            {
                id: 'firstname', required: false, el: firstnameEl,
                validations: [{ test: (val) => val && val.length > 0, msg: 'First Name is required.' },
                { test: (val) => !spaces_only.test(val), msg: 'First Name must not contain spaces.' },
                { test: (val) => !repeat_seq.test(val), msg: 'First Name must not be a repeated sequence.' },
                { test: (val) => !lead_space.test(val), msg: 'First Name must not contain leading spaces.' },
                { test: (val) => !trailing_space.test(val), msg: 'First Name must not contain trailing spaces.' },
                { test: (val) => !double_space.test(val), msg: 'First Name must not contain double spaces.' },
                { test: (val) => !cons_spaces.test(val), msg: 'First Name must not contain multiple consecutive spaces.' },
                { test: (val) => !digit.test(val), msg: 'First Name must not contain digits.' },
                { test: (val) => prev_char.test(val), msg: 'First Name must only contain letters, single space, hyphens, or apostrophes.' },
                { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'First Name must be 2-15 characters long.' },// Length between 2–15 characters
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
                { test: (val) => !caps.test(val), msg: 'Only the first letter of each word should be capitalized.' },]
            },
            {
                id: 'middleinitial', required: false, el: middlenameEl,
                validations: [
                    // Only validate if field is not empty
                    { test: (val) => val === '' || !spaces_only.test(val), msg: 'Middle Name must not contain spaces.' },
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
                id: 'lastname', required: false, el: lastnameEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Last Name is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Last Name must not contain spaces.' },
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
                id: 'extensionName', required: false, el: extensionEl,
                validations: [{ test: (val) => val.trim() === '' || ['Jr.', 'Sr.', 'II', 'III', 'IV', 'V', 'VI', 'X'].includes(val), msg: 'Please select a valid Extension Name.' },]
            },
            {
                id: 'sex', required: false, el: sexEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Sex is required.' },
                    { test: (val) => val.trim() !== '' && ['Male', 'Female'].includes(val), msg: 'Please select a valid Sex.' },]
            },
            {
                id: 'birthdate',
                required: false,
                el: birthdateEl,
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
                            const maxAge = 120; // Maximum realistic age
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
                id: 'age',
                required: false,
                el: ageEl,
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
                id: 'email',
                required: false,
                el: emailEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Email is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Email must not contain spaces.' },
                    { test: (val) => val.includes('@'), msg: 'Email must contain an @ symbol.' },
                    { test: (val) => !email_double_at.test(val), msg: 'Email must contain only one @ symbol.' },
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
                    { test: (val) => !spaces_only.test(val), msg: 'Email must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Email must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Email must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Email must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Email must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Email must not contain multiple consecutive spaces.' },
                ]
            },
            {
                id: 'username',
                required: false,
                el: usernameEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'User Name is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'User Name cannot contain spaces.' },
                    { test: (val) => !lead_space.test(val), msg: 'User Name must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'User Name must not contain trailing spaces.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'Username must be 2-15 characters long.' },
                    { test: (val) => username_format.test(val), msg: 'User Name can only contain letters, digits, and underscores.' },
                    { test: (val) => username_letter_digit.test(val), msg: 'User Name must contain both letters and digits.' },
                    { test: (val) => !username_only_digits.test(val), msg: 'User Name cannot contain only digits.' },
                    { test: (val) => !username_only_letters.test(val), msg: 'User Name cannot contain only letters.' },
                    { test: (val) => !username_start_underscore.test(val), msg: 'User Name cannot start with an underscore.' },
                    { test: (val) => !username_end_underscore.test(val), msg: 'User Name cannot end with an underscore.' },
                    { test: (val) => !username_consecutive_underscore.test(val), msg: 'User Name cannot contain consecutive underscores.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'User Name cannot contain more than 2 consecutive identical characters.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'User Name cannot be a reserved word.' },
                    { test: (val) => !username_start_digits.test(val), msg: 'User Name cannot start with a digit.' },
                    { test: (val) => !username_common_patterns.test(val), msg: 'User Name is too common. Please choose a unique username.' },
                ]
            },
            {
                id: 'password',
                required: false,
                el: passwordEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Password is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Password must not contain any spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Password must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Password must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Password must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Password cannot contain spaces.' },
                    { test: (val) => passwordValidation.isValidLength(val), msg: 'Password must be 8-20 characters long.' },
                    { test: (val) => passwordValidation.hasUpper(val), msg: 'Password must include at least one uppercase letter.' },
                    { test: (val) => passwordValidation.hasLower(val), msg: 'Password must include at least one lowercase letter.' },
                    { test: (val) => passwordValidation.hasDigit(val), msg: 'Password must include at least one digit.' },
                    { test: (val) => passwordValidation.hasSpecial(val), msg: 'Password must include at least one special character.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Password cannot be a common or reserved word.' },
                    // Additional security checks
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Password cannot be all the same character.' },
                    { test: (val) => !/^(12345|password|qwerty|abc123|letmein|welcome)/i.test(val), msg: 'Password is too common. Please choose a stronger password.' },
                ]
            },
            {
                id: 're-password',
                required: false,
                el: re_passwordEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Confirm Password is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Confirm Password must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Confirm Password must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Confirm Password must not contain leading spaces.' },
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
            },
            {
                id: 'purok', required: false, el: purokEl, validations: [
                    { test: (val) => val && val.length > 0, msg: 'Purok is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Purok must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Purok must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Purok must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Purok must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Purok cannot contain spaces.' },
                    { test: (val) => val.trim().length >= 1 && val.trim().length <= 10, msg: 'Purok must be 1-10 characters long.' },
                    { test: (val) => /^[A-Za-z0-9\s-]+$/.test(val), msg: 'Barangay must only contain letters, numbers, spaces, and hyphens.' },
                    { test: (val) => !/(.)\1{2,}/.test(val), msg: 'Purok must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Purok cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Purok cannot be a reserved word.' },
                    { test: (val) => !/-{2,}/.test(val), msg: 'Purok cannot contain consecutive hyphens.' },
                    { test: (val) => /[A-Za-z0-9]/.test(val), msg: 'Purok must contain at least one letter or digit.' },
                ]
            },
            {
                id: 'barangay', required: false, el: barangayEl, validations: [
                    { test: (val) => val && val.length > 0, msg: 'Barangay is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Barangay must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Barangay must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Barangay must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Barangay must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Barangay cannot contain double spaces.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 30, msg: 'Barangay must be 2-30 characters long.' },
                    { test: (val) => /^[A-Za-z\s-]+$/.test(val), msg: 'Barangay must only contain letters, spaces, and hyphens.' },
                    { test: (val) => !/(.)\1{2,}/.test(val), msg: 'Barangay must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Barangay cannot be the same character repeated.' },
                    { test: (val) => !/^-|-$/.test(val.trim()), msg: 'Barangay cannot start or end with a hyphen.' },
                    { test: (val) => !/-{2,}/.test(val), msg: 'Barangay cannot contain consecutive hyphens.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Barangay cannot be a reserved word.' },
                    { test: (val) => /^[A-Z][a-z-]*(\s[A-Z][a-z-]*)*$/.test(val), msg: 'Each word must start with a capital letter followed by lowercase.' },
                ]
            },
            {
                id: 'city', required: false, el: cityEl, validations: [
                    { test: (val) => val && val.length > 0, msg: 'City is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'City must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'City must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'City must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'City must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'City cannot contain double spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'City cannot contain spaces.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 30, msg: 'City must be 2-30 characters long.' },
                    { test: (val) => !digit.test(val), msg: 'City must not contain digits.' },
                    { test: (val) => /^[A-Za-z\s-]+$/.test(val), msg: 'City must only contain letters, spaces, hyphens.' },
                    { test: (val) => !/(.)\1{2,}/.test(val), msg: 'City must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'City cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'City cannot be a reserved word.' },
                    { test: (val) => !caps.test(val), msg: 'Only the first letter should be capitalized.' },
                ]
            },
            {
                id: 'province', required: false, el: provinceEl, validations: [
                    { test: (val) => val && val.length > 0, msg: 'Province is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Province must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Province must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Province must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Province must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Province cannot contain spaces.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 30, msg: 'Province must be 2-30 characters long.' },
                    { test: (val) => !digit.test(val), msg: 'Province must not contain digits.' },
                    { test: (val) => prev_char.test(val), msg: 'Province must only contain letters, hyphens, or apostrophes.' },
                    { test: (val) => !/(.)\1{2,}/.test(val), msg: 'Province must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Province cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Province cannot be a reserved word.' },
                    { test: (val) => !caps.test(val), msg: 'Only the first letter should be capitalized.' },
                ]
            },
            {
                id: 'country', required: false, el: counrtyEl, validations: [
                    { test: (val) => val && val.length > 0, msg: 'Country is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Country must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Country must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Country must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Country must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Country cannot contain spaces.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 30, msg: 'Country must be 2-30 characters long.' },
                    { test: (val) => !digit.test(val), msg: 'Country must not contain digits.' },
                    { test: (val) => prev_char.test(val), msg: 'Country must only contain letters, hyphens, or apostrophes.' },
                    { test: (val) => !/(.)\1{2,}/.test(val), msg: 'Country must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Country cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Country cannot be a reserved word.' },
                    { test: (val) => !caps.test(val), msg: 'Only the first letter should be capitalized.' },
                ]
            },
            {
                id: 'zipcode', required: false, el: zipcodeEl, validations: [
                    { test: (val) => val && val.length > 0, msg: 'Zipcode is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Zipcode must not contain spaces.' },
                    { test: (val) => !lead_space.test(val), msg: 'Zipcode must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Zipcode must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Zipcode cannot contain spaces.' },
                    { test: (val) => /^\d+$/.test(val), msg: 'Zipcode must contain digits only.' },
                    { test: (val) => /^\d{4}$/.test(val), msg: 'Zipcode must be exactly 4 digits.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Zipcode cannot be the same digit repeated.' },
                ]
            },
            {
                id: 'authentication1', required: false, el: auth1El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Authentication 1 is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Authentication 1 must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Authentication 1 must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Authentication 1 must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Authentication 1 must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Authentication 1 cannot contain spaces.' },
                    { test: (val) => val.trim().length >= 3 && val.trim().length <= 30, msg: 'Authentication 1 must be 3-30 characters long.' },
                    { test: (val) => /^[A-Za-z0-9'-]+$/.test(val), msg: 'Authentication 1 must contain only letters, digits, hyphens, or apostrophes.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Authentication 1 cannot be the same character repeated.' },
                    { test: (val) => !/(.)\1{2,}/.test(val), msg: 'Authentication 1 must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Authentication 1 cannot be a reserved word.' },
                ]
            },
            {
                id: 'authentication2', required: false, el: auth2El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Authentication 2 is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Authentication 2 must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Authentication 2 must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Authentication 2 must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Authentication 2 must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Authentication 2 cannot contain spaces.' },
                    { test: (val) => val.trim().length >= 3 && val.trim().length <= 30, msg: 'Authentication 2 must be 3-30 characters long.' },
                    { test: (val) => /^[A-Za-z0-9'-]+$/.test(val), msg: 'Authentication 2 must contain only letters, digits, hyphens, or apostrophes.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Authentication 2 cannot be the same character repeated.' },
                    { test: (val) => !/(.)\1{2,}/.test(val), msg: 'Authentication 2 must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Authentication 2 cannot be a reserved word.' },
                ]
            },
            {
                id: 'authentication3', required: false, el: auth3El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Authentication 3 is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Authentication 3 must not contain spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Authentication 3 must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Authentication 3 must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Authentication 3 must not contain trailing spaces.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Authentication 3 cannot contain spaces.' },
                    { test: (val) => val.trim().length >= 3 && val.trim().length <= 30, msg: 'Authentication 3 must be 3-30 characters long.' },
                    { test: (val) => /^[A-Za-z0-9'-]+$/.test(val), msg: 'Authentication 3 must contain only letters, digits, hyphens, or apostrophes.' },
                    { test: (val) => !/^(.)\1+$/.test(val), msg: 'Authentication 3 cannot be the same character repeated.' },
                    { test: (val) => !/(.)\1{2,}/.test(val), msg: 'Authentication 3 must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Authentication 3 cannot be a reserved word.' },
                ]
            },
        ];

        let errors = []; // Store all errors
        for (let i = 0; i < checks.length; i += 1) {
            const rule = checks[i];
            const el = rule.el || document.getElementById(rule.id);
            if (!el) continue;
            const raw = (el.value || '');
            const trimmed = raw.trim();

            if (rule.required && !trimmed) {
                const errorMsg = rule.id.charAt(0).toUpperCase() + rule.id.slice(1) + ' is required.';
                errors.push({ el, msg: errorMsg });
            }

            if (rule.validations) {
                for (const v of rule.validations) {
                    if (!v.test(raw)) {
                        errors.push({ el, msg: v.msg });
                        break; // Stop at first validation error
                    }
                }
            }
        }
        // If there are errors, display them all
        if (errors.length > 0) {
            errors.forEach((error) => {
                // Visual styling
                error.el.classList.add('form-error');

                // Create or update error message element below the field
                let errorDiv = error.el.parentElement.querySelector('.error-message-' + error.el.id);
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'error-message-' + error.el.id + ' error-message';
                    error.el.parentElement.appendChild(errorDiv);
                }
                errorDiv.textContent = error.msg;
                errorDiv.classList.remove('hidden');

                // Clear error on next input once
                error.el.oninput = () => {
                    error.el.classList.remove('form-error');
                    if (errorDiv) errorDiv.classList.add('hidden');
                    error.el.oninput = null;
                };
            });
            // Scroll to first error field
            errors[0].el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            // Focus on the first error
            setTimeout(() => errors[0].el.focus(), 300);
            return;
        }
        const formData = new FormData(form);
        try {
            const response = await fetch("../db/db_register.php", {
                method: "POST",
                body: formData
            });
            if (!response.ok) {
                const text = await response.text();
                throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120));
            }
            const result = await response.json();
            if (result.status === "success") {
                alert(result.message);
                window.location.replace("../pages/login.php");
            }
        } catch (error) {
            alert("Error: " + error.message);
        }
    });
    // Check email exist
    document.getElementById('email').addEventListener('blur', function () {
        const email = this.value.trim();
        const emailFeedback = document.getElementById('email-feedback');

        if (email === '') {
            emailFeedback.textContent = '';
            return;
        }
        // Create FormData and add the check_email flag
        const formData = new FormData();
        formData.append('email', email);
        formData.append('check_email', '1'); // This is the key identifier

        fetch('../db/db_register.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                // Clear previous classes
                emailFeedback.className = '';

                if (data.error) {
                    emailFeedback.textContent = data.error;
                    emailFeedback.classList.add('error');
                    console.log('Added error class:', emailFeedback.className);
                } else if (data.exists) {
                    emailFeedback.textContent = 'Email already exists!';
                    emailFeedback.classList.add('error');
                    console.log('Added error class:', emailFeedback.className);
                    // } else if (data.valid) {
                    //     emailFeedback.textContent = '✓ Email available';
                    //     emailFeedback.classList.add('success');
                    //     console.log('Added success class:', emailFeedback.className);
                    // }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });


    // Add this after the username validations in your DOMContentLoaded
    document.getElementById('username').addEventListener('blur', function () {
        const username = this.value.trim();
        const usernameFeedback = document.getElementById('username-feedback');

        if (username === '') {
            usernameFeedback.textContent = '';
            return;
        }

        const formData = new FormData();
        formData.append('username', username);
        formData.append('check_username', '1');

        fetch('../db/db_register.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                usernameFeedback.className = '';
                if (data.exists) {
                    usernameFeedback.textContent = 'Username already taken!';
                    usernameFeedback.classList.add('error');
                } else if (data.valid) {
                    usernameFeedback.textContent = '✓ Username available';
                    usernameFeedback.classList.add('success');
                }
            })
            .catch(error => console.error('Error:', error));
    });
});