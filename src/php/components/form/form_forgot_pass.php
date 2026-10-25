<style>
/* Keep the recovery form and its submit controls above a footer that follows the content. */
.forgot-password-page {
    height: auto;
    min-height: 100vh;
}
.forgot-password-page #login-wrapper {
    min-height: 100vh;
    position: relative;
    z-index: 1;
}
.forgot-password-page .forgot-password-overlay {
    position: fixed;
    inset: 0;
    z-index: 0;
    background: rgba(107, 114, 128, .3);
    pointer-events: none;
}
.forgot-password-page #forgot-password-content {
    flex: 1 0 auto;
    padding: 24px 16px 32px;
}
.forgot-password-page #forgot-password-form-card {
    flex-shrink: 0;
    min-height: 0;
    margin: 0;
}
.forgot-password-page .footer {
    position: static;
}

/* ── Stepper ── */
.fp-stepper { display:flex; align-items:center; justify-content:center; gap:0; margin-bottom:1.5rem; }
.fp-step { display:flex; flex-direction:column; align-items:center; gap:4px; position:relative; }
.fp-step-circle {
    width:38px; height:38px; border-radius:50%;
    border:2px solid #d1d5db;
    background:#f3f4f6;
    color:#9ca3af; font-weight:700; font-size:.95rem;
    display:flex; align-items:center; justify-content:center;
    transition: border-color .3s, color .3s, background .3s, box-shadow .3s;
}
.fp-step.active .fp-step-circle {
    border-color:#991b1b; color:#fff; background:#7f1d1d;
}
.fp-step.done .fp-step-circle { border-color:#991b1b; background:#991b1b; color:#fff; }
.fp-step-label { font-size:.65rem; font-weight:700; letter-spacing:.07em; color:#9ca3af; text-transform:uppercase; }
.fp-step.active .fp-step-label { color:#991b1b; }
.fp-step.done .fp-step-label { color:#991b1b; }
.fp-connector { width:48px; height:2px; background:#d1d5db; margin-bottom:18px; transition:background .3s; }
.fp-connector.done { background:#991b1b; }

/* ── Step panels ── */
.fp-panel { display:none; }
.fp-panel.active { display:block; }

/* ── OTP boxes ── */
.otp-boxes { display:flex; gap:8px; justify-content:center; margin-top:6px; }
.otp-box {
    width:44px; height:50px; text-align:center; font-size:1.25rem; font-weight:700;
    border:2px solid #7f1d1d; border-radius:8px;
    background:#f3f4f6; color:#1e3a4a;
    outline:none; transition:border-color .2s, box-shadow .2s;
}
.otp-box:focus { border-color:#991b1b; box-shadow:0 0 0 2px rgba(153,27,27,.25); }

/* ── Timer ── */
#otp-timer { font-size:.8rem; color:#7f1d1d; margin-top:4px; min-height:1.2em; }
#otp-resend-btn { font-size:.8rem; color:#991b1b; cursor:pointer; text-decoration:underline; display:none; }

/* ── Error feedback ── */
.field-error { color:#b91c1c; font-size:.75rem; margin-top:2px; min-height:1em; }

/* ── Input padding fix ── */
.fp-input { padding-top:.5rem; padding-bottom:.5rem; padding-left:.75rem; padding-right:.75rem; }
.fp-input-eye { padding-top:.5rem; padding-bottom:.5rem; padding-left:.75rem; padding-right:2.5rem; }
</style>

<!-- ───────── STEPPER ───────── -->
<div class="fp-stepper" id="fp-stepper">
    <div class="fp-step active" id="step-ind-1">
        <div class="fp-step-circle">1</div>
        <div class="fp-step-label">Account</div>
    </div>
    <div class="fp-connector" id="conn-1"></div>
    <div class="fp-step" id="step-ind-2">
        <div class="fp-step-circle">2</div>
        <div class="fp-step-label">OTP</div>
    </div>
    <div class="fp-connector" id="conn-2"></div>
    <div class="fp-step" id="step-ind-3">
        <div class="fp-step-circle">3</div>
        <div class="fp-step-label">Security</div>
    </div>
    <div class="fp-connector" id="conn-3"></div>
    <div class="fp-step" id="step-ind-4">
        <div class="fp-step-circle">4</div>
        <div class="fp-step-label">Reset</div>
    </div>
</div>

<!-- ───────── STEP 1: ACCOUNT (ID No.) ───────── -->
<div class="fp-panel active" id="fp-step-1">
    <p class="text-font lg:text-2xl sm:text-xl mb-1 font-normal text-red-950 text-center">
        Forgot <span class="text-font text-red-900">Password</span>
    </p>
    <p class="text-normal text-red-900 text-xs text-center mb-4">
        Enter your ID number to receive an OTP on your registered email.
    </p>
    <div class="flex flex-col gap-3">
        <div>
            <label for="fp-id" class="block text-sm font-semibold text-slate-700">
                ID No.<span class="text-red-700">*</span>
            </label>
            <div class="relative flex items-center">
                <input id="fp-id" name="fp-id" type="password"
                    class="fp-input-eye border-2 border-red-950 rounded-lg focus:outline-none focus:border-none focus:ring ring-red-950 w-full"
                    placeholder="xxxx-xxxx">
                <button type="button" class="absolute right-2 toggle-vis" data-target="fp-id" data-eye="fp-id-eye" tabindex="-1" aria-label="Show ID number">
                    <img id="fp-id-eye" src="../../images/icons/eye.png" class="h-5 w-5" alt="">
                </button>
            </div>
            <div class="field-error" id="fp-id-feedback"></div>
        </div>
        <button type="button" id="btn-step1"
            class="w-full bg-red-900 text-white py-2 rounded-lg hover:bg-red-950 focus:ring-2 focus:ring-red-900 transition font-semibold">
            Send OTP
        </button>
    </div>
    <p class="text-xs text-center text-slate-500 mt-3">
        Remember your password?
        <a href="../pages/login.php" class="text-red-900 hover:underline font-semibold">Login</a>
    </p>
</div>

<!-- ───────── STEP 2: OTP ───────── -->
<div class="fp-panel" id="fp-step-2">
    <p class="text-font lg:text-2xl sm:text-xl mb-1 font-normal text-red-950 text-center">
        OTP <span class="text-font text-red-900">Verification</span>
    </p>
    <p class="text-normal text-red-900 text-xs text-center mb-4" id="otp-sent-msg">
        A 6-digit code was sent to your email.
    </p>
    <div class="flex flex-col gap-3 items-center">
        <div class="otp-boxes">
            <input class="otp-box" id="otp-0" maxlength="1" inputmode="numeric" autocomplete="one-time-code">
            <input class="otp-box" id="otp-1" maxlength="1" inputmode="numeric">
            <input class="otp-box" id="otp-2" maxlength="1" inputmode="numeric">
            <input class="otp-box" id="otp-3" maxlength="1" inputmode="numeric">
            <input class="otp-box" id="otp-4" maxlength="1" inputmode="numeric">
            <input class="otp-box" id="otp-5" maxlength="1" inputmode="numeric">
        </div>
        <div id="otp-timer"></div>
        <span id="otp-resend-btn">Resend OTP</span>
        <div class="field-error text-center" id="otp-feedback"></div>
        <button type="button" id="btn-step2"
            class="w-full bg-red-900 text-white py-2 rounded-lg hover:bg-red-950 focus:ring-2 focus:ring-red-900 transition font-semibold mt-1">
            Verify OTP
        </button>

    </div>
</div>

<!-- ───────── STEP 3: SECURITY QUESTIONS ───────── -->
<div class="fp-panel" id="fp-step-3">
    <p class="text-font lg:text-2xl sm:text-xl mb-1 font-normal text-red-950 text-center">
        Security <span class="text-font text-red-900">Questions</span>
    </p>
    <p class="text-normal text-red-900 text-xs text-center mb-3">
        Answer your security questions to continue.
    </p>
    <!-- User info box (filled by JS after OTP verified) -->
    <div class="bg-red-50 border border-red-900 rounded-lg px-4 py-3 w-full mb-3" id="sec-user-info" style="display:none;">
        <p class="text-sm text-red-950 font-semibold">ID No: <span class="font-normal text-red-900" id="sec-display-id"></span></p>
        <p class="text-sm text-red-950 font-semibold">Username: <span class="font-normal text-red-900" id="sec-display-username"></span></p>
    </div>
    <div class="flex flex-col gap-3">
        <!-- Q1 -->
        <div>
            <label for="sq1_id" class="block text-sm font-semibold text-slate-700">Q1<span class="text-red-700">*</span></label>
            <select id="sq1_id" name="sq1_id" class="border-2 border-red-950 rounded-lg focus:outline-none focus:ring ring-red-950 w-full p-1">
                <option value="">Select a question</option>
                <option value="1">What is the name of your first pet?</option>
                <option value="2">What is the name of the elementary school you attended?</option>
                <option value="3">What is your mother's maiden name?</option>
                <option value="4">What was the make and model of your first car?</option>
                <option value="5">What is the name of the city where you were born?</option>
            </select>
            <div class="field-error" id="sq1-feedback"></div>
            <div class="relative flex items-center">
                <input id="auth1" name="auth1" type="password"
                    class="fp-input-eye border-2 border-red-950 rounded-lg focus:outline-none focus:border-none focus:ring ring-red-950 w-full"
                    placeholder="Your answer">
                <button type="button" class="absolute right-2 toggle-vis" data-target="auth1" data-eye="eye1" tabindex="-1">
                    <img id="eye1" src="../../images/icons/eye.png" class="h-5 w-5" alt="toggle">
                </button>
            </div>
            <div class="field-error" id="auth1-feedback"></div>
        </div>
        <!-- Q2 -->
        <div>
            <label for="sq2_id" class="block text-sm font-semibold text-slate-700">Q2<span class="text-red-700">*</span></label>
            <select id="sq2_id" name="sq2_id" class="border-2 border-red-950 rounded-lg focus:outline-none focus:ring ring-red-950 w-full p-1">
                <option value="">Select a question</option>
                <option value="1">What is the name of your first pet?</option>
                <option value="2">What is the name of the elementary school you attended?</option>
                <option value="3">What is your mother's maiden name?</option>
                <option value="4">What was the make and model of your first car?</option>
                <option value="5">What is the name of the city where you were born?</option>
            </select>
            <div class="field-error" id="sq2-feedback"></div>
            <div class="relative flex items-center">
                <input id="auth2" name="auth2" type="password"
                    class="fp-input-eye border-2 border-red-950 rounded-lg focus:outline-none focus:border-none focus:ring ring-red-950 w-full"
                    placeholder="Your answer">
                <button type="button" class="absolute right-2 toggle-vis" data-target="auth2" data-eye="eye2" tabindex="-1">
                    <img id="eye2" src="../../images/icons/eye.png" class="h-5 w-5" alt="toggle">
                </button>
            </div>
            <div class="field-error" id="auth2-feedback"></div>
        </div>
        <!-- Q3 -->
        <div>
            <label for="sq3_id" class="block text-sm font-semibold text-slate-700">Q3<span class="text-red-700">*</span></label>
            <select id="sq3_id" name="sq3_id" class="border-2 border-red-950 rounded-lg focus:outline-none focus:ring ring-red-950 w-full p-1">
                <option value="">Select a question</option>
                <option value="1">What is the name of your first pet?</option>
                <option value="2">What is the name of the elementary school you attended?</option>
                <option value="3">What is your mother's maiden name?</option>
                <option value="4">What was the make and model of your first car?</option>
                <option value="5">What is the name of the city where you were born?</option>
            </select>
            <div class="field-error" id="sq3-feedback"></div>
            <div class="relative flex items-center">
                <input id="auth3" name="auth3" type="password"
                    class="fp-input-eye border-2 border-red-950 rounded-lg focus:outline-none focus:border-none focus:ring ring-red-950 w-full"
                    placeholder="Your answer">
                <button type="button" class="absolute right-2 toggle-vis" data-target="auth3" data-eye="eye3" tabindex="-1">
                    <img id="eye3" src="../../images/icons/eye.png" class="h-5 w-5" alt="toggle">
                </button>
            </div>
            <div class="field-error" id="auth3-feedback"></div>
        </div>
        <div class="field-error text-center" id="sec-general-feedback"></div>
        <button type="button" id="btn-step3"
            class="w-full bg-red-900 text-white py-2 rounded-lg hover:bg-red-950 focus:ring-2 focus:ring-red-900 transition font-semibold">
            Verify Answers
        </button>
    </div>
</div>
