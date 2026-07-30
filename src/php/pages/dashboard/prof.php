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
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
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

                <div style="display:grid;grid-template-columns:1fr;gap:20px;margin-bottom:24px;">
                    <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;padding:20px;">
                        <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
                            <div id="prof-avatar" style="width:72px;height:72px;border-radius:50%;background:#7f1d1d;color:#fff;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;">-</div>
                            <div style="min-width:0;">
                                <div id="prof-name" style="font-size:18px;font-weight:700;color:#111827;">-</div>
                                <div id="prof-uname" style="color:#6b7280;font-size:13px;margin-top:4px;">-</div>
                                <div id="prof-role-badge" style="display:inline-flex;align-items:center;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:700;margin-top:12px;background:#f3f4f6;color:#374151;">Member</div>
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:20px;">
                            <div>
                                <div style="font-size:12px;color:#6b7280;">Email</div>
                                <div id="prof-email" style="font-size:14px;font-weight:600;color:#111827;min-height:22px;">-</div>
                            </div>
                            <div>
                                <div style="font-size:12px;color:#6b7280;">Joined</div>
                                <div id="prof-joined" style="font-size:14px;font-weight:600;color:#111827;min-height:22px;">-</div>
                            </div>
                            <div>
                                <div style="font-size:12px;color:#6b7280;">Status</div>
                                <div id="prof-status" style="font-size:14px;font-weight:600;color:#111827;min-height:22px;">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Information table -->
                <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;margin-bottom:16px;">
                    <div style="padding:20px;">
                        <h3 style="margin:0 0 20px;font-size:16px;font-weight:700;color:#111827;">
                            Personal Information
                        </h3>

                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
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
                                ['Email', 'prof-email'],
                                ['Joined', 'prof-joined'],
                                ['Status', 'prof-status'],
                            ];

                            foreach ($fields as $field):
                            ?>
                                <div>
                                    <label style="display:block;font-size:12px;color:#6b7280;font-weight:600;margin-bottom:6px;">
                                        <?php echo $field[0]; ?>
                                    </label>
                                    <div id="<?php echo $field[1]; ?>" style="border-bottom:1px solid #d1d5db;padding:6px 0;font-size:14px;font-weight:600;color:#111827;min-height:22px;">-
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Address table -->
                <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;margin-bottom:24px;">
                    <div style="padding:20px;">
                        <h3 style="margin:0 0 20px;font-size:16px;font-weight:700;color:#111827;">
                            Address
                        </h3>

                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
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
                                    <label style="display:block;font-size:12px;color:#6b7280;font-weight:600;margin-bottom:6px;">
                                        <?php echo $field[0]; ?>
                                    </label>
                                    <div id="<?php echo $field[1]; ?>" style="border-bottom:1px solid #d1d5db;padding:6px 0;font-size:14px;font-weight:600;color:#111827;min-height:22px;">-
                                    </div>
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
</body>

</html>