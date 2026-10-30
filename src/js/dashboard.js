let sidebarOpen = true;

function capitalizeReasonInitial(input) {
    var match = input.value.match(/^(\s*)(\p{Ll})/u);
    if (!match) return;

    var upperInitial = match[2].toLocaleUpperCase();
    var initialOffset = match[1].length;
    var selectionStart = input.selectionStart;
    var selectionEnd = input.selectionEnd;
    input.value = input.value.slice(0, initialOffset) + upperInitial + input.value.slice(initialOffset + match[2].length);

    if (selectionStart !== null && selectionEnd !== null) {
        var selectionDelta = upperInitial.length - match[2].length;
        input.setSelectionRange(
            selectionStart > initialOffset ? selectionStart + selectionDelta : selectionStart,
            selectionEnd > initialOffset ? selectionEnd + selectionDelta : selectionEnd
        );
    }
}

document.addEventListener('input', function(event) {
    var input = event.target;
    if (input instanceof HTMLTextAreaElement
        && input.closest('.modal-box')
        && /(reason|message)/i.test(input.id)) {
        capitalizeReasonInitial(input);
    }
});

function showSystemMessage(message, type, onClose) {
    var existing = document.getElementById('systemMessageModal');
    if (existing) existing.remove();
    var title = type === 'success' ? 'Success' : type === 'warning' ? 'Attention' : 'System Message';
    var icon = type === 'success' ? '&#10003;' : '&#9888;';
    var modal = document.createElement('div');
    modal.id = 'systemMessageModal';
    modal.className = 'modal-backdrop open';
    modal.innerHTML = '<div class="modal-box" role="alertdialog" aria-modal="true" aria-labelledby="systemMessageTitle">' +
        '<div class="modal-header"><h3 id="systemMessageTitle" class="modal-title">' + title + '</h3>' +
        '<button type="button" class="modal-close" aria-label="Close">&times;</button></div>' +
        '<div class="modal-body"><div class="modal-icon">' + icon + '</div><p>' + String(message || '') + '</p></div>' +
        '<div class="modal-footer"><button type="button" class="btn-primary">OK</button></div></div>';
    document.body.appendChild(modal);
    modal.querySelector('.modal-body p').textContent = String(message || '');
    var close = function() {
        modal.remove();
        if (typeof onClose === 'function') onClose();
    };
    modal.querySelector('.modal-close').addEventListener('click', close);
    modal.querySelector('.btn-primary').addEventListener('click', close);
    modal.addEventListener('click', function(event) { if (event.target === modal) close(); });
}

function getRequiredFieldValidationElements(inputId, errorId) {
    var input = document.getElementById(inputId);
    var error = document.getElementById(errorId);
    if (!input || !error) {
        throw new Error('Required validation elements not found: ' + inputId + ', ' + errorId);
    }
    if (input.dataset.requiredValidationBound !== 'true') {
        input.addEventListener('input', function() {
            if (error.textContent) {
                validateRequiredTextField(inputId, errorId, false);
            }
            if (input.value.trim() !== '' && !error.textContent) {
                input.classList.remove('form-error');
                input.removeAttribute('aria-invalid');
                input.removeAttribute('aria-describedby');
            }
        });
        input.dataset.requiredValidationBound = 'true';
    }
    return { input: input, error: error };
}

function clearRequiredFieldValidation(inputId, errorId) {
    var elements = getRequiredFieldValidationElements(inputId, errorId);
    elements.input.classList.remove('form-error');
    elements.input.removeAttribute('aria-invalid');
    elements.input.removeAttribute('aria-describedby');
    elements.error.textContent = '';
}

function validateRequiredTextField(inputId, errorId, focusInvalid) {
    var elements = getRequiredFieldValidationElements(inputId, errorId);
    var value = elements.input.value.trim();
    var startsWithCapital = /^\p{Lu}/u.test(value);
    var hasUppercaseAfterInitial = startsWithCapital && /^\p{Lu}[\s\S]*\p{Lu}/u.test(value);
    var valid = startsWithCapital
        && !hasUppercaseAfterInitial
        && /^\p{Lu}[\p{Ll}\p{M}\p{N}\p{P}\p{S} \r\n\t]*$/u.test(value);
    if (valid) {
        clearRequiredFieldValidation(inputId, errorId);
        return true;
    }

    elements.input.classList.add('form-error');
    elements.input.setAttribute('aria-invalid', 'true');
    elements.input.setAttribute('aria-describedby', errorId);
    elements.error.textContent = !value
        ? 'This field is required.'
        : !startsWithCapital
            ? 'Start with a capital letter.'
            : hasUppercaseAfterInitial
                ? 'Subsequent letters must be lowercase.'
                : 'Use letters, numbers, punctuation, and spaces only.';
    if (focusInvalid !== false) elements.input.focus();
    return false;
}

