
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

  function canFocus(element) {
    return element instanceof HTMLElement &&
      !element.matches(':disabled') &&
      !element.closest('[inert], [aria-hidden="true"]') &&
      element.getClientRects().length > 0 &&
      getComputedStyle(element).visibility === 'visible';
  }

  /* ==========================================================
   * SUBMENU HELPERS
   * ========================================================== */

  function slideDown(element) {
    if (!element) return;

    element.classList.add('is-open');

    element.style.maxHeight = element.scrollHeight + 'px';
  }

  function slideUp(element) {
    if (!element) return;

    // An expanded submenu can have an unconstrained height.
    element.style.maxHeight = element.offsetHeight + 'px';
    element.getBoundingClientRect();
    element.classList.remove('is-open');
    element.style.maxHeight = '0px';
  }

  /**
   * Close all accordion submenus.
   */
  function closeAllSubmenus(panel) {
    if (!panel) return;

    qsa('.sub-menu', panel).forEach(submenu => {
      submenu.inert = true;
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
    let opener = null;
    let previousOverflow = [];
    const overflowProperties = ['overflow-x', 'overflow-y'];
    const background = [];
    const openLabels = new Map(toggles.map(button => [
      button, button.getAttribute('aria-label')
    ]));

    function makeBackgroundInert() {
      // Skip the drawer's ancestor path and leave the backdrop clickable.
      for (let branch = panel; branch.parentElement && branch !== $doc.body;
        branch = branch.parentElement) {
        Array.from(branch.parentElement.children).forEach(sibling => {
          if (!(sibling instanceof HTMLElement) || sibling === branch ||
            sibling === backdrop || sibling.contains(backdrop) || sibling.inert) {
            return;
          }

          sibling.inert = true;
          background.push(sibling);
        });
      }
    }

    function restoreFocus() {
      const target = [opener, ...toggles].find(canFocus);

      if (target) {
        target.focus({ preventScroll: true });
        if ($doc.activeElement === target) return;
      }

      const main = qsa('main, [role="main"]').find(canFocus);
      if (!main) return;

      const hadTabindex = main.hasAttribute('tabindex');
      if (!hadTabindex) main.setAttribute('tabindex', '-1');
      main.focus({ preventScroll: true });
      if (!hadTabindex) main.removeAttribute('tabindex');
    }

    /* ========================================================
     * INITIAL STATE
     * ======================================================== */

    panel.setAttribute('aria-hidden', 'true');
    panel.inert = true;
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

      opener = event && event.currentTarget
        ? event.currentTarget
        : $doc.activeElement;

      isOpen = true;
      panel.dispatchEvent(new CustomEvent('exhibitio:offcanvas-opening', { bubbles: true }));

      // Show backdrop.
      backdrop.hidden = false;

      // Open panel.
      panel.setAttribute('aria-hidden', 'false');
      panel.inert = false;

      // Animate hamburger into X.
      toggles.forEach(button => {

        button.classList.add('is-active');

        button.setAttribute('aria-expanded', 'true');

        if (button.dataset.closeLabel) {
          button.setAttribute('aria-label', button.dataset.closeLabel);
        }

      });

      // Preserve each overflow axis and its inline priority.
      previousOverflow = overflowProperties.map(property => [
        property, $html.style.getPropertyValue(property), $html.style.getPropertyPriority(property)
      ]);
      overflowProperties.forEach(property => $html.style.setProperty(property, 'hidden', 'important'));

      (closeBtn || panel).focus({ preventScroll: true });
      makeBackgroundInert();
    }

    /* ========================================================
     * CLOSE PANEL
     * ======================================================== */

    function closePanel() {

      if (!isOpen) return;

      isOpen = false;

      // Reset hamburger buttons.
      toggles.forEach(button => {

        button.classList.remove('is-active');

        button.setAttribute('aria-expanded', 'false');

        const label = openLabels.get(button);
        if (label === null) {
          button.removeAttribute('aria-label');
        } else {
          button.setAttribute('aria-label', label);
        }
      });

      background.splice(0).forEach(element => { element.inert = false; });
      restoreFocus();

      panel.inert = true;
      panel.setAttribute('aria-hidden', 'true');
      backdrop.hidden = true;
      previousOverflow.forEach(([property, value, priority]) => {
        $html.style.setProperty(property, value, priority);
      });
      closeAllSubmenus(panel);
      opener = null;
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

    on($doc, 'keydown', function (event) {
      if (!isOpen) return;

      if (event.key === 'Escape') {
        event.preventDefault();
        event.stopImmediatePropagation();
        closePanel();
        return;
      }

      if (event.key !== 'Tab') return;

      const focusable = qsa(
        'a[href], button, input, select, textarea, [tabindex]', panel
      ).filter(element => element.tabIndex >= 0 && canFocus(element));
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      const active = $doc.activeElement;

      if (!focusable.includes(active) || (event.shiftKey ? active === first : active === last)) {
        event.preventDefault();
        const target = event.shiftKey ? last : first;
        (target || panel).focus();
      }
    }, true);

    on($doc, 'focusin', function (event) {
      if (isOpen && !panel.contains(event.target)) {
        (closeBtn || panel).focus({ preventScroll: true });
      }
    });

    on(panel, 'click', function (event) {
      const link = event.target.closest('a[href]');
      if (!link || event.defaultPrevented) return;

      // A bare hash has no destination. Its disclosure button controls the submenu.
      if (link.getAttribute('href').trim() === '#') {
        event.preventDefault();
        return;
      }

      closePanel();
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

    qsa('.submenu-toggle[aria-controls]', panel).forEach(button => {
      const submenu = $doc.getElementById(button.getAttribute('aria-controls'));
      if (!submenu || !panel.contains(submenu)) return;

      on(button, 'click', function () {
        const expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));

        if (expanded && submenu.contains($doc.activeElement)) {
          button.focus();
        }

        submenu.inert = expanded;

        if (expanded) {
          slideUp(submenu);
        } else {
          // Let open ancestors follow the nested submenu's animated height.
          for (let parent = submenu.parentElement.closest('.sub-menu.is-open');
            parent; parent = parent.parentElement.closest('.sub-menu.is-open')) {
            parent.style.maxHeight = 'none';
          }

          slideDown(submenu);
        }
      });

      on(submenu, 'transitionend', function (event) {
        if (event.target === submenu && event.propertyName === 'max-height' && !submenu.inert) {
          submenu.style.maxHeight = 'none';
        }
      });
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
