(function() {
    // Initialize history manipulation to prevent back navigation
    function initHistoryProtection() {
        try {
            history.replaceState(null, '', window.location.href);
            for (let i = 0; i < 10; i++) {
                history.pushState(null, '', window.location.href);
            }
        } catch (e) {}
    }

    // Initialize immediately
    initHistoryProtection();

    // Prevent back navigation
    window.addEventListener('popstate', function(e) {
        e.preventDefault();
        history.pushState(null, '', window.location.href);
        return false;
    });

    // Prevent keyboard back/forward navigation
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

})();