function showActionReasonModal(onSubmit) {
    var previous = document.getElementById('actionReasonModal');
    if (previous) previous.remove();

    var modal = document.createElement('div');
    modal.id = 'actionReasonModal';
    modal.className = 'modal-backdrop open';
    modal.setAttribute('role', 'presentation');

    var dialog = document.createElement('form');
    dialog.className = 'modal-box';
    dialog.setAttribute('role', 'dialog');
    dialog.setAttribute('aria-modal', 'true');
    dialog.setAttribute('aria-labelledby', 'actionReasonTitle');
    dialog.style.maxWidth = '520px';

    var header = document.createElement('div');
    header.className = 'modal-header';
    var title = document.createElement('h2');
    title.id = 'actionReasonTitle';
    title.className = 'modal-title';
    title.textContent = 'Reason for Editing';
    header.appendChild(title);

    var body = document.createElement('div');
    body.className = 'modal-body';

    var description = document.createElement('p');
    description.textContent = 'Explain why this account is being edited.';
    description.style.cssText = 'margin:0 0 14px;font-size:14px;line-height:1.5;text-align:left;';

    var label = document.createElement('label');
    label.htmlFor = 'editActionReason';
    label.textContent = 'Reason *';
    label.className = 'form-label';

    var input = document.createElement('textarea');
    input.id = 'editActionReason';
    input.rows = 4;
    input.required = true;
    input.maxLength = 500;
    input.placeholder = 'Enter the reason for editing this account...';
    input.className = 'form-input';
    input.style.cssText = 'resize:vertical;';

    var error = document.createElement('div');
    error.id = 'editActionReasonError';
    error.className = 'field-error';
    error.setAttribute('role', 'alert');
    error.setAttribute('aria-live', 'polite');
    error.style.marginBottom = '0';

    var footer = document.createElement('div');
    footer.className = 'modal-footer';

    var cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.textContent = 'Cancel';
    cancel.className = 'btn-ghost';

    var submit = document.createElement('button');
    submit.type = 'submit';
    submit.textContent = 'Continue';
    submit.className = 'btn-primary';

    footer.appendChild(cancel);
    footer.appendChild(submit);
    body.appendChild(description);
    body.appendChild(label);
    body.appendChild(input);
    body.appendChild(error);
    dialog.appendChild(header);
    dialog.appendChild(body);
    dialog.appendChild(footer);
    modal.appendChild(dialog);
    document.body.appendChild(modal);

    function close() {
        modal.remove();
    }

    cancel.addEventListener('click', close);
    modal.addEventListener('click', function(event) {
        if (event.target === modal) close();
    });
    dialog.addEventListener('submit', function(event) {
        event.preventDefault();
        if (!validateRequiredTextField(input.id, error.id)) return;
        var reason = input.value.trim();
        close();
        if (typeof onSubmit === 'function') onSubmit(reason);
    });
    input.focus();
}

function confirmSensitiveAction(message, actionLabel, onConfirm) {
    var previous = document.getElementById('actionConfirmModal');
    if (previous) previous.remove();

    var modal = document.createElement('div');
    modal.id = 'actionConfirmModal';
    modal.className = 'modal-backdrop open';
    modal.setAttribute('role', 'presentation');

    var dialog = document.createElement('div');
    dialog.className = 'modal-box';
    dialog.setAttribute('role', 'alertdialog');
    dialog.setAttribute('aria-modal', 'true');
    dialog.setAttribute('aria-labelledby', 'actionConfirmTitle');
    dialog.style.maxWidth = '480px';

    var header = document.createElement('div');
    header.className = 'modal-header';
    var heading = document.createElement('h2');
    heading.className = 'modal-title';
    heading.textContent = 'Confirm This Action';
    header.appendChild(heading);

    var body = document.createElement('div');
    body.className = 'modal-body';

    var title = document.createElement('h2');
    title.id = 'actionConfirmTitle';
    title.style.cssText = 'margin:0 0 10px;color:#111827;font-size:18px;font-weight:700;text-align:center;';
    title.textContent = 'Are you sure?';

    var description = document.createElement('p');
    description.style.cssText = 'margin:0 0 22px;color:#4b5563;font-size:14px;line-height:1.6;white-space:pre-line;text-align:center;';
    description.textContent = message;

    var footer = document.createElement('div');
    footer.className = 'modal-footer';

    var cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.textContent = 'Cancel';
    cancel.className = 'btn-ghost';

    var confirm = document.createElement('button');
    confirm.type = 'button';
    confirm.textContent = actionLabel;
    confirm.className = 'btn-primary';

    footer.appendChild(cancel);
    footer.appendChild(confirm);
    body.appendChild(title);
    body.appendChild(description);
    dialog.appendChild(header);
    dialog.appendChild(body);
    dialog.appendChild(footer);
    modal.appendChild(dialog);
    document.body.appendChild(modal);

    var closed = false;
    function close(confirmed) {
        if (closed) return;
        closed = true;
        modal.remove();
        document.removeEventListener('keydown', onKeyDown);
        if (confirmed && typeof onConfirm === 'function') confirmActorPassword(onConfirm);
    }
    function onKeyDown(event) {
        if (event.key === 'Escape') close(false);
    }

    cancel.addEventListener('click', function() { close(false); });
    confirm.addEventListener('click', function() { close(true); });
    modal.addEventListener('click', function(event) {
        if (event.target === modal) close(false);
    });
    document.addEventListener('keydown', onKeyDown);
    cancel.focus();
}

