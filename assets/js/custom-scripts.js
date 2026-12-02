
/**
 * ==========================================================
 * EXHIBITIO — CUSTOM UI SCRIPTS
 * ==========================================================
 *
 * File: assets/js/custom-scripts.js
 *
 * Features:
 * 1. Sticky Header
 * 2. Search Dropdown
 * 3. Standard Dropdown Menus
 * 4. Mega Menu
 * 5. Escape Key Handling
 * 6. Burger Toggle Synchronization
 *
 * Sticky positioning is controlled by CSS.
 * JavaScript only controls visual states.
 *
 * WPBakery row stretching is not modified.
 */

(function () {
    'use strict';

    const $doc = document;

    /* ======================================================
       GLOBAL HELPERS
    ====================================================== */

    function qs(selector, context) {
        return (context || $doc).querySelector(selector);
    }

    function qsa(selector, context) {
        return Array.from(
            (context || $doc).querySelectorAll(selector)
        );
    }

    function on(element, event, callback, options) {
        if (element) {
            element.addEventListener(
                event,
                callback,
                options || false
            );
        }
    }

    /* ======================================================
       1. STICKY HEADER
    ====================================================== */

    function initStickyHeader(onStateChange) {

        const header = qs('#site-header');
        const anchor = qs('#exhibitio-sticky-anchor');

        if (!header || !anchor) {
            return;
        }

        let ticking = false;
        let stickyInset = parseFloat(getComputedStyle(header).top) || 0;

        function updateStickyHeader() {
            const active = anchor.getBoundingClientRect().top < stickyInset - 1;
            const changed = header.classList.contains('is-sticky') !== active;

            header.classList.toggle(
                'is-sticky',
                active
            );

            header.classList.toggle(
                'is-sticky-shadow',
                active
            );

            document.body.classList.toggle(
                'has-sticky-header',
                active
            );

            if (changed && onStateChange) onStateChange();
            ticking = false;
        }

        function requestStickyUpdate() {

            if (ticking) {
                return;
            }

            ticking = true;

            window.requestAnimationFrame(
                updateStickyHeader
            );
        }

        function recalculateStickyHeader() {
            stickyInset = parseFloat(getComputedStyle(header).top) || 0;
            requestStickyUpdate();
        }

        /* Initial state */
        updateStickyHeader();

        /* Scroll */
        on(
            window,
            'scroll',
            requestStickyUpdate,
            { passive: true }
        );

        /* Resize */
        on(
            window,
            'resize',
            recalculateStickyHeader,
            { passive: true }
        );

        /* Recalculate after page resources load */
        on(
            window,
            'load',
            recalculateStickyHeader
        );

    }

    function initSkipLink() {
        const link = qs('#site-header .skip-link[href="#primary"]');
        const main = qs('#primary');

        if (!link || !main) return;

        on(link, 'click', event => {
            if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            const header = link.closest('#site-header');
            const style = getComputedStyle(header);
            if (style.position === 'sticky') {
                const inset = parseFloat(style.top) || 0;
                main.style.setProperty('--exhibitio-skip-offset', (header.offsetHeight + inset) + 'px');
            }

            if (!main.hasAttribute('tabindex')) {
                main.setAttribute('tabindex', '-1');
                on(main, 'blur', () => main.removeAttribute('tabindex'), { once: true });
            }
            main.focus({ preventScroll: true });
        });
    }

    function initTransparentHeader() {
        const header = qs('#site-header.has-transparent-hero');
        const hero = qs('#primary.front-page-content > .hero-slider');
        if (!header || !hero || typeof ResizeObserver !== 'function') return;

        const content = qsa('.exhibitio-author-hero__content', hero);
        const pagination = qs('.swiper-pagination', hero);
        let frame = null;
        let viewport = '';
        let blocked = '';
        let reserve = 0;
        let clearance = 0;
        let overlap = 0;

        function reset() {
            header.classList.remove('is-transparent');
            hero.classList.remove('has-header-overlay');
            reserve = clearance = overlap = 0;
        }

        function update() {
            if (frame !== null) window.cancelAnimationFrame(frame);
            frame = null;
            const size = window.innerWidth + 'x' + window.innerHeight;
            const baseHeight = hero.getBoundingClientRect().height - reserve;
            const slideHeight = content.reduce((height, element) =>
                Math.max(height, element.offsetHeight, element.scrollHeight), 0);
            const paginationHeight = pagination && pagination.offsetHeight
                ? pagination.offsetHeight + (parseFloat(getComputedStyle(pagination).bottom) || 0)
                : 0;
            const needed = slideHeight + 2 * paginationHeight;
            const signature = [size, baseHeight, needed].join(':');
            if (signature === blocked) return;

            const normalHeight = header.getBoundingClientRect().height;
            if (!Number.isFinite(normalHeight) || normalHeight <= 0 || baseHeight <= 0 || baseHeight < needed) {
                reset();
                blocked = signature;
                return;
            }

            // Retain the original lower edge and content clearance during sticky logo swaps.
            const nextReserve = viewport === size && reserve ? reserve : normalHeight;
            let nextOverlap = normalHeight;
            if (!header.classList.contains('is-transparent')) {
                header.classList.add('is-transparent');
                nextOverlap = header.getBoundingClientRect().height;
            }
            const nextClearance = header.classList.contains('is-sticky') && viewport === size && clearance
                ? clearance
                : Math.max(nextReserve, nextOverlap);

            if (!Number.isFinite(nextOverlap) || nextOverlap <= 0 || nextOverlap >= window.innerHeight ||
                baseHeight + nextReserve - nextClearance < needed) {
                reset();
                blocked = signature;
                return;
            }

            if (nextOverlap !== overlap || nextReserve !== reserve || nextClearance !== clearance) {
                hero.style.setProperty('--exhibitio-header-overlap', nextOverlap + 'px');
                hero.style.setProperty('--exhibitio-hero-reserve', nextReserve + 'px');
                hero.style.setProperty('--exhibitio-hero-clearance', nextClearance + 'px');
                overlap = nextOverlap;
                reserve = nextReserve;
                clearance = nextClearance;
            }
            hero.classList.add('has-header-overlay');
            viewport = size;
            blocked = '';
        }

        const observer = new ResizeObserver(() => {
            if (frame === null) frame = window.requestAnimationFrame(update);
        });
        [header, hero, ...content].forEach(element => observer.observe(element));
        if (pagination) observer.observe(pagination);
        update();
        return update;
    }

    /* ======================================================
       2. SEARCH DROPDOWN
    ====================================================== */

    function initSearchDropdown() {

        const searchToggle = qs(
            '.header-search-toggle'
        );

        const searchDropdown = qs(
            '#searchBarDropdown'
        );

        const searchInput = searchDropdown
            ? searchDropdown.querySelector(
                'input[type="search"]'
            )
            : null;

        if (!searchToggle || !searchDropdown) {
            return;
        }

        function setSearchState(open, restoreFocus = false) {

            if (!open && restoreFocus) {
                searchToggle.focus({ preventScroll: true });
            }

            searchDropdown.inert = !open;

            searchDropdown.classList.toggle(
                'show',
                open
            );

            searchToggle.setAttribute(
                'aria-expanded',
                open ? 'true' : 'false'
            );

            searchDropdown.setAttribute(
                'aria-hidden',
                open ? 'false' : 'true'
            );

            if (open) {

                searchDropdown.dispatchEvent(new CustomEvent('exhibitio:search-opening', { bubbles: true }));
                if (searchInput) {
                    searchInput.focus();
                }

            }
        }

        /* Toggle search */
        on(searchToggle, 'click', function () {

            if (qs('#exhibitio-offcanvas[aria-hidden="false"]')) {
                return;
            }

            const isOpen = searchDropdown.classList
                .contains('show');

            setSearchState(!isOpen, isOpen);

        });

        on(document, 'exhibitio:offcanvas-opening', function () {
            if (searchDropdown.classList.contains('show')) {
                setSearchState(false, searchDropdown.contains(document.activeElement));
            }
        });

        /* Escape closes search */
        on(document, 'keydown', function (event) {

            if (event.key === 'Escape' && !event.defaultPrevented &&
                searchDropdown.classList.contains('show')) {
                event.preventDefault();
                setSearchState(false, true);
            }

        });

    }

    /* ======================================================
       3. DROPDOWN HOVER HELPERS
    ====================================================== */

    function addHoverIntent(
        parent,
        target,
        onOpen,
        onClose,
        delayIn = 100,
        delayOut = 150
    ) {

        let openTimer;
        let closeTimer;

        on(parent, 'mouseenter', function () {

            clearTimeout(closeTimer);
            clearTimeout(openTimer);

            openTimer = setTimeout(function () {

                onOpen(target);

            }, delayIn);

        });

        on(parent, 'mouseleave', function () {

            clearTimeout(openTimer);
            clearTimeout(closeTimer);

            closeTimer = setTimeout(function () {

                if (
                    !parent.matches(':hover') &&
                    !target.matches(':hover')
                ) {
                    onClose(target);
                }

            }, delayOut);

        });

        on(target, 'mouseenter', function () {

            clearTimeout(closeTimer);

        });

        on(target, 'mouseleave', function () {

            clearTimeout(closeTimer);

            closeTimer = setTimeout(function () {

                if (
                    !parent.matches(':hover') &&
                    !target.matches(':hover')
                ) {
                    onClose(target);
                }

            }, delayOut);

        });

    }

    function openDropdown(element) {

        if (element) {
            element.classList.add('is-open');
        }

    }

    function closeDropdown(element) {

        if (element) {
            element.classList.remove('is-open');
        }

    }

    /* ======================================================
       4. STANDARD DROPDOWN MENUS
    ====================================================== */

    function initSubmenuDropdowns() {

        qsa(
            '.site-header .menu > li:not(.has-mega)'
        ).forEach(function (item) {

            if (item.closest('.offcanvas-panel')) {
                return;
            }

            const submenu = item.querySelector(
                '.sub-menu'
            );

            if (!submenu) {
                return;
            }

            addHoverIntent(
                item,
                submenu,
                openDropdown,
                closeDropdown
            );

        });

    }

    /* ======================================================
       5. MEGA MENU
    ====================================================== */

    function initMegaMenu() {
        const mobile = window.matchMedia('(max-width: 1160px)');
        const entries = qsa('.site-header .menu > li.has-mega').flatMap(item => {
            const toggle = item.querySelector(':scope > .mega-toggle');
            const panel = toggle && document.getElementById(toggle.getAttribute('aria-controls'));
            return panel && panel.parentElement === item ? [{ item, toggle, panel }] : [];
        });

        if (!entries.length) return;

        let active = null;
        let hoverTimer;

        function close(restoreFocus = false) {
            clearTimeout(hoverTimer);
            if (!active) return;

            const { toggle, panel } = active;
            active = null;
            if (restoreFocus && panel.contains(document.activeElement)) {
                const trigger = mobile.matches ? qs('.site-header .offcanvas-toggle') : toggle;
                if (trigger) trigger.focus({ preventScroll: true });
            }
            toggle.setAttribute('aria-expanded', 'false');
            panel.inert = true;
            panel.classList.remove('is-open');
        }

        function open(entry) {
            if (mobile.matches || active === entry ||
                qs('#exhibitio-offcanvas[aria-hidden="false"], #searchBarDropdown.show')) return;

            close(true);
            active = entry;
            entry.toggle.setAttribute('aria-expanded', 'true');
            entry.panel.inert = false;
            entry.panel.classList.add('is-open');
        }

        entries.forEach(entry => {
            on(entry.item, 'pointerenter', event => {
                if (event.pointerType !== 'mouse' || mobile.matches) return;
                clearTimeout(hoverTimer);
                hoverTimer = setTimeout(() => {
                    if (!active || active === entry || !active.panel.contains(document.activeElement)) {
                        open(entry);
                    }
                }, 100);
            });

            on(entry.item, 'pointerleave', event => {
                if (event.pointerType !== 'mouse') return;
                clearTimeout(hoverTimer);
                const closing = active;
                if (!closing) return;
                hoverTimer = setTimeout(() => {
                    if (active === closing && !closing.item.matches(':hover') &&
                        !closing.item.contains(document.activeElement)) close();
                }, 150);
            });

            on(entry.toggle, 'click', () => {
                clearTimeout(hoverTimer);
                if (active === entry) {
                    close(true);
                } else {
                    open(entry);
                }
            });

            on(entry.item, 'focusout', event => {
                if (active === entry && !entry.item.contains(event.relatedTarget) &&
                    !entry.item.matches(':hover')) close();
            });
        });

        on(document, 'click', event => {
            if (active && !active.item.contains(event.target)) close(true);
        });
        on(document, 'keydown', event => {
            if (event.key !== 'Escape' || event.defaultPrevented) return;
            if (active) event.preventDefault();
            close(true);
        });
        on(mobile, 'change', () => {
            if (mobile.matches) close(true);
        });
        on(document, 'exhibitio:search-opening', () => close(true));
        on(document, 'exhibitio:offcanvas-opening', () => close(true));
    }

    /* ======================================================
       6. ESCAPE KEY
    ====================================================== */

    function initEscapeKeyListener() {

        on(document, 'keydown', function (event) {

            if (event.key !== 'Escape' || event.defaultPrevented) {
                return;
            }

            qsa(
                '.site-header .sub-menu.is-open'
            ).forEach(function (element) {

                element.classList.remove('is-open');

            });

        });

    }

    /* ======================================================
       7. INITIALIZE GLOBAL FEATURES
    ====================================================== */

    function initExhibitio() {

        initSkipLink();

        /* Search */
        initSearchDropdown();

        /* Standard dropdowns */
        initSubmenuDropdowns();

        /* Mega menu */
        initMegaMenu();

        /* Escape key */
        initEscapeKeyListener();

        let updateTransparentHeader;

        /* Sticky header enabled in Customizer */
        if (
            document.body.classList.contains(
                'has-sticky-header-enabled'
            )
        ) {
            initStickyHeader(() => {
                if (updateTransparentHeader) updateTransparentHeader();
            });
        }

        updateTransparentHeader = initTransparentHeader();

    }

    /* ======================================================
       DOCUMENT READY
    ====================================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initExhibitio
        );

    } else {

        initExhibitio();

    }

})();
