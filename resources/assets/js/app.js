/**
 * Initialize Bootstrap 5 and application UI components.
 *
 * Bootstrap 5 does not require jQuery.
 * Flatpickr and Tom Select are initialized in main.js.
 */
async function initializeApplication() {
    const bootstrap = await import('bootstrap/dist/js/bootstrap.bundle.min.js');

    // Initialize Bootstrap tooltips.
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(element => {
        bootstrap.Tooltip.getOrCreateInstance(element);
    });

    // Initialize application-specific UI components.
    await import('./main');
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeApplication, {
        once: true
    });
} else {
    initializeApplication();
}
