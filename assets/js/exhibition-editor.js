document.addEventListener('DOMContentLoaded', () => {
    const box = document.getElementById('exhibitio-exhibition-details');
    if (!box) return;

    const field = key => document.getElementById('exhibitio-exhibition-' + key);
    const type = field('type');
    const closing = field('closing_date-field');
    const idsFrom = input => input.value.split(',').map(value => value.trim()).filter(Boolean);
    const appendIds = (input, ids) => {
        input.value = [...new Set([...idsFrom(input), ...ids.map(String)])].join(', ');
    };

    function updateSchedule() {
        closing.hidden = type.value === 'permanent';
    }
    type.addEventListener('change', updateSchedule);
    updateSchedule();

    const wp = window.wp;
    if (!wp?.i18n) return;
    const { __ } = wp.i18n;

    if (wp.media) {
        for (const [key, multiple] of [['banner', false], ['gallery', true]]) {
            const button = field('choose-' + key);
            button.hidden = false;
            button.addEventListener('click', () => {
                const frame = wp.media({
                    title: multiple ? __('Choose gallery images', 'exhibitio') : __('Choose an exhibition banner', 'exhibitio'),
                    library: { type: 'image' },
                    multiple,
                    button: { text: __('Use selected images', 'exhibitio') },
                });
                frame.on('select', () => {
                    const ids = frame.state().get('selection').pluck('id');
                    if (!ids.length) return;
                    if (multiple) {
                        appendIds(field(key), ids);
                    } else {
                        field(key).value = String(ids[0]);
                    }
                    field(key).focus();
                });
                frame.open();
            });
        }
    }

    if (!wp.apiFetch) return;
    const region = field('relationship');
    const relationshipType = field('related-type');
    const search = field('related-search');
    const results = field('search-results');
    const controls = field('search-controls');
    const status = field('editor-status');
    let resultType = '';
    let searchVersion = 0;
    region.hidden = false;

    function resetResults() {
        searchVersion++;
        controls.hidden = true;
        results.replaceChildren();
        status.textContent = '';
    }
    relationshipType.addEventListener('change', resetResults);

    async function findRelated() {
        resetResults();
        const text = search.value.trim();
        if (!text) {
            status.textContent = __('Enter a title to search.', 'exhibitio');
            return;
        }
        const version = searchVersion;
        const subtype = relationshipType.value;
        const query = new URLSearchParams({ search: text, subtype, per_page: '10', type: 'post' });
        status.textContent = __('Searching…', 'exhibitio');
        try {
            const found = await wp.apiFetch({ path: '/wp/v2/search?' + query.toString() });
            if (version !== searchVersion) return;
            const items = found.filter(item => String(item.id) !== region.dataset.postId);
            for (const item of items) {
                const parser = new DOMParser();
                const label = parser.parseFromString(item.title, 'text/html').body.textContent;
                results.add(new Option(label, String(item.id)));
            }
            resultType = subtype;
            controls.hidden = !items.length;
            status.textContent = items.length ? __('Choose a result to add.', 'exhibitio') : __('No results found.', 'exhibitio');
        } catch {
            if (version === searchVersion) status.textContent = __('Search is unavailable. You can enter the post ID directly.', 'exhibitio');
        }
    }
    field('search-button').addEventListener('click', findRelated);
    search.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            findRelated();
        }
    });
    field('add-related').addEventListener('click', () => {
        if (!results.value) return;
        appendIds(field(resultType === 'book' ? 'publications' : 'related_exhibitions'), [results.value]);
        status.textContent = __('Related item added.', 'exhibitio');
    });
});
