(function () {
    var form = document.getElementById('firstLoginForm');
    if (!form) return;

    var currentStep = 1;
    var totalSteps = 4;
    var panels = Array.from(form.querySelectorAll('.setup-panel'));
    var backButton = document.getElementById('setupBack');
    var nextButton = document.getElementById('setupNext');

    function field(name) {
        return document.getElementById('setup_' + name);
    }

    form.querySelectorAll('.setup-password-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            var passwordField = document.getElementById(button.dataset.passwordTarget);
            var showing = passwordField.type === 'text';
            passwordField.type = showing ? 'password' : 'text';
            button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        });
    });

    function setError(name, message) {
        var input = field(name);
        var error = form.querySelector('[data-error-for="' + name + '"]');
        if (input) input.classList.toggle('form-error', Boolean(message));
        if (error) error.textContent = message || '';
    }

    function clearStepErrors(step) {
        panels[step - 1].querySelectorAll('.setup-error').forEach(function (error) {
            error.textContent = '';
        });
        panels[step - 1].querySelectorAll('input, select').forEach(function (input) {
            input.classList.remove('form-error');
        });
    }

    function validateStep(step) {
        clearStepErrors(step);
        var errors = {};
        if (step === 1) {
            ['first_name', 'last_name', 'sex', 'birthdate'].forEach(function (name) {
                if (!field(name).value.trim()) errors[name] = 'Input field required.';
            });
            var middleInitial = field('middle_initial').value.trim();
            if (middleInitial && Array.from(middleInitial).length > 1) {
                errors.middle_initial = 'Maximum 1 character allowed.';
            } else if (middleInitial && !/^\p{Lu}$/u.test(middleInitial)) {
                errors.middle_initial = 'Enter one uppercase letter.';
            }
            var extensionName = field('extension_name').value.trim();
            if (extensionName && !['Jr', 'Sr', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'].includes(extensionName)) {
                errors.extension_name = 'Enter a valid extension without punctuation, such as Jr or Sr.';
            }
            if (field('sex').value && !['Male', 'Female'].includes(field('sex').value)) errors.sex = 'Please select a valid Sex.';
            if (field('birthdate').value) {
                var birthdate = new Date(field('birthdate').value);
                if (Number.isNaN(birthdate.getTime()) || birthdate > new Date()) errors.birthdate = 'Please enter a valid birthdate.';
            }
        }
        if (step === 2) {
            ['purok', 'barangay', 'city', 'province', 'country', 'zip_code'].forEach(function (name) {
                if (!field(name).value.trim()) errors[name] = 'Input field required.';
            });
        }
        if (step === 3) {
            var password = field('new_password').value;
            var confirm = field('confirm_password').value;
            if (!password) errors.new_password = 'Input field required.';
            else if (password.length < 8 || password.length > 12 || !/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/\d/.test(password) || !/[\W_]/.test(password) || /\s/.test(password)) errors.new_password = 'Password must be 8-12 characters with uppercase, lowercase, number, and special character.';
            if (!confirm) errors.confirm_password = 'Input field required.';
            else if (password !== confirm) errors.confirm_password = 'Passwords do not match.';
        }
        if (step === 4) {
            var questions = [];
            [1, 2, 3].forEach(function (index) {
                var question = field('sq' + index + '_id');
                var answer = field('auth' + index);
                questions.push(question.value);
                if (!question.value) errors['sq' + index + '_id'] = 'Please select a security question.';
                if (!answer.value.trim()) errors['auth' + index] = 'Input field required.';
            });
            if (questions.filter(Boolean).length === 3 && new Set(questions).size !== 3) {
                var counts = {};
                questions.forEach(function (value, index) {
                    if (!value) return;
                    counts[value] = (counts[value] || 0) + 1;
                });
                [1, 2, 3].forEach(function (index) {
                    var questionId = field('sq' + index + '_id').value;
                    if (questionId && counts[questionId] > 1) {
                        errors['sq' + index + '_id'] = 'Each security question must be different.';
                    }
                });
            }
        }
        Object.keys(errors).forEach(function (name) { setError(name, errors[name]); });
        return Object.keys(errors).length === 0;
    }

    function checkPasswordReuse() {
        var password = field('new_password').value;
        if (!password) return Promise.resolve(true);
        return fetch('../../db/db_profile.php?check_password=1&password=' + encodeURIComponent(password))
            .then(function (response) { return response.json(); })
            .then(function (result) {
                if (result.status !== 'success') return true;
                if (result.is_current) {
                    setError('new_password', 'New password must be different from your current password.');
                    return false;
                }
                if (result.exists) {
                    setError('new_password', 'This password is already in use. Please change the password.');
                    return false;
                }
                return true;
            })
            .catch(function () {
                setError('new_password', 'Unable to check this password. Please try again.');
                return false;
            });
    }

    function renderStep(step) {
        currentStep = step;
        panels.forEach(function (panel, index) { panel.hidden = index + 1 !== step; });
        document.querySelectorAll('[data-step-indicator]').forEach(function (indicator) {
            var value = Number(indicator.dataset.stepIndicator);
            indicator.classList.toggle('active', value === step);
            indicator.classList.toggle('done', value < step);
        });
        document.querySelectorAll('[data-connector]').forEach(function (connector) {
            connector.classList.toggle('done', Number(connector.dataset.connector) < step);
        });
        backButton.hidden = step === 1;
        nextButton.textContent = step === 4 ? 'Finish' : 'Next';
    }

    function populateProfile() {
        fetch('../../db/db_profile.php?get=1')
            .then(function (response) { return response.json(); })
            .then(function (result) {
                if (result.status !== 'success') return;
                var user = result.user;
                ['first_name', 'middle_initial', 'last_name', 'extension_name', 'sex', 'birthdate', 'age', 'purok', 'barangay', 'city', 'province', 'country', 'zip_code'].forEach(function (name) {
                    if (!field(name)) return;
                    var value = user[name] || '';
                    if (name === 'birthdate' && value === '2000-01-01') value = '';
                    if (name === 'age' && (value === 0 || value === '0')) value = '';
                    if (name === 'sex' && !['Male', 'Female'].includes(value)) value = '';
                    field(name).value = value;
                });
            });
    }

    field('birthdate').addEventListener('input', function () {
        var date = new Date(this.value);
        if (!Number.isNaN(date.getTime())) {
            var today = new Date();
            var age = today.getFullYear() - date.getFullYear();
            if (today < new Date(today.getFullYear(), date.getMonth(), date.getDate())) age--;
            field('age').value = age;
        }
    });

    field('new_password').addEventListener('blur', function () {
        var password = this.value;
        if (!password) return;
        fetch('../../db/db_profile.php?check_password=1&password=' + encodeURIComponent(password))
            .then(function (response) { return response.json(); })
            .then(function (result) {
                if (result.status !== 'success') return;
                if (result.is_current) {
                    setError('new_password', 'New password must be different from your current password.');
                } else if (result.exists) {
                    setError('new_password', 'This password is already in use. Please change the password.');
                }
            })
            .catch(function () { /* Final server validation still runs on submit. */ });
    });

    async function handleFinish() {
        if (!validateStep(4)) return;
        var data = new FormData(form);
        data.append('action', 'complete_first_login_setup');
        nextButton.disabled = true;

        try {
            var response = await fetch('../../db/db_profile.php', { method: 'POST', body: data });
            var text = await response.text();
            var result = {};
            try {
                result = JSON.parse(text);
            } catch (error) {
                result = { status: 'error', message: 'Unable to finish setup. Please try again.' };
            }

            if (result.status === 'success' || result.redirect) {
                window.location.href = result.redirect || 'dashboard.php';
                return;
            }

            Object.keys(result.errors || {}).forEach(function (name) { setError(name, result.errors[name]); });
            if (result.message && Object.keys(result.errors || {}).length === 0) {
                window.alert(result.message);
            }
        } catch (error) {
            window.alert('Unable to finish setup. Please try again.');
        } finally {
            nextButton.disabled = false;
        }
    }

    nextButton.addEventListener('click', async function (event) {
        event.preventDefault();
        if (currentStep < 4) {
            if (!validateStep(currentStep)) return;
            if (currentStep === 3) {
                nextButton.disabled = true;
                var passwordAvailable = await checkPasswordReuse();
                nextButton.disabled = false;
                if (!passwordAvailable) return;
            }
            renderStep(currentStep + 1);
            return;
        }
        if (currentStep === 4) {
            await handleFinish();
            return;
        }
        window.location.href = 'dashboard.php';
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (currentStep === 4) {
            handleFinish();
        }
    });

    backButton.addEventListener('click', function () {
        if (currentStep > 1) renderStep(currentStep - 1);
    });

    populateProfile();
    renderStep(1);
}());