function confirmActorPassword(onConfirm) {
    var previous = document.getElementById('actorPasswordModal');
    if (previous) previous.remove();

    var modal = document.createElement('div');
    modal.id = 'actorPasswordModal';
    modal.className = 'modal-backdrop open';
    modal.setAttribute('role', 'presentation');

    var dialog = document.createElement('form');
    dialog.className = 'modal-box';
    dialog.setAttribute('role', 'dialog');
    dialog.setAttribute('aria-modal', 'true');
    dialog.setAttribute('aria-labelledby', 'actorPasswordTitle');
    dialog.style.maxWidth = '520px';

    var header = document.createElement('div');
    header.className = 'modal-header';
    var title = document.createElement('h2');
    title.id = 'actorPasswordTitle';
    title.className = 'modal-title';
    title.textContent = 'Confirm Your Password';
    header.appendChild(title);

    var body = document.createElement('div');
    body.className = 'modal-body';
    var description = document.createElement('p');
    description.textContent = 'Enter the password for your signed-in account to continue.';
    description.style.cssText = 'margin:0 0 16px;font-size:14px;line-height:1.5;text-align:left;';

    var passwordWrap = document.createElement('div');
    passwordWrap.style.cssText = 'display:flex;align-items:center;border:1px solid #450a0a;border-radius:8px;';

    var input = document.createElement('input');
    input.type = 'password';
    input.name = 'actor_password';
    input.autocomplete = 'current-password';
    input.required = true;
    input.setAttribute('aria-label', 'Your current account password');
    input.style.cssText = 'box-sizing:border-box;min-width:0;flex:1;padding:11px 12px;border:0;border-radius:8px;font-size:14px;outline:none;';

    var toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.setAttribute('aria-label', 'Show password');
    toggle.setAttribute('aria-pressed', 'false');
    toggle.style.cssText = 'display:flex;align-items:center;justify-content:center;width:42px;height:42px;padding:0;background:transparent;border:0;cursor:pointer;';
    var eye = document.createElement('img');
    eye.src = '../../../images/icons/eye-slash.png';
    eye.alt = '';
    eye.style.cssText = 'width:18px;height:18px;';
    toggle.appendChild(eye);
    toggle.addEventListener('click', function() {
        var showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
        eye.src = showPassword ? '../../../images/icons/eye.png' : '../../../images/icons/eye-slash.png';
        input.focus();
    });
    passwordWrap.appendChild(input);
    passwordWrap.appendChild(toggle);

    var error = document.createElement('div');
    error.className = 'field-error';
    error.setAttribute('role', 'alert');
    error.setAttribute('aria-live', 'polite');
    error.style.marginBottom = '14px';

    var footer = document.createElement('div');
    footer.className = 'modal-footer';

    var cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.textContent = 'Cancel';
    cancel.className = 'btn-ghost';

    var submit = document.createElement('button');
    submit.type = 'submit';
    submit.textContent = 'Confirm Action';
    submit.className = 'btn-primary';

    footer.appendChild(cancel);
    footer.appendChild(submit);
    body.appendChild(description);
    body.appendChild(passwordWrap);
    body.appendChild(error);
    dialog.appendChild(header);
    dialog.appendChild(body);
    dialog.appendChild(footer);
    modal.appendChild(dialog);
    document.body.appendChild(modal);

    function close() {
        modal.remove();
    }

    cancel.addEventListener('click', close);
    modal.addEventListener('click', function(event) {
        if (event.target === modal) close();
    });
    dialog.addEventListener('submit', function(event) {
        event.preventDefault();
        if (!input.value) {
            error.textContent = 'Enter your current account password.';
            input.setAttribute('aria-invalid', 'true');
            input.classList.add('form-error');
            passwordWrap.style.borderColor = '#dc2626';
            input.focus();
            return;
        }
        var password = input.value;
        input.value = '';
        input.removeAttribute('aria-invalid');
        input.classList.remove('form-error');
        error.textContent = '';
        passwordWrap.style.borderColor = '#450a0a';
        submit.disabled = true;
        cancel.disabled = true;
        submit.textContent = 'Checking...';

        Promise.resolve()
            .then(function() { return onConfirm(password); })
            .then(function(result) {
                if (result && result.status === 'success') {
                    close();
                    return;
                }
                error.textContent = result && result.message
                    ? result.message
                    : 'The action could not be completed. Check your input and try again.';
                input.classList.add('form-error');
                input.setAttribute('aria-invalid', 'true');
                passwordWrap.style.borderColor = '#dc2626';
                submit.disabled = false;
                cancel.disabled = false;
                submit.textContent = 'Confirm Action';
                input.focus();
            })
            .catch(function(err) {
                console.error('Confirmed action failed:', err);
                error.textContent = 'The request could not be completed. Please try again.';
                input.classList.add('form-error');
                input.setAttribute('aria-invalid', 'true');
                passwordWrap.style.borderColor = '#dc2626';
                submit.disabled = false;
                cancel.disabled = false;
                submit.textContent = 'Confirm Action';
                input.focus();
            });
    });
    input.addEventListener('input', function() {
        error.textContent = '';
        input.removeAttribute('aria-invalid');
        input.classList.remove('form-error');
        passwordWrap.style.borderColor = '#450a0a';
    });
    input.focus();
}

function toggleSidebar() {
    sidebarOpen = !sidebarOpen;
    var sb = document.getElementById('sidebar');
    var pb = document.getElementById('page-body');
    if (sb) sb.classList.toggle('open', sidebarOpen);
    if (pb) pb.classList.toggle('pushed', sidebarOpen);
}

var activeUserActionMenu = null;

function closeUserActionMenu() {
    if (!activeUserActionMenu) return;
    var active = activeUserActionMenu;
    activeUserActionMenu = null;
    active.details.open = false;
    active.menu.classList.remove('is-floating');
    active.menu.style.removeProperty('top');
    active.menu.style.removeProperty('left');
    active.menu.style.removeProperty('right');
    if (active.placeholder.parentNode) {
        active.placeholder.parentNode.replaceChild(active.menu, active.placeholder);
    } else {
        active.menu.remove();
    }
}

