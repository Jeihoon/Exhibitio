document.addEventListener('DOMContentLoaded', () => {
    const details = document.getElementById('exhibitio-event-details');
    if (!details) return;
    const allDay = document.getElementById('exhibitio-event-all_day');
    const times = ['start_time', 'end_time']
        .map(key => document.getElementById('exhibitio-event-' + key + '-field'));
    const updateTimes = () => times.forEach(field => { field.hidden = allDay.checked; });
    allDay.addEventListener('change', updateTimes);
    updateTimes();

    const wp = window.wp;
    if (!wp?.media || !wp.i18n) return;
    const { __ } = wp.i18n;
    for (const button of details.querySelectorAll('[data-event-image]')) {
        const field = document.getElementById(button.dataset.eventImage);
        const status = document.getElementById(field.id + '-selection');
        button.hidden = false;
        button.addEventListener('click', () => {
            const frame = wp.media({
                title: __('Choose an event image', 'exhibitio'),
                button: { text: __('Use this image', 'exhibitio') },
                library: { type: 'image' },
                multiple: false,
            });
            frame.on('select', () => {
                const image = frame.state().get('selection').first();
                if (!image) return;
                field.value = String(image.id);
                status.textContent = image.get('title') || image.get('filename') || '';
                button.focus();
            });
            frame.open();
        });
        field.addEventListener('input', () => { status.textContent = ''; });
    }
});
