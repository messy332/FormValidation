// Prevent back navigation
(function preventBack() {
    history.replaceState(null, '', window.location.href);
    for (let i = 0; i < 5; i++) history.pushState(null, '', window.location.href);
    window.addEventListener('popstate', () => history.pushState(null, '', window.location.href));
    window.addEventListener('pageshow', e => { if (e.persisted) window.location.reload(true); });
})();

// ── Stepper state ────────────────────────────────────────────────────────────
let currentStep = 1;
const TOTAL_STEPS = 4;

function goToStep(n) {
    // Update panels
    document.querySelectorAll('.fp-panel').forEach((p, i) => {
        p.classList.toggle('active', i + 1 === n);
    });
    // Update step indicators
    for (let i = 1; i <= TOTAL_STEPS; i++) {
        const ind = document.getElementById('step-ind-' + i);
        if (!ind) continue;
        ind.classList.remove('active', 'done');
        if (i < n)  ind.classList.add('done');
        if (i === n) ind.classList.add('active');
    }
    // Update connectors
    for (let i = 1; i < TOTAL_STEPS; i++) {
        const conn = document.getElementById('conn-' + i);
        if (conn) conn.classList.toggle('done', i < n);
    }
    currentStep = n;
}

// ── Error helpers ────────────────────────────────────────────────────────────
function setError(id, msg) {
    const el = document.getElementById(id);
    if (el) el.textContent = msg || '';
}
function clearErrors(...ids) {
    ids.forEach(id => setError(id, ''));
}

// ── OTP timer ────────────────────────────────────────────────────────────────
let otpTimerInterval = null;

function startOtpTimer(seconds) {
    const timerEl   = document.getElementById('otp-timer');
    const resendBtn = document.getElementById('otp-resend-btn');
    if (resendBtn) resendBtn.style.display = 'none';
    clearInterval(otpTimerInterval);
    let remaining = seconds;
    function tick() {
        const m = Math.floor(remaining / 60);
        const s = remaining % 60;
        const display = m > 0 ? `${m}m ${s.toString().padStart(2, '0')}s` : `${s}s`;
        if (timerEl) timerEl.textContent = `Code expires in ${display}`;
        if (remaining <= 0) {
            clearInterval(otpTimerInterval);
            if (timerEl)   timerEl.textContent = 'Code expired.';
            if (resendBtn) resendBtn.style.display = 'inline';
        }
        remaining--;
    }
    tick();
    otpTimerInterval = setInterval(tick, 1000);
}

// ── OTP boxes: auto-advance & backspace ──────────────────────────────────────
function setupOtpBoxes() {
    const boxes = Array.from({ length: 6 }, (_, i) => document.getElementById('otp-' + i));
    boxes.forEach((box, idx) => {
        if (!box) return;
        box.addEventListener('input', () => {
            const val = box.value.replace(/\D/g, '');
            box.value = val.slice(-1);
            if (val && idx < 5) boxes[idx + 1].focus();
        });
        box.addEventListener('keydown', e => {
            if (e.key === 'Backspace' && !box.value && idx > 0) {
                boxes[idx - 1].focus();
            }
        });
        box.addEventListener('paste', e => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            pasted.split('').forEach((ch, i) => { if (boxes[i]) boxes[i].value = ch; });
            const last = Math.min(pasted.length, 5);
            boxes[last].focus();
        });
    });
}
setupOtpBoxes();

function getOtpValue() {
    return Array.from({ length: 6 }, (_, i) => {
        const b = document.getElementById('otp-' + i);
        return b ? b.value : '';
    }).join('');
}

function maskDisplayedId(id) {
    const value = String(id || '');
    const parts = value.split('-');
    if (parts.length > 1) {
        return parts.map((part, index) => {
            if (index === 0) return part.slice(0, 2) + '*'.repeat(Math.max(0, part.length - 2));
            if (index === parts.length - 1) return '*'.repeat(Math.max(0, part.length - 2)) + part.slice(-2);
            return '*'.repeat(part.length);
        }).join('-');
    }
    if (value.length <= 4) return '*'.repeat(value.length);
    return value.slice(0, 2) + '*'.repeat(value.length - 4) + value.slice(-2);
}

function clearOtpBoxes() {
    for (let i = 0; i < 6; i++) {
        const b = document.getElementById('otp-' + i);
        if (b) b.value = '';
    }
}

// ── Password visibility toggles ──────────────────────────────────────────────
document.querySelectorAll('.toggle-vis').forEach(btn => {
    btn.addEventListener('click', () => {
        const inp = document.getElementById(btn.dataset.target);
        const eye = document.getElementById(btn.dataset.eye);
        if (!inp) return;
        const show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        if (eye) eye.src = show ? '../../images/icons/eye.png' : '../../images/icons/eye-slash.png';
    });
});