function openUserActionMenu(details) {
    var menu = details.querySelector('.user-action-list');
    if (!menu || !menu.parentNode) return;
    closeUserActionMenu();

    var placeholder = document.createComment('action-menu');
    menu.parentNode.insertBefore(placeholder, menu);
    document.body.appendChild(menu);
    menu.classList.add('is-floating');
    menu.style.top = '0px';
    menu.style.left = '0px';
    menu.style.right = 'auto';

    var trigger = details.querySelector('.user-action-toggle');
    var triggerRect = trigger.getBoundingClientRect();
    var menuRect = menu.getBoundingClientRect();
    var top = window.innerHeight - triggerRect.bottom >= menuRect.height + 8
        ? triggerRect.bottom + 4
        : triggerRect.top - menuRect.height - 4;
    top = Math.max(8, Math.min(top, window.innerHeight - menuRect.height - 8));
    var left = Math.max(8, Math.min(triggerRect.right - menuRect.width, window.innerWidth - menuRect.width - 8));
    menu.style.top = top + 'px';
    menu.style.left = left + 'px';

    activeUserActionMenu = { details: details, menu: menu, placeholder: placeholder };
}

document.addEventListener('click', function(event) {
    var summary = event.target.closest && event.target.closest('.user-action-toggle');
    if (summary) {
        event.preventDefault();
        var details = summary.closest('.user-action-menu');
        if (!details) return;
        var isOpen = details.open;
        closeUserActionMenu();
        if (!isOpen) {
            details.open = true;
            openUserActionMenu(details);
        }
        return;
    }

    if (activeUserActionMenu && activeUserActionMenu.menu.contains(event.target)) {
        if (event.target.closest('button')) {
            var btn = event.target.closest('button');
            var act = btn.getAttribute('data-action');
            if (act === 'view')   { openViewModal(btn.getAttribute('data-id')); }
            if (act === 'edit')   { openEditModal(btn.getAttribute('data-id')); }
            if (act === 'block')  { openBlockModal(btn.getAttribute('data-id'), btn.getAttribute('data-status'), btn.getAttribute('data-name')); }
            if (act === 'delete') { openDeleteModal(btn.getAttribute('data-id'), btn.getAttribute('data-name')); }
            window.setTimeout(closeUserActionMenu, 0);
        }
        return;
    }
    closeUserActionMenu();
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') closeUserActionMenu();
});

document.addEventListener('scroll', function(event) {
    if (activeUserActionMenu && !activeUserActionMenu.menu.contains(event.target)) closeUserActionMenu();
}, true);

window.addEventListener('resize', closeUserActionMenu);

