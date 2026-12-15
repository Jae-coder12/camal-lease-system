import Swal from 'sweetalert2';
import '../css/sweet-alerts.css';

const commonOptions = {
    heightAuto: false,
    buttonsStyling: false,
    customClass: {
        popup: 'camal-swal-popup',
        title: 'camal-swal-title',
        htmlContainer: 'camal-swal-text',
        confirmButton: 'camal-swal-confirm',
    },
};

export function showSuccess(message, title = 'Success') {
    return Swal.fire({
        ...commonOptions,
        icon: 'success',
        title,
        text: message,
        confirmButtonText: 'Continue',
    });
}

export function showError(message, title = 'Unable to complete') {
    return Swal.fire({
        ...commonOptions,
        icon: 'error',
        title,
        text: message,
        confirmButtonText: 'Close',
    });
}

export function showWarning(message, title = 'Please note') {
    return Swal.fire({
        ...commonOptions,
        icon: 'warning',
        title,
        text: message,
        confirmButtonText: 'Continue',
    });
}

export function showInfo(message, title = 'Information') {
    return Swal.fire({
        ...commonOptions,
        icon: 'info',
        title,
        text: message,
        confirmButtonText: 'Got it',
    });
}

export function confirmAction(message, {
    title = 'Please confirm',
    confirmButtonText = 'Confirm',
    cancelButtonText = 'Cancel',
    destructive = true,
} = {}) {
    return Swal.fire({
        ...commonOptions,
        icon: 'warning',
        title,
        text: message,
        showCancelButton: true,
        confirmButtonText,
        cancelButtonText,
        reverseButtons: true,
        focusCancel: true,
        allowOutsideClick: false,
        customClass: {
            ...commonOptions.customClass,
            confirmButton: destructive ? 'camal-swal-confirm camal-swal-danger' : 'camal-swal-confirm',
            cancelButton: 'camal-swal-cancel',
        },
    });
}

if (!window.CamalAlerts) {
    window.CamalAlerts = Object.freeze({
        showSuccess,
        showError,
        showWarning,
        showInfo,
        confirmAction,
    });

    const pendingConfirmations = new WeakSet();
    const confirmedSubmissions = new WeakSet();
    const submittedForms = new WeakSet();

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-swal-confirm')) return;

        if (submittedForms.has(form)) {
            event.preventDefault();
            return;
        }

        if (confirmedSubmissions.has(form)) {
            confirmedSubmissions.delete(form);
            submittedForms.add(form);
            form.setAttribute('aria-busy', 'true');
            return;
        }

        event.preventDefault();
        if (pendingConfirmations.has(form)) return;

        const submitter = event.submitter;
        pendingConfirmations.add(form);
        confirmAction(form.dataset.swalText || form.dataset.swalConfirm, {
            title: form.dataset.swalTitle || 'Please confirm',
            confirmButtonText: form.dataset.swalConfirmButton || 'Confirm',
            destructive: form.dataset.swalDanger !== 'false',
        }).then((result) => {
            if (!result.isConfirmed || !form.isConnected) return;

            confirmedSubmissions.add(form);
            if (submitter && submitter.form === form) {
                form.requestSubmit(submitter);
            } else {
                form.requestSubmit();
            }
            window.setTimeout(() => confirmedSubmissions.delete(form), 0);
        }).finally(() => {
            pendingConfirmations.delete(form);
        });
    });

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;
        const notification = event.target.closest('[data-swal-info]');
        if (!notification) return;

        showInfo(notification.dataset.swalText || '', notification.dataset.swalTitle || 'Market update');
    });

    async function showPageFeedback() {
        const queue = [];

        document.querySelectorAll('[data-swal-flash]').forEach((element) => {
            const type = element.dataset.swalFlash;
            const message = element.dataset.swalMessage || element.textContent.trim();
            const title = element.dataset.swalTitle;
            element.remove();

            if (!message) return;
            queue.push(() => {
                if (type === 'success') return showSuccess(message, title || 'Success');
                if (type === 'error') return showError(message, title || 'Unable to complete');
                if (type === 'warning') return showWarning(message, title || 'Please note');
                return showInfo(message, title || 'Information');
            });
        });

        const validationSummary = document.querySelector('[data-swal-validation]');
        if (validationSummary) {
            const errors = [...validationSummary.querySelectorAll('li')]
                .map((item) => item.textContent.trim())
                .filter(Boolean);
            if (!errors.length) {
                const message = validationSummary.textContent.trim();
                if (message) errors.push(message);
            }
            validationSummary.remove();
            if (errors.length) {
                queue.push(() => showError(errors.join('\n'), 'Please check the form'));
            }
        }

        for (const show of queue) {
            await show();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', showPageFeedback, { once: true });
    } else {
        showPageFeedback();
    }

}
