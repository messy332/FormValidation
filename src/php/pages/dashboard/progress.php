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
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <title>My Progress</title>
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
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">My Progress</h2>
            <p style="color:#6b7280;margin-bottom:24px;">Track your weight over time. Log your weight once per day.</p>

            <!-- Log Weight Card -->
            <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
                <div>
                    <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:2px;">Log Today's Weight</p>
                    <p style="font-size:12px;color:#9ca3af;">One entry per day. Logging again today will update today's record.</p>
                </div>
                <form id="weightForm" style="display:flex;gap:8px;align-items:center;">
                    <input id="weightInput" type="number" step="0.1" min="20" max="300" placeholder="e.g. 68.5"
                        style="width:110px;padding:8px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;"
                        onfocus="this.style.borderColor='#7f1d1d'" onblur="this.style.borderColor='#e5e7eb'">
                    <span style="font-size:13px;color:#6b7280;">kg</span>
                    <button type="submit" style="padding:8px 18px;background:#7f1d1d;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Log</button>
                </form>
            </div>

            <!-- Stats Row -->
            <div id="stats-row" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;display:none;">
                <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;">
                    <p style="font-size:12px;color:#6b7280;margin-bottom:4px;">Current Weight</p>
                    <p id="stat-current" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                </div>
                <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;">
                    <p style="font-size:12px;color:#6b7280;margin-bottom:4px;">Starting Weight</p>
                    <p id="stat-start" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                </div>
                <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;">
                    <p style="font-size:12px;color:#6b7280;margin-bottom:4px;">Change</p>
                    <p id="stat-change" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                </div>
            </div>

            <!-- Chart -->
            <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;">
                <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:4px;">Weight History</p>
                <p style="font-size:12px;color:#9ca3af;margin-bottom:16px;">Last 10 entries (kg)</p>
                <div id="no-data-msg" style="text-align:center;padding:40px 0;color:#9ca3af;font-size:13px;">
                    No weight logs yet. Log your first entry above to start tracking.
                </div>
                <canvas id="weightChart" style="display:none;" height="90"></canvas>
            </div>

            <div id="toast" style="display:none;position:fixed;top:24px;right:24px;color:#fff;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;z-index:9999;box-shadow:0 4px 20px rgba(0,0,0,0.3);"></div>
            <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
        </main>
    </div>
</div>
<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var weightChart = null;

function toast(msg, ok) {
    var t = document.getElementById('toast');
    t.textContent = msg;
    t.style.background = ok ? '#15803d' : '#dc2626';
    t.style.display = 'block';
    setTimeout(function () { t.style.display = 'none'; }, 3000);
}

function load() {
    fetch('../../db/db_member_widgets.php?action=get')
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.status !== 'success') return;
            var w = d.weight;
            if (!w.data || !w.data.length) return;

            // Stats
            var statsRow = document.getElementById('stats-row');
            statsRow.style.display = 'grid';
            var current = w.data[w.data.length - 1];
            var start   = w.data[0];
            var change  = (current - start).toFixed(1);
            document.getElementById('stat-current').textContent = current + ' kg';
            document.getElementById('stat-start').textContent   = start + ' kg';
            var changeEl = document.getElementById('stat-change');
            changeEl.textContent = (change > 0 ? '+' : '') + change + ' kg';
            changeEl.style.color = change > 0 ? '#dc2626' : (change < 0 ? '#15803d' : '#111827');

            // Chart
            document.getElementById('no-data-msg').style.display = 'none';
            var canvas = document.getElementById('weightChart');
            canvas.style.display = 'block';

            if (weightChart) weightChart.destroy();
            weightChart = new Chart(canvas, {
                type: 'line',
                data: {
                    labels: w.labels,
                    datasets: [{
                        label: 'Weight (kg)',
                        data: w.data,
                        borderColor: '#7f1d1d',
                        backgroundColor: 'rgba(127,29,29,0.07)',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#7f1d1d',
                        pointRadius: 5,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            ticks: { color: '#9ca3af', font: { size: 11 }, callback: function(v){ return v + ' kg'; } },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { color: '#9ca3af', font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        });
}

document.getElementById('weightForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var val = parseFloat(document.getElementById('weightInput').value);
    if (!val || val < 20 || val > 300) { toast('Enter a valid weight (20–300 kg)', false); return; }
    fetch('../../db/db_member_widgets.php?action=log_weight', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'weight=' + val
    })
    .then(function (r) { return r.json(); })
    .then(function (d) {
        toast(d.status === 'success' ? 'Weight logged!' : 'Failed to log weight.', d.status === 'success');
        if (d.status === 'success') { document.getElementById('weightInput').value = ''; load(); }
    });
});

load();
</script>
</body>
</html>
