document.addEventListener('DOMContentLoaded', () => {
    const rows = document.getElementById('book-link-rows');
    const add = document.getElementById('book-add-link');
    const template = document.getElementById('book-link-template');
    const count = document.getElementById('book-link-count');
    if (rows && add && template && count) {
        add.addEventListener('click', () => {
            rows.appendChild(template.content.cloneNode(true));
            count.value = rows.children.length;
            rows.lastElementChild.querySelector('input').focus();
        });
        rows.addEventListener('click', event => {
            const button = event.target.closest('.book-remove');
            if (!button) return;
            button.closest('.book-link-row').remove();
            count.value = rows.children.length;
            add.focus();
        });
    }

    const select = document.getElementById('book-select-pdf');
    const remove = document.getElementById('book-remove-pdf');
    const field = document.getElementById('book-pdf');
    const selection = document.getElementById('book-pdf-selection');
    if (!select || !remove || !field || !selection || !window.wp?.media) return;

    let frame;
    select.addEventListener('click', () => {
        if (!frame) {
            frame = window.wp.media({
                title: select.dataset.title,
                button: { text: select.dataset.select },
                library: { type: 'application/pdf' },
                multiple: false,
            });
            frame.on('select', () => {
                const item = frame.state().get('selection').first();
                if (!item) return;
                field.value = item.id;
                selection.textContent = item.get('title') || item.get('filename');
                remove.hidden = false;
            });
        }
        frame.open();
    });

    remove.addEventListener('click', () => {
        field.value = '';
        selection.textContent = '';
        remove.hidden = true;
        select.focus();
    });
});
