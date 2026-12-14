/**
 * Rayium - responsive shell behaviour (no jQuery needed)
 *
 * Desktop (>= 992px): the sidebar is docked; the menu button collapses it
 *                     (`#wrapper.toggled` = collapsed).
 * Below 992px:        the sidebar is an off-canvas drawer; the menu button
 *                     opens it (`#wrapper.toggled` = open). It closes on
 *                     backdrop tap, the close button, Escape, or following a link.
 *
 * Keeps aria-expanded, body scroll-lock and keyboard focus in sync.
 */
(function () {
    'use strict';

    var wrapper = document.getElementById('wrapper');
    var toggle = document.getElementById('menu-toggle');
    var sidebar = document.getElementById('sidebar-wrapper');
    var content = document.getElementById('page-content-wrapper');

    if (!wrapper || !toggle || !sidebar) {
        return;
    }

    var desktop = window.matchMedia('(min-width: 992px)');

    // --- elements the drawer needs -------------------------------------------
    var backdrop = document.getElementById('sidebar-backdrop');
    if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.id = 'sidebar-backdrop';
        backdrop.className = 'sidebar-backdrop';
        backdrop.setAttribute('aria-hidden', 'true');
        wrapper.appendChild(backdrop);
    }

    var closeBtn = sidebar.querySelector('.sidebar-close');
    if (!closeBtn) {
        closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'sidebar-close';
        closeBtn.setAttribute('aria-label', 'بستن منو');
        closeBtn.innerHTML = '&times;';
        sidebar.insertBefore(closeBtn, sidebar.firstChild);
    }

    // --- state -----------------------------------------------------------------
    function isOpen() {
        var toggled = wrapper.classList.contains('toggled');
        return desktop.matches ? !toggled : toggled;
    }

    function sync() {
        var open = isOpen();
        var drawerOpen = !desktop.matches && open;

        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.classList.toggle('sidebar-open', drawerOpen);

        // While the drawer is open, only the drawer is reachable by keyboard / AT.
        if (content && 'inert' in content) {
            content.inert = drawerOpen;
        }
    }

    function setOpen(open) {
        wrapper.classList.toggle('toggled', desktop.matches ? !open : open);
        sync();

        if (!desktop.matches) {
            if (open) {
                closeBtn.focus({ preventScroll: true });
            } else {
                toggle.focus({ preventScroll: true });
            }
        }
    }

    // --- events ----------------------------------------------------------------
    toggle.addEventListener('click', function (e) {
        e.preventDefault();
        setOpen(!isOpen());
    });

    backdrop.addEventListener('click', function () {
        setOpen(false);
    });

    closeBtn.addEventListener('click', function () {
        setOpen(false);
    });

    document.addEventListener('keydown', function (e) {
        if ((e.key === 'Escape' || e.key === 'Esc') && !desktop.matches && isOpen()) {
            setOpen(false);
        }
    });

    // Following a real link inside the drawer closes it (same-page anchors included).
    sidebar.addEventListener('click', function (e) {
        if (desktop.matches || !e.target.closest) {
            return;
        }
        var link = e.target.closest('a[href]');
        if (link && link.getAttribute('href') !== '#') {
            setOpen(false);
        }
    });

    // Crossing the breakpoint: "toggled" changes meaning, so start from the default state.
    function onBreakpoint() {
        wrapper.classList.remove('toggled');
        sync();
    }

    if (desktop.addEventListener) {
        desktop.addEventListener('change', onBreakpoint);
    } else if (desktop.addListener) {
        desktop.addListener(onBreakpoint); // Safari < 14
    }

    sync();
})();