// ── STEP 1: Send OTP ─────────────────────────────────────────────────────────
document.getElementById('btn-step1')?.addEventListener('click', async () => {
    clearErrors('fp-id-feedback');
    const idVal = document.getElementById('fp-id')?.value.trim() || '';
    if (!idVal) { setError('fp-id-feedback', 'Input field is required.'); return; }

    const btn = document.getElementById('btn-step1');
    btn.disabled = true;
    btn.textContent = 'Sending…';

    try {
        const fd = new FormData();
        fd.append('action', 'send_otp');
        fd.append('id', idVal);
        const res    = await fetch('../db/db_forgot_pass.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const result = await res.json();

        if (result.status === 'error') {
            setError('fp-id-feedback', result.message);
            return;
        }
        // Success — move to OTP step
        const msg = document.getElementById('otp-sent-msg');
        if (msg) msg.textContent = `A 6-digit code was sent to ${result.masked_email}`;
        clearOtpBoxes();
        setError('otp-feedback', '');
        startOtpTimer(result.expires_in || 300);
        goToStep(2);
        setTimeout(() => document.getElementById('otp-0')?.focus(), 100);
    } catch (e) {
        setError('fp-id-feedback', 'Error: ' + e.message);
    } finally {
        btn.disabled = false;
        btn.textContent = 'Send OTP';
    }
});

// ── STEP 2: Verify OTP ───────────────────────────────────────────────────────
document.getElementById('btn-step2')?.addEventListener('click', async () => {
    setError('otp-feedback', '');
    const otp = getOtpValue();
    if (otp.length < 6) { setError('otp-feedback', 'Please enter the 6-digit code.'); return; }

    const btn = document.getElementById('btn-step2');
    btn.disabled = true;
    btn.textContent = 'Verifying…';

    try {
        const fd = new FormData();
        fd.append('action', 'verify_otp');
        fd.append('otp', otp);
        const res    = await fetch('../db/db_forgot_pass.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const result = await res.json();

        if (result.status === 'error') {
            setError('otp-feedback', result.message);
            clearOtpBoxes();
            document.getElementById('otp-0')?.focus();
            return;
        }
        // OTP verified — go to security questions
        clearInterval(otpTimerInterval);
        clearErrors('sq1-feedback', 'sq2-feedback', 'sq3-feedback', 'auth1-feedback', 'auth2-feedback', 'auth3-feedback', 'sec-general-feedback');

        // Show user info box above security questions
        const infoBox = document.getElementById('sec-user-info');
        const dispId  = document.getElementById('sec-display-id');
        const dispUn  = document.getElementById('sec-display-username');
        if (infoBox && result.user_id) {
            if (dispId) dispId.textContent = maskDisplayedId(result.user_id);
            if (dispUn) dispUn.textContent = maskDisplayedId(result.username);
            infoBox.style.display = 'block';
        }

        // Fetch the user's chosen security questions and populate labels.
        const qfd = new FormData();
        qfd.append('action', 'get_questions');
        const qres = await fetch('../db/db_forgot_pass.php', {
            method: 'POST',
            body: qfd,
            credentials: 'same-origin'
        });
        const qresult = await qres.json();
        if (!qres.ok || qresult.status !== 'success') {
            throw new Error(qresult.message || 'Unable to load security questions. Please verify your OTP again.');
        }
        ['sq1_id', 'sq2_id', 'sq3_id'].forEach((id, index) => {
            const select = document.getElementById(id);
            const storedId = qresult[`sq${index + 1}_id`];
            if (select && storedId) select.dataset.storedQuestion = storedId;
        });

        goToStep(3);
    } catch (e) {
        setError('otp-feedback', 'Error: ' + e.message);
    } finally {
        btn.disabled = false;
        btn.textContent = 'Verify OTP';
    }
});

// ── Back button (OTP → Account) ──────────────────────────────────────────────
document.getElementById('btn-back-1')?.addEventListener('click', () => {
    clearInterval(otpTimerInterval);
    goToStep(1);
});

// ── Resend OTP ───────────────────────────────────────────────────────────────
document.getElementById('otp-resend-btn')?.addEventListener('click', async () => {
    setError('otp-feedback', '');
    const idVal = document.getElementById('fp-id')?.value.trim() || '';
    if (!idVal) { goToStep(1); return; }

    const btn = document.getElementById('otp-resend-btn');
    btn.style.display = 'none';

    try {
        const fd = new FormData();
        fd.append('action', 'send_otp');
        fd.append('id', idVal);
        const res    = await fetch('../db/db_forgot_pass.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const result = await res.json();

        if (result.status === 'error') {
            setError('otp-feedback', result.message);
            btn.style.display = 'inline';
            return;
        }
        clearOtpBoxes();
        startOtpTimer(result.expires_in || 300);
        document.getElementById('otp-0')?.focus();
    } catch (e) {
        setError('otp-feedback', 'Error: ' + e.message);
        btn.style.display = 'inline';
    }
});

// ── STEP 3: Verify Security Questions ────────────────────────────────────────
document.getElementById('btn-step3')?.addEventListener('click', async () => {
    clearErrors('sq1-feedback', 'sq2-feedback', 'sq3-feedback', 'auth1-feedback', 'auth2-feedback', 'auth3-feedback', 'sec-general-feedback');

    const q1 = document.getElementById('sq1_id')?.value || '';
    const q2 = document.getElementById('sq2_id')?.value || '';
    const q3 = document.getElementById('sq3_id')?.value || '';
    const a1 = document.getElementById('auth1')?.value.trim() || '';
    const a2 = document.getElementById('auth2')?.value.trim() || '';
    const a3 = document.getElementById('auth3')?.value.trim() || '';

    let hasErr = false;
    if (!q1) { setError('sq1-feedback', 'Please select a security question.'); hasErr = true; }
    if (!q2) { setError('sq2-feedback', 'Please select a security question.'); hasErr = true; }
    if (!q3) { setError('sq3-feedback', 'Please select a security question.'); hasErr = true; }
    const questionSelections = [
        ['sq1_id', q1],
        ['sq2_id', q2],
        ['sq3_id', q3]
    ];
    questionSelections.forEach(([field, questionId]) => {
        if (questionId && questionSelections.filter(([, selectedId]) => selectedId === questionId).length > 1) {
            setError(field.replace('_id', '-feedback'), 'Each security question must be different.');
            hasErr = true;
        }
    });
    if (!a1) { setError('auth1-feedback', 'Input field is required.'); hasErr = true; }
    if (!a2) { setError('auth2-feedback', 'Input field is required.'); hasErr = true; }
    if (!a3) { setError('auth3-feedback', 'Input field is required.'); hasErr = true; }
    if (hasErr) return;

    const btn = document.getElementById('btn-step3');
    btn.disabled = true;
    btn.textContent = 'Verifying…';

    try {
        const fd = new FormData();
        fd.append('action', 'verify_security');
        fd.append('sq1_id', q1);
        fd.append('sq2_id', q2);
        fd.append('sq3_id', q3);
        fd.append('auth1', a1);
        fd.append('auth2', a2);
        fd.append('auth3', a3);
        const res    = await fetch('../db/db_forgot_pass.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const result = await res.json();

        if (result.status === 'error') {
            if (['OTP_VERIFICATION_REQUIRED', 'SECURITY_ATTEMPTS_EXCEEDED'].includes(result.code)) {
                clearErrors('sq1-feedback', 'sq2-feedback', 'sq3-feedback', 'auth1-feedback', 'auth2-feedback', 'auth3-feedback', 'sec-general-feedback');
                ['auth1', 'auth2', 'auth3'].forEach(id => {
                    const input = document.getElementById(id);
                    if (input) input.value = '';
                });
                goToStep(1);
                setError('fp-id-feedback', result.message || 'Please start the password reset process again.');
                return;
            }
            if (result.errors) {
                if (result.errors.sq1_id) setError('sq1-feedback', result.errors.sq1_id);
                if (result.errors.sq2_id) setError('sq2-feedback', result.errors.sq2_id);
                if (result.errors.sq3_id) setError('sq3-feedback', result.errors.sq3_id);
                if (result.errors.auth1) setError('auth1-feedback', result.errors.auth1);
                if (result.errors.auth2) setError('auth2-feedback', result.errors.auth2);
                if (result.errors.auth3) setError('auth3-feedback', result.errors.auth3);
            } else {
                setError('sec-general-feedback', result.message || 'Verification failed.');
            }
            return;
        }
        // All verified — proceed to password reset (step 4 indicator, then redirect)
        goToStep(4);
        setTimeout(() => window.location.replace('../pages/change_pass.php'), 400);
    } catch (e) {
        setError('sec-general-feedback', 'Error: ' + e.message);
    } finally {
        btn.disabled = false;
        btn.textContent = 'Verify Answers';
    }
});

// ── Clear field errors on input ───────────────────────────────────────────────
document.getElementById('fp-id')?.addEventListener('input', () => setError('fp-id-feedback', ''));
['auth1', 'auth2', 'auth3'].forEach(id => {
    document.getElementById(id)?.addEventListener('input', () => setError(id + '-feedback', ''));
});
