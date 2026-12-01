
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
    const $html = document.documentElement;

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

    function initStickyHeader() {

        const header = qs('.site-header');

        if (!header) {
            return;
        }

        /*
         * CSS must provide:
         *
         * body.has-sticky-header-enabled .site-header {
         *     position: sticky;
         *     top: 0;
         *     z-index: 10000;
         * }
         */

        let ticking = false;

        function getStickyThreshold() {

            /*
             * The top bar is outside the sticky header.
             * Use the header's original document position.
             */

            const rect = header.getBoundingClientRect();

            return Math.max(
                0,
                rect.top + window.scrollY
            );
        }

        let stickyThreshold = getStickyThreshold();

        function updateStickyHeader() {

            const scrollY =
                window.scrollY ||
                window.pageYOffset ||
                0;

            /*
             * Account for the WordPress admin bar.
             */

            const adminBar = qs('#wpadminbar');

            const adminBarHeight = adminBar
                ? adminBar.getBoundingClientRect().height
                : 0;

            const active =
                scrollY + adminBarHeight >
                stickyThreshold + 1;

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

            /*
             * Temporarily use the normal header position
             * for accurate measurements.
             *
             * No positioning styles are changed.
             */

            stickyThreshold = getStickyThreshold();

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

        const header = qs('#site-header');

        if (!searchToggle || !searchDropdown) {
            return;
        }

        function updateSearchHeight() {

            const topbar = qs('.top-bar');

            const offset =
                (topbar ? topbar.offsetHeight : 0) +
                (header ? header.offsetHeight : 0);

            $html.style.setProperty(
                '--search-drop-height',
                offset + 'px'
            );
        }

        function setSearchState(open, restoreFocus = false) {

            if (!open && restoreFocus) {
                searchToggle.focus({ preventScroll: true });
            }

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
                updateSearchHeight();

                if (searchInput) {
                    searchInput.focus();
                }

            }
        }

        updateSearchHeight();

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

        /* Update search positioning */
        on(
            window,
            'resize',
            updateSearchHeight
        );

        on(
            window,
            'load',
            updateSearchHeight
        );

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
        const mobile = window.matchMedia('(max-width: 1024px)');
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

        /* Search */
        initSearchDropdown();

        /* Standard dropdowns */
        initSubmenuDropdowns();

        /* Mega menu */
        initMegaMenu();

        /* Escape key */
        initEscapeKeyListener();

        /* Sticky header enabled in Customizer */
        if (
            document.body.classList.contains(
                'has-sticky-header-enabled'
            )
        ) {
            initStickyHeader();
        }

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
