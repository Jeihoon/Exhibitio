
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

        function setSearchState(open) {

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

                updateSearchHeight();

                if (searchInput) {
                    searchInput.focus();
                }

            }
        }

        updateSearchHeight();

        /* Toggle search */
        on(searchToggle, 'click', function () {

            const isOpen = searchDropdown.classList
                .contains('show');

            setSearchState(!isOpen);

        });

        /* Escape closes search */
        on(document, 'keydown', function (event) {

            if (event.key === 'Escape') {
                setSearchState(false);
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

        qsa(
            '.site-header .menu > li.has-mega'
        ).forEach(function (item) {

            if (item.closest('.offcanvas-panel')) {
                return;
            }

            const megaMenu = item.querySelector(
                '.mega-menu'
            );

            if (!megaMenu) {
                return;
            }

            addHoverIntent(
                item,
                megaMenu,
                openDropdown,
                closeDropdown
            );

        });

    }

    /* ======================================================
       6. ESCAPE KEY
    ====================================================== */

    function initEscapeKeyListener() {

        on(document, 'keydown', function (event) {

            if (event.key !== 'Escape') {
                return;
            }

            qsa(
                '.site-header .sub-menu.is-open, ' +
                '.site-header .mega-menu.is-open'
            ).forEach(function (element) {

                element.classList.remove('is-open');

            });

        });

    }

    /* ======================================================
       7. BURGER TOGGLE SYNCHRONIZATION
    ====================================================== */

    function initBurgerToggle() {

        const panel = qs(
            '#exhibitio-offcanvas'
        );

        const backdrop = qs(
            '#exhibitio-offcanvas-backdrop'
        );

        const toggles = qsa(
            '.offcanvas-toggle'
        );

        const closeButton = qs(
            '.offcanvas-close'
        );

        if (
            !panel ||
            !backdrop ||
            !toggles.length
        ) {
            return;
        }

        function setBurgerState(active) {

            toggles.forEach(function (button) {

                button.classList.toggle(
                    'is-active',
                    active
                );

            });

        }

        const observer = new MutationObserver(
            function () {

                const isOpen =
                    panel.getAttribute('aria-hidden') ===
                    'false';

                setBurgerState(isOpen);

            }
        );

        observer.observe(panel, {
            attributes: true,
            attributeFilter: ['aria-hidden']
        });

        if (closeButton) {

            on(closeButton, 'click', function () {

                setBurgerState(false);

            });

        }

        on(backdrop, 'click', function () {

            setBurgerState(false);

        });

    }

    /* ======================================================
       8. INITIALIZE GLOBAL FEATURES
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

        /* Burger synchronization */
        initBurgerToggle();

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
