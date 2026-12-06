document.querySelectorAll('[data-event-schedule]').forEach((schedule) => {
    const unconfirmed = schedule.querySelector('[data-event-unconfirmed]');
    const start = schedule.querySelector('[data-event-start]');
    const end = schedule.querySelector('[data-event-end]');
    const endInput = end.querySelector('input');
    const sync = () => {
        if (unconfirmed.checked && start.type !== 'date') {
            const date = start.value.split('T')[0];
            start.type = 'date';
            start.value = date;
        } else if (!unconfirmed.checked && start.type === 'date') {
            start.type = 'datetime-local';
        }
        end.hidden = unconfirmed.checked;
        endInput.disabled = unconfirmed.checked;
    };
    unconfirmed.addEventListener('change', sync);
    sync();
});
