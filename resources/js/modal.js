document.addEventListener('click', function (e) {
    // open modal
    const openBtn = e.target.closest('[data-modal-open]');
    if (openBtn) {
        const id = openBtn.getAttribute('data-modal-open');
        const modal = document.getElementById(id);
        if (modal) {
            // optional prefill data (JSON string)
            const rawData = openBtn.getAttribute('data-modal-data');
            if (rawData) {
                try {
                    const data = JSON.parse(rawData);
                    Object.keys(data).forEach(k => {
                        const input = modal.querySelector(`[name="${k}"]`);
                        if (input) input.value = data[k];
                    });
                } catch (e) {
                    console.warn('modal prefill json error', e);
                }
            }

            // optional target form action override
            const action = openBtn.getAttribute('data-modal-action');
            if (action) {
                const form = modal.querySelector('form');
                if (form) form.action = action;
            }

            modal.classList.remove('hidden');
            const panel = modal.querySelector('[data-modal-panel]');
            const backdrop = modal.querySelector('[data-modal-backdrop]') || modal.querySelector('[data-modal-backdrop]');
            // open classes
            panel.classList.remove('closing');
            panel.classList.add('open');
            if (backdrop) backdrop.classList.add('open');
            // focus first input
            const focusable = modal.querySelector('input, button, textarea, select, [tabindex]:not([tabindex="-1"])');
            if (focusable) focusable.focus();
        }
        return;
    }

    // close modal
    const closeBtn = e.target.closest('[data-modal-close]');
    if (closeBtn) {
        const modal = closeBtn.closest('[role="dialog"]') || closeBtn.closest('[id]');
        if (modal) closeModalElement(modal);
    }

    // click backdrop closes
    if (e.target.matches('[data-modal-backdrop]')) {
        const modal = e.target.closest('[role="dialog"]');
        if (modal) closeModalElement(modal);
    }
});

function closeModalElement(modal) {
    const panel = modal.querySelector('[data-modal-panel]');
    const backdrop = modal.querySelector('[data-modal-backdrop]');
    if (panel) {
        panel.classList.remove('open');
        panel.classList.add('closing');
    }
    if (backdrop) backdrop.classList.remove('open');
    setTimeout(() => modal.classList.add('hidden'), 220);
}

// close on escape
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('[role="dialog"]:not(.hidden)').forEach(m => closeModalElement(m));
    }
});
