import '../css/app.css';
import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Sortable = Sortable;

// ── Service Worker Registration ─────────────────────────────────────────────
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {
            // SW registration failed (non-blocking)
        });
    });
}

// ── Offline Detection ───────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const indicator = document.getElementById('offline-indicator');
    if (!indicator) return;

    function updateOnlineStatus() {
        if (navigator.onLine) {
            indicator.classList.add('hidden');
        } else {
            indicator.classList.remove('hidden');
        }
    }

    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();
});

Alpine.start();
