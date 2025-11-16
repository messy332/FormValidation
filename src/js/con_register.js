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
const disable_spaces = window.Validation.disable_spaces;                           // Prevents spaces in certain fields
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
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    { test: (val) => val.trim().length >= 2, msg: 'Minimum 2 characters required.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'First letter must be capitalized.' },
                    { test: (val) => !/^\d+$/.test(val), msg: 'Cannot contain only numbers.' },
                    // { test: (val) => !/^[0-9]/.test(val), msg: 'Must not start with number.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First letter of each word must be capitalized.' },
                    // { test: (val) => /^[\p{L}\s\d-]+$/u.test(val), msg: 'Special characters Not allowed.' },
                    {
                        test: (val) => /^[\p{L}\s\d,\-]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\s\d,\-]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].map(c => `${c}`).join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Cannot contain consecutive hyphens.' },
                    { test: (val) => !/,{2,}/.test(val), msg: 'Cannot contain consecutive comma.' },
                    { test: (val) => !/^[-]/.test(val.trim()), msg: 'Must not start with hyphen.' },
                    { test: (val) => !/[-]$/.test(val.trim()), msg: 'Must not end with hyphen.' },
                    { test: (val) => !/^[,]/.test(val.trim()), msg: 'Must not start with comma.' },
                    { test: (val) => !/[,]$/.test(val.trim()), msg: 'Must not end with comma.' },
                    // {
                    //     test: (val) => {
                    //         const words = val.split(/\s+/); // Split by spaces
                    //         return !words.some(word => {
                    //             const parts = word.split(/[-]/); // Split by hyphens and apostrophes
                    //             return parts.some(part => {
                    //                 // Allow alphanumeric parts like "1A", "A1" to be uppercase
                    //                 if (/\d/.test(part)) {
                    //                     return false; // Don't consider alphanumeric parts as "all uppercase"
                    //                 }
                    //                 // Only check pure letter words for all uppercase (more than 2 letters)
                    //                 return part.length > 1 && /^[A-Z]+$/.test(part);
                    //             });
                    //         });
                    //     },
                    //     msg: 'Cannot all uppercase.'
                    // },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/); // Split by spaces
                            return !words.every(word => {
                                const lettersOnly = word.replace(/[-]/g, ''); // Remove hyphens and apostrophes
                                return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                            });
                        },
                        msg: 'Cannot all uppercase.'
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            return !words.some(word => {
                                const parts = word.split(/[-]/);
                                return parts.some(part => {
                                    return part.length > 1 && /^[A-Z]+$/.test(part);
                                });
                            });
                        },
                        msg: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split(/[-]/);
                                for (let part of parts) {
                                    if (part.length > 1 && /^[A-Z]+$/.test(part)) {
                                        return `${part} must not all uppercase.`;
                                    }
                                }
                            }
                            return 'Each word must not all uppercase.';
                        }
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split(/[-,]/); // Split by hyphens and apostrophes
                                for (let part of parts) {
                                    if (!part) continue;

                                    // Allow common Purok formats: letter(s) + digit(s) or digit(s) + letter(s)
                                    if (/^[A-Za-z]+\d+$/.test(part) || /^\d+[A-Za-z]+$/.test(part)) {
                                        continue; // These are allowed (A1, 1A, AB12, 12AB, etc.)
                                    }

                                    // Block complex mixed combinations in middle like "Pu1rok", "1Pu2rok"
                                    if (/[A-Za-z].*\d.*[A-Za-z]/.test(part) || /\d.*[A-Za-z].*\d/.test(part)) {
                                        return false;
                                    }
                                }
                            }
                            return true;
                        },
                        msg: 'Invalid alphanumeric format.'
                    },
                    {
                        test: (val) => {
                            const words = val.trim().split(/[\s,-]+/);
                            for (let word of words) {
                                if (!word) continue;
                                
                                // Allow ONLY simple unit patterns: 1-3 digits + 1 letter OR 1 letter + 1-3 digits
                                if (/^[A-Za-z]\d{1,3}$/.test(word) || /^\d{1,3}[A-Za-z]$/.test(word)) {
                                    continue;
                                }
                                
                                // Block everything else with mixed letters and numbers
                                if (/[0-9]/.test(word) && /[a-zA-Z]/.test(word)) {
                                    return false;
                                }
                            }
                            return true;
                        },
                        msg: 'Invalid alphanumeric format.'
                    },
                    {
                        test: (val) => {
                            // Split only on spaces, keep hyphens intact initially
                            const words = val.trim().split(/\s+/);
                            
                            for (let word of words) {
                                if (!word) continue;
                                
                                // Split each word by hyphens to check parts
                                const parts = word.split('-');
                                
                                for (let i = 0; i < parts.length; i++) {
                                    const part = parts[i];
                                    if (!part) continue;
                    
                                    // If part is alphanumeric (contains both letters and numbers)
                                    if (/\d/.test(part) && /[a-zA-Z]/.test(part)) {
                                        // For alphanumeric parts, just check no lowercase letters
                                        // if (/[a-z]/.test(part)) {
                                        //     return false;
                                        // }
                                        continue;
                                    }
                                    // For text-only parts
                                    if (/^[A-Za-z]+$/.test(part)) {
                                        // First part of the word must start with capital
                                        if (i === 0) {
                                            if (!/^[A-Z][a-z]*$/.test(part)) {
                                                return false;
                                            }
                                        } else {
                                            // Parts after hyphen can start with lowercase
                                            if (!/^[a-z]+$/.test(part) && !/^[A-Z][a-z]*$/.test(part)) {
                                                return false;
                                            }
                                        }
                                    }
                                }
                            }
                            return true;
                        },
                        msg: 'Subsequent letters must be lowercase.'
                    },

                    { test: (val) => val.trim().length <= 30, msg: 'Maximum 30 characters allowed.' },
                ]
            },
            {
                id: 'barangay', el: barangayEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    { test: (val) => val.trim().length >= 2, msg: 'Minimum 2 characters required.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'First letter must be capitalized.' },
                    { test: (val) => !/^\d+$/.test(val), msg: 'Cannot contain only numbers.' },
                    { test: (val) => !/^[0-9]/.test(val), msg: 'Must not start with number.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First letter of each word must be capitalized.' },
                    // { test: (val) => /^[\p{L}\s\d-]+$/u.test(val), msg: 'Special characters Not allowed.' },
                    {
                        test: (val) => /^[\p{L}\s\d-]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\s\d-]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].map(c => `${c}`).join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Cannot contain consecutive hyphens.' },
                    { test: (val) => !/^[-]/.test(val.trim()), msg: 'Must not start with hyphen.' },
                    { test: (val) => !/[-]$/.test(val.trim()), msg: 'Must not end with hyphen.' },
                    // {
                    //     test: (val) => {
                    //         const words = val.split(/\s+/); // Split by spaces
                    //         return !words.some(word => {
                    //             const parts = word.split(/[-]/); // Split by hyphens and apostrophes
                    //             return parts.some(part => {
                    //                 // Allow alphanumeric parts like "1A", "A1" to be uppercase
                    //                 if (/\d/.test(part)) {
                    //                     return false; // Don't consider alphanumeric parts as "all uppercase"
                    //                 }
                    //                 // Only check pure letter words for all uppercase (more than 2 letters)
                    //                 return part.length > 1 && /^[A-Z]+$/.test(part);
                    //             });
                    //         });
                    //     },
                    //     msg: 'Cannot all uppercase.'
                    // },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/); // Split by spaces
                            return !words.every(word => {
                                const lettersOnly = word.replace(/[-,]/g, ''); // Remove hyphens and comma
                                return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                            });
                        },
                        msg: 'Cannot all uppercase.'
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            return !words.some(word => {
                                const parts = word.split(/[-]/);
                                return parts.some(part => {
                                    return part.length > 1 && /^[A-Z]+$/.test(part);
                                });
                            });
                        },
                        msg: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split(/[-]/);
                                for (let part of parts) {
                                    if (part.length > 1 && /^[A-Z]+$/.test(part)) {
                                        return `${part} must not all uppercase.`;
                                    }
                                }
                            }
                            return 'Each word must not all uppercase.';
                        }
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split(/[-,]/); // Split by hyphens and apostrophes
                                for (let part of parts) {
                                    if (!part) continue;

                                    // Allow common Purok formats: letter(s) + digit(s) or digit(s) + letter(s)
                                    if (/^[A-Za-z]+\d+$/.test(part) || /^\d+[A-Za-z]+$/.test(part)) {
                                        continue; // These are allowed (A1, 1A, AB12, 12AB, etc.)
                                    }

                                    // Block complex mixed combinations in middle like "Pu1rok", "1Pu2rok"
                                    if (/[A-Za-z].*\d.*[A-Za-z]/.test(part) || /\d.*[A-Za-z].*\d/.test(part)) {
                                        return false;
                                    }
                                }
                            }
                            return true;
                        },
                        msg: 'Invalid alphanumeric format.'
                    },
                    {
                        test: (val) => {
                            const words = val.trim().split(/[\s,-]+/);
                            for (let word of words) {
                                if (!word) continue;
                                
                                // Allow ONLY simple unit patterns: 1-3 digits + 1 letter OR 1 letter + 1-3 digits
                                if (/^[A-Za-z]\d{1,3}$/.test(word) || /^\d{1,3}[A-Za-z]$/.test(word)) {
                                    continue;
                                }
                                
                                // Block everything else with mixed letters and numbers
                                if (/[0-9]/.test(word) && /[a-zA-Z]/.test(word)) {
                                    return false;
                                }
                            }
                            return true;
                        },
                        msg: 'Invalid alphanumeric format.'
                    },
                    {
                        test: (val) => {
                            // Split only on spaces, keep hyphens intact initially
                            const words = val.trim().split(/\s+/);
                            
                            for (let word of words) {
                                if (!word) continue;
                                
                                // Split each word by hyphens to check parts
                                const parts = word.split('-');
                                
                                for (let i = 0; i < parts.length; i++) {
                                    const part = parts[i];
                                    if (!part) continue;
                    
                                    // If part is alphanumeric (contains both letters and numbers)
                                    if (/\d/.test(part) && /[a-zA-Z]/.test(part)) {
                                        // For alphanumeric parts, just check no lowercase letters
                                        // if (/[a-z]/.test(part)) {
                                        //     return false;
                                        // }
                                        continue;
                                    }
                                    
                                    // For text-only parts
                                    if (/^[A-Za-z]+$/.test(part)) {
                                        // First part of the word must start with capital
                                        if (i === 0) {
                                            if (!/^[A-Z][a-z]*$/.test(part)) {
                                                return false;
                                            }
                                        } else {
                                            // Parts after hyphen can start with lowercase
                                            if (!/^[a-z]+$/.test(part) && !/^[A-Z][a-z]*$/.test(part)) {
                                                return false;
                                            }
                                        }
                                    }
                                }
                            }
                            return true;
                        },
                        msg: 'Subsequent letters must be lowercase.'
                    },
                    { test: (val) => val.trim().length <= 30, msg: 'Maximum 30 characters allowed.' },
                ]
            },
            {
                id: 'city', el: cityEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    { test: (val) => !digit.test(val), msg: 'Numbers not allowed.' },
                    { test: (val) => val.trim().length >= 2, msg: 'Minimum 2 characters required.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'First letter must be capitalized.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First letter of each word must be capitalized.' },
                    {
                        test: (val) => /^[\p{L}\s]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\s]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    // { test: (val) => /^[\p{L}\s]+$/u.test(val), msg: 'Special characters Not allowed.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    // {
                    //     test: (val) => {
                    //         const words = val.split(/\s+/); // Split by spaces
                    //         return !words.some(word => {
                    //             const lettersOnly = word.replace(/['-]/g, ''); // Remove only hyphens and apostrophes from each word
                    //             return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                    //         });
                    //     },
                    //     msg: 'Cannot be all uppercase.'
                    // },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/); // Split by spaces
                            return !words.every(word => {
                                return word.length > 0 && word === word.toUpperCase();
                            });
                        },
                        msg: 'Cannot all uppercase.'
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            return !words.some(word => {
                                return word.length > 1 && /^[A-Z]+$/.test(word);
                            });
                        },
                        msg: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                if (word.length > 1 && /^[A-Z]+$/.test(word)) {
                                    return `${word} must not be all uppercase.`;
                                }
                            }
                            return 'Each word must not be all uppercase.';
                        }
                    },
                    { test: (val) => /^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => val.trim().length <= 30, msg: 'Maximum 30 characters allowed.' },
                ]
            },
            {
                id: 'province', el: provinceEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    { test: (val) => !digit.test(val), msg: 'Numbers not allowed.' },
                    { test: (val) => val.trim().length >= 2, msg: 'Minimum 2 characters required.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'First letter must be capitalized.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First letter of each word must be capitalized.' },
                    {
                        test: (val) => /^[\p{L}\s]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\s]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    // { test: (val) => /^[\p{L}\s]+$/u.test(val), msg: 'Special characters Not allowed.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    // {
                    //     test: (val) => {
                    //         const words = val.split(/\s+/); // Split by spaces
                    //         return !words.some(word => {
                    //             const lettersOnly = word.replace(/['-]/g, ''); // Remove only hyphens and apostrophes from each word
                    //             return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                    //         });
                    //     },
                    //     msg: 'Cannot be all uppercase.'
                    // },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/); // Split by spaces
                            return !words.every(word => {
                                return word.length > 0 && word === word.toUpperCase();
                            });
                        },
                        msg: 'Cannot all uppercase.'
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            return !words.some(word => {
                                return word.length > 1 && /^[A-Z]+$/.test(word);
                            });
                        },
                        msg: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                if (word.length > 1 && /^[A-Z]+$/.test(word)) {
                                    return `${word} must not be all uppercase.`;
                                }
                            }
                            return 'Each word must not be all uppercase.';
                        }
                    },
                    { test: (val) => /^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => val.trim().length <= 30, msg: 'Maximum 30 characters allowed.' },
                ]
            },
            {
                id: 'country', el: countryEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    { test: (val) => !digit.test(val), msg: 'Numbers not allowed.' },
                    { test: (val) => val.trim().length >= 2, msg: 'Minimum 2 characters required.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'First letter must be capitalized.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First letter of each word must be capitalized.' },
                    {
                        test: (val) => /^[\p{L}\s]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\s]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    // { test: (val) => /^[\p{L}\s]+$/u.test(val), msg: 'Special characters Not allowed.' },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    // {
                    //     test: (val) => {
                    //         const words = val.split(/\s+/); // Split by spaces
                    //         return !words.some(word => {
                    //             const lettersOnly = word.replace(/['-]/g, ''); // Remove only hyphens and apostrophes from each word
                    //             return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                    //         });
                    //     },
                    //     msg: 'Cannot be all uppercase.'
                    // },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/); // Split by spaces
                            return !words.every(word => {
                                return word.length > 0 && word === word.toUpperCase();
                            });
                        },
                        msg: 'Cannot all uppercase.'
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            return !words.some(word => {
                                return word.length > 1 && /^[A-Z]+$/.test(word);
                            });
                        },
                        msg: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                if (word.length > 1 && /^[A-Z]+$/.test(word)) {
                                    return `${word} must not be all uppercase.`;
                                }
                            }
                            return 'Each word must not be all uppercase.';
                        }
                    },
                    { test: (val) => /^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => val.trim().length <= 30, msg: 'Maximum 30 characters allowed.' },
                ]
            },
            {
                id: 'zipcode', el: zipcodeEl,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    { test: (val) => !/[a-zA-Z]/.test(val), msg: 'Cannot contain letters.' },
                    { test: (val) => !disable_spaces.test(val), msg: 'Cannot contain space.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    // { test: (val) => /^[\p{L}\d]+$/u.test(val), msg: 'Special characters Not allowed.' },
                    {
                        test: (val) => /^[\p{L}\d]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\d]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    // {
                    //     test: (val) => /^\d+$/u.test(val),
                    //     msg: (val) => {
                    //         const invalidChars = val.match(/[^\d]/gu);
                    //         if (invalidChars && invalidChars.length > 0) {
                    //             const uniqueChars = [...new Set(invalidChars)].join(', ');
                    //             return `Invalid character(s) "${uniqueChars}" not allowed. Only numbers allowed.`;
                    //         }
                    //         return 'Only numbers allowed.';
                    //     }
                    // },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    { test: (val) => val.trim().length >= 4, msg: 'Minimum 4 characters required.' },
                    { test: (val) => val.trim().length <= 4, msg: 'Maximum 4 characters allowed.' },
                    // { test: (val) => /^\d+$/.test(val), msg: 'Zip code only contain numbers.' },
                ]
            },
            {
                id: 'authentication1', el: auth1El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    { test: (val) => !digit.test(val), msg: 'Numbers not allowed.' },
                    { test: (val) => val.trim().length >= 2, msg: 'Minimum 2 characters required.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'First letter must be capitalized.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First letter of each word must be capitalized.' },
                    {
                        test: (val) => /^[\p{L}\s'-]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\s'-]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].map(c => `${c}`).join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Cannot contain consecutive hyphens.' },
                    { test: (val) => !/''/.test(val), msg: 'Consecutive apostrophes are not allowed.' },

                    // {
                    //     test: (val) => {
                    //         const words = val.split(/\s+/); // Split by spaces
                    //         return !words.some(word => {
                    //             const parts = word.split(/[-']/); // Split by hyphens and apostrophes
                    //             return parts.some(part => {
                    //                 // Disallow any part that is all uppercase (letters or alphanumeric)
                    //                 // Only ignore single-letter words (like "A")
                    //                 return part.length > 1 && /^[A-Z0-9]+$/.test(part);
                    //             });
                    //         });
                    //     },
                    //     msg: 'Cannot all uppercase.'
                    // },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/); // Split by spaces
                            return !words.every(word => {
                                const lettersOnly = word.replace(/['-]/g, ''); // Remove hyphens and apostrophes
                                return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                            });
                        },
                        msg: 'Cannot all uppercase.'
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            return !words.some(word => {
                                const parts = word.split(/[-']/);
                                return parts.some(part => {
                                    return part.length > 1 && /^[A-Z]+$/.test(part);
                                });
                            });
                        },
                        msg: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split(/[-']/);
                                for (let part of parts) {
                                    if (part.length > 1 && /^[A-Z]+$/.test(part)) {
                                        return `${part} must not all uppercase.`;
                                    }
                                }
                            }
                            return 'Each word must not all uppercase.';
                        }
                    },
                    { test: (val) => !/^[-]/.test(val.trim()), msg: 'Must not start with hyphen.' },
                    { test: (val) => !/^[']/.test(val.trim()), msg: 'Must not start with apostrophe.' },
                    { test: (val) => !/[-]$/.test(val.trim()), msg: 'Must not end with hyphen.' },
                    { test: (val) => !/[']$/.test(val.trim()), msg: 'Must not end with apostrophe.' },
                    //  { test: (val) => /^[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    //  { test: (val) => /^[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => /^[A-Z][a-z]*(?:[-'][A-Z]?[a-z]+)*(?:\s+[A-Z][a-z]*(?:[-'][A-Z]?[a-z]+)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => val.trim().length <= 64, msg: 'Maximum 64 characters allowed.' },
                ]
            },
            {
                id: 'authentication2', el: auth2El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    { test: (val) => !digit.test(val), msg: 'Numbers not allowed.' },
                    { test: (val) => val.trim().length >= 2, msg: 'Minimum 2 characters required.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'First letter must be capitalized.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First letter of each word must be capitalized.' },
                    // { test: (val) => /^[\p{L}\s'-]+$/u.test(val), msg: 'Special characters Not allowed.' },
                    {
                        test: (val) => /^[\p{L}\s'-]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\s'-]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].map(c => `${c}`).join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Cannot contain consecutive hyphens.' },
                    { test: (val) => !/''/.test(val), msg: 'Consecutive apostrophes are not allowed.' },

                    // {
                    //     test: (val) => {
                    //         const words = val.split(/\s+/); // Split by spaces
                    //         return !words.some(word => {
                    //             const parts = word.split(/[-']/); // Split by hyphens and apostrophes
                    //             return parts.some(part => {
                    //                 // Disallow any part that is all uppercase (letters or alphanumeric)
                    //                 // Only ignore single-letter words (like "A")
                    //                 return part.length > 1 && /^[A-Z0-9]+$/.test(part);
                    //             });
                    //         });
                    //     },
                    //     msg: 'Cannot all uppercase.'   
                    // },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/); // Split by spaces
                            return !words.every(word => {
                                const lettersOnly = word.replace(/['-]/g, ''); // Remove hyphens and apostrophes
                                return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                            });
                        },
                        msg: 'Cannot all uppercase.'
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            return !words.some(word => {
                                const parts = word.split(/[-']/);
                                return parts.some(part => {
                                    return part.length > 1 && /^[A-Z]+$/.test(part);
                                });
                            });
                        },
                        msg: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split(/[-']/);
                                for (let part of parts) {
                                    if (part.length > 1 && /^[A-Z]+$/.test(part)) {
                                        return `${part} must not all uppercase.`;
                                    }
                                }
                            }
                            return 'Each word must not all uppercase.';
                        }
                    },
                    { test: (val) => !/^[-]/.test(val.trim()), msg: 'Must not start with hyphen.' },
                    { test: (val) => !/^[']/.test(val.trim()), msg: 'Must not start with apostrophe.' },
                    { test: (val) => !/[-]$/.test(val.trim()), msg: 'Must not end with hyphen.' },
                    { test: (val) => !/[']$/.test(val.trim()), msg: 'Must not end with apostrophe.' },
                    // { test: (val) => /^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    // { test: (val) => /^[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    // { test: (val) => /^[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => /^[A-Z][a-z]*(?:[-'][A-Z]?[a-z]+)*(?:\s+[A-Z][a-z]*(?:[-'][A-Z]?[a-z]+)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => val.trim().length <= 64, msg: 'Maximum 64 characters allowed.' },
                ]
            },
            {
                id: 'authentication3', el: auth3El,
                validations: [
                    { test: (val) => val && val.length > 0, msg: 'Input field required.' },
                    { test: (val) => !spaces_only.test(val), msg: 'Cannot be whitespace.' },
                    { test: (val) => !repeat_seq.test(val), msg: 'Must not be a repeated sequence.' },
                    { test: (val) => !lead_space.test(val), msg: 'Must not contain leading spaces.' },
                    { test: (val) => !trailing_space.test(val), msg: 'Must not contain trailing spaces.' },
                    {
                        test: (val) => !/\s{3,}/.test(val), // Regex: 3 or more whitespace characters
                        msg: 'Cannot contain 3 or more consecutive spaces.'
                    },
                    { test: (val) => !double_space.test(val), msg: 'Must not contain double spaces.' },
                    { test: (val) => !cons_spaces.test(val), msg: 'Must not contain multiple consecutive whitespace.' },
                    { test: (val) => !digit.test(val), msg: 'Numbers not allowed.' },
                    { test: (val) => val.trim().length >= 2, msg: 'Minimum 2 characters required.' },
                    { test: (val) => !/^[a-z]/.test(val), msg: 'First letter must be capitalized.' },
                    { test: (val) => !start_with_lowercase.test(val), msg: 'First letter of each word must be capitalized.' },
                    // { test: (val) => /^[\p{L}\s'-]+$/u.test(val), msg: 'Special characters Not allowed.' },
                    {
                        test: (val) => /^[\p{L}\s'-]+$/u.test(val),
                        msg: (val) => {
                            const specialChars = val.match(/[^\p{L}\s'-]/gu);
                            if (specialChars && specialChars.length > 0) {
                                const uniqueChars = [...new Set(specialChars)].map(c => `${c}`).join(', ');
                                return `Special character ${uniqueChars} not allowed.`;
                            }
                            return 'Special characters not allowed.';
                        }
                    },
                    { test: (val) => !consecutive_letters.test(val), msg: 'Cannot contain repeated letters.' },
                    { test: (val) => !consecutive_hyphens.test(val), msg: 'Cannot contain consecutive hyphens.' },
                    { test: (val) => !/''/.test(val), msg: 'Consecutive apostrophes are not allowed.' },

                    // {
                    //     test: (val) => {
                    //         const words = val.split(/\s+/); // Split by spaces
                    //         return !words.some(word => {
                    //             const parts = word.split(/[-']/); // Split by hyphens and apostrophes
                    //             return parts.some(part => {
                    //                 // Disallow any part that is all uppercase (letters or alphanumeric)
                    //                 // Only ignore single-letter words (like "A")
                    //                 return part.length > 1 && /^[A-Z0-9]+$/.test(part);
                    //             });
                    //         });
                    //     },
                    //     msg: 'Cannot all uppercase.'
                    // },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/); // Split by spaces
                            return !words.every(word => {
                                const lettersOnly = word.replace(/['-]/g, ''); // Remove hyphens and apostrophes
                                return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                            });
                        },
                        msg: 'Cannot all uppercase.'
                    },
                    {
                        test: (val) => {
                            const words = val.split(/\s+/);
                            return !words.some(word => {
                                const parts = word.split(/[-']/);
                                return parts.some(part => {
                                    return part.length > 1 && /^[A-Z]+$/.test(part);
                                });
                            });
                        },
                        msg: (val) => {
                            const words = val.split(/\s+/);
                            for (let word of words) {
                                const parts = word.split(/[-']/);
                                for (let part of parts) {
                                    if (part.length > 1 && /^[A-Z]+$/.test(part)) {
                                        return `${part} must not all uppercase.`;
                                    }
                                }
                            }
                            return 'Each word must not all uppercase.';
                        }
                    },
                    { test: (val) => !/^[-]/.test(val.trim()), msg: 'Must not start with hyphen.' },
                    { test: (val) => !/^[']/.test(val.trim()), msg: 'Must not start with apostrophe.' },
                    { test: (val) => !/[-]$/.test(val.trim()), msg: 'Must not end with hyphen.' },
                    { test: (val) => !/[']$/.test(val.trim()), msg: 'Must not end with apostrophe.' },
                    // { test: (val) => /^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    // { test: (val) => /^[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    // { test: (val) => /^[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => /^[A-Z][a-z]*(?:[-'][A-Z]?[a-z]+)*(?:\s+[A-Z][a-z]*(?:[-'][A-Z]?[a-z]+)*)*$/.test(val), msg: 'Subsequent letters must be lowercase.' },
                    { test: (val) => val.trim().length <= 64, msg: 'Maximum 64 characters allowed.' },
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
                        const errorMsg = typeof v.msg === 'function' ? v.msg(raw) : v.msg;
                        errors.push({ el, msg: errorMsg }); // Add to errors array 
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