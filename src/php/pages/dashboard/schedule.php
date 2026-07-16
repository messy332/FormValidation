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
    <title>My Schedule</title>
    <style>
        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }
        .cal-day-header {
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            color: #9ca3af;
            padding: 6px 0 10px;
            letter-spacing: .05em;
        }
        .cal-cell {
            min-height: 64px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            padding: 6px;
            position: relative;
            background: #fff;
            cursor: default;
            transition: box-shadow .15s;
        }
        .cal-cell.other-month { background: #f9fafb; }
        .cal-cell.today { border: 2px solid #7f1d1d; }
        .cal-cell.has-class {
            background: #7f1d1d;
            border-color: #7f1d1d;
            cursor: pointer;
        }
        .cal-cell.has-class:hover { box-shadow: 0 4px 14px rgba(127,29,29,.35); }
        .cal-cell.today.has-class { border: 2px solid #fca5a5; }
        .cal-num {
            font-size: 14px;
            font-weight: 700;
            color: #111827;
        }
        .cal-cell.other-month .cal-num { color: #d1d5db; }
        .cal-cell.has-class .cal-num { color: #fff; }
        .cal-dot {
            display: inline-block;
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #fca5a5;
            margin-top: 6px;
        }
        .cal-label {
            font-size: 9px;
            font-weight: 700;
            color: #fca5a5;
            margin-top: 4px;
            line-height: 1.2;
        }

        /* Popup */
        #cal-popup {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,.45);
        }
        #cal-popup.open { display: flex; }
        #cal-popup-box {
            background: #fff;
            border-radius: 16px;
            padding: 28px 28px 24px;
            min-width: 300px;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            position: relative;
        }
        #cal-popup-close {
            position: absolute;
            top: 14px; right: 16px;
            background: none; border: none;
            font-size: 20px; cursor: pointer;
            color: #9ca3af;
            line-height: 1;
        }
        #cal-popup-close:hover { color: #111; }
    </style>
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
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">My Schedule</h2>
            <p style="color:#6b7280;margin-bottom:24px;">Your class sessions this month.</p>

            <!-- Calendar -->
            <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;margin-bottom:24px;">
                <!-- Calendar header: month nav -->
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                    <button id="cal-prev" style="background:none;border:1px solid #e5e7eb;border-radius:8px;width:32px;height:32px;cursor:pointer;font-size:16px;color:#374151;display:flex;align-items:center;justify-content:center;">&#8249;</button>
                    <span id="cal-month-label" style="font-size:15px;font-weight:700;color:#111827;"></span>
                    <button id="cal-next" style="background:none;border:1px solid #e5e7eb;border-radius:8px;width:32px;height:32px;cursor:pointer;font-size:16px;color:#374151;display:flex;align-items:center;justify-content:center;">&#8250;</button>
                </div>
                <!-- Day headers -->
                <div class="cal-grid" id="cal-headers"></div>
                <!-- Day cells -->
                <div class="cal-grid" id="cal-body" style="margin-top:4px;"></div>
                <!-- Legend -->
                <div style="display:flex;gap:16px;margin-top:14px;padding-top:12px;border-top:1px solid #f3f4f6;flex-wrap:wrap;">
                    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#6b7280;">
                        <span style="width:14px;height:14px;border-radius:4px;background:#7f1d1d;display:inline-block;"></span> Class day
                    </div>
                    <div id="legend-today" style="display:flex;align-items:center;gap:6px;font-size:12px;color:#6b7280;cursor:pointer;" title="Go to today">
                        <span style="width:14px;height:14px;border-radius:4px;border:2px solid #7f1d1d;display:inline-block;"></span> Today
                    </div>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
        </main>
    </div>
</div>

<!-- Session popup -->
<div id="cal-popup">
    <div id="cal-popup-box">
        <button id="cal-popup-close" aria-label="Close">&times;</button>
        <p id="pop-date" style="font-size:12px;font-weight:600;color:#9ca3af;margin-bottom:8px;"></p>
        <p id="pop-title" style="font-size:18px;font-weight:700;color:#111827;margin-bottom:4px;"></p>
        <p id="pop-time" style="font-size:13px;color:#7f1d1d;font-weight:600;margin-bottom:12px;"></p>
        <div style="background:#fef2f2;border-radius:8px;padding:10px 14px;">
            <p id="pop-instructor" style="font-size:13px;color:#374151;white-space:pre-line;"></p>
        </div>
        <span style="display:inline-block;margin-top:14px;padding:5px 14px;background:#7f1d1d;color:#fff;border-radius:999px;font-size:12px;font-weight:600;">Scheduled</span>
    </div>
</div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
(function () {
    var DAYS = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    var MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];

    var today = new Date();
    var viewYear = today.getFullYear();
    var viewMonth = today.getMonth();

    var enrolledClasses = []; // array of enrolled class objects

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
                enrolledClasses = d.enrolled_classes || (d.enrolled_class ? [d.enrolled_class] : []);
                buildCalendar();
            });
    }

    /* -------- CALENDAR -------- */
    function buildCalendar() {
        var hEl = document.getElementById('cal-headers');
        hEl.innerHTML = DAYS.map(function (d) {
            return '<div class="cal-day-header">' + d.substring(0, 3).toUpperCase() + '</div>';
        }).join('');

        renderMonth();

        document.getElementById('cal-prev').addEventListener('click', function () {
            viewMonth--; if (viewMonth < 0) { viewMonth = 11; viewYear--; } renderMonth();
        });
        document.getElementById('cal-next').addEventListener('click', function () {
            viewMonth++; if (viewMonth > 11) { viewMonth = 0; viewYear++; } renderMonth();
        });
        document.getElementById('legend-today').addEventListener('click', function () {
            viewYear = today.getFullYear(); viewMonth = today.getMonth(); renderMonth();
        });
    }

    function renderMonth() {
        document.getElementById('cal-month-label').textContent = MONTHS[viewMonth] + ' ' + viewYear;

        // Build a map: weekday index -> [class, class, ...]
        var dayMap = {};
        enrolledClasses.forEach(function (cls) {
            var idx = DAYS.indexOf(cls.schedule_day);
            if (idx === -1) return;
            if (!dayMap[idx]) dayMap[idx] = [];
            dayMap[idx].push(cls);
        });

        var firstDay = new Date(viewYear, viewMonth, 1).getDay();
        var daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
        var daysInPrevMonth = new Date(viewYear, viewMonth, 0).getDate();
        var cells = [];

        for (var i = firstDay - 1; i >= 0; i--)
            cells.push({ day: daysInPrevMonth - i, cur: false, date: new Date(viewYear, viewMonth - 1, daysInPrevMonth - i) });
        for (var d = 1; d <= daysInMonth; d++)
            cells.push({ day: d, cur: true, date: new Date(viewYear, viewMonth, d) });
        for (var n = 1; n <= 42 - cells.length; n++)
            cells.push({ day: n, cur: false, date: new Date(viewYear, viewMonth + 1, n) });

        var html = '';
        cells.forEach(function (cell) {
            var isToday = cell.cur &&
                cell.date.getFullYear() === today.getFullYear() &&
                cell.date.getMonth() === today.getMonth() &&
                cell.date.getDate() === today.getDate();

            var cellDayIdx = cell.date.getDay();
            var classesOnDay = cell.cur && dayMap[cellDayIdx] ? dayMap[cellDayIdx] : [];
            var isClass = classesOnDay.length > 0;

            var cls = 'cal-cell';
            if (!cell.cur) cls += ' other-month';
            if (isToday) cls += ' today';
            if (isClass) cls += ' has-class';

            var dateStr = isClass ? cell.date.toLocaleDateString('en-US', { weekday:'long', month:'long', day:'numeric', year:'numeric' }) : '';

            // Stack multiple class labels inside the cell
            var labelsHtml = '';
            if (isClass) {
                classesOnDay.forEach(function (c) {
                    labelsHtml += '<div class="cal-label">' + c.class_name + '</div>';
                });
            }

            html += '<div class="' + cls + '" ' +
                (isClass ? 'data-day="' + cellDayIdx + '" data-date="' + dateStr + '" role="button" tabindex="0"' : '') + '>' +
                '<span class="cal-num">' + cell.day + '</span>' +
                (isClass ? '<div class="cal-dot"></div>' + labelsHtml : '') +
            '</div>';
        });

        var body = document.getElementById('cal-body');
        body.innerHTML = html;

        body.querySelectorAll('.has-class').forEach(function (el) {
            el.addEventListener('click', function () { openPopup(el); });
            el.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') openPopup(el); });
        });
    }

    /* -------- POPUP -------- */
    function openPopup(el) {
        var dayIdx = parseInt(el.getAttribute('data-day'));
        var classes = enrolledClasses.filter(function (c) { return DAYS.indexOf(c.schedule_day) === dayIdx; });
        var popup = document.getElementById('cal-popup');
        document.getElementById('pop-date').textContent = el.getAttribute('data-date');

        if (classes.length === 1) {
            var c = classes[0];
            document.getElementById('pop-title').textContent = c.class_name;
            document.getElementById('pop-time').textContent = formatTime(c.schedule_time) + (c.schedule_end_time ? ' \u2013 ' + formatTime(c.schedule_end_time) : '');
            document.getElementById('pop-instructor').textContent = c.coach_name ? 'Coach: ' + c.coach_name : '';
        } else {
            // Multiple classes on same day
            document.getElementById('pop-title').textContent = classes.length + ' classes this day';
            document.getElementById('pop-time').textContent = '';
            document.getElementById('pop-instructor').textContent = classes.map(function (c) {
                return c.class_name + ' (' + formatTime(c.schedule_time) + (c.schedule_end_time ? '\u2013' + formatTime(c.schedule_end_time) : '') + ')';
            }).join('\n');
        }
        popup.classList.add('open');
    }

    document.getElementById('cal-popup-close').addEventListener('click', function () {
        document.getElementById('cal-popup').classList.remove('open');
    });
    document.getElementById('cal-popup').addEventListener('click', function (e) {
        if (e.target === this) this.classList.remove('open');
    });

    load();
})();
</script>
</body>
</html>
