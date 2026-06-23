let sidebarOpen = true;

function toggleSidebar() {
    sidebarOpen = !sidebarOpen;
    document.getElementById('sidebar').classList.toggle('open', sidebarOpen);
    document.getElementById('main-content').classList.toggle('pushed', sidebarOpen);
}

document.addEventListener('DOMContentLoaded', function() {
    // Open sidebar on page load
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('main-content').classList.add('pushed');

    // Logout Modal Logic
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');
    const confirmLogout = document.getElementById('confirmLogout');

    if (logoutBtn && logoutModal) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            logoutModal.classList.remove('hidden');
            logoutModal.classList.add('flex');
        });
    }

    if (cancelLogout && logoutModal) {
        cancelLogout.addEventListener('click', function() {
            logoutModal.classList.add('hidden');
            logoutModal.classList.remove('flex');
        });
    }

    if (confirmLogout && logoutModal) {
        confirmLogout.addEventListener('click', function() {
            logoutModal.classList.add('flex');
            logoutModal.classList.remove('hidden');
            setTimeout(() => {
                window.location.href = '../../db/db_login.php?logout=1';
            }, 2000);
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    fetch('../../db/db_dashboard.php')
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.status !== 'success') return;

            // Fill summary cards
            document.getElementById('card-total').textContent     = d.cards.total_users;
            document.getElementById('card-total-all').textContent = d.cards.total_all;
            document.getElementById('card-pending').textContent   = d.cards.pending;
            document.getElementById('card-suspended').textContent = d.cards.suspended;
            document.getElementById('card-logins').textContent    = d.cards.logins_today;

            // Line trend chart
            new Chart(document.getElementById('trendChart'), {
                type: 'line',
                data: {
                    labels: d.trend.labels,
                    datasets: [{
                        label: 'Registrations',
                        data: d.trend.data,
                        borderColor: '#7f1d1d',
                        backgroundColor: 'rgba(127,29,29,0.08)',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#7f1d1d',
                        pointRadius: 4,
                        fill: true,
                        tension: 0  // straight line
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#9ca3af', font: { size: 11 } },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { color: '#9ca3af', font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });

            // Bar chart — daily logins
            new Chart(document.getElementById('barChart'), {
                type: 'bar',
                data: {
                    labels: d.bar.labels,
                    datasets: [{
                        label: 'Logins',
                        data: d.bar.data,
                        backgroundColor: [
                            'rgba(254,202,202,0.9)',
                            'rgba(252,165,165,0.9)',
                            'rgba(248,113,113,0.9)',
                            'rgba(220,38,38,0.9)',
                            'rgba(185,28,28,0.9)',
                            'rgba(153,27,27,0.9)',
                            'rgba(127,29,29,0.9)'
                        ],
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#9ca3af', font: { size: 11 } },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { color: '#9ca3af', font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });

            // Donut chart
            new Chart(document.getElementById('donutChart'), {
                type: 'doughnut',
                data: {
                    labels: d.donut.labels,
                    datasets: [{
                        data: d.donut.data,
                        backgroundColor: d.donut.colors,
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '70%',
                    plugins: { legend: { display: false } }
                }
            });

            // Custom donut legend
            var legend = document.getElementById('donut-legend');
            var html = '';
            for (var i = 0; i < d.donut.labels.length; i++) {
                html += '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">'
                      +   '<div style="display:flex;align-items:center;gap:6px;">'
                      +     '<span style="width:10px;height:10px;border-radius:50%;background:' + d.donut.colors[i] + ';display:inline-block;"></span>'
                      +     '<span style="font-size:12px;color:#6b7280;">' + d.donut.labels[i] + '</span>'
                      +   '</div>'
                      +   '<span style="font-size:12px;font-weight:700;color:#111827;">' + d.donut.data[i] + '</span>'
                      + '</div>';
            }
            legend.innerHTML = html;
        });
});