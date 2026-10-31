(function () {
    var modal = document.getElementById('profileEditModal');
    var form = document.getElementById('profileEditForm');
    var openButton = document.getElementById('openProfileEdit');
    var saveButton = document.getElementById('saveProfileEdit');
    if (!modal || !form || !openButton || !saveButton) return;

    var profile = null;
    var previousFocus = null;
    var passwordTaken = false;

    function setMessage(text, type, onClose) {
        if (!text) {
            var existing = document.getElementById('systemMessageModal');
            if (existing) existing.remove();
            return;
        }
        if (typeof window.showSystemMessage !== 'function') {
            throw new Error('System message dialog is unavailable.');
        }
        window.showSystemMessage(text, type, onClose);
    }

    function clearErrors() {
        form.querySelectorAll('.profile-edit-error').forEach(function (element) {
            element.textContent = '';
        });
        form.querySelectorAll('.profile-edit-invalid').forEach(function (element) {
            element.classList.remove('profile-edit-invalid');
        });
    }

    function setFieldError(field, text) {
        var error = form.querySelector('[data-error-for="' + field + '"]');
        if (error) error.textContent = text;
        var input = form.elements.namedItem(field);
        if (input) input.classList.toggle('profile-edit-invalid', Boolean(text));
    }

    function updatePasswordStrength() {
        var password = document.getElementById('editNewPassword').value;
        var feedback = document.getElementById('editPasswordStrength');
        if (!feedback) return;
        if (!password) {
            feedback.textContent = '';
            feedback.className = 'profile-edit-password-strength';
            return;
        }

        var hasUpper = /[A-Z]/.test(password);
        var hasLower = /[a-z]/.test(password);
        var hasDigit = /\d/.test(password);
        var hasSpecial = /[\W_]/.test(password);
        var validLength = password.length >= 8 && password.length <= 12;
        var hasSpace = /\s/.test(password);
        var strengthScore = [hasUpper, hasLower, hasDigit, hasSpecial, validLength]
            .filter(Boolean).length;
        var strength = strengthScore >= 5 ? 'Strong' : strengthScore >= 3 ? 'Medium' : 'Weak';
        var missing = [];
        if (!validLength) missing.push('8-12 characters');
        if (hasSpace) missing.push('no spaces');
        if (!hasUpper) missing.push('uppercase letter');
        if (!hasLower) missing.push('lowercase letter');
        if (!hasDigit) missing.push('digit');
        if (!hasSpecial) missing.push('special character');

        feedback.textContent = 'Password strength: ' + strength
            + (missing.length ? '. Missing: ' + missing.join(', ') : '');
        feedback.className = 'profile-edit-password-strength ' + strength.toLowerCase();
    }

    function setProfileFields(user) {
        var fields = {
            first_name: 'editFirstName',
            last_name: 'editLastName',
            middle_initial: 'editMiddleInitial',
            ex_name: 'editExtension',
            sex: 'editSex',
            birthdate: 'editBirthdate',
            email_address: 'editEmail',
            purok: 'editPurok',
            barangay: 'editBarangay',
            city: 'editCity',
            province: 'editProvince',
            country: 'editCountry',
            zip_code: 'editZipCode'
        };

        Object.keys(fields).forEach(function (key) {
            var input = document.getElementById(fields[key]);
            if (input) input.value = user[key] || '';
        });
        calculateAge();
    }

    function calculateAge() {
        var birthdate = document.getElementById('editBirthdate').value;
        var ageInput = document.getElementById('editAge');
        if (!birthdate || !ageInput) {
            if (ageInput) ageInput.value = '';
            return;
        }
        var birth = new Date(birthdate + 'T00:00:00');
        var today = new Date();
        var age = today.getFullYear() - birth.getFullYear();
        if (today.getMonth() < birth.getMonth() ||
            (today.getMonth() === birth.getMonth() && today.getDate() < birth.getDate())) {
            age--;
        }
        ageInput.value = age >= 0 ? String(age) : '';
    }

    function loadProfile() {
        return fetch('../../db/db_profile.php?get=1')
            .then(function (response) {
                if (!response.ok) throw new Error('Unable to load profile data.');
                return response.json();
            })
            .then(function (data) {
                if (data.status !== 'success' || !data.user) {
                    throw new Error(data.message || 'Unable to load profile data.');
                }
                profile = data.user;
                setProfileFields(profile);
            });
    }

    function openModal() {
        previousFocus = document.activeElement;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        clearErrors();
        setMessage('', '');
        form.reset();
        passwordTaken = false;
        updatePasswordStrength();
        if (profile) {
            setProfileFields(profile);
        } else {
            loadProfile().catch(function (error) {
                setMessage(error.message, 'error');
            });
        }
        document.getElementById('editFirstName').focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (previousFocus) previousFocus.focus();
    }

    function validateForm() {
        clearErrors();
        var errors = {};
        var values = {};
        Array.from(form.elements).forEach(function (input) {
            if (input.name) values[input.name] = input.value;
        });
        var repeatSequence = /(.)\1{3,}/;
        var repeatedLetters = /(.)\1\1/;
        var startsLowercaseWord = /(?<=[A-Z][a-z]* )[a-z]/;

        function required(value) {
            return value.trim().length > 0 && !/^\s+$/.test(value);
        }
        function commonAddress(value) {
            if (!required(value)) return 'Input field required.';
            if (repeatSequence.test(value)) return 'Must not be a repeated sequence.';
            if (/^\s|\s$/.test(value)) return 'Must not contain leading or trailing spaces.';
            if (/\s{3,}/.test(value) || /  /.test(value)) return 'Must not contain repeated spaces.';
            if (value.trim().length < 2) return 'Minimum 2 characters required.';
            if (/^[a-z]/.test(value)) return 'First letter must be capitalized.';
            if (startsLowercaseWord.test(value)) return 'First letter of each word must be capitalized.';
            if (repeatedLetters.test(value)) return 'Cannot contain repeated letters.';
            return '';
        }
        function validateName(name) {
            var value = values[name];
            if (!required(value)) return 'Input field required.';
            if (repeatSequence.test(value)) return 'Must not be a repeated sequence.';
            if (/^\s|\s$/.test(value)) return 'Must not contain leading or trailing spaces.';
            if (/\s{3,}/.test(value)) return 'Cannot contain 3 or more consecutive spaces.';
            if (/  /.test(value)) return 'Must not contain double spaces.';
            if (/\d/.test(value)) return 'Numbers not allowed.';
            if (value.length < 2) return 'Minimum 2 characters required.';
            if (/^[a-z]/.test(value)) return 'First letter must be capitalized.';
            if (startsLowercaseWord.test(value)) return 'First letter of each word must be capitalized.';
            if (!/^[\p{L}\s'-]+$/u.test(value)) return 'Special characters not allowed.';
            if (repeatedLetters.test(value)) return 'Cannot contain repeated letters.';
            if (/--/.test(value)) return 'Consecutive hyphens are not allowed.';
            if (/''/.test(value)) return 'Consecutive apostrophes are not allowed.';
            if (/^[-']|[-']$/.test(value)) return 'Name cannot start or end with a hyphen or apostrophe.';
            if (!/^[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*)*$/.test(value)) {
                return 'Subsequent letters must be lowercase.';
            }
            if (value.length > 10) return 'Maximum 10 characters allowed.';
            return '';
        }
        ['first_name', 'last_name'].forEach(function (name) {
            var error = validateName(name);
            if (error) errors[name] = error;
        });

        var middle = values.middle_initial;
        if (middle) {
            if (/^\s+$/.test(middle)) errors.middle_initial = 'Cannot be whitespace.';
            else if (middle.length > 1) errors.middle_initial = 'Maximum 1 character allowed.';
            else if (/\d/.test(middle)) errors.middle_initial = 'Numbers not allowed.';
            else if (/^[a-z]/.test(middle)) errors.middle_initial = 'Must be capitalized.';
            else if (!/^[\p{L}]$/u.test(middle)) errors.middle_initial = 'Special characters not allowed.';
        }

        var extension = values.ex_name;
        if (extension) {
            if (/^\s+$/.test(extension)) errors.ex_name = 'Cannot be whitespace.';
            else if (/\s/.test(extension)) errors.ex_name = 'Cannot contain space.';
            else if (/\d/.test(extension)) errors.ex_name = 'Numbers not allowed.';
            else if (extension.length > 4) errors.ex_name = 'Maximum 4 characters allowed.';
            else if (/^[a-z]/.test(extension)) errors.ex_name = 'First letter must be capitalized.';
            else if (!/^[\p{L}\s]+$/u.test(extension)) errors.ex_name = 'Special characters not allowed.';
            else if (/^(JR|SR)$/i.test(extension) && !['Jr', 'Sr'].includes(extension)) errors.ex_name = 'Subsequent letters must be lowercase.';
            else if (!['Jr', 'Sr', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'].includes(extension)) errors.ex_name = 'Invalid Extension Name.';
        }
        if (!values.sex) errors.sex = 'Input field required.';
        else if (!['Male', 'Female'].includes(values.sex)) errors.sex = 'Please select a valid Sex.';

        var birthdate = values.birthdate;
        var age = Number(document.getElementById('editAge').value);
        if (!birthdate) errors.birthdate = 'Input field required.';
        else if (Number.isNaN(Date.parse(birthdate))) errors.birthdate = 'Please enter a valid date.';
        else if (new Date(birthdate + 'T00:00:00') > new Date()) errors.birthdate = 'Please enter a valid birthdate.';
        else if (age < 18) errors.birthdate = 'At least 18 years old to register.';

        var email = values.email_address;
        if (!email) errors.email_address = 'Input field required.';
        else if (/^\s+$/.test(email)) errors.email_address = 'Cannot be whitespace.';
        else if (/^\s/.test(email)) errors.email_address = 'Must not contain leading spaces.';
        else if (/\s$/.test(email)) errors.email_address = 'Must not contain trailing spaces.';
        else if (repeatSequence.test(email)) errors.email_address = 'Must not be a repeated sequence.';
        else if (email.length < 2) errors.email_address = 'Minimum 2 characters required.';
        else if (/^\./.test(email)) errors.email_address = 'Cannot start with a dot.';
        else if (!email.includes('@')) errors.email_address = 'Missing: @ symbol.';
        else if (/@.*@/.test(email)) errors.email_address = 'Only one @ symbol allowed.';
        else if (email.split('@')[0].length < 3) errors.email_address = 'Must have at least 3 characters before @.';
        else if ((email.split('@')[1] || '').length < 2) errors.email_address = 'Must have at least 5 characters after @.';
        else if (/\.@/.test(email)) errors.email_address = 'Cannot have dot directly before @.';
        else if (/@\./.test(email)) errors.email_address = 'Cannot have dot directly after @.';
        else if (!/^[\p{L}\d.@_-]+$/u.test(email)) errors.email_address = 'Special characters not allowed.';
        else if (repeatedLetters.test(email)) errors.email_address = 'Cannot contain repeated letters.';
        else {
            var parts = email.split('@');
            var local = parts[0] || '';
            var domain = parts[1] || '';
            if (parts.length !== 2 || !local || !domain || !domain.includes('.') ||
                domain.startsWith('.') || domain.endsWith('.') || local.startsWith('.') || local.endsWith('.')) {
                errors.email_address = 'Invalid email format.';
            } else if (!['gmail.com', 'csucc.edu.ph'].includes(domain.toLowerCase())) {
                errors.email_address = 'Invalid domain. Use gmail.com or csucc.edu.ph.';
            } else if (email.length > 45) {
                errors.email_address = 'Maximum 45 characters allowed.';
            }
        }

        var purok = values.purok;
        var purokError = commonAddress(purok);
        if (!purokError && /^\d+$/.test(purok)) purokError = 'Cannot contain only numbers.';
        if (!purokError && !/^[\p{L}\s\d,-]+$/u.test(purok)) purokError = 'Special characters not allowed.';
        if (!purokError && /--/.test(purok)) purokError = 'Cannot contain consecutive hyphens.';
        if (!purokError && /,{2,}/.test(purok)) purokError = 'Cannot contain consecutive commas.';
        if (!purokError && /^[-,]|[-,]$/.test(purok.trim())) purokError = 'Cannot start or end with a hyphen or comma.';
        if (!purokError && !/^[A-Z][a-z\d,-]*(?:\s+[A-Z0-9][a-z\d,-]*)*$/.test(purok)) purokError = 'Subsequent letters must be lowercase.';
        if (!purokError && purok.length > 30) purokError = 'Maximum 30 characters allowed.';
        if (purokError) errors.purok = purokError;

        var barangay = values.barangay;
        var barangayError = commonAddress(barangay);
        if (!barangayError && /^\d+$/.test(barangay)) barangayError = 'Cannot contain only numbers.';
        if (!barangayError && /^\d/.test(barangay)) barangayError = 'Must not start with number.';
        if (!barangayError && !/^[\p{L}\s\d-]+$/u.test(barangay)) barangayError = 'Special characters not allowed.';
        if (!barangayError && /--/.test(barangay)) barangayError = 'Cannot contain consecutive hyphens.';
        if (!barangayError && /^-|-$/.test(barangay.trim())) barangayError = 'Must not start or end with hyphen.';
        if (!barangayError && !/^[A-Z][a-z\d-]*(?:\s+[A-Z0-9][a-z\d-]*)*$/.test(barangay)) barangayError = 'Subsequent letters must be lowercase.';
        if (!barangayError && barangay.length > 30) barangayError = 'Maximum 30 characters allowed.';
        if (barangayError) errors.barangay = barangayError;

        ['city', 'province', 'country'].forEach(function (name) {
            var value = values[name];
            var error = commonAddress(value);
            if (!error && /\d/.test(value)) error = 'Numbers not allowed.';
            if (!error && !/^[\p{L}\s]+$/u.test(value)) error = 'Special characters not allowed.';
            if (!error && !/^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(value)) error = 'Subsequent letters must be lowercase.';
            if (!error && value.length > 30) error = 'Maximum 30 characters allowed.';
            if (error) errors[name] = error;
        });

        var zip = values.zip_code;
        if (!zip) errors.zip_code = 'Input field required.';
        else if (/^\s+$/.test(zip)) errors.zip_code = 'Cannot be whitespace.';
        else if (/^\s/.test(zip)) errors.zip_code = 'Must not contain leading spaces.';
        else if (/\s$/.test(zip)) errors.zip_code = 'Must not contain trailing spaces.';
        else if (/[a-z]/i.test(zip)) errors.zip_code = 'Cannot contain letters.';
        else if (!/^[\p{L}\d]+$/u.test(zip)) errors.zip_code = 'Special characters not allowed.';
        else if (zip.length < 4) errors.zip_code = 'Minimum 4 characters required.';
        else if (zip.length > 4) errors.zip_code = 'Maximum 4 characters allowed.';

        var passwordFields = ['current_password', 'new_password', 'confirm_password'];
        var passwordValues = passwordFields.map(function (name) {
            return form.elements.namedItem(name).value;
        });
        var changingPassword = passwordValues.some(function (value) { return value !== ''; });
        if (changingPassword) {
            if (!passwordValues[0]) errors.current_password = 'Enter your current password.';
            if (!passwordValues[1]) errors.new_password = 'Enter a new password.';
            if (!passwordValues[2]) errors.confirm_password = 'Confirm your new password.';
            var newPassword = passwordValues[1];
            if (newPassword) {
                if (/^\s+$/.test(newPassword)) errors.new_password = 'Cannot be whitespace.';
                else if (/(.)\1{3,}/.test(newPassword)) errors.new_password = 'Must not be a repeated sequence.';
                else if (/^\s/.test(newPassword)) errors.new_password = 'Must not contain leading spaces.';
                else if (/\s$/.test(newPassword)) errors.new_password = 'Must not contain trailing spaces.';
                else if (/\s/.test(newPassword)) errors.new_password = 'Cannot contain space.';
                else if (/(.)\1\1/.test(newPassword)) errors.new_password = 'Cannot contain repeated letters.';
                else if (/^(password|admin|user)$/i.test(newPassword.trim())) errors.new_password = 'Cannot be a reserved word.';
                else if (/^(.)\1+$/.test(newPassword)) errors.new_password = 'Cannot be all the same character.';
                else if (newPassword.length < 8 || newPassword.length > 12) errors.new_password = 'Password must be 8-12 characters.';
                else if (!/[A-Z]/.test(newPassword)) errors.new_password = 'Must contain an uppercase letter.';
                else if (!/[a-z]/.test(newPassword)) errors.new_password = 'Must contain a lowercase letter.';
                else if (!/\d/.test(newPassword)) errors.new_password = 'Must contain a digit.';
                else if (!/[\W_]/.test(newPassword)) errors.new_password = 'Must contain a special character.';
                else if (passwordTaken) errors.new_password = 'This password is already in use. Please choose a different password.';
                else if (newPassword === passwordValues[0]) errors.new_password = 'New password must be different from your current password.';
            }
            if (passwordValues[1] && passwordValues[2] && passwordValues[1] !== passwordValues[2]) {
                errors.confirm_password = 'Passwords do not match.';
            }
        }

        Object.keys(errors).forEach(function (name) {
            setFieldError(name, errors[name]);
        });
        if (Object.keys(errors).length) {
            var firstError = form.querySelector('.profile-edit-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
        return Object.keys(errors).length === 0;
    }

    form.querySelectorAll('input, select').forEach(function (input) {
        input.addEventListener('input', function () {
            var error = form.querySelector('[data-error-for="' + input.name + '"]');
            if (error && error.textContent) setFieldError(input.name, '');
        });
        input.addEventListener('change', function () {
            var error = form.querySelector('[data-error-for="' + input.name + '"]');
            if (error && error.textContent) setFieldError(input.name, '');
        });
    });

    openButton.addEventListener('click', openModal);
    document.getElementById('closeProfileEdit').addEventListener('click', closeModal);
    document.getElementById('cancelProfileEdit').addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
    document.getElementById('editBirthdate').addEventListener('change', calculateAge);
    document.getElementById('editNewPassword').addEventListener('input', function () {
        passwordTaken = false;
        updatePasswordStrength();
    });
    document.getElementById('editNewPassword').addEventListener('blur', function () {
        var password = this.value;
        if (!password) {
            passwordTaken = false;
            return;
        }
        fetch('../../db/db_profile.php?check_password=1&password=' + encodeURIComponent(password))
            .then(function (response) {
                if (!response.ok) throw new Error('Unable to check password reuse.');
                return response.json();
            })
            .then(function (data) {
                passwordTaken = Boolean(data.exists);
                if (passwordTaken) {
                    setFieldError('new_password', 'This password is already in use. Please choose a different password.');
                }
            })
            .catch(function (error) {
                setMessage(error.message, 'error');
            });
    });
    modal.querySelectorAll('.profile-password-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.dataset.target);
            var icon = button.querySelector('img');
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', (show ? 'Hide ' : 'Show ') + input.labels[0].textContent.trim());
            if (icon) {
                icon.src = show ? '../../../images/icons/eye-slash.png' : '../../../images/icons/eye.png';
            }
        });
    });

    function saveProfileChanges(reason, actorPassword) {
        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';
        var payload = new FormData(form);
        payload.append('action', 'edit_profile_account');
        payload.append('reason', reason);
        payload.append('actor_password', actorPassword);
        return fetch('../../db/db_profile.php', { method: 'POST', body: payload })
            .then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok && data.status !== 'error') {
                        throw new Error('Unable to save profile changes.');
                    }
                    return data;
                });
            })
            .then(function (data) {
                if (data.status !== 'success') {
                    if (data.errors) {
                        Object.keys(data.errors).forEach(function (field) {
                            setFieldError(field, data.errors[field]);
                        });
                    }
                    return data;
                }
                setMessage(data.message || 'Profile updated successfully.', data.email_sent === false ? 'warning' : 'success', function () {
                    window.location.reload();
                });
                return data;
            })
            .catch(function (error) {
                throw error;
            })
            .finally(function () {
                saveButton.disabled = false;
                saveButton.textContent = 'Save Changes';
            });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        setMessage('', '');
        if (!validateForm()) return;
        if (typeof window.showActionReasonModal !== 'function') {
            setMessage('The profile update reason dialog is unavailable.', 'error');
            return;
        }
        window.showActionReasonModal(function (reason) {
            if (typeof window.confirmSensitiveAction !== 'function') {
                setMessage('The profile confirmation dialog is unavailable.', 'error');
                return;
            }
            window.confirmSensitiveAction(
                'Save your profile changes? A notification will be sent to your account email.',
                'Save Changes',
                function (actorPassword) {
                    return saveProfileChanges(reason, actorPassword);
                }
            );
        }, 'Explain why you need to update your profile information.');
    });

    loadProfile().catch(function (error) {
        setMessage(error.message, 'error');
    });
})();
