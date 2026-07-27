 (function() {
            // Initialize history manipulation
            function initHistoryProtection() {
                try {
                    history.replaceState(null, '', window.location.href);
                    for (let i = 0; i < 10; i++) {
                        history.pushState(null, '', window.location.href);
                    }
                } catch (e) {}
            }

            // Session validation
            async function checkSession() {
                try {
                    const response = await fetch('../db/db_login.php?check_session=1');
                    const result = await response.json();
                    if (result.status === 'unauthorized') {
                        window.location.replace('../pages/login.php');
                    }
                } catch (e) {
                    window.location.replace('../pages/login.php');
                }
            }

            // Initialize immediately
            initHistoryProtection();

            // Prevent back navigation
            window.addEventListener('popstate', function(e) {
                e.preventDefault();
                history.pushState(null, '', window.location.href);
                return false;
            });

            // Prevent keyboard navigation
            document.addEventListener('keydown', function(e) {
                if ((e.altKey && (e.keyCode === 37 || e.keyCode === 39)) ||
                    (e.keyCode === 8 && !['INPUT', 'TEXTAREA', 'SELECT'].includes(e.target.tagName))) {
                    e.preventDefault();
                    return false;
                }
            });

            // Handle page cache restore
            window.addEventListener('pageshow', function(e) {
                if (e.persisted) window.location.replace(window.location.href);
            });

            // Session monitoring
            setInterval(checkSession, 10000); // Check every 10 seconds
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) checkSession();
            });

        })();