(function () {
  // Shared validation patterns
  window.Validation = {
    // generic/text rules
    character_repeated: /^(.)\1+$/,
    consecutive_hyphens: /-{2,}/,
    disable_spaces: /\s/,
    digit: /\d/,
    consecutive_letters: /([A-Za-z])\1{2}/i,
    words_words: /^[A-Z][a-z'-]*(\s[A-Z][a-z'-]*)*$/,
    words_nospace: /^[A-Z][a-z0-9'_]*$/,
    word_space: /^([A-Z][a-z0-9-]*|[0-9-]+[A-Z]?[a-z0-9-]*)(\s[A-Z0-9][a-z0-9-]*)*$/,
    lead_space: /^\s/,
    trailing_space: / $/,
    double_space: / {2,}/,
    repeat_seq: /^([A-Za-z]{2,})\1+$/,
    letter_number: /^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z0-9]+$/,
    word_number: /\b(one|two|three|four|five|six|seven|eight|nine|ten)\b/i,
    cons_spaces: /\s{2,}/,
    prev_char: /^[A-Za-z\s'-]+$/,
    each_char: /\b[A-Za-z]{1}\b/,
    bet_letter: /(^[-'])|([-']$)|([-']{2,})/,
    consecutive_special: /[-']{2,}/,
    start_with_lowercase: /^[a-z]/,
    middle_lowercase: /\s[a-z]/,
    spaces_only: /^\s+$/,
    reserved_word: /^(test|admin|user|unknown|undefined|null)$/i,
    caps: /[A-Z]{2,}/,
    capital_number: /^[A-Z0-9]/,
    capital: /^[A-Z]/,
    consecutive_chars: /(.)\1{2,}/, // No more than 2 identical consecutive characters

    // email
    valid_email: /^(?!.*(.)\1{2})(?!.*\s{2})[a-zA-Z0-9._%+\-]+@(gmail\.com|csucc\.edu\.ph)$/,
    // street_pattern: /^[A-Za-z0-9\s-]+$/,
    street_pattern: /^[A-Za-z][A-Za-z0-9\s-]*$/,
    email_format: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    email_double_at: /@.*@/,

    // username-specific rules (prefixed to avoid separate global)
    username_format: /^[a-zA-Z0-9_][\sa-zA-Z0-9_]*$/, // Only letters, digits, underscore
    // username_letter_digit: /^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z0-9_]+$/, // Must have both letters and digits
    username_consecutive_underscore: /_{2,}/, // No consecutive underscores
    username_start_underscore: /^_/, // Cannot start with underscore
    username_end_underscore: /_$/, // Cannot end with underscore
    username_only_digits: /^\d+$/, // Cannot be only digits
    username_start_digits: /^\d/, // Cannot start with a digit
    username_only_letters: /^[a-zA-Z]+$/, // Cannot be only letters
    username_common_patterns: /^(user\d+|admin\d+|test\d+)$/i // Prevent user1, admin123, test5, etc.
  };
})();
