document.addEventListener('submit', function (event) {
    const form = event.target;

    if (
        form.matches('[data-confirm]') &&
        !window.confirm(form.dataset.confirm)
    ) {
        event.preventDefault();
    }
});


document.addEventListener('DOMContentLoaded', function () {
    const burgerButton = document.querySelector('#burgerButton');
    const sidebar = document.querySelector('#sidebar');
    const menuOverlay = document.querySelector('#menuOverlay');

    if (!burgerButton || !sidebar || !menuOverlay) {
        return;
    }

    function openMenu() {
        sidebar.classList.add('open');
        burgerButton.classList.add('active');
        menuOverlay.classList.add('active');
        document.body.classList.add('menu-open');

        burgerButton.setAttribute('aria-expanded', 'true');
        burgerButton.setAttribute('aria-label', 'Закрыть меню');
    }

    function closeMenu() {
        sidebar.classList.remove('open');
        burgerButton.classList.remove('active');
        menuOverlay.classList.remove('active');
        document.body.classList.remove('menu-open');

        burgerButton.setAttribute('aria-expanded', 'false');
        burgerButton.setAttribute('aria-label', 'Открыть меню');
    }

    burgerButton.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    menuOverlay.addEventListener('click', closeMenu);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 760) {
            closeMenu();
        }
    });
});

/* ===== BURGER MENU ===== */

document.addEventListener('DOMContentLoaded', function () {
    const burgerButton = document.querySelector('#burgerButton');
    const sidebar = document.querySelector('#sidebar');
    const menuOverlay = document.querySelector('#menuOverlay');

    if (!burgerButton || !sidebar || !menuOverlay) {
        return;
    }

    function openMenu() {
        sidebar.classList.add('open');
        burgerButton.classList.add('active');
        menuOverlay.classList.add('active');
        document.body.classList.add('menu-open');

        burgerButton.setAttribute('aria-expanded', 'true');
        burgerButton.setAttribute('aria-label', 'Закрыть меню');
    }

    function closeMenu() {
        sidebar.classList.remove('open');
        burgerButton.classList.remove('active');
        menuOverlay.classList.remove('active');
        document.body.classList.remove('menu-open');

        burgerButton.setAttribute('aria-expanded', 'false');
        burgerButton.setAttribute('aria-label', 'Открыть меню');
    }

    burgerButton.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    menuOverlay.addEventListener('click', closeMenu);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 760) {
            closeMenu();
        }
    });
});