document.addEventListener('DOMContentLoaded', function() {
    // Open sidebar on page load
    var sb = document.getElementById('sidebar');
    var pb = document.getElementById('page-body');
    if (sb) sb.classList.add('open');
    if (pb) pb.classList.add('pushed');

    // Logout Modal Logic
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutModal = document.getElementById('logoutModal');
    const logoutClose = document.getElementById('logoutClose');
    const cancelLogout = document.getElementById('cancelLogout');
    const confirmLogout = document.getElementById('confirmLogout');

    if (logoutBtn && logoutModal) { 
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            logoutModal.classList.remove('hidden');
            logoutModal.classList.add('flex');
        });
    }

    if (cancelLogout && logoutModal) {
        cancelLogout.addEventListener('click', function() {
            logoutModal.classList.add('hidden');
            logoutModal.classList.remove('flex');
        });
    }

    if (logoutClose && logoutModal) {
        logoutClose.addEventListener('click', function() {
            logoutModal.classList.add('hidden');
            logoutModal.classList.remove('flex');
        });
    }

    if (confirmLogout && logoutModal) {
        confirmLogout.addEventListener('click', function() {
            setTimeout(() => {
                window.location.href = '../../db/db_login.php?logout=1';
            }, 2000);
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    // Only run dashboard widgets if the summary cards exist on this page
    if (!document.getElementById('card-total')) return;

    fetch('../../db/db_dashboard.php')
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.status !== 'success') return;

            // Fill summary cards
            document.getElementById('card-total').textContent     = d.cards.total_users;
            document.getElementById('card-total-all').textContent = d.cards.total_all;
            document.getElementById('card-pending').textContent   = d.cards.pending;
            document.getElementById('card-suspended').textContent = d.cards.suspended;
            document.getElementById('card-logins').textContent    = d.cards.logins_today;

            // Line trend chart
            new Chart(document.getElementById('trendChart'), {
                type: 'line',
                data: {
                    labels: d.trend.labels,
                    datasets: [{
                        label: 'Registrations',
                        data: d.trend.data,
                        borderColor: '#c0392b',
                        backgroundColor: 'rgba(127,29,29,0.08)',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#c0392b',
                        pointRadius: 4,
                        fill: true,
                        tension: 0  // straight line
                    }]
                },
                options: {
                    responsive: true,
                        maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#9ca3af', font: { size: 11 } },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { color: '#9ca3af', font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });

            // Bar chart — daily logins
            new Chart(document.getElementById('barChart'), {
                type: 'bar',
                data: {
                    labels: d.bar.labels,
                    datasets: [{
                        label: 'Logins',
                        data: d.bar.data,
                        backgroundColor: [
                            'rgba(254,202,202,0.9)',
                            'rgba(252,165,165,0.9)',
                            'rgba(248,113,113,0.9)',
                            'rgba(220,38,38,0.9)',
                            'rgba(185,28,28,0.9)',
                            'rgba(153,27,27,0.9)',
                            'rgba(127,29,29,0.9)'
                        ],
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                        maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#9ca3af', font: { size: 11 } },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { color: '#9ca3af', font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });

            // Donut chart
            new Chart(document.getElementById('donutChart'), {
                type: 'doughnut',
                data: {
                    labels: d.donut.labels,
                    datasets: [{
                        data: d.donut.data,
                        backgroundColor: d.donut.colors,
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                        maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: { legend: { display: false } }
                }
            });

            // Custom donut legend
            var legend = document.getElementById('donut-legend');
            var html = '';
            for (var i = 0; i < d.donut.labels.length; i++) {
                html += '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">'
                      +   '<div style="display:flex;align-items:center;gap:6px;">'
                      +     '<span style="width:10px;height:10px;border-radius:50%;background:' + d.donut.colors[i] + ';display:inline-block;"></span>'
                      +     '<span style="font-size:12px;color:#6b7280;">' + d.donut.labels[i] + '</span>'
                      +   '</div>'
                      +   '<span style="font-size:12px;font-weight:700;color:#111827;">' + d.donut.data[i] + '</span>'
                      + '</div>';
            }
            legend.innerHTML = html;

            // ━━━━━━━━━━━━━━━ ADMIN UNIQUE VISUALIZATIONS ━━━━━━━━━━━━━━━

            // Radar Chart - Role Distribution
            if (document.getElementById('radarChart')) {
                var roleEstimates = [d.cards.total_users * 0.6, d.cards.total_users * 0.3, d.cards.total_users * 0.1, d.cards.pending];
                new Chart(document.getElementById('radarChart'), {
                    type: 'radar',
                    data: {
                        labels: ['Members', 'Admins', 'Moderators', 'Pending'],
                        datasets: [{
                            label: 'Count',
                            data: roleEstimates,
                            borderColor: '#c0392b',
                            backgroundColor: 'rgba(127,29,29,0.15)',
                            borderWidth: 2.5,
                            pointBackgroundColor: '#c0392b',
                            pointRadius: 5,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: true, position: 'bottom' } },
                        scales: {
                            r: {
                                ticks: { color: '#9ca3af', font: { size: 11 } },
                                grid: { color: '#f3f4f6' }
                            }
                        }
                    }
                });
            }

            // Gauge Chart - Approval Rate (Semi-circle)
            if (document.getElementById('gaugeChart')) {
                var approvalRate = Math.round((d.cards.total_users / (d.cards.total_users + d.cards.pending)) * 100);
                var gaugeCtx = document.getElementById('gaugeChart');
                new Chart(gaugeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Approved', 'Pending'],
                        datasets: [{
                            data: [approvalRate, 100 - approvalRate],
                            backgroundColor: ['#16a34a', '#fecaca'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '75%',
                        rotation: 270,
                        circumference: 180,
                        plugins: { legend: { display: false } }
                    }
                });
                // Add gauge text
                var canvasParent = gaugeCtx.parentElement;
                canvasParent.style.position = 'relative';
                var gaugeText = document.createElement('div');
                gaugeText.style.cssText = 'position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;width:100%;';
                gaugeText.innerHTML = '<div style="font-size:32px;font-weight:bold;color:#16a34a;">' + approvalRate + '%</div><div style="font-size:12px;color:#9ca3af;">Approval Rate</div>';
                canvasParent.appendChild(gaugeText);
            }

            // Area Chart - Cumulative User Growth
            if (document.getElementById('areaChart')) {
                var cumulativeDays = ['Day 1','Day 2','Day 3','Day 4','Day 5','Day 6','Day 7'];
                var cumulativeData = [d.cards.total_users * 0.2, d.cards.total_users * 0.35, d.cards.total_users * 0.5, 
                                     d.cards.total_users * 0.65, d.cards.total_users * 0.8, d.cards.total_users * 0.9, d.cards.total_users];
                new Chart(document.getElementById('areaChart'), {
                    type: 'line',
                    data: {
                        labels: cumulativeDays,
                        datasets: [{
                            label: 'Total Users',
                            data: cumulativeData,
                            borderColor: '#dc2626',
                            backgroundColor: 'rgba(220,38,38,0.12)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#dc2626',
                            pointRadius: 5,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: true, position: 'top' } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { color: '#9ca3af', font: { size: 11 } },
                                grid: { color: '#f3f4f6' }
                            },
                            x: {
                                ticks: { color: '#9ca3af', font: { size: 11 } },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            // Scatter Plot - Login Time Patterns
            if (document.getElementById('scatterChart')) {
                var scatterData = [
                    {x: 8, y: 5}, {x: 9, y: 8}, {x: 10, y: 12}, {x: 11, y: 15}, {x: 12, y: 18}, 
                    {x: 13, y: 22}, {x: 14, y: 20}, {x: 15, y: 25}, {x: 16, y: 28}, {x: 17, y: 30},
                    {x: 18, y: 35}, {x: 19, y: 32}, {x: 20, y: 28}, {x: 21, y: 18}, {x: 22, y: 12}
                ];
                new Chart(document.getElementById('scatterChart'), {
                    type: 'scatter',
                    data: {
                        datasets: [{
                            label: 'Logins',
                            data: scatterData,
                            backgroundColor: 'rgba(127,29,29,0.7)',
                            borderColor: '#c0392b',
                            borderWidth: 1.5,
                            pointRadius: 6,
                            pointHoverRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: true } },
                        scales: {
                            x: {
                                title: { display: true, text: 'Hour of Day', color: '#6b7280' },
                                ticks: { color: '#9ca3af' },
                                grid: { color: '#f3f4f6' }
                            },
                            y: {
                                title: { display: true, text: 'Number of Logins', color: '#6b7280' },
                                ticks: { color: '#9ca3af' },
                                grid: { color: '#f3f4f6' }
                            }
                        }
                    }
                });
            }

            // Stacked Bar Chart - Activity Type Comparison
            if (document.getElementById('stackedBarChart')) {
                new Chart(document.getElementById('stackedBarChart'), {
                    type: 'bar',
                    data: {
                        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
                        datasets: [
                            {
                                label: 'Login Activity',
                                data: [12, 19, 15, 18, 22, 16, 14],
                                backgroundColor: 'rgba(239,68,68,0.8)',
                                borderRadius: 4,
                                borderSkipped: false
                            },
                            {
                                label: 'Profile Updates',
                                data: [5, 8, 6, 7, 9, 5, 4],
                                backgroundColor: 'rgba(251,146,60,0.8)',
                                borderRadius: 4,
                                borderSkipped: false
                            },
                            {
                                label: 'Data Changes',
                                data: [3, 4, 5, 3, 5, 6, 3],
                                backgroundColor: 'rgba(34,197,94,0.8)',
                                borderRadius: 4,
                                borderSkipped: false
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'x',
                        plugins: { legend: { display: true, position: 'top' } },
                        scales: {
                            x: { stacked: true, ticks: { color: '#9ca3af' }, grid: { display: false } },
                            y: { stacked: true, ticks: { color: '#9ca3af' }, grid: { color: '#f3f4f6' } }
                        }
                    }
                });
            }

            // Bubble Chart - User Engagement Metrics
            if (document.getElementById('bubbleChart')) {
                var bubbleData = [
                    {x: 10, y: 45, r: 8}, {x: 20, y: 60, r: 12}, {x: 15, y: 50, r: 10}, {x: 25, y: 70, r: 14},
                    {x: 30, y: 75, r: 16}, {x: 18, y: 55, r: 9}, {x: 22, y: 65, r: 13}, {x: 28, y: 72, r: 15}
                ];
                new Chart(document.getElementById('bubbleChart'), {
                    type: 'bubble',
                    data: {
                        datasets: [{
                            label: 'User Engagement',
                            data: bubbleData,
                            backgroundColor: 'rgba(185,28,28,0.6)',
                            borderColor: '#c0392b',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: true, position: 'top' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Member Age: ' + context.raw.x + ' days | Activity: ' + context.raw.y + '% | Logins: ' + (context.raw.r * 2);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                title: { display: true, text: 'Days as Member', color: '#6b7280' },
                                ticks: { color: '#9ca3af' },
                                grid: { color: '#f3f4f6' }
                            },
                            y: {
                                title: { display: true, text: 'Activity Level %', color: '#6b7280' },
                                ticks: { color: '#9ca3af' },
                                grid: { color: '#f3f4f6' }
                            }
                        }
                    }
                });
            }
        });
});

// ── Member dashboard charts & card ─────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    // Only run if member canvas elements exist (non-admin view)
    if (!document.getElementById('memberLineChart')) return;

    fetch('../../db/db_dashboard.php')
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.status !== 'success' || !d.member) return;
            var m = d.member;

            // Fill card stats
            document.getElementById('member-total-logins').textContent = m.total_logins;
            document.getElementById('member-logins-today').textContent = m.logins_today;
            document.getElementById('member-status-badge').textContent = m.status
                ? m.status.charAt(0).toUpperCase() + m.status.slice(1)
                : '-';
            document.getElementById('member-joined').textContent = m.joined
                ? new Date(m.joined).toLocaleDateString('en-US', { month: 'short', year: 'numeric' })
                : '-';

            // Line chart — personal login trend (last 7 days)
            new Chart(document.getElementById('memberLineChart'), {
                type: 'line',
                data: {
                    labels: m.login_trend.labels,
                    datasets: [{
                        label: 'Logins',
                        data: m.login_trend.data,
                        borderColor: '#c0392b',
                        backgroundColor: 'rgba(185,28,28,0.08)',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#c0392b',
                        pointRadius: 4,
                        fill: true,
                        tension: 0
                    }]
                },
                options: {
                    responsive: true,
                        maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#9ca3af', font: { size: 11 } },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { color: '#9ca3af', font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });

            // Bar chart — activity type breakdown (last 30 days)
            var barColors = ['#fca5a5','#f87171','#ef4444','#dc2626','#c0392b','#a93226','#c0392b'];
            new Chart(document.getElementById('memberBarChart'), {
                type: 'bar',
                data: {
                    labels: m.activity_bar.labels.length ? m.activity_bar.labels : ['No activity'],
                    datasets: [{
                        label: 'Count',
                        data: m.activity_bar.data.length ? m.activity_bar.data : [0],
                        backgroundColor: m.activity_bar.labels.map(function (_, i) {
                            return barColors[i % barColors.length];
                        }),
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                        maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#9ca3af', font: { size: 11 } },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { color: '#9ca3af', font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });

            // ━━━━━━━━━━━━━━━ MEMBER UNIQUE VISUALIZATIONS ━━━━━━━━━━━━━━━

            // Member Engagement Gauge Chart
            if (document.getElementById('memberGaugeChart')) {
                var engagementScore = Math.min(100, Math.round((m.total_logins / 30) * 10));
                new Chart(document.getElementById('memberGaugeChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Engagement', 'Remaining'],
                        datasets: [{
                            data: [engagementScore, 100 - engagementScore],
                            backgroundColor: ['#c0392b', '#fee2e2'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '80%',
                        plugins: { legend: { display: false } }
                    }
                });
                document.querySelector('canvas#memberGaugeChart').parentElement.appendChild(
                    (function() {
                        var div = document.createElement('div');
                        div.style.cssText = 'position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;';
                        div.innerHTML = '<div style="font-size:28px;font-weight:bold;color:#c0392b;">' + engagementScore + '%</div><div style="font-size:11px;color:#9ca3af;">Active</div>';
                        return div;
                    })()
                );
            }

            // Member Polar Chart - Login Time Distribution
            if (document.getElementById('memberPolarChart')) {
                var hours = ['12am','2am','4am','6am','8am','10am','12pm','2pm','4pm','6pm','8pm','10pm'];
                var hourData = [2,1,0,1,3,5,8,6,7,9,12,10];
                new Chart(document.getElementById('memberPolarChart'), {
                    type: 'polarArea',
                    data: {
                        labels: hours,
                        datasets: [{
                            label: 'Logins',
                            data: hourData,
                            backgroundColor: [
                                'rgba(185,28,28,0.7)', 'rgba(220,38,38,0.7)', 'rgba(239,68,68,0.7)',
                                'rgba(248,113,113,0.7)', 'rgba(252,165,165,0.7)', 'rgba(254,202,202,0.7)',
                                'rgba(254,229,229,0.7)', 'rgba(252,165,165,0.7)', 'rgba(248,113,113,0.7)',
                                'rgba(239,68,68,0.7)', 'rgba(220,38,38,0.7)', 'rgba(185,28,28,0.7)'
                            ],
                            borderColor: '#fff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: true, position: 'bottom' } },
                        scales: {
                            r: {
                                ticks: { color: '#9ca3af', font: { size: 10 } },
                                grid: { color: '#f3f4f6' }
                            }
                        }
                    }
                });
            }

            // Member Heatmap Style - Weekly Activity
            if (document.getElementById('memberHeatmapChart')) {
                var days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
                var weekData = [3,2,4,3,5,4,2];
                new Chart(document.getElementById('memberHeatmapChart'), {
                    type: 'bar',
                    data: {
                        labels: days,
                        datasets: [{
                            label: 'Logins',
                            data: weekData,
                            backgroundColor: weekData.map(function(v) {
                                var ratio = v / Math.max(...weekData);
                                var opacity = 0.3 + (ratio * 0.7);
                                return 'rgba(185,28,28,' + opacity + ')';
                            }),
                            borderColor: '#c0392b',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'x',
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, color: '#9ca3af' },
                                grid: { color: '#f3f4f6' }
                            },
                            x: {
                                ticks: { color: '#9ca3af' },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            // Member Goal Progress - Radial Chart
            if (document.getElementById('memberRadialChart')) {
                var goals = ['Logins', 'Page Views', 'Profile Updates'];
                var progress = [75, 45, 90];
                new Chart(document.getElementById('memberRadialChart'), {
                    type: 'radar',
                    data: {
                        labels: goals,
                        datasets: [{
                            label: 'Achievement %',
                            data: progress,
                            borderColor: '#c0392b',
                            backgroundColor: 'rgba(185,28,28,0.15)',
                            borderWidth: 2,
                            pointBackgroundColor: '#c0392b',
                            pointRadius: 4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: true, position: 'bottom' } },
                        scales: {
                            r: {
                                min: 0,
                                max: 100,
                                ticks: { stepSize: 25, color: '#9ca3af', font: { size: 10 } },
                                grid: { color: '#f3f4f6' }
                            }
                        }
                    }
                });
            }
        });
});
function dashboardSearch(q) {
    q = (q || '').trim().toLowerCase();
    document.querySelectorAll('.dash-card').forEach(function(card) {
        card.style.transition = 'opacity 0.2s';
        if (!q) { card.style.opacity = '1'; return; }
        var searchable = (card.dataset.search || '') + ' ' + card.textContent;
        card.style.opacity = searchable.toLowerCase().includes(q) ? '1' : '0.2';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Only run on pages that have profile display elements (prof.php)
    if (!document.getElementById('prof-name')) return;

    fetch('../../db/db_profile.php?get=1')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') return;
            var u = data.user;

            function setText(id, val) {
                var el = document.getElementById(id);
                if (el) el.textContent = val;
            }

            // Full name
            var fullName = [u.first_name, u.middle_initial ? u.middle_initial + '.' : '', u.last_name, u.ex_name]
                .filter(Boolean).join(' ');
            setText('prof-name',  fullName || '-');
            setText('prof-uname', '@' + (u.username || '-'));

            // Role badge
            var badge   = document.getElementById('prof-role-badge');
            var roleMap = {
                super_admin: { label:'Super Admin', style:'background:#fef3c7;color:#92400e;' },
                admin:       { label:'Admin',       style:'background:#dbeafe;color:#1e40af;' },
                user:        { label:'Member',      style:'background:#f3f4f6;color:#374151;' }
            };
            var rm = roleMap[u.role] || roleMap.user;
            if (badge) { badge.textContent = rm.label; badge.style.cssText += rm.style; }

            // Summary top strip
            var joinedText = u.created_time
                ? new Date(u.created_time).toLocaleDateString('en-PH', {year:'numeric',month:'long',day:'numeric'})
                : '-';
            var statusLabel = u.status === 'blocked' ? 'Suspended' : (u.status ? u.status.charAt(0).toUpperCase() + u.status.slice(1) : '-');

            setText('prof-email',   u.email_address || '-');
            setText('prof-email2',  u.email_address || '-');
            setText('prof-joined',  joinedText);
            setText('prof-joined2', joinedText);
            setText('prof-status',  statusLabel);
            setText('prof-status2', statusLabel);

            // Personal info fields
            setText('prof-id',        u.id || '-');
            setText('prof-firstname', u.first_name || '-');
            setText('prof-middle',    u.middle_initial || '-');
            setText('prof-lastname',  u.last_name || '-');
            setText('prof-ext',       u.ex_name || '-');
            setText('prof-sex',       u.sex || '-');
            setText('prof-birthdate', u.birthdate || '-');
            setText('prof-age',       u.age || '-');

            // Address fields
            setText('prof-purok',    u.purok    || '-');
            setText('prof-barangay', u.barangay || '-');
            setText('prof-city',     u.city     || '-');
            setText('prof-province', u.province || '-');
            setText('prof-country',  u.country  || '-');
            setText('prof-zip',      u.zip_code || '-');
        });
});

/* ━━━━━━━━━━━━━━━━━━━━ RIGHT PANEL + QUICK ACCESS CARDS ━━━━━━━━━━━━━━━━━━━━ */
document.addEventListener('DOMContentLoaded', function () {
    function rpEsc(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }

    // ── Quick Access meta labels ───────────────────────────────────────
    var qaDel = document.getElementById('qa-del-meta');


    if (qaDel) {
        var fd = new FormData();
        fd.append('action', 'getDeleteRequests');
        fd.append('filter', 'pending');
        fetch('../../db/db_users.php', { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(d) {
                var count = (d.requests && d.requests.length) || 0;
                qaDel.textContent = count + ' pending · today';
            }).catch(function() { qaDel.textContent = '—'; });
    }

    // ── Right panel: recent deleted requests as activity feed ─────────
    var rpActivity = document.getElementById('rp-activity');
    if (!rpActivity) return;

    var fd2 = new FormData();
    fd2.append('action', 'getDeleteRequests');
    fd2.append('filter', 'all');
    fetch('../../db/db_users.php', { method: 'POST', body: fd2 })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (!d.requests || !d.requests.length) {
                rpActivity.innerHTML = '<div style="padding:16px;font-size:12px;color:#bbb;text-align:center;">No recent activity</div>';
                // Populate rp-recent-name with something useful
                return;
            }
            var items = d.requests.slice(0, 5);
            var html = '';
            var first = items[0];
            // Populate profile header with most recent requester
            var firstName = first.target_full_name || ((first.first_name||'') + ' ' + (first.last_name||'')).trim() || first.target_username || '—';
            var nameEl = document.getElementById('rp-recent-name');
            var metaEl = document.getElementById('rp-recent-meta');
            if (nameEl) nameEl.textContent = firstName;
            if (metaEl) {
                var joined = first.created_time
                    ? 'Joined ' + new Date(first.created_time).toLocaleDateString('en-US', {month:'short', day:'numeric'})
                    : '';
                metaEl.textContent = (first.role ? (first.role === 'super_admin' ? 'Super Admin' : first.role.charAt(0).toUpperCase() + first.role.slice(1)) : 'Member')
                    + (joined ? ' · ' + joined : '') + ' · 1 request';
            }
            var statusEl = document.getElementById('rp-tag-status');
            var roleEl   = document.getElementById('rp-tag-role');
            if (statusEl) statusEl.textContent = first.status ? first.status.charAt(0).toUpperCase() + first.status.slice(1) : 'Pending';
            if (roleEl)   roleEl.textContent   = first.role === 'super_admin' ? 'Super Admin' : (first.role || 'Member');

            items.forEach(function(r) {
                var name = r.target_full_name || ((r.first_name||'') + ' ' + (r.last_name||'')).trim() || r.target_username || '—';
                var when = r.created_time ? new Date(r.created_time).toLocaleDateString('en-US', {month:'short', day:'numeric'}) : '';
                var dot  = r.status === 'pending' ? 'rp-activity-dot' : 'rp-activity-dot gray';
                html += '<div class="rp-activity-item">'
                      +   '<div class="' + dot + '"></div>'
                      +   '<div>'
                      +     '<div class="rp-activity-text">Requested deletion of <a href="del_req.php">' + rpEsc(name) + '</a></div>'
                      +     '<div class="rp-activity-date">' + rpEsc(when) + '</div>'
                      +   '</div>'
                      + '</div>';
            });
            rpActivity.innerHTML = html;
        })
        .catch(function() {
            rpActivity.innerHTML = '<div style="padding:16px;font-size:12px;color:#bbb;text-align:center;">Failed to load</div>';
        });

});
