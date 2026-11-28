
/**
 * ==========================================================
 * EXHIBITIO — OFF-CANVAS MENU
 * ==========================================================
 *
 * File: assets/js/offcanvas.js
 *
 * Features:
 * - Slide-in off-canvas panel
 * - Hamburger-to-X animation
 * - Backdrop open/close handling
 * - Accordion submenus
 * - Nested submenu support
 * - Prevent background scrolling
 * - Escape key support
 * - Focus management
 * - ARIA accessibility
 * - Automatic initialization
 */

(function () {
  'use strict';

  /* ==========================================================
   * DOM HELPERS
   * ========================================================== */

  const $doc = document;
  const $html = document.documentElement;

  function qs(selector, context = $doc) {
    return context.querySelector(selector);
  }

  function qsa(selector, context = $doc) {
    return Array.from(context.querySelectorAll(selector));
  }

  function on(element, event, handler, options = false) {
    if (element) {
      element.addEventListener(event, handler, options);
    }
  }

  let lastActiveEl = null;

  /* ==========================================================
   * SUBMENU HELPERS
   * ========================================================== */

  function slideDown(element) {
    if (!element) return;

    element.classList.add('is-open');

    element.style.maxHeight = element.scrollHeight + 'px';

    // Expand any already-open ancestor submenu.
    updateParentHeights(element);
  }

  function slideUp(element) {
    if (!element) return;

    element.classList.remove('is-open');

    element.style.maxHeight = '0px';

    updateParentHeights(element);
  }

  /**
   * Update parent submenu heights when nested
   * accordion menus expand or collapse.
   */
  function updateParentHeights(element) {
    let parent = element.parentElement
      ? element.parentElement.closest('.sub-menu.is-open')
      : null;

    while (parent) {
      parent.style.maxHeight = parent.scrollHeight + 'px';

      parent = parent.parentElement
        ? parent.parentElement.closest('.sub-menu.is-open')
        : null;
    }
  }

  /**
   * Close all accordion submenus.
   */
  function closeAllSubmenus(panel) {
    if (!panel) return;

    qsa('.sub-menu', panel).forEach(submenu => {
      submenu.classList.remove('is-open');
      submenu.style.maxHeight = '0px';
    });

    qsa('.submenu-toggle', panel).forEach(toggle => {
      toggle.setAttribute('aria-expanded', 'false');
    });
  }

  /* ==========================================================
   * OFF-CANVAS PANEL
   * ========================================================== */

  function initOffcanvas() {

    const panel = qs('#exhibitio-offcanvas');
    const backdrop = qs('#exhibitio-offcanvas-backdrop');
    const toggles = qsa('.offcanvas-toggle');

    if (!panel || !backdrop || toggles.length === 0) {

      console.warn(
        'Exhibitio Offcanvas: Required elements are missing.',
        {
          panel: !!panel,
          backdrop: !!backdrop,
          toggleCount: toggles.length
        }
      );

      return;
    }

    const closeBtn = qs('.offcanvas-close', panel);

    let isOpen = false;
    let previousOverflow = '';

    /* ========================================================
     * INITIAL STATE
     * ======================================================== */

    panel.setAttribute('aria-hidden', 'true');
    backdrop.hidden = true;

    toggles.forEach(button => {
      button.classList.remove('is-active');

      button.setAttribute('aria-expanded', 'false');

      button.setAttribute(
        'aria-controls',
        'exhibitio-offcanvas'
      );
    });

    /* ========================================================
     * OPEN PANEL
     * ======================================================== */

    function openPanel(event) {

      if (isOpen) return;

      lastActiveEl = event && event.currentTarget
        ? event.currentTarget
        : $doc.activeElement;

      isOpen = true;

      // Show backdrop.
      backdrop.hidden = false;

      // Open panel.
      panel.setAttribute('aria-hidden', 'false');

      // Animate hamburger into X.
      toggles.forEach(button => {

        button.classList.add('is-active');

        button.setAttribute('aria-expanded', 'true');

        button.setAttribute(
          'aria-label',
          'Close Menu'
        );

      });

      // Prevent background scrolling.
      previousOverflow = $html.style.overflow;

      $html.style.overflow = 'hidden';

      // Move keyboard focus into the panel.
      if (closeBtn) {

        closeBtn.focus({
          preventScroll: true
        });

      } else {

        panel.focus({
          preventScroll: true
        });

      }
    }

    /* ========================================================
     * CLOSE PANEL
     * ======================================================== */

    function closePanel() {

      if (!isOpen) return;

      isOpen = false;

      // Close panel.
      panel.setAttribute('aria-hidden', 'true');

      // Hide backdrop.
      backdrop.hidden = true;

      // Reset hamburger buttons.
      toggles.forEach(button => {

        button.classList.remove('is-active');

        button.setAttribute('aria-expanded', 'false');

        button.setAttribute(
          'aria-label',
          'Open Menu'
        );

      });

      // Restore page scrolling.
      $html.style.overflow = previousOverflow;

      // Reset all accordion submenus.
      closeAllSubmenus(panel);

      // Return focus to the original trigger.
      if (
        lastActiveEl &&
        typeof lastActiveEl.focus === 'function'
      ) {

        lastActiveEl.focus({
          preventScroll: true
        });

      }

      lastActiveEl = null;
    }

    /* ========================================================
     * TOGGLE PANEL
     * ======================================================== */

    function togglePanel(event) {

      if (event) {
        event.preventDefault();
      }

      if (isOpen) {

        closePanel();

      } else {

        openPanel(event);

      }
    }

    /* ========================================================
     * HAMBURGER BUTTON EVENTS
     * ======================================================== */

    toggles.forEach(button => {

      on(button, 'click', togglePanel);

    });

    /* ========================================================
     * CLOSE EVENTS
     * ======================================================== */

    // Click outside panel.
    on(backdrop, 'click', closePanel);

    // Close button.
    on(closeBtn, 'click', closePanel);

    // Escape key.
    on($doc, 'keydown', function (event) {

      if (!isOpen) return;

      if (event.key === 'Escape') {

        event.preventDefault();

        closePanel();

      }

    });

    /* ========================================================
     * KEYBOARD FOCUS TRAP
     * ======================================================== */

    on(panel, 'keydown', function (event) {

      if (!isOpen || event.key !== 'Tab') return;

      const focusableElements = qsa(
        'a[href], button:not([disabled]), input:not([disabled]), ' +
        'select:not([disabled]), textarea:not([disabled]), ' +
        '[tabindex]:not([tabindex="-1"])',
        panel
      ).filter(element => {
        return element.getClientRects().length > 0;
      });

      if (!focusableElements.length) {

        event.preventDefault();

        return;
      }

      const firstElement = focusableElements[0];

      const lastElement =
        focusableElements[focusableElements.length - 1];

      if (
        event.shiftKey &&
        $doc.activeElement === firstElement
      ) {

        event.preventDefault();

        lastElement.focus();

      } else if (
        !event.shiftKey &&
        $doc.activeElement === lastElement
      ) {

        event.preventDefault();

        firstElement.focus();

      }

    });

    /* ========================================================
     * CLOSE WHEN MENU LINK IS CLICKED
     * ======================================================== */

    qsa('a[href]', panel).forEach(link => {

      on(link, 'click', function () {

        // Parent accordion links are handled separately.
        if (
          link.closest('.menu-item-has-children') &&
          link.matches('.menu-item-inner > a')
        ) {
          return;
        }

        closePanel();

      });

    });

    /* ========================================================
     * EXTERNAL ACCESS
     * ======================================================== */

    panel.openPanel = openPanel;

    panel.closePanel = closePanel;

    panel.togglePanel = togglePanel;

  }

  /* ==========================================================
   * OFF-CANVAS SUBMENU ACCORDION
   * ========================================================== */

  function initOffcanvasSubmenus() {

    const panel = qs('#exhibitio-offcanvas');

    if (!panel) return;

    // Start with all submenus closed.
    closeAllSubmenus(panel);

    /* ========================================================
     * INITIALIZE MENU ITEMS
     * ======================================================== */

    qsa('.menu-item-has-children', panel).forEach(item => {

      const inner = qs('.menu-item-inner', item);

      if (!inner) return;

      const button = qs('.submenu-toggle', inner);

      const link = qs('a', inner);

      const submenu = Array.from(item.children).find(
        child => child.classList.contains('sub-menu')
      );

      if (!submenu || !button) return;

      /* ======================================================
       * INITIAL STATE
       * ====================================================== */

      button.setAttribute('aria-expanded', 'false');

      submenu.classList.remove('is-open');

      submenu.style.maxHeight = '0px';

      /* ======================================================
       * TOGGLE SUBMENU
       * ====================================================== */

      function toggleSubmenu(event) {

        event.preventDefault();

        event.stopPropagation();

        const isExpanded =
          button.getAttribute('aria-expanded') === 'true';

        if (isExpanded) {

          // Collapse submenu.
          button.setAttribute(
            'aria-expanded',
            'false'
          );

          slideUp(submenu);

        } else {

          // Expand submenu.
          button.setAttribute(
            'aria-expanded',
            'true'
          );

          slideDown(submenu);

        }

      }

      /* ======================================================
       * TOGGLE BUTTON CLICK
       * ====================================================== */

      on(button, 'click', toggleSubmenu);

      /* ======================================================
       * PARENT LINK CLICK
       * ====================================================== */

      // Parent menu links open their submenu instead
      // of navigating to another page.
      if (link) {

        on(link, 'click', toggleSubmenu);

      }

    });

  }

  /* ==========================================================
   * INITIALIZATION
   * ========================================================== */

  function init() {

    initOffcanvas();

    initOffcanvasSubmenus();

  }

  if ($doc.readyState === 'loading') {

    $doc.addEventListener(
      'DOMContentLoaded',
      init,
      { once: true }
    );

  } else {

    init();

  }

})();
