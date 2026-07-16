<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
header('Cache-Control: no-cache, no-store, must-revalidate');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Payment Status</title>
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
        <main id="main-content">
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">Payment Status</h2>
            <p style="color:#6b7280;margin-bottom:24px;">Your current membership payment status.</p>

            <!-- Status Card -->
            <div id="payment-card" style="background:#fff;border-radius:12px;padding:24px;border:1px solid #e5e7eb;margin-bottom:24px;max-width:480px;">
                <p style="color:#9ca3af;font-size:13px;">Loading...</p>
            </div>

            <!-- Payment History -->
            <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;">
                <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:16px;">Payment History</p>
                <div id="payment-history"><p style="color:#9ca3af;font-size:13px;">Loading...</p></div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
        </main>
    </div>
</div>
<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
(function () {
    function formatDate(d) {
        if (!d) return '-';
        return new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    fetch('../../db/db_member_widgets.php?action=get')
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.status !== 'success') return;
            renderCard(d.payment);
            renderHistory(d.all_payments);
        });

    function renderCard(p) {
        var el = document.getElementById('payment-card');
        if (!p) {
            el.innerHTML =
                '<div style="text-align:center;padding:20px 0;">' +
                    '<p style="font-size:32px;margin-bottom:8px;">💳</p>' +
                    '<p style="font-size:15px;font-weight:700;color:#111827;margin-bottom:4px;">No payment record</p>' +
                    '<p style="font-size:13px;color:#9ca3af;">Your coach hasn\'t added a payment record yet.</p>' +
                '</div>';
            return;
        }
        var colors = { paid: { bg: '#dcfce7', text: '#15803d' }, unpaid: { bg: '#fef9c3', text: '#a16207' }, overdue: { bg: '#fef2f2', text: '#dc2626' } };
        var c = colors[p.status] || colors.unpaid;
        var icon = p.status === 'paid' ? '✅' : (p.status === 'overdue' ? '⚠️' : '🕐');
        el.innerHTML =
            '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">' +
                '<p style="font-size:16px;font-weight:700;color:#111827;">' + (p.plan_name || 'Membership') + '</p>' +
                '<span style="padding:5px 14px;background:' + c.bg + ';color:' + c.text + ';border-radius:999px;font-size:13px;font-weight:700;">' +
                    icon + ' ' + p.status.charAt(0).toUpperCase() + p.status.slice(1) +
                '</span>' +
            '</div>' +
            '<div style="display:flex;flex-direction:column;gap:10px;">' +
                '<div style="display:flex;justify-content:space-between;font-size:13px;">' +
                    '<span style="color:#6b7280;">Amount</span>' +
                    '<span style="font-weight:600;color:#111827;">₱' + parseFloat(p.amount).toFixed(2) + '</span>' +
                '</div>' +
                '<div style="display:flex;justify-content:space-between;font-size:13px;">' +
                    '<span style="color:#6b7280;">Due Date</span>' +
                    '<span style="font-weight:600;color:' + (p.status === 'overdue' ? '#dc2626' : '#111827') + ';">' + formatDate(p.due_date) + '</span>' +
                '</div>' +
                (p.paid_at ?
                '<div style="display:flex;justify-content:space-between;font-size:13px;">' +
                    '<span style="color:#6b7280;">Paid On</span>' +
                    '<span style="font-weight:600;color:#15803d;">' + formatDate(p.paid_at) + '</span>' +
                '</div>' : '') +
            '</div>';
    }

    function renderHistory(list) {
        var el = document.getElementById('payment-history');
        if (!list || !list.length) {
            el.innerHTML = '<p style="color:#9ca3af;font-size:13px;">No payment history yet.</p>';
            return;
        }
        var colors = { paid: { bg: '#dcfce7', text: '#15803d' }, unpaid: { bg: '#fef9c3', text: '#a16207' }, overdue: { bg: '#fef2f2', text: '#dc2626' } };
        var html = '<table style="width:100%;border-collapse:collapse;font-size:13px;">' +
            '<thead><tr style="border-bottom:1px solid #e5e7eb;">' +
                '<th style="text-align:left;padding:8px 0;color:#6b7280;font-weight:600;">Plan</th>' +
                '<th style="text-align:left;padding:8px 0;color:#6b7280;font-weight:600;">Amount</th>' +
                '<th style="text-align:left;padding:8px 0;color:#6b7280;font-weight:600;">Due</th>' +
                '<th style="text-align:left;padding:8px 0;color:#6b7280;font-weight:600;">Status</th>' +
            '</tr></thead><tbody>';
        list.forEach(function (p) {
            var c = colors[p.status] || colors.unpaid;
            html +=
                '<tr style="border-bottom:1px solid #f3f4f6;">' +
                    '<td style="padding:10px 0;color:#111827;font-weight:500;">' + (p.plan_name || '-') + '</td>' +
                    '<td style="padding:10px 0;color:#111827;">₱' + parseFloat(p.amount).toFixed(2) + '</td>' +
                    '<td style="padding:10px 0;color:#6b7280;">' + formatDate(p.due_date) + '</td>' +
                    '<td style="padding:10px 0;">' +
                        '<span style="padding:3px 10px;background:' + c.bg + ';color:' + c.text + ';border-radius:999px;font-size:11px;font-weight:600;">' +
                            p.status.charAt(0).toUpperCase() + p.status.slice(1) +
                        '</span>' +
                    '</td>' +
                '</tr>';
        });
        html += '</tbody></table>';
        el.innerHTML = html;
    }
})();
</script>
</body>
</html>
