<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
requireSetupComplete($pdo_conn);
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
        <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
        <div id="page-body">
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>
            <main id="main-content">
                <h2 class="page-title">My Profile</h2>
                <p class="page-subtitle">View and manage your personal information.</p>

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
</body>

</html>