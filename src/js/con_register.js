// Get form elements for page 2
const purokEl = document.getElementById('purok');
const barangayEl = document.getElementById('barangay');
const cityEl = document.getElementById('city');
const provinceEl = document.getElementById('province');
const countryEl = document.getElementById('country');
const zipcodeEl = document.getElementById('zipcode');
const auth1El = document.getElementById('auth1');
const auth2El = document.getElementById('auth2');
const auth3El = document.getElementById('auth3');

// This function check if the validation.js is working.
if (!window.Validation) {
    throw new Error('Validation library not loaded. Ensure validation/validation.js is included before con_register.js');
}

// Import validation functions
const spaces_only = window.Validation.spaces_only;
const repeat_seq = window.Validation.repeat_seq;
const lead_space = window.Validation.lead_space;
const trailing_space = window.Validation.trailing_space;
const double_space = window.Validation.double_space;
const cons_spaces = window.Validation.cons_spaces;
const digit = window.Validation.digit;
const consecutive_letters = window.Validation.consecutive_letters;
const start_with_lowercase = window.Validation.start_with_lowercase;               // Checks lowercase start
const street_pattern = window.Validation.street_pattern;
const consecutive_chars = window.Validation.consecutive_chars;
const character_repeated = window.Validation.character_repeated;
const reserved_word = window.Validation.reserved_word;
const consecutive_hyphens = window.Validation.consecutive_hyphens;
const caps = window.Validation.caps;
const capital_number = window.Validation.capital_number;
const word_space = window.Validation.word_space;

// SECURITY: PREVENT BACK NAVIGATION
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
    // Toggle Security Questions Visibility
    const auth1_field = document.getElementById("auth1");
    const auth2_field = document.getElementById("auth2");
    const auth3_field = document.getElementById("auth3");
    const toggleAuth1 = document.getElementById("toggleAuth1");
    const toggleAuth2 = document.getElementById("toggleAuth2");
    const toggleAuth3 = document.getElementById("toggleAuth3");
    const bindToggle = (btn, input) => {
        if (!btn || !input) return;
        const icon = btn.querySelector('img');
        btn.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            if (icon) icon.src = show ? "../../images/icons/eye.png" : "../../images/icons/eye-slash.png";
        });
    };
    // Bind toggle functionality for security questions
    bindToggle(toggleAuth1, auth1_field);
    bindToggle(toggleAuth2, auth2_field);
    bindToggle(toggleAuth3, auth3_field);

    // Form submission for page 2 - validate and complete registration
    const form = document.getElementById("form-con-reg");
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
        // Validation checks for page 2 fields
        const checks = [
            {
                id: 'purok', el: purokEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Purok is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Purok must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Purok must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Purok must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Purok must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Purok cannot contain double spaces.' },
                    { test: (val) => !/^\d+$/.test(val), msg: 'Purok cannot contain only numbers.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Purok must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'Purok must be 2-15 characters long.' },
                    { test: (val) => /^Purok\b/i.test(val.trim()), msg: 'Purok must start with "Purok".' },
                    { test: (val) => street_pattern.test(val), msg: 'Purok must only contain letters, hyphens and numbers.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'Purok must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !character_repeated.test(val), msg: 'Purok cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Purok cannot be a reserved word.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Purok cannot contain consecutive hyphens.' },
                    { test: (val) => !/^-|-$/.test(val.trim()), msg: 'Purok cannot start or end with a hyphen.' },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split('-');
                                for (let part of parts) {
                                    if (!part) continue;
                                    // Allow single letter + single digit (A1, B2)
                                    if (/^[A-Za-z]\d$/.test(part)) {
                                        continue;
                                    }
                                    // Allow single digit + single letter (1A, 2B)
                                    if (/^\d[A-Za-z]$/.test(part)) {
                                        continue;
                                    }
                                    // If this part contains both letters and numbers mixed
                                    if (/[A-Za-z]/.test(part) && /\d/.test(part)) {
                                        return false;
                                    }
                                }
                            }
                            return true;
                        },
                        msg: 'Numbers is not allowed'
                    },
                    {
                        test: (val) => {
                            // Check proper capitalization for purok: only first letter of each word should be capitalized
                            const words = val.trim().split(/[\s-]+/); // Split by spaces or hyphens
                            for (let word of words) {
                                if (!word) continue;

                                // Check if word contains both letters and numbers (alphanumeric)
                                if (/[0-9]/.test(word) && /[a-zA-Z]/.test(word)) {
                                    // For alphanumeric parts like "1A", "2B", "A1", "B2"
                                    // Letters should be UPPERCASE
                                    if (!/^[0-9A-Z]+$/.test(word)) {
                                        return false;
                                    }
                                    continue;
                                }

                                // Check if word is purely numeric
                                if (/^\d+$/.test(word)) {
                                    continue;
                                }

                                // For text-only words, should start with capital and rest lowercase
                                if (!/^[A-Z][a-z]*$/.test(word)) {
                                    return false;
                                }
                            }
                            return true;
                        },
                        msg: 'Each word must start with a capital letter followed by lowercase.'
                    }]
            },
            {
                id: 'barangay', el: barangayEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Barangay is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Barangay must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Barangay must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Barangay must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Barangay must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Barangay cannot contain double spaces.' },
                    { test: (val) => !/^\d+$/.test(val), msg: 'Barangay cannot contain only numbers.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Barangay must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 15, msg: 'Barangay must be 2-15 characters long.' },
                    { test: (val) => street_pattern.test(val), msg: 'Barangay must only contain letters, numbers and hyphens.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'Barangay must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !character_repeated.test(val), msg: 'Barangay cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Barangay cannot be a reserved word.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Barangay cannot contain consecutive hyphens.' },
                    { test: (val) => !/^-|-$/.test(val.trim()), msg: 'Barangay cannot start or end with a hyphen.' },
                    { test: (val) => /^[A-Z]/.test(val), msg: 'Barangay must start with a capital letter.' },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split('-');
                                for (let part of parts) {
                                    if (!part) continue;
                                    // Allow single letter + single digit (A1, B2)
                                    if (/^[A-Za-z]\d$/.test(part)) {
                                        continue;
                                    }
                                    // Allow single digit + single letter (1A, 2B)
                                    if (/^\d[A-Za-z]$/.test(part)) {
                                        continue;
                                    }
                                    // If this part contains both letters and numbers mixed
                                    if (/[A-Za-z]/.test(part) && /\d/.test(part)) {
                                        return false;
                                    }
                                }
                            }
                            return true;
                        },
                        msg: 'Numbers is not allowed'
                    },
                    // {
                    //     test: (val) => {
                    //         // Check if barangay follows proper hyphenated format
                    //         // First part should start with capital, parts after hyphen should be lowercase or alphanumeric
                    //         const parts = val.trim().split('-');
                    //         if (parts.length === 1) return true; // No hyphen, other rules handle this
                    //         // First part should start with capital letter
                    //         if (!/^[A-Z][a-z]*$/.test(parts[0])) return false;
                    //         // Parts after hyphen should be lowercase words OR alphanumeric codes
                    //         for (let i = 1; i < parts.length; i++) {
                    //             if (!parts[i]) continue;
                    //             // Check if it's alphanumeric (contains both letters and numbers)
                    //             const hasLetters = /[a-zA-Z]/.test(parts[i]);
                    //             const hasNumbers = /[0-9]/.test(parts[i]);
                    //             if (hasLetters && hasNumbers) {
                    //                 // Alphanumeric: allow numbers and uppercase letters only
                    //                 if (!/^[0-9A-Z]+$/.test(parts[i])) {
                    //                     return false;
                    //                 }
                    //             } else if (hasNumbers) {
                    //                 // Pure number: allow
                    //                 if (!/^\d+$/.test(parts[i])) {
                    //                     return false;
                    //                 }
                    //             } else {
                    //                 // Pure text: should be all lowercase
                    //                 if (!/^[a-z]+$/.test(parts[i])) {
                    //                     return false;
                    //                 }
                    //             }
                    //         }
                    //         return true;
                    //     },
                    //     msg: 'Barangay format should be lowercase after hyphen.'
                    // },
                    // Add this as a separate validation rule BEFORE the hyphen format check:
                    {
                        test: (val) => {
                            const parts = val.trim().split('-');
                            if (parts.length === 1) return true; // No hyphen, skip this check
                            // Check if first part follows "Capital + lowercase" pattern
                            return /^[A-Z][a-z]*$/.test(parts[0]);
                        },
                        msg: 'Barangay must start with capital letter followed by lowercase letters.'
                    },
                    // Then keep your existing hyphen format check but remove the first part validation:
                    {
                        test: (val) => {
                            // Check if barangay follows proper hyphenated format
                            const parts = val.trim().split('-');
                            if (parts.length === 1) return true; // No hyphen, other rules handle this
                            
                            // Skip first part validation (handled by previous rule)
                            // Only validate parts after hyphen
                            for (let i = 1; i < parts.length; i++) {
                                if (!parts[i]) continue;
                                // Check if it's alphanumeric (contains both letters and numbers)
                                const hasLetters = /[a-zA-Z]/.test(parts[i]);
                                const hasNumbers = /[0-9]/.test(parts[i]);
                                if (hasLetters && hasNumbers) {
                                    // Alphanumeric: allow numbers and uppercase letters only
                                    if (!/^[0-9A-Z]+$/.test(parts[i])) {
                                        return false;
                                    }
                                } else if (hasNumbers) {
                                    // Pure number: allow
                                    if (!/^\d+$/.test(parts[i])) {
                                        return false;
                                    }
                                } else {
                                    // Pure text: should be all lowercase
                                    if (!/^[a-z]+$/.test(parts[i])) {
                                        return false;
                                    }
                                }
                            }
                            return true;
                        },
                        msg: 'Barangay format should be lowercase after hyphen.'
                    },
                    {
                        test: (val) => {
                            // This rule is for Purok-style entries (space-separated words with optional alphanumeric)
                            // Skip this rule if it's a hyphenated barangay name
                            const hasHyphen = val.includes('-');
                            const words = val.trim().split(/\s+/); // Split by spaces only
                            // If hyphenated and only one word (no spaces), skip this validation
                            if (hasHyphen && words.length === 1) {
                                return true;
                            }
                            for (let word of words) {
                                if (!word) continue;
                                // If word has hyphen, only validate the first part
                                if (word.includes('-')) {
                                    const firstPart = word.split('-')[0];
                                    if (firstPart && !/^[A-Z][a-z]*$/.test(firstPart)) {
                                        return false;
                                    }
                                    continue;
                                }
                                // Check if word contains both letters and numbers (alphanumeric)
                                if (/[0-9]/.test(word) && /[a-zA-Z]/.test(word)) {
                                    // For alphanumeric parts like "1A", "2B", "A1", "B2"
                                    // Letters should be UPPERCASE
                                    if (!/^[0-9A-Z]+$/.test(word)) {
                                        return false;
                                    }
                                    continue;
                                }
                                // Check if word is purely numeric
                                if (/^\d+$/.test(word)) {
                                    continue;
                                }

                                // For text-only words, should start with capital and rest lowercase
                                if (!/^[A-Z][a-z]*$/.test(word)) {
                                    return false;
                                }
                            }
                            return true;
                        },
                        msg: 'Each word must start with a capital letter followed by lowercase.'
                    }
                ]
            },
            {
                id: 'city', el: cityEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'City is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'City must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'City must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'City must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'City must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'City cannot contain double spaces.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'City must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 30, msg: 'City must be 2-30 characters long.' },
                    { test: (val) => !digit.test(val), msg: 'City must not contain digits.' },
                    { test: (val) => /^[A-Za-z\s-]+$/.test(val), msg: 'City must only contain letters and hyphens.' },
                    { test: (val) => !/^-|-$/.test(val.trim()), msg: 'City cannot start or end with a hyphen.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'City cannot contain consecutive hyphens.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'City must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !character_repeated.test(val), msg: 'City cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'City cannot be a reserved word.' },
                    { test: (val) => word_space.test(val), msg: 'Each word must start with a capital letter followed by lowercase.' },
                ]
            },
            {
                id: 'province', el: provinceEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Province is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Province must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Province must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Province must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Province must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Province cannot contain double spaces.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Province must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 30, msg: 'Province must be 2-30 characters long.' },
                    { test: (val) => !digit.test(val), msg: 'Province must not contain digits.' },
                    { test: (val) => /^[A-Za-z\s-]+$/.test(val), msg: 'Province must only contain letters and hyphens.' },
                    { test: (val) => !/^-|-$/.test(val.trim()), msg: 'Province cannot start or end with a hyphen.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Province cannot contain consecutive hyphens.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'Province must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !character_repeated.test(val), msg: 'Province cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Province cannot be a reserved word.' },
                    { test: (val) => word_space.test(val), msg: 'Each word must start with a capital letter followed by lowercase.' },
                ]
            },
            {
                id: 'country', el: countryEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Country is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Country must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Country must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Country must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Country must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Country cannot contain double spaces.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Country must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => val.trim().length >= 2 && val.trim().length <= 30, msg: 'Country must be 2-30 characters long.' },
                    { test: (val) => !digit.test(val), msg: 'Country must not contain digits.' },
                    { test: (val) => /^[A-Za-z\s-]+$/.test(val), msg: 'Country must only contain letters and hyphens.' },
                    { test: (val) => !/^-|-$/.test(val.trim()), msg: 'Country cannot start or end with a hyphen.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Country cannot contain consecutive hyphens.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'Country must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !character_repeated.test(val), msg: 'Country cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Country cannot be a reserved word.' },
                    { test: (val) => word_space.test(val), msg: 'Each word must start with a capital letter followed by lowercase.' },
                ]
            },
            {
                id: 'zipcode', el: zipcodeEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Zipcode is required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Zipcode must not contain only spaces.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Zipcode must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Zipcode must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Zipcode must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Zipcode cannot contain double spaces.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Zipcode must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !/[a-zA-Z]/.test(val), msg: 'Zip code cannot contain letters.' },
                    { test: (val) => val.trim().length === 4, msg: 'Zipcode must be 4 characters long.' },
                    { test: (val) => !consecutive_chars.test(val), msg: 'Zipcode must not contain more than 2 consecutive identical characters.' },
                    { test: (val) => !character_repeated.test(val), msg: 'Zipcode cannot be the same character repeated.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Zipcode cannot be a reserved word.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Zipcode cannot contain consecutive hyphens.' },
                    { test: (val) => /^\d+$/.test(val), msg: 'Zip code only contain numbers.' },
                    { test: (val) => !/^-|-$/.test(val.trim()), msg: 'Zipcode cannot start or end with a hyphen.' },
                    { test: (val) => !/-{2,}/.test(val), msg: 'Zipcode cannot contain consecutive hyphens.' },
                ]
            },
            {
                id: 'authentication1', el: auth1El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Authentication 1 is required.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Authentication 1 must not be a repeated sequence.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Authentication 1 must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Authentication 1 must not contain only spaces.' },
                    { test: (val) => !lead_space.test(val), msg: 'Authentication 1 must not contain leading spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Authentication 1 cannot contain double spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Authentication 1 must not contain trailing spaces.' },
                    { test: (val) => !digit.test(val), msg: 'Authentication 1 must not contain digits.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => val.trim().length >= 3 && val.trim().length <= 30, msg: 'Authentication 1 must be 3-30 characters long.' },
                    { test: (val) => /^[A-Za-z0-9\- ]+$/.test(val), msg: 'Authentication 1 must contain only letters, digits and hyphens.' },
                    { test: (val) => !cons_spaces.test(val) && !double_space.test(val), msg: 'Authentication 1 must not contain multiple consecutive spaces.' },
                    { test: (val) => !/-{2,}/.test(val), msg: 'Authentication 1 must not contain consecutive hyphens.' },
                    { test: (val) => val.trim().split(/\s+/).every(w => !/^-|-$/.test(w)), msg: 'Authentication 1 must not start or end with a hyphen.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Authentication 1 cannot be a reserved word.' },
                    {
                        test: (val) => {
                            const parts = val.trim().split(/\s+/);
                            if (parts.length === 0) return false;

                            const wordOk = (w) => {
                                // If word contains hyphen, validate each part
                                if (w.includes('-')) {
                                    const hyphenParts = w.split('-');
                                    // Each part (before and after hyphen) should start with capital
                                    for (let part of hyphenParts) {
                                        if (!part || !/^[A-Z][a-z]*$/.test(part)) {
                                            return false;
                                        }
                                    }
                                    return true;
                                }
                                // No hyphen: should start with capital and rest lowercase
                                return /^[A-Z][a-z]*$/.test(w);
                            };

                            return parts.every(wordOk);
                        },
                        msg: 'Each word must start with a capital letter followed by lowercase letters.'
                    },
                ]
            },
            {
                id: 'authentication2', el: auth2El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Authentication 2 is required.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Authentication 2 must not be a repeated sequence.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Authentication 2 must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !lead_space.test(val), msg: 'Authentication 2 must not contain leading spaces.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Authentication 2 must not contain only spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Authentication 2 must not contain trailing spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Authentication 2 cannot contain double spaces.' },
                    { test: (val) => !digit.test(val), msg: 'Authentication 2 must not contain digits.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => val.trim().length >= 3 && val.trim().length <= 50, msg: 'Authentication 2 must be 3-50 characters long.' },
                    { test: (val) => /^[A-Za-z\- ]+$/.test(val), msg: 'Authentication 2 must contain only letters and hyphens.' },
                    { test: (val) => !cons_spaces.test(val) && !double_space.test(val), msg: 'Authentication 2 must not contain multiple consecutive spaces.' },
                    { test: (val) => !/-{2,}/.test(val), msg: 'Authentication 2 must not contain consecutive hyphens.' },
                    { test: (val) => val.trim().split(/\s+/).every(w => !/^-|-$/.test(w)), msg: 'Authentication 2 must not start or end with a hyphen.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Authentication 2 cannot be a reserved word.' },
                    {
                        test: (val) => {
                            const parts = val.trim().split(/\s+/);
                            if (parts.length === 0) return false;

                            const wordOk = (w) => {
                                // If word contains hyphen, validate each part
                                if (w.includes('-')) {
                                    const hyphenParts = w.split('-');
                                    // Each part (before and after hyphen) should start with capital
                                    for (let part of hyphenParts) {
                                        if (!part || !/^[A-Z][a-z]*$/.test(part)) {
                                            return false;
                                        }
                                    }
                                    return true;
                                }
                                // No hyphen: should start with capital and rest lowercase
                                return /^[A-Z][a-z]*$/.test(w);
                            };

                            return parts.every(wordOk);
                        },
                        msg: 'Each word must start with a capital letter followed by lowercase letters.'
                    },
                ]
            },
            {
                id: 'authentication3', el: auth3El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Authentication 3 is required.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Authentication 3 must not be a repeated sequence.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Authentication 3 must not contain more than 2 consecutive duplicate letters.' },
                    { test: (val) => !lead_space.test(val), msg: 'Authentication 3 must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Authentication 3 must not contain trailing spaces.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Authentication 3 must not contain only spaces.' },
                    { test: (val) => !double_space.test(val), msg: 'Authentication 3 cannot contain double spaces.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'Each word must start with a capital letter.' },
                    { test: (val) => val.trim().length >= 3 && val.trim().length <= 30, msg: 'Authentication 3 must be 3-30 characters long.' },
                    { test: (val) => /^[A-Za-z0-9\- ]+$/.test(val), msg: 'Authentication 3 must contain only letters, digits and hyphens.' },
                    { test: (val) => !cons_spaces.test(val) && !double_space.test(val), msg: 'Authentication 3 must not contain multiple consecutive spaces.' },
                    { test: (val) => !/-{2,}/.test(val), msg: 'Authentication 3 must not contain consecutive hyphens.' },
                    { test: (val) => val.trim().split(/\s+/).every(w => !/^-|-$/.test(w)), msg: 'Authentication 3 must not start or end with a hyphen.' },
                    { test: (val) => !reserved_word.test(val.trim()), msg: 'Authentication 3 cannot be a reserved word.' },
                    // { test: (val) => word_space.test(val), msg: 'Each word must start with a capital letter followed by lowercase.' },
                    { test: (val) => !digit.test(val), msg: 'Authentication 3 must not contain digits.' },
                    {
                        test: (val) => {
                            const parts = val.trim().split(/\s+/);
                            if (parts.length === 0) return false;

                            const wordOk = (w) => {
                                // If word contains hyphen, validate each part
                                if (w.includes('-')) {
                                    const hyphenParts = w.split('-');
                                    // Each part (before and after hyphen) should start with capital
                                    for (let part of hyphenParts) {
                                        if (!part || !/^[A-Z][a-z]*$/.test(part)) {
                                            return false;
                                        }
                                    }
                                    return true;
                                }
                                // No hyphen: should start with capital and rest lowercase
                                return /^[A-Z][a-z]*$/.test(w);
                            };

                            return parts.every(wordOk);
                        },
                        msg: 'Each word must start with a capital letter followed by lowercase letters.'
                    },
                ]
            }
        ];

        // Validate all fields and collect ALL errors
        let errors = [];
        for (let i = 0; i < checks.length; i++) {
            const rule = checks[i];
            const el = rule.el || document.getElementById(rule.id);
            if (!el) continue;

            const raw = (el.value || '');

            if (rule.validations) {
                for (const v of rule.validations) {
                    if (!v.test(raw)) {
                        errors.push({ el, msg: v.msg });
                        break; // Only first error per field, but continue to next field
                    }
                }
            }
        }

        // If there are errors, display ALL of them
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
            // Focus on the first error field
            errors[0].el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => errors[0].el.focus(), 300);
            return;
        }

        // All validations passed, submit the complete registration
        const formData = new FormData(form);
        try {
            const response = await fetch("../db/db_register.php", {
                method: "POST",
                body: formData
            });
            const raw = await response.text();
            if (!response.ok) {
                throw new Error("HTTP " + response.status + " " + response.statusText + " - " + raw.slice(0, 300));
            }
            let result;
            try {
                result = JSON.parse(raw);
            } catch (e) {
                throw new Error("Invalid JSON response: " + raw.slice(0, 300));
            }
            // No error encounter redirect to the login.php page
            if (result.status === "success") {
                // alert(result.message);
                // Clear session data
                const clearData = new FormData();
                clearData.append('clear_session', '1');
                await fetch("../db/db_register.php", { method: "POST", body: clearData });
                window.location.replace("../pages/login.php");
            } else {
                alert("Registration failed: " + (result.message || JSON.stringify(result)));
            }
            // catch error validation
        } catch (error) {
            alert("Error: " + error.message);
        }
    });
});