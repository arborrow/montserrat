import flatpickr from 'flatpickr';
import TomSelect from 'tom-select';
import 'tom-select/dist/css/tom-select.css';

/**
 * Initialize application UI components.
 *
 * This function can run before or after DOMContentLoaded,
 * which is important because Vite loads this module dynamically.
 */
function initializeUI() {

    /**
     * Searchable multiselect fields.
     *
     * The existing Blade templates use the class "select2".
     * We'll retain that selector until the templates are updated.
     */
    document.querySelectorAll('select.select2').forEach(element => {

        // Prevent duplicate initialization.
        if (element.tomselect) {
            return;
        }

        new TomSelect(element, {
            plugins: {
                remove_button: {
                    title: 'Remove selection'
                }
            },
            create: false,
            hideSelected: true,
            maxItems: null,
            closeAfterSelect: false
        });
    });


    /**
     * Flatpickr date and time controls.
     */
    const dateOptions = {
        altInput: true,
        altFormat: 'F j, Y',
        dateFormat: 'Y-m-d'
    };

    const dateTimeOptions = {
        enableTime: true,
        altInput: true,
        altFormat: 'F j, Y h:i K',
        dateFormat: 'Y-m-d H:i'
    };

    const timeOptions = {
        enableTime: true,
        allowInput: true,
        noCalendar: true,
        altInput: true,
        dateFormat: 'H:i',
        time_24hr: true
    };

    flatpickr('.flatpickr-date', dateOptions);
    flatpickr('.flatpickr-date-time', dateTimeOptions);
    flatpickr('.flatpickr-time', timeOptions);


    /**
     * Retreatant autocomplete.
     *
     * Uses the existing Laravel search/autocomplete endpoint.
     * Searches after three characters and submits the selected
     * person's ID through the existing search form.
     */
    const contactSearch = document.querySelector('#contactSearch');

    if (contactSearch && !contactSearch.tomselect) {

        new TomSelect(contactSearch, {
            valueField: 'id',
            labelField: 'value',
            searchField: ['value'],
            create: false,
            maxItems: 1,
            preload: false,

            shouldLoad(query) {
                return query.trim().length >= 3;
            },

            loadThrottle: 300,

            load(query, callback) {
                const url = new URL(
                    contactSearch.dataset.autocompleteUrl,
                    window.location.origin
                );

                url.searchParams.set('term', query);

                fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(
                                `Autocomplete request failed: ${response.status}`
                            );
                        }

                        return response.json();
                    })
                    .then(results => {
                        callback(results);
                    })
                    .catch(error => {
                        console.error('Autocomplete error:', error);
                        callback();
                    });
            },

            onChange(value) {
                if (!value) {
                    return;
                }

                const selected = this.options[value];

                if (!selected) {
                    return;
                }

                const response = document.querySelector('#response');
                const button = document.querySelector('#btnSearch');

                if (response && button) {
                    response.value = value;
                    button.click();
                }
            }
        });
    }
}


/**
 * Initialize when the DOM is available.
 *
 * Dynamic imports may finish after DOMContentLoaded has fired.
 * Checking readyState prevents the initialization from being missed.
 */
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeUI, {
        once: true
    });
} else {
    initializeUI();
}
