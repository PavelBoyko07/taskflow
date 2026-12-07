document.addEventListener('DOMContentLoaded', () => {

    const menuButton = document.getElementById('mobileMenu');
    const navigation = document.getElementById('landingNav');

    function closeMenu() {
        if (!menuButton || !navigation) {
            return;
        }

        navigation.classList.remove('open');

        menuButton.setAttribute(
            'aria-expanded',
            'false'
        );
    }

    if (menuButton && navigation) {

        menuButton.addEventListener('click', () => {

            const opened = navigation.classList.toggle('open');

            menuButton.setAttribute(
                'aria-expanded',
                String(opened)
            );
        });

        navigation.querySelectorAll('a').forEach(link => {

            link.addEventListener('click', closeMenu);

        });

        document.addEventListener('keydown', event => {

            if (event.key === 'Escape') {
                closeMenu();
            }

        });

        document.addEventListener('click', event => {

            if (
                !navigation.contains(event.target) &&
                !menuButton.contains(event.target)
            ) {
                closeMenu();
            }

        });
    }

    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {

        const revealObserver = new IntersectionObserver(
            entries => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add('visible');

                        revealObserver.unobserve(entry.target);

                    }

                });

            },
            {
                threshold: 0.12
            }
        );

        document.documentElement.classList.add('js-ready');

        revealElements.forEach(element => {

            revealObserver.observe(element);

        });
    }

    const sections = document.querySelectorAll('main section[id]');
    const navLinks = document.querySelectorAll('.landing-nav a[href^="#"]');

    function updateNavigation() {

        let currentSection = 'home';

        sections.forEach(section => {

            const position = section.getBoundingClientRect();

            if (position.top <= 160) {

                currentSection = section.id;

            }

        });

        navLinks.forEach(link => {

            link.classList.toggle(
                'active',
                link.getAttribute('href') === '#' + currentSection
            );

        });
    }

    window.addEventListener(
        'scroll',
        updateNavigation,
        { passive: true }
    );

    updateNavigation();

});