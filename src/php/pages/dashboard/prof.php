<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
requireSetupComplete($pdo_conn);
require_once __DIR__ . '/../../lib/CsrfToken.php';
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
    <link rel="stylesheet" href="../../../css/profile.css?v=<?php echo time(); ?>">
    <title>My Profile</title>
</head>

<body>
    <div id="layout">
        <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
        <div id="page-body">
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>
            <main id="main-content">
                <div class="profile-page-heading">
                    <h2 class="page-title">My Profile</h2>
                    <button type="button" id="openProfileEdit" class="profile-edit-button">
                        Edit Profile
                    </button>
                </div>
                <p class="page-subtitle">View and manage your personal information.</p>

                <div id="profileEditModal" class="profile-modal" aria-hidden="true">
                    <section class="profile-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="profileModalTitle">
                        <header class="profile-modal-header">
                            <h2 id="profileModalTitle">Edit Profile</h2>
                            <button type="button" id="closeProfileEdit" class="profile-modal-close" aria-label="Close edit profile">&times;</button>
                        </header>
                        <form id="profileEditForm" novalidate>
                            <?php echo CsrfToken::getField(); ?>
                            <div class="profile-modal-content">
                                <section class="profile-edit-section">
                                    <h3>Personal Information</h3>
                                    <div class="profile-edit-grid profile-edit-grid-3">
                                        <label><span class="profile-edit-label-text">First Name<span class="profile-edit-required">*</span></span>
                                            <input name="first_name" id="editFirstName" required>
                                            <span class="profile-edit-error" data-error-for="first_name"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">Last Name<span class="profile-edit-required">*</span></span>
                                            <input name="last_name" id="editLastName" required>
                                            <span class="profile-edit-error" data-error-for="last_name"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">Middle Initial <span class="profile-edit-optional">(Optional)</span></span>
                                            <input name="middle_initial" id="editMiddleInitial">
                                            <span class="profile-edit-error" data-error-for="middle_initial"></span>
                                        </label>
                                    </div>
                                    <div class="profile-edit-grid profile-edit-grid-3 profile-edit-grid-row">
                                        <label><span class="profile-edit-label-text">Extension <span class="profile-edit-optional">(Optional)</span></span>
                                            <input name="ex_name" id="editExtension">
                                            <span class="profile-edit-error" data-error-for="ex_name"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">Sex<span class="profile-edit-required">*</span></span>
                                            <select name="sex" id="editSex" required>
                                                <option value="">Select Sex</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                            <span class="profile-edit-error" data-error-for="sex"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">Birthdate<span class="profile-edit-required">*</span></span>
                                            <input type="date" name="birthdate" id="editBirthdate" required>
                                            <span class="profile-edit-error" data-error-for="birthdate"></span>
                                        </label>
                                    </div>
                                    <div class="profile-edit-grid profile-edit-grid-2 profile-edit-grid-row">
                                        <label><span class="profile-edit-label-text">Age<span class="profile-edit-required">*</span></span>
                                            <input name="age" id="editAge" readonly aria-readonly="true">
                                        </label>
                                        <label><span class="profile-edit-label-text">Email<span class="profile-edit-required">*</span></span>
                                            <input type="email" name="email_address" id="editEmail" required>
                                            <span class="profile-edit-error" data-error-for="email_address"></span>
                                        </label>
                                    </div>
                                </section>

                                <section class="profile-edit-section">
                                    <h3>Address</h3>
                                    <div class="profile-edit-grid profile-edit-grid-3">
                                        <label><span class="profile-edit-label-text">Purok<span class="profile-edit-required">*</span></span>
                                            <input name="purok" id="editPurok" required>
                                            <span class="profile-edit-error" data-error-for="purok"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">Barangay<span class="profile-edit-required">*</span></span>
                                            <input name="barangay" id="editBarangay" required>
                                            <span class="profile-edit-error" data-error-for="barangay"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">City<span class="profile-edit-required">*</span></span>
                                            <input name="city" id="editCity" required>
                                            <span class="profile-edit-error" data-error-for="city"></span>
                                        </label>
                                    </div>
                                    <div class="profile-edit-grid profile-edit-grid-3 profile-edit-grid-row">
                                        <label><span class="profile-edit-label-text">Province<span class="profile-edit-required">*</span></span>
                                            <input name="province" id="editProvince" required>
                                            <span class="profile-edit-error" data-error-for="province"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">Country<span class="profile-edit-required">*</span></span>
                                            <input name="country" id="editCountry" required>
                                            <span class="profile-edit-error" data-error-for="country"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">Zip Code<span class="profile-edit-required">*</span></span>
                                            <input name="zip_code" id="editZipCode" required>
                                            <span class="profile-edit-error" data-error-for="zip_code"></span>
                                        </label>
                                    </div>
                                </section>

                                <section class="profile-edit-section">
                                    <h3>Change Password <span class="profile-edit-optional">(Optional)</span></h3>
                                    <p class="profile-edit-hint">Leave these fields blank if you do not want to change your password.</p>
                                    <div class="profile-edit-grid profile-edit-grid-3">
                                        <label><span class="profile-edit-label-text">Current Password</span>
                                            <span class="profile-password-wrap">
                                                <input type="password" name="current_password" id="editCurrentPassword" autocomplete="current-password">
                                                <button type="button" class="profile-password-toggle" data-target="editCurrentPassword" aria-label="Show current password">
                                                    <img src="../../../images/icons/eye.png" alt="">
                                                </button>
                                            </span>
                                            <span class="profile-edit-error" data-error-for="current_password"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">New Password</span>
                                            <span class="profile-password-wrap">
                                                <input type="password" name="new_password" id="editNewPassword" autocomplete="new-password">
                                                <button type="button" class="profile-password-toggle" data-target="editNewPassword" aria-label="Show new password">
                                                    <img src="../../../images/icons/eye.png" alt="">
                                                </button>
                                            </span>
                                            <span id="editPasswordStrength" class="profile-edit-password-strength" aria-live="polite"></span>
                                            <span class="profile-edit-error" data-error-for="new_password"></span>
                                        </label>
                                        <label><span class="profile-edit-label-text">Confirm New Password</span>
                                            <span class="profile-password-wrap">
                                                <input type="password" name="confirm_password" id="editConfirmPassword" autocomplete="new-password">
                                                <button type="button" class="profile-password-toggle" data-target="editConfirmPassword" aria-label="Show confirm password">
                                                    <img src="../../../images/icons/eye.png" alt="">
                                                </button>
                                            </span>
                                            <span class="profile-edit-error" data-error-for="confirm_password"></span>
                                        </label>
                                    </div>
                                </section>

                                <section class="profile-edit-security">
                                    <div>
                                        <h3>Security Questions</h3>
                                        <p>Security questions are locked after they are set and cannot be edited here.</p>
                                    </div>
                                    <span class="profile-edit-locked">Locked</span>
                                </section>
                            </div>
                            <footer class="profile-modal-footer">
                                <button type="button" id="cancelProfileEdit" class="profile-edit-cancel">Cancel</button>
                                <button type="submit" id="saveProfileEdit" class="profile-edit-save">Save Changes</button>
                            </footer>
                        </form>
                    </section>
                </div>

                <div style="display:grid;grid-template-columns:1fr;gap:20px;margin-bottom:24px;">
                    <div class="profile-info-card">
                        <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
                            <div style="min-width:0;">
                                <div id="prof-name" style="font-size:18px;font-weight:700;color:#111827;">-</div>
                                <div id="prof-uname" style="color:#6b7280;font-size:13px;margin-top:4px;">-</div>
                                <div id="prof-role-badge" style="display:inline-flex;align-items:center;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:700;margin-top:12px;background:#f3f4f6;color:#374151;">Member</div>
                            </div>
                        </div>

                        <div class="profile-top-info">
                            <div>
                                <div class="profile-top-info-label">Email</div>
                                <div id="prof-email" class="profile-top-info-value">-</div>
                            </div>
                            <div>
                                <div class="profile-top-info-label">Joined</div>
                                <div id="prof-joined" class="profile-top-info-value">-</div>
                            </div>
                            <div>
                                <div class="profile-top-info-label">Status</div>
                                <div id="prof-status" class="profile-top-info-value">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Information table -->
                <div class="profile-section-card">
                    <div class="profile-section-body">
                        <h3 class="profile-section-title">Personal Information</h3>

                        <div class="profile-info-grid">
                            <?php
                            $fields = [
                                ['ID', 'prof-id'],
                                ['First Name', 'prof-firstname'],
                                ['Middle Initial', 'prof-middle'],
                                ['Last Name', 'prof-lastname'],
                                ['Extension', 'prof-ext'],
                                ['Sex', 'prof-sex'],
                                ['Birthdate', 'prof-birthdate'],
                                ['Age', 'prof-age'],
                                ['Email', 'prof-email2'],
                                ['Joined', 'prof-joined2'],
                                ['Status', 'prof-status2'],
                            ];

                            foreach ($fields as $field):
                            ?>
                                <div>
                                    <label class="profile-field-label"><?php echo $field[0]; ?></label>
                                    <div id="<?php echo $field[1]; ?>" class="profile-field-value">-</div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Address table -->
                <div class="profile-section-card" style="margin-bottom:24px;">
                    <div class="profile-section-body">
                        <h3 class="profile-section-title">Address</h3>

                        <div class="profile-info-grid">
                            <?php
                            $address = [
                                ['Purok', 'prof-purok'],
                                ['Barangay', 'prof-barangay'],
                                ['City', 'prof-city'],
                                ['Province', 'prof-province'],
                                ['Country', 'prof-country'],
                                ['Zip Code', 'prof-zip'],
                            ];

                            foreach ($address as $field):
                            ?>
                                <div>
                                    <label class="profile-field-label"><?php echo $field[0]; ?></label>
                                    <div id="<?php echo $field[1]; ?>" class="profile-field-value">-</div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
            </main>
        </div>
    </div>

    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script src="../../../js/profile_edit.js?v=<?php echo time(); ?>"></script>
</body>

</html>