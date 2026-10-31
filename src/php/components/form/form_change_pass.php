<style>
.change-password-page #change-password-card {
    width: min(450px, calc(100% - 24px));
    min-height: 0;
    margin: 24px auto 32px;
}
.change-password-page #form-log {
    display: flex !important;
    width: 100%;
    min-height: 0 !important;
    flex-direction: column !important;
    justify-content: flex-start !important;
    align-items: center !important;
    gap: 16px !important;
}
.change-password-page #form-log > div {
    display: block !important;
    visibility: visible !important;
    width: 100%;
}
.change-password-page #form-log label,
.change-password-page #form-log input {
    display: block !important;
    visibility: visible !important;
}
.change-password-page #form-log .reset-password-fields {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    gap: 16px;
    width: 100%;
}
.change-password-page #form-log .text-font {
    display: inline !important;
}
.change-password-page #form-log > div > .text-normal {
    width: 100%;
}
.change-password-page #form-log > button[type="submit"] {
    display: flex !important;
    width: 100%;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.change-password-page #form-log > button[type="submit"] img {
    position: static !important;
    width: 24px;
    height: 24px;
}

/* ── Stepper (shared style reuse) ── */
.fp-stepper { display:flex; align-items:center; justify-content:center; gap:0; margin-bottom:1.2rem; }
.fp-step { display:flex; flex-direction:column; align-items:center; gap:4px; }
.fp-step-circle {
    width:38px; height:38px; border-radius:50%;
    border:2px solid #d1d5db; background:#f3f4f6;
    color:#9ca3af; font-weight:700; font-size:.95rem;
    display:flex; align-items:center; justify-content:center;
    transition: border-color .3s, color .3s, background .3s;
}
.fp-step.active .fp-step-circle { border-color:#991b1b; color:#fff; background:#7f1d1d; }
.fp-step.done .fp-step-circle  { border-color:#991b1b; background:#991b1b; color:#fff; }
.fp-step-label { font-size:.65rem; font-weight:700; letter-spacing:.07em; color:#9ca3af; text-transform:uppercase; }
.fp-step.active .fp-step-label { color:#991b1b; }
.fp-step.done  .fp-step-label  { color:#991b1b; }
.fp-connector { width:48px; height:2px; background:#d1d5db; margin-bottom:18px; transition:background .3s; }
.fp-connector.done { background:#991b1b; }
</style>

<!-- ───────── STEPPER (step 4 active) ───────── -->
<div class="fp-stepper">
    <div class="fp-step done">
        <div class="fp-step-circle">1</div>
        <div class="fp-step-label">Account</div>
    </div>
    <div class="fp-connector done"></div>
    <div class="fp-step done">
        <div class="fp-step-circle">2</div>
        <div class="fp-step-label">OTP</div>
    </div>
    <div class="fp-connector done"></div>
    <div class="fp-step done">
        <div class="fp-step-circle">3</div>
        <div class="fp-step-label">Security</div>
    </div>
    <div class="fp-connector done"></div>
    <div class="fp-step active">
        <div class="fp-step-circle">4</div>
        <div class="fp-step-label">Reset</div>
    </div>
</div>

<form action="../db/db_change_pass.php" method="POST" name="form-log" id="form-log" class="flex flex-col gap-4 items-center px-1 py-1">
    <div>
        <p class="text-font lg:text-2xl sm:text-xl mb-1 font-normal text-red-950">Reset<span class="text-font text-red-900">Password</span></p>
    </div>
 
    <div class="text-normal text-red-900 text-xs">
        <p>Just set your new password to regain access to your account.</p>
    </div>
       <!-- Display User Info -->
       <div class="bg-red-50 border border-red-900 rounded-lg px-4 py-3 w-full max-w-[350px] mb-2">
        <div class="text-sm">
            <p class="text-red-950 font-semibold">ID No: <span class="font-normal text-red-900"><?php echo htmlspecialchars((string) ($display_id ?? 'Unavailable'), ENT_QUOTES, 'UTF-8'); ?></span></p>
            <p class="text-red-950 font-semibold">Username: <span class="font-normal text-red-900"><?php echo htmlspecialchars((string) ($display_username ?? 'Unavailable'), ENT_QUOTES, 'UTF-8'); ?></span></p>
        </div>
    </div>
    <div class="reset-password-fields max-w-[350px]">
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">New Password<span class="text-red-700 text-xl">*</span></label>
            <div class="relative">
                <input id="password" name="password" type="password" maxlength="12" class="border-2 border-red-950 p-2 pr-10 shadow-2xl rounded-lg
                focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-2 focus:ring-red-950 focus:border-red-950 w-full h-[42px]" 
                placeholder="Enter New Password">
                <button type="button" id="togglePassword" class="absolute right-2 top-[11px] text-red-950">
                    <img class="h-6 w-6" id="eyeIcon" src="../../images/icons/eye.png" alt="Toggle visibility">
                </button>
            </div>
        </div>
        <div>
            <label for="re-password" class="block text-sm font-semibold text-slate-700 mb-1">Confirm Password<span class="text-red-700 
            text-xl">*</span></label>
            <div class="relative">
                <input id="re-password" name="re-password" type="password" maxlength="12" class="border-2 border-red-950 p-2 pr-10 shadow-2xl rounded-lg
                focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-2 focus:ring-red-950 focus:border-red-950 w-full h-[42px]"
                 placeholder="Re-enter Password">
                <button type="button" id="togglePassword1" class="absolute right-2 top-[11px] text-red-950">
                    <img class="h-6 w-6" id="eyeIcon1" src="../../images/icons/eye.png" alt="Toggle visibility">
                </button>
            </div>
        </div>
    </div>
    <button type="submit" class="w-full max-w-[350px] bg-red-900 text-white py-2 px-4 rounded-lg hover:bg-red-950 focus:ring-2 
    focus:ring-red-900 transition relative flex items-center justify-center">
        <img src="../../images/icons/arrow-right.png" class="invert" alt="" aria-hidden="true">
        <span>Reset</span>
    </button>
</form>