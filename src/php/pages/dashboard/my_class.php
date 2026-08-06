<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
header('Cache-Control: no-cache, no-store, must-revalidate');
$username = htmlspecialchars($_SESSION['username'] ?? 'User');
$role     = $_SESSION['user_role'] ?? 'user';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>My Class</title>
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
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php'; ?>
        </aside>
        <main id="main-content" style="padding-bottom:0;">
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">My Class</h2>
            <p style="color:#6b7280;margin-bottom:24px;">Your enrolled class and available classes to book.</p>

            <!-- Available Classes -->
            <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:16px;">Available Classes</p>
            <div id="classes-list"><p style="color:#9ca3af;font-size:13px;">Loading...</p></div>

            <div id="toast" style="display:none;position:fixed;top:24px;right:24px;color:#fff;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;z-index:9999;box-shadow:0 4px 20px rgba(0,0,0,0.3);"></div>

            <!-- Unenroll Confirm Modal -->
            <div id="unenrollModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;padding:20px;">
                <div style="background:#f8fafc;border-radius:12px;max-width:520px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,.18);overflow:hidden;border:2px solid #7f1d1d;">
                    <div style="background:#7f1d1d;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;border-radius:10px 10px 0 0;">
                        <span style="color:#fff;font-weight:700;font-size:15px;letter-spacing:.08em;text-transform:uppercase;">Remove Booking</span>
                        <button onclick="closeUnenrollModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
                    </div>
                    <div style="padding:24px 22px 20px;text-align:center;">
                        <div style="width:72px;height:72px;border-radius:50%;background:#fff;border:2px solid rgba(185,28,28,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#b91c1c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18" /><path d="M8 6v14c0 .55.45 1 1 1h6c.55 0 1-.45 1-1V6" /><path d="M10 11v6" /><path d="M14 11v6" /><path d="M9 6V4h6v2" /></svg>
                        </div>
                        <h3 style="margin:0 0 8px;font-size:18px;font-weight:700;color:#111827;">Unenroll from class?</h3>
                        <p id="unenrollMsg" style="margin:0 0 20px;font-size:14px;color:#6b7280;line-height:1.6;">Are you sure you want to unenroll from this class?</p>
                        <div style="display:flex;gap:12px;justify-content:center;">
                            <button onclick="closeUnenrollModal()" style="flex:1;max-width:220px;padding:12px 16px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;">Cancel</button>
                            <button id="unenrollConfirmBtn" onclick="executeUnenroll()" style="flex:1;max-width:220px;padding:12px 16px;background:#b91c1c;color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;">Yes, Unenroll</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
        </main>
    </div>
</div>
<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
(function () {
    function toast(msg, ok) {
        var t = document.getElementById('toast');
        t.textContent = msg;
        t.style.background = ok ? '#15803d' : '#dc2626';
        t.style.display = 'block';
        setTimeout(function () { t.style.display = 'none'; }, 3000);
    }

    function formatTime(t) {
        if (!t) return '';
        var p = t.split(':'), h = parseInt(p[0]), m = p[1];
        var ap = h >= 12 ? 'PM' : 'AM';
        return (h % 12 || 12) + ':' + m + ' ' + ap;
    }

    function load() {
        fetch('../../db/db_member_widgets.php?action=get')
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.status !== 'success') return;
                renderClasses(d.all_classes, d.enrolled_classes || []);
            });
    }

    function renderClasses(list, enrolledList) {
        var el = document.getElementById('classes-list');
        if (!list || !list.length) {
            el.innerHTML = '<p style="color:#9ca3af;font-size:13px;">No classes available at the moment.</p>';
            return;
        }
        var enrolledIds = enrolledList.map(function (e) { return String(e.id); });
        var html = '<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px;">';
        list.forEach(function (c) {
            var isEnrolled = enrolledIds.indexOf(String(c.id)) !== -1;
            var slots = c.max_slots - c.enrolled_count;
            html +=
                '<div style="border:1px solid ' + (isEnrolled ? '#bbf7d0' : '#e5e7eb') + ';border-radius:10px;padding:16px;background:' + (isEnrolled ? '#f0fdf4' : '#fff') + ';">' +
                    '<p style="font-size:15px;font-weight:700;color:#111827;margin-bottom:4px;">' + c.class_name + '</p>' +
                    '<p style="font-size:12px;color:#6b7280;">Coach: ' + c.coach_name + '</p>' +
                    '<p style="font-size:12px;color:#6b7280;">Every ' + c.schedule_day + '</p>' +
                    '<p style="font-size:12px;color:#6b7280;">' + formatTime(c.schedule_time) + ' &ndash; ' + formatTime(c.schedule_end_time) + '</p>' +
                    (c.description ? '<p style="font-size:12px;color:#9ca3af;margin-bottom:10px;">' + c.description + '</p>' : '<div style="margin-bottom:10px;"></div>') +
                    '<div style="display:flex;align-items:center;justify-content:space-between;">' +
                        '<span style="font-size:11px;color:#9ca3af;">' + slots + ' slot' + (slots !== 1 ? 's' : '') + ' left</span>' +
                                        (isEnrolled
                                            ? '<button onclick="openUnenrollModal(' + c.id + ', ' + JSON.stringify(c.class_name) + ')" style="padding:5px 14px;background:#fff;color:#dc2626;border:1px solid #dc2626;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">Unenroll</button>'
                            : (slots > 0
                                ? '<button onclick="enroll(' + c.id + ')" style="padding:5px 14px;background:#7f1d1d;color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">Book</button>'
                                : '<span style="padding:5px 14px;background:#fef2f2;color:#dc2626;border-radius:8px;font-size:12px;">Full</span>'
                            )
                        ) +
                    '</div>' +
                '</div>';
        });
        html += '</div>';
        el.innerHTML = html;
    }

    window.enroll = function (classId) {
        fetch('../../db/db_member_widgets.php?action=enroll', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'class_id=' + classId
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            toast(d.message || (d.status === 'success' ? 'Enrolled successfully!' : 'Something went wrong.'), d.status === 'success');
            if (d.status === 'success') load();
        });
    };

    var pendingUnenroll = null;
    function openUnenrollModal(classId, className) {
        pendingUnenroll = classId;
        var modal = document.getElementById('unenrollModal');
        if (!modal) return;
        var msg = document.getElementById('unenrollMsg');
        if (msg) msg.textContent = 'Move "' + (className || '') + '" to unenrolled? You can re-book it later.';
        modal.style.display = 'flex';
    }
    function closeUnenrollModal() {
        var modal = document.getElementById('unenrollModal');
        if (modal) modal.style.display = 'none';
        pendingUnenroll = null;
    }
    function executeUnenroll() {
        if (!pendingUnenroll) return;
        var classId = pendingUnenroll;
        pendingUnenroll = null;
        closeUnenrollModal();
        fetch('../../db/db_member_widgets.php?action=unenroll', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'class_id=' + classId
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            toast(d.message || (d.status === 'success' ? 'Unenrolled.' : 'Something went wrong.'), d.status === 'success');
            if (d.status === 'success') load();
        });
    }
    window.openUnenrollModal = openUnenrollModal;
    window.closeUnenrollModal = closeUnenrollModal;
    window.executeUnenroll = executeUnenroll;

    load();
})();
</script>
</body>
</html>
