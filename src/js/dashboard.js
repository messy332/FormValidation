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
