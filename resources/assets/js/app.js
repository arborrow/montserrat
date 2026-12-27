
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import './bootstrap';

// Load legacy jQuery plugins after jQuery is available globally.
async function initializeApplication() {
    await import('bootstrap');
    await import('jquery-ui-bundle');
    await import('flatpickr');
    await import('./main');
}

initializeApplication().catch(error => {
    console.error('Application initialization failed:', error);
});