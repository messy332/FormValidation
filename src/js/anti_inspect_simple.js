// Simple Anti-Inspect / DevTools Guard (site-wide)
// Note: This cannot truly prevent DevTools, but it blocks common shortcuts
// and locks the page with an overlay when DevTools is suspected to be open.
(function () {
  const OVERLAY_ID = 'anti-inspect-overlay';
  let isBlocked = false;

  function overlay() {
    let el = document.getElementById(OVERLAY_ID);
    if (!el) {
      el = document.createElement('div');
      el.id = OVERLAY_ID;
      el.setAttribute('aria-hidden', 'true');
      el.style.cssText = [
        'position:fixed', 'inset:0', 'z-index:2147483647',
        'background:rgba(255,255,255,0.6)', 'backdrop-filter:blur(2px)',
        'cursor:not-allowed', 'display:none'
      ].join(';');
      document.documentElement.appendChild(el);
    }
    return el;
  }

  function startBlock() {
    if (isBlocked) return;
    isBlocked = true;
    const ov = overlay();
    ov.style.display = 'block';
    ov.style.pointerEvents = 'auto';

    // Swallow user interactions (capture phase)
    const blocker = (e) => { if (isBlocked) { e.preventDefault(); e.stopPropagation(); } };
    document.addEventListener('contextmenu', blocker, true);
    document.addEventListener('click', blocker, true);
    document.addEventListener('mousedown', blocker, true);
    document.addEventListener('mouseup', blocker, true);
    document.addEventListener('keydown', blocker, true);
    document.addEventListener('keyup', blocker, true);
    document.addEventListener('focusin', blocker, true);
    window.__ai_blocker = blocker;
  }

  // Shortcut and context menu blockers (always on)
  document.addEventListener('contextmenu', (e) => e.preventDefault(), true);
  document.addEventListener('keydown', (e) => {
    // F12
    if (e.keyCode === 123) return void (e.preventDefault(), e.stopPropagation());
    // Ctrl/Cmd+Shift+I/J/C/K/U
    const k = e.key && e.key.toUpperCase();
    if ((e.ctrlKey || e.metaKey) && e.shiftKey && ['I','J','C','K','U'].includes(k)) {
      return void (e.preventDefault(), e.stopPropagation());
    }
    // Ctrl/Cmd+U (view source), Ctrl/Cmd+S (save)
    if ((e.ctrlKey || e.metaKey) && ['U','S'].includes(k)) {
      return void (e.preventDefault(), e.stopPropagation());
    }
  }, true);

  // Heuristic DevTools detection (size delta only for simplicity)
  function devtoolsLikelyOpen() {
    const T = 120; // px delta threshold
    const w = Math.abs((window.outerWidth||0) - (window.innerWidth||0));
    const h = Math.abs((window.outerHeight||0) - (window.innerHeight||0));
    return (w > T || h > T);
  }

  function check() { if (devtoolsLikelyOpen()) startBlock(); }

  // Periodic + on resize/focus
  setInterval(check, 1000);
  window.addEventListener('resize', check, true);
  window.addEventListener('focus', check, true);
})();
