<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
require_once __DIR__ . '/../../db/db_connection.php';
$setupStmt = $pdo_conn->prepare('SELECT force_setup FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1');
$setupStmt->execute([':id' => $_SESSION['user_id']]);
$isFirstLoginSetup = (bool) $setupStmt->fetchColumn();
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <?php if ($isFirstLoginSetup): ?><link rel="stylesheet" href="../../../css/register.css?v=<?php echo time(); ?>"><?php endif; ?>
    <title>Settings</title>
    <?php if ($isFirstLoginSetup): ?><style>
        #firstLoginWizard { background: rgba(229,231,235,.92); padding: 12px 16px 10px; }
        #firstLoginForm { width: 100%; }
        .fp-stepper { display:flex; align-items:flex-start; width:100%; margin:0 auto 12px; }
        .fp-step { display:flex; flex:0 0 auto; flex-direction:column; align-items:center; min-width:60px; color:#64748b; }
        .fp-step-circle { display:flex; align-items:center; justify-content:center; width:30px; height:30px; border:2px solid #64748b; border-radius:999px; background:#fff; color:#64748b; font-weight:700; }
        .fp-step-label { margin-top:5px; font-size:11px; font-weight:600; text-align:center; white-space:nowrap; }
        .fp-connector { flex:1; height:2px; margin:15px 6px 0; background:#cbd5e1; }
        .fp-step.active, .fp-step.done { color:#7f1d1d; }
        .fp-step.active .fp-step-circle, .fp-step.done .fp-step-circle { border-color:#7f1d1d; background:#7f1d1d; color:#fff; }
        .fp-connector.done { background:#7f1d1d; }
        .setup-panel { padding:2px 0 0; }
        .setup-panel h3 { font-family:"Caprasimo",serif; font-size:1.15rem; color:#450a0a; margin-bottom:10px; }
        .setup-panel label { display:block; margin-bottom:3px; color:#334155; font-size:.82rem; font-weight:600; }
        .setup-panel .grid { gap: 0.75rem; }
        .setup-panel .grid > div { display:flex; flex-direction:column; }
        .setup-panel input, .setup-panel select { width:100%; box-sizing:border-box; min-height:36px; border:2px solid #450a0a; border-radius:.5rem; padding:.25rem .5rem; background:#fff; color:#111827; }
        .setup-panel input:focus, .setup-panel select:focus { outline:none; border-color:#7f1d1d; box-shadow:0 0 0 2px rgba(127,29,29,.15); }
        .setup-panel select option { color:#111827; background:#fff; }
        .setup-error { display:block; min-height:14px; margin-top:5px; color:#dc2626; font-size:11px; font-weight:600; line-height:1.35; }
        .setup-password-toggle { position:absolute; top:50%; right:8px; display:flex; align-items:center; justify-content:center; width:24px; height:24px; padding:0; border:0; background:transparent; transform:translateY(-50%); cursor:pointer; }
        .setup-password-toggle img { width:20px; height:20px; object-fit:contain; }
        .setup-panel[hidden] { display:none; }
        #setupBack, #setupNext { min-width:122px; min-height:40px; padding:9px 22px; border-radius:8px; font-weight:600; line-height:1.2; white-space:nowrap; }
        .setup-panel .mt-4, .setup-panel .mt-6 { margin-top: 0.75rem !important; }
        @media (max-width:640px) {
            #firstLoginWizard { padding:12px; }
            .fp-step { min-width:52px; }
            .fp-step-label { font-size:10px; }
            .fp-connector { margin-left:4px; margin-right:4px; }
        }
    </style><?php endif; ?>
</head>

<body>
    <div id="layout">
        <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
        <div id="page-body">
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>
            <main id="main-content">
                <h2 class="setting-title" style="display:flex;align-items:center;gap:8px;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:#450a0a;flex-shrink:0;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Settings
                </h2>
                <p class="setting-subtitle"><?php echo $isFirstLoginSetup ? 'Complete your account setup to continue.' : 'Update your personal information and change your password.'; ?></p>

                <?php if ($isFirstLoginSetup): ?>
                <section id="firstLoginWizard" class="box-shadow bg-gray-200 rounded-lg border-2 border-red-950 p-4 w-full max-w-5xl mx-auto">
                    <div class="fp-stepper" id="setupStepper">
                        <?php foreach (['Personal', 'Address', 'Password', 'Security'] as $index => $label): ?>
                            <?php if ($index > 0): ?><div class="fp-connector" data-connector="<?php echo $index; ?>"></div><?php endif; ?>
                            <div class="fp-step<?php echo $index === 0 ? ' active' : ''; ?>" data-step-indicator="<?php echo $index + 1; ?>">
                                <div class="fp-step-circle"><?php echo $index + 1; ?></div>
                                <div class="fp-step-label"><?php echo $label; ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <form id="firstLoginForm" novalidate>
                        <div class="setup-panel" data-step="1">
                            <h3 class="text-font text-xl text-red-950 mb-3">Personal Information</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php foreach ([['first_name','First Name'],['middle_initial','Middle Initial'],['last_name','Last Name'],['extension_name','Extension Name'],['sex','Sex'],['birthdate','Birthdate']] as $field): ?>
                                    <div><label for="setup_<?php echo $field[0]; ?>" class="block text-sm font-semibold text-slate-700"><?php echo $field[1]; ?><span class="text-red-700">*</span></label>
                                    <?php if ($field[0] === 'sex'): ?>
                                    <select id="setup_<?php echo $field[0]; ?>" name="<?php echo $field[0]; ?>" autocomplete="off" class="border-2 border-red-950 p-1 rounded-lg w-full setup-sex-select empty">
                                        <option value="" disabled selected>Select Sex</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    <?php else: ?><input id="setup_<?php echo $field[0]; ?>" name="<?php echo $field[0]; ?>" type="<?php echo $field[0] === 'birthdate' ? 'date' : ($field[0] === 'age' ? 'number' : ($field[0] === 'email' ? 'email' : 'text')); ?>" placeholder="<?php echo ['first_name'=>'ex., Parminder','middle_initial'=>'ex., C','last_name'=>'ex., Cristoria','extension_name'=>'Jr, Sr, I-X','birthdate'=>'mm/dd/yyyy','email'=>'ex., xxxxxxx@gmail.com'][$field[0]] ?? ''; ?>" class="border-2 border-red-950 p-1 rounded-lg w-full" <?php echo $field[0] === 'age' ? 'readonly' : ''; ?>><?php endif; ?>
                                    <div class="setup-error" data-error-for="<?php echo $field[0]; ?>"></div></div>
                                <?php endforeach; ?>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                                <?php foreach ([['age','Age'],['email','Email']] as $field): ?>
                                    <div><label for="setup_<?php echo $field[0]; ?>" class="block text-sm font-semibold text-slate-700"><?php echo $field[1]; ?><span class="text-red-700">*</span></label><input id="setup_<?php echo $field[0]; ?>" name="<?php echo $field[0]; ?>" type="<?php echo $field[0] === 'age' ? 'number' : 'email'; ?>" placeholder="<?php echo $field[0] === 'email' ? 'ex., xxxxxxx@gmail.com' : ''; ?>" class="border-2 border-red-950 p-1 rounded-lg w-full <?php echo $field[0] === 'age' ? 'bg-gray-200 pointer-events-none select-none cursor-default' : ''; ?>" <?php echo $field[0] === 'age' ? 'readonly tabindex="-1" aria-readonly="true"' : ''; ?>><div class="setup-error" data-error-for="<?php echo $field[0]; ?>"></div></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="setup-panel" data-step="2" hidden>
                            <h3 class="text-font text-xl text-red-950 mb-3">Address Information</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php foreach (['purok','barangay','city','province','country','zip_code'] as $field): ?><div><label for="setup_<?php echo $field; ?>" class="block text-sm font-semibold text-slate-700"><?php echo ucwords(str_replace('_',' ', $field)); ?><span class="text-red-700">*</span></label><input id="setup_<?php echo $field; ?>" name="<?php echo $field; ?>" placeholder="<?php echo ['purok'=>'e.g., Purok-1','barangay'=>'e.g., Mabini','city'=>'e.g., Cabadbaran','province'=>'e.g., Agusan del Norte','country'=>'e.g., Philippines','zip_code'=>'e.g., 8605'][$field]; ?>" class="border-2 border-red-950 p-1 rounded-lg w-full"><div class="setup-error" data-error-for="<?php echo $field; ?>"></div></div><?php endforeach; ?>
                            </div>
                        </div>
                        <div class="setup-panel" data-step="3" hidden>
                            <h3 class="text-font text-xl text-red-950 mb-3">Change Password</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div><label class="block text-sm font-semibold text-slate-700">New Password<span class="text-red-700">*</span></label><div class="relative"><input id="setup_new_password" name="new_password" type="password" maxlength="12" autocomplete="new-password" placeholder="Enter a strong password" class="border-2 border-red-950 p-1 pr-10 rounded-lg w-full"><button type="button" class="setup-password-toggle" data-password-target="setup_new_password" aria-label="Show new password"><img src="../../../images/icons/eye.png" alt=""></button></div><div class="setup-error" data-error-for="new_password"></div></div><div><label class="block text-sm font-semibold text-slate-700">Confirm Password<span class="text-red-700">*</span></label><div class="relative"><input id="setup_confirm_password" name="confirm_password" type="password" maxlength="12" autocomplete="new-password" placeholder="Re-enter your password" class="border-2 border-red-950 p-1 pr-10 rounded-lg w-full"><button type="button" class="setup-password-toggle" data-password-target="setup_confirm_password" aria-label="Show confirm password"><img src="../../../images/icons/eye.png" alt=""></button></div><div class="setup-error" data-error-for="confirm_password"></div></div></div>
                        </div>
                        <div class="setup-panel" data-step="4" hidden>
                            <h3 class="text-font text-xl text-red-950 mb-2">Security Questions</h3>
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                                <?php for ($i = 1; $i <= 3; $i++): ?><div class="mb-1"><label class="block text-sm font-semibold text-slate-700">Question <?php echo $i; ?><span class="text-red-700">*</span></label><select id="setup_sq<?php echo $i; ?>_id" name="sq<?php echo $i; ?>_id" class="border-2 border-red-950 p-1 rounded-lg w-full"><option value="">Select a question</option><?php foreach ([1=>'What is the name of your first pet?',2=>'What is the name of the elementary school you attended?',3=>"What is your mother's maiden name?",4=>'What was the make and model of your first car?',5=>'What is the name of the city where you were born?'] as $id => $question): ?><option value="<?php echo $id; ?>"><?php echo $question; ?></option><?php endforeach; ?></select><div class="relative mt-2"><input id="setup_auth<?php echo $i; ?>" name="auth<?php echo $i; ?>" type="password" placeholder="Enter your answer" class="border-2 border-red-950 p-1 pr-10 rounded-lg w-full"><button type="button" class="setup-password-toggle" data-password-target="setup_auth<?php echo $i; ?>" aria-label="Show security answer"><img src="../../../images/icons/eye.png" alt=""></button></div><div class="setup-error" data-error-for="sq<?php echo $i; ?>_id"></div><div class="setup-error" data-error-for="auth<?php echo $i; ?>"></div></div><?php endfor; ?>
                            </div>
                        </div>
                        <div class="flex justify-between gap-4 mt-4"><button type="button" id="setupBack" class="bg-gray-200 text-red-950 py-2 px-8 border-2 border-red-950 rounded-lg" hidden>Back</button><button type="button" id="setupNext" class="bg-red-900 text-white py-2 px-10 rounded-lg ml-auto">Next</button></div>
                    </form>
                </section>
                <?php else: ?>
                <!-- Force-setup banner (shown only when setup is incomplete) -->
                <div id="setupBanner" style="display:none;background:#fef3c7;border:1px solid #f59e0b;border-radius:8px;padding:12px 16px;margin-bottom:18px;font-size:13px;color:#92400e;line-height:1.6;">
                    <strong>Account Setup Required.</strong> Please complete all three sections below — Profile, Change Password, and Security Questions — before you can access other features.
                    <div id="setupChecklist" style="margin-top:8px;display:flex;gap:16px;flex-wrap:wrap;font-size:12px;font-weight:600;"></div>
                </div>

                <!-- Toast -->
                <div id="toast" class="setting-toast"></div>

                <div class="setting-grid setting-grid-single">

                    <!-- Edit Profile Form -->
                    <div class="setting-card">
                        <div class="setting-card-header">
                            <span>Edit Profile</span>
                        </div>
                        <form id="profileForm" novalidate onsubmit="submitProfile(event)" class="setting-form">

                            <p class="setting-section-label">Personal Information</p>
                            <div class="setting-row-3 setting-mb">
                                <div>
                                    <label class="setting-label">First Name<span class="af-required">*</span></label>
                                    <input id="s_first" type="text" class="setting-input" placeholder="ex., Parminder">
                                    <div id="s_err_first" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">Last Name<span class="af-required">*</span></label>
                                    <input id="s_last" type="text" class="setting-input" placeholder="ex., Cristoria">
                                    <div id="s_err_last" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">M.I.<span class="af-required">(Optional)</span></label>
                                    <input id="s_middle" type="text" maxlength="1" class="setting-input" placeholder="ex., X.">
                                    <div id="s_err_middle" class="af-err"></div>
                                </div>
                            </div>
                            <div class="setting-row-3 setting-mb">
                                <div>
                                    <label class="setting-label">Extension<span class="af-required">(Optional)</span></label>
                                    <input id="s_ext" type="text" placeholder="Jr, Sr, I-X" class="setting-input">
                                    <div id="s_err_ext" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">Sex<span class="af-required">*</span></label>
                                    <select id="s_sex" class="setting-input">
                                        <option value="" selected>Select Sex</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    <div id="s_err_sex" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">Birthdate<span class="af-required">*</span></label>
                                    <input id="s_birthdate" type="date" class="setting-input" placeholder="mm/dd/yyyy">
                                    <div id="s_err_birthdate" class="af-err"></div>
                                </div>
                            </div>
                            <div class="setting-row-2 setting-mb-lg">
                                <div>
                                    <label class="setting-label">Age<span class="af-required">*</span></label>
                                    <input id="s_age" type="number" min="1" max="120" class="setting-input setting-input-ro" readonly tabindex="-1">
                                    <div id="s_err_age" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">Email<span class="af-required">*</span></label>
                                    <input id="s_email" type="text" class="setting-input" placeholder="ex., xxxxxxx@gmail.com">
                                    <div id="s_err_email" class="af-err"></div>
                                </div>
                            </div>

                            <p class="setting-section-label">Address</p>
                            <div class="setting-row-3 setting-mb">
                                <div>
                                    <label class="setting-label">Purok<span class="af-required">*</span></label>
                                    <input id="s_purok" type="text" class="setting-input" placeholder="ex., Purok-x">
                                    <div id="s_err_purok" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">Barangay<span class="af-required">*</span></label>
                                    <input id="s_barangay" type="text" class="setting-input" placeholder="ex., Xxxxx">
                                    <div id="s_err_barangay" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">City<span class="af-required">*</span></label>
                                    <input id="s_city" type="text" class="setting-input" placeholder="ex., Xxxxx">
                                    <div id="s_err_city" class="af-err"></div>
                                </div>
                            </div>
                            <div class="setting-row-3 setting-mb-lg">
                                <div>
                                    <label class="setting-label">Province<span class="af-required">*</span></label>
                                    <input id="s_province" type="text" class="setting-input" placeholder="ex., Xxxxx">
                                    <div id="s_err_province" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">Country<span class="af-required">*</span></label>
                                    <input id="s_country" type="text" class="setting-input" placeholder="ex., Xxxxx">
                                    <div id="s_err_country" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">Zip Code<span class="af-required">*</span></label>
                                    <input id="s_zip" type="text" class="setting-input" placeholder="ex., xxxx">
                                    <div id="s_err_zip" class="af-err"></div>
                                </div>
                            </div>

                        </form>
                        <div class="setting-section-divider">
                            <h3 class="setting-section-title">Change Password</h3>
                        </div>
                        <form id="passwordForm" novalidate onsubmit="submitPassword(event)" class="setting-form setting-password-form">
                            <div class="setting-row-3 setting-mb-lg">
                                <div>
                                    <label class="setting-label">
                                        Current Password<span class="af-required">*</span>
                                    </label>
                                    <div class="af-eye-wrap">
                                        <input id="pw_current" type="password" class="setting-input" style="padding-right:32px;">
                                        <button type="button" class="af-eye-btn" onclick="toggleSettingPass('pw_current', this)" tabindex="-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.065 7-9.542 7"/></svg>
                                        </button>
                                    </div>
                                    <div id="pw_err_current" class="af-err"></div>
                                </div>
                                <div>
                                    <label class="setting-label">
                                        New Password<span class="af-required">*</span>
                                    </label>
                                    <div class="af-eye-wrap">
                                        <input id="pw_new" type="password" maxlength="12" class="setting-input" style="padding-right:32px;">
                                        <button type="button" class="af-eye-btn" onclick="toggleSettingPass('pw_new', this)" tabindex="-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.065 7-9.542 7"/></svg>
                                        </button>
                                    </div>
                                    <div id="pw_err_new" class="af-err"></div>
                                    <div id="pw_pass_strength" class="setting-pass-feedback"></div>
                                </div>
                                <div>
                                    <label class="setting-label">
                                        Confirm New Password<span class="af-required">*</span>
                                    </label>
                                    <div class="af-eye-wrap">
                                        <input id="pw_confirm" type="password" maxlength="12" class="setting-input" style="padding-right:32px;">
                                        <button type="button" class="af-eye-btn" onclick="toggleSettingPass('pw_confirm', this)" tabindex="-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.065 7-9.542 7"/></svg>
                                        </button>
                                    </div>
                                    <div id="pw_err_confirm" class="af-err"></div>
                                    <div id="pw_pass_match" class="setting-pass-feedback"></div>
                                </div>
                            </div>
                        </form>

                <!-- Security Questions Section (one-time setup, locked after save) -->
                <div class="setting-security-section" id="securityCard">
                    <div class="setting-card-header">
                        <span>Security Questions</span>
                        <span id="securityLockedBadge" style="display:none;font-size:11px;font-weight:600;background:#dcfce7;color:#166534;padding:2px 10px;border-radius:20px;">Locked</span>
                    </div>
                    <div id="securityLockedNotice" style="display:none;padding:14px 18px 28px;font-size:13px;color:#6b7280;">
                        Security questions have been set and cannot be changed.
                    </div>
                    <form id="securityForm" novalidate onsubmit="submitSecurity(event)" class="setting-form">
                        <p style="font-size:12px;color:#6b7280;margin-bottom:12px;">These answers are used to verify your identity when recovering your account. Once saved, they cannot be edited.</p>
                        <div class="setting-row-3 setting-mb-lg">
                            <div>
                                <label class="setting-label">Question 1<span class="af-required">*</span></label>
                                <select id="sq1_id" class="setting-input" onchange="syncSettingQuestions()">
                                    <option value="">Select a question</option>
                                    <option value="1">What is the name of your first pet?</option>
                                    <option value="2">What is the name of the elementary school you attended?</option>
                                    <option value="3">What is your mother's maiden name?</option>
                                    <option value="4">What was the make and model of your first car?</option>
                                    <option value="5">What is the name of the city where you were born?</option>
                                </select>
                                <div id="sq_err_sq1" class="af-err"></div>
                                <div class="af-eye-wrap" style="margin-top:6px;">
                                    <input id="sq_auth1" type="password" class="setting-input" style="padding-right:32px;" placeholder="Your answer">
                                    <button type="button" class="af-eye-btn" onclick="toggleSettingPass('sq_auth1', this)" tabindex="-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.065 7-9.542 7"/></svg>
                                    </button>
                                </div>
                                <div id="sq_err_auth1" class="af-err"></div>
                            </div>
                            <div>
                                <label class="setting-label">Question 2<span class="af-required">*</span></label>
                                <select id="sq2_id" class="setting-input" onchange="syncSettingQuestions()">
                                    <option value="">Select a question</option>
                                    <option value="1">What is the name of your first pet?</option>
                                    <option value="2">What is the name of the elementary school you attended?</option>
                                    <option value="3">What is your mother's maiden name?</option>
                                    <option value="4">What was the make and model of your first car?</option>
                                    <option value="5">What is the name of the city where you were born?</option>
                                </select>
                                <div id="sq_err_sq2" class="af-err"></div>
                                <div class="af-eye-wrap" style="margin-top:6px;">
                                    <input id="sq_auth2" type="password" class="setting-input" style="padding-right:32px;" placeholder="Your answer">
                                    <button type="button" class="af-eye-btn" onclick="toggleSettingPass('sq_auth2', this)" tabindex="-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.065 7-9.542 7"/></svg>
                                    </button>
                                </div>
                                <div id="sq_err_auth2" class="af-err"></div>
                            </div>
                            <div>
                                <label class="setting-label">Question 3<span class="af-required">*</span></label>
                                <select id="sq3_id" class="setting-input" onchange="syncSettingQuestions()">
                                    <option value="">Select a question</option>
                                    <option value="1">What is the name of your first pet?</option>
                                    <option value="2">What is the name of the elementary school you attended?</option>
                                    <option value="3">What is your mother's maiden name?</option>
                                    <option value="4">What was the make and model of your first car?</option>
                                    <option value="5">What is the name of the city where you were born?</option>
                                </select>
                                <div id="sq_err_sq3" class="af-err"></div>
                                <div class="af-eye-wrap" style="margin-top:6px;">
                                    <input id="sq_auth3" type="password" class="setting-input" style="padding-right:32px;" placeholder="Your answer">
                                    <button type="button" class="af-eye-btn" onclick="toggleSettingPass('sq_auth3', this)" tabindex="-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.065 7-9.542 7"/></svg>
                                    </button>
                                </div>
                                <div id="sq_err_auth3" class="af-err"></div>
                            </div>
                        </div>
                        <script>
                        function syncSettingQuestions() {
                            const selects = ['sq1_id', 'sq2_id', 'sq3_id'].map(id => document.getElementById(id));
                            const chosen = selects.map(s => s ? s.value : '');
                            selects.forEach((sel, i) => {
                                if (!sel) return;
                                Array.from(sel.options).forEach(opt => {
                                    if (opt.value === '') return;
                                    opt.disabled = chosen.some((v, j) => j !== i && v === opt.value);
                                });
                            });
                        }
                        </script>
                    </form>
                </div>
                <div class="setting-save-all-wrap">
                    <button type="button" id="saveAllSettingsBtn" class="setting-submit-btn" onclick="submitAllSettings(event)">
                        Save Changes
                    </button>
                </div>
                </div>
                </div>
                <?php endif; ?>

                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
            </main>
        </div>
    </div>

    <script src="../../../js/validation/validation.js?v=<?php echo time(); ?>"></script>
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script src="../../../js/setting_validation.js?v=<?php echo time(); ?>"></script>
    <?php if ($isFirstLoginSetup): ?><script src="../../../js/first_login_setup.js?v=<?php echo time(); ?>"></script><?php endif; ?>
</body>

</html>