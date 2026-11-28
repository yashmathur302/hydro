/**
 * Product page: "Enquire Now" opens the enquiry form in a modal dialog.
 * The dialog reopens after a submit (data-open-on-load) to show the result
 * or the errors. Without JavaScript the button links to the Contact page.
 */
export function initEnquiryDialog() {
    const dialog = document.querySelector('[data-enquiry-dialog]');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const open = () => {
        dialog.showModal();
        const firstInvalid = dialog.querySelector('[aria-invalid="true"]');
        (firstInvalid ?? dialog.querySelector('input:not([type="hidden"]):not([tabindex="-1"])'))?.focus();
    };

    document.querySelectorAll('[data-enquiry-open]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            open();
        });
    });

    dialog.querySelector('[data-enquiry-close]')?.addEventListener('click', () => dialog.close());

    // Clicking the dimmed backdrop closes the dialog.
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    if ('openOnLoad' in dialog.dataset) {
        open();
    }
}
