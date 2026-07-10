<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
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
    <title>My Profile</title>
</head>
<body>
<div id="layout">
    <header id="topbar">
        <button onclick="toggleSidebar()" style="background:none;border:none;cursor:pointer;padding:4px;margin-right:12px;">
            <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <span style="color:#fff;font-weight:600;font-size:15px;">Prem Fitness Gym</span>
    </header>
    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
        </aside>
        <main id="main-content">
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">My Profile</h2>
            <p style="color:#9ca3af;margin-bottom:24px;">View and manage your personal information.</p>

            <!-- Single column — no left card -->
            <div>

                <!-- Personal Information table -->
                <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;margin-bottom:16px;">
                    <div style="padding:14px 20px;display:flex;align-items:center;gap:14px;background:#f3f4f6;border-bottom:1px solid #e5e7eb;">
                        <!-- Avatar initials in header -->
                        <div id="prof-avatar" style="width:42px;height:42px;border-radius:50%;background:#7f1d1d;color:#fff;font-size:15px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">-</div>
                        <div>
                            <p id="prof-name"  style="color:#111827;font-weight:700;font-size:15px;margin:0 0 2px;">-</p>
                            <p id="prof-uname" style="color:#6b7280;font-size:12px;margin:0;display:inline;">-</p>
                            &nbsp;
                            <span id="prof-role-badge" style="padding:1px 10px;border-radius:999px;font-size:10px;font-weight:700;display:inline-block;vertical-align:middle;">-</span>
                        </div>
                    </div>
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <tbody>
                            <?php
                            $fields = [
                                ['ID',             'prof-id'],
                                ['First Name',     'prof-firstname'],
                                ['Middle Initial', 'prof-middle'],
                                ['Last Name',      'prof-lastname'],
                                ['Extension',      'prof-ext'],
                                ['Sex',            'prof-sex'],
                                ['Birthdate',      'prof-birthdate'],
                                ['Age',            'prof-age'],
                                ['Email',          'prof-email'],
                                ['Joined',         'prof-joined'],
                                ['Status',         'prof-status'],
                            ];
                            foreach ($fields as $i => $f):
                                $bg = $i % 2 === 0 ? '#fff' : '#f9fafb';
                            ?>
                            <tr style="border-bottom:1px solid #f3f4f6;background:<?php echo $bg; ?>;">
                                <td style="padding:10px 20px;color:#6b7280;font-size:12px;width:160px;font-weight:500;"><?php echo $f[0]; ?></td>
                                <td id="<?php echo $f[1]; ?>" style="padding:10px 20px;color:#111827;font-weight:600;">-</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Address table -->
                <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;">
                    <div style="background:#f3f4f6;padding:14px 20px;">
                        <span style="color:#111827;font-weight:600;font-size:14px;">Address</span>
                    </div>
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <tbody>
                            <?php
                            $addr = [
                                ['Purok',    'prof-purok'],
                                ['Barangay', 'prof-barangay'],
                                ['City',     'prof-city'],
                                ['Province', 'prof-province'],
                                ['Country',  'prof-country'],
                                ['Zip Code', 'prof-zip'],
                            ];
                            foreach ($addr as $i => $f):
                                $bg = $i % 2 === 0 ? '#fff' : '#f9fafb';
                            ?>
                            <tr style="border-bottom:1px solid #f3f4f6;background:<?php echo $bg; ?>;">
                                <td style="padding:10px 20px;color:#6b7280;font-size:12px;width:160px;font-weight:500;"><?php echo $f[0]; ?></td>
                                <td id="<?php echo $f[1]; ?>" style="padding:10px 20px;color:#111827;font-weight:600;">-</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('../../db/db_profile.php?get=1')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') return;
            var u = data.user;

            // Avatar initials
            var initials = ((u.first_name || '?').charAt(0) + (u.last_name || '?').charAt(0)).toUpperCase();
            document.getElementById('prof-avatar').textContent = initials;

            // Full name
            var fullName = [u.first_name, u.middle_initial ? u.middle_initial + '.' : '', u.last_name, u.ex_name]
                .filter(Boolean).join(' ');
            document.getElementById('prof-name').textContent  = fullName || '-';
            document.getElementById('prof-uname').textContent = '@' + (u.username || '-');

            // Role badge
            var badge   = document.getElementById('prof-role-badge');
            var roleMap = {
                super_admin: { label:'Super Admin', style:'background:#fef3c7;color:#92400e;' },
                admin:       { label:'Admin',       style:'background:#dbeafe;color:#1e40af;' },
                user:        { label:'Member',      style:'background:#f3f4f6;color:#374151;' }
            };
            var rm = roleMap[u.role] || roleMap.user;
            badge.textContent = rm.label;
            badge.style.cssText += rm.style;

            // Summary sidebar
            document.getElementById('prof-email').textContent  = u.email_address || '-';
            document.getElementById('prof-joined').textContent = u.created_time
                ? 'Joined ' + new Date(u.created_time).toLocaleDateString('en-PH', {year:'numeric',month:'long',day:'numeric'})
                : '-';
            var statusLabel = u.status === 'blocked' ? 'Suspended' : (u.status ? u.status.charAt(0).toUpperCase() + u.status.slice(1) : '-');
            document.getElementById('prof-status').textContent = statusLabel;

            // Personal info fields
            document.getElementById('prof-id').textContent        = u.id || '-';
            document.getElementById('prof-firstname').textContent = u.first_name || '-';
            document.getElementById('prof-middle').textContent    = u.middle_initial || '-';
            document.getElementById('prof-lastname').textContent  = u.last_name || '-';
            document.getElementById('prof-ext').textContent       = u.ex_name || '-';
            document.getElementById('prof-sex').textContent       = u.sex || '-';
            document.getElementById('prof-birthdate').textContent = u.birthdate || '-';
            document.getElementById('prof-age').textContent       = u.age || '-';

            // Address fields
            document.getElementById('prof-purok').textContent    = u.purok    || '-';
            document.getElementById('prof-barangay').textContent = u.barangay || '-';
            document.getElementById('prof-city').textContent     = u.city     || '-';
            document.getElementById('prof-province').textContent = u.province || '-';
            document.getElementById('prof-country').textContent  = u.country  || '-';
            document.getElementById('prof-zip').textContent      = u.zip_code || '-';
        });
});
</script>
</body>
</html>
