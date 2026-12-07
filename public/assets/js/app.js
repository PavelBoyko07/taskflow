document.addEventListener('submit', function (event) {
    const form = event.target;
    if (form.matches('[data-confirm]') && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const root = document.documentElement;
    const themeButtons = document.querySelectorAll('[data-theme-toggle]');
    const burger = document.getElementById('burgerButton');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('menuOverlay');

    function applyTheme(theme) {
        const dark = theme === 'dark';
        root.dataset.theme = dark ? 'dark' : 'light';

        try {
            localStorage.setItem('taskflow-theme', root.dataset.theme);
        } catch (e) {}

        themeButtons.forEach(button => {
            const icon = button.querySelector('.theme-icon');
            const text = button.querySelector('.theme-text');

            if (icon) {
    icon.innerHTML = dark
        ? `<svg xmlns="http://www.w3.org/2000/svg"
                width="22" height="22" viewBox="0 0 24 24"
                fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42
                         M17.65 17.65l1.42 1.42M2 12h2M20 12h2
                         M4.93 19.07l1.42-1.42
                         M17.65 6.35l1.42-1.42"/>
           </svg>`
        : `<svg xmlns="http://www.w3.org/2000/svg"
                width="22" height="22" viewBox="0 0 24 24"
                fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M20.9 13.35A9 9 0 0 1 10.65 3.1
                         9 9 0 1 0 20.9 13.35Z"/>
           </svg>`;
}

            if (text) {
                text.textContent = dark ? 'Светлая тема' : 'Тёмная тема';
            }

            button.setAttribute('aria-pressed', String(dark));
            button.setAttribute(
                'aria-label',
                dark ? 'Включить светлую тему' : 'Включить тёмную тему'
            );
        });
    }

    applyTheme(root.dataset.theme || 'light');

    themeButtons.forEach(button => {
        button.addEventListener('click', function () {
            applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
        });
    });

    if (burger && sidebar && overlay) {
        function setMenu(open) {
            sidebar.classList.toggle('open', open);
            burger.classList.toggle('active', open);
            overlay.classList.toggle('active', open);
            document.body.classList.toggle('menu-open', open);
            burger.setAttribute('aria-expanded', String(open));
            burger.setAttribute(
                'aria-label',
                open ? 'Закрыть меню' : 'Открыть меню'
            );
        }

        burger.addEventListener('click', function () {
            setMenu(!sidebar.classList.contains('open'));
        });

        overlay.addEventListener('click', function () {
            setMenu(false);
        });

        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
                setMenu(false);
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setMenu(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 760) {
                setMenu(false);
            }
        });
    }

    const deadlineInput = document.querySelector('#deadline');

    if (deadlineInput && typeof AirDatepicker !== 'undefined') {
        const currentValue = deadlineInput.value;
        let selectedDate = null;

        if (currentValue) {
            const parsedDate = new Date(currentValue);

            if (!Number.isNaN(parsedDate.getTime())) {
                selectedDate = parsedDate;
            }
        }

        new AirDatepicker(deadlineInput, {
            dateFormat(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');

                return `${year}-${month}-${day}T${hours}:${minutes}`;
            },
            timepicker: true,
            timeFormat: 'HH:mm',
            minutesStep: 5,
            autoClose: true,
            firstDay: 1,
            fixedHeight: true,
            isMobile: false,
            selectedDates: selectedDate ? [selectedDate] : [],
            buttons: [
                {
                    content: 'Сегодня',
                    onClick(datepicker) {
                        datepicker.selectDate(new Date());
                    }
                },
                'clear'
            ]
        });
    } else if (deadlineInput) {
        console.warn('Air Datepicker не загружен!');
    }

    if (typeof TomSelect !== 'undefined') {
        document.querySelectorAll('.js-custom-select').forEach(element => {
            if (element.tomselect) {
                return;
            }

            new TomSelect(element, {
                controlInput: null,
                create: false,
                allowEmptyOption: true,
                closeAfterSelect: true,
                searchField: ['text'],
                placeholder: element.dataset.placeholder || 'Выберите вариант',
                render: {
                    no_results() {
                        return '<div class="no-results">Ничего не найдено</div>';
                    }
                }
            });
        });
    } else {
        console.warn('Tom Select не загружен!');
    }
});
