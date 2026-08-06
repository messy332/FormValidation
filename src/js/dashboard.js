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
    const logoutClose = document.getElementById('logoutClose');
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

    if (logoutClose && logoutModal) {
        logoutClose.addEventListener('click', function() {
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
    // Only run dashboard widgets if the summary cards exist on this page
    if (!document.getElementById('card-total')) return;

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

// ── Member dashboard charts & card ─────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    // Only run if member canvas elements exist (non-admin view)
    if (!document.getElementById('memberLineChart')) return;

    fetch('../../db/db_dashboard.php')
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.status !== 'success' || !d.member) return;
            var m = d.member;

            // Fill card stats
            document.getElementById('member-total-logins').textContent = m.total_logins;
            document.getElementById('member-logins-today').textContent = m.logins_today;
            document.getElementById('member-status-badge').textContent = m.status
                ? m.status.charAt(0).toUpperCase() + m.status.slice(1)
                : '-';
            document.getElementById('member-joined').textContent = m.joined
                ? new Date(m.joined).toLocaleDateString('en-US', { month: 'short', year: 'numeric' })
                : '-';

            // Line chart — personal login trend (last 7 days)
            new Chart(document.getElementById('memberLineChart'), {
                type: 'line',
                data: {
                    labels: m.login_trend.labels,
                    datasets: [{
                        label: 'Logins',
                        data: m.login_trend.data,
                        borderColor: '#b91c1c',
                        backgroundColor: 'rgba(185,28,28,0.08)',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#b91c1c',
                        pointRadius: 4,
                        fill: true,
                        tension: 0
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

            // Bar chart — activity type breakdown (last 30 days)
            var barColors = ['#fca5a5','#f87171','#ef4444','#dc2626','#b91c1c','#991b1b','#7f1d1d'];
            new Chart(document.getElementById('memberBarChart'), {
                type: 'bar',
                data: {
                    labels: m.activity_bar.labels.length ? m.activity_bar.labels : ['No activity'],
                    datasets: [{
                        label: 'Count',
                        data: m.activity_bar.data.length ? m.activity_bar.data : [0],
                        backgroundColor: m.activity_bar.labels.map(function (_, i) {
                            return barColors[i % barColors.length];
                        }),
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
        });
});
  function dashboardSearch(q) {
        q = q.trim().toLowerCase();
        document.querySelectorAll('.dash-card').forEach(function(card) {
            if (!q) {
                card.style.opacity = '1';
                card.style.transition = 'opacity 0.2s';
                return;
            }
            // Match against data-search keywords and all text inside the card
            var searchable = (card.dataset.search || '') + ' ' + card.textContent;
            var matches = searchable.toLowerCase().includes(q);
            card.style.opacity = matches ? '1' : '0.25';
            card.style.transition = 'opacity 0.2s';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
    fetch('../../db/db_profile.php?get=1')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') return;
            var u = data.user;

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
            if (document.getElementById('prof-email2')) document.getElementById('prof-email2').textContent = u.email_address || '-';
            var joinedText = u.created_time
                ? new Date(u.created_time).toLocaleDateString('en-PH', {year:'numeric',month:'long',day:'numeric'})
                : '-';
            document.getElementById('prof-joined').textContent = joinedText;
            if (document.getElementById('prof-joined2')) document.getElementById('prof-joined2').textContent = joinedText;

            var statusLabel = u.status === 'blocked' ? 'Suspended' : (u.status ? u.status.charAt(0).toUpperCase() + u.status.slice(1) : '-');
            document.getElementById('prof-status').textContent = statusLabel;
            if (document.getElementById('prof-status2')) document.getElementById('prof-status2').textContent = statusLabel;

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