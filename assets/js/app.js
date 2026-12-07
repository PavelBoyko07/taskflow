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

document.addEventListener('submit', async function (event) {
    const form = event.target;

    if (!form.matches('.task-toggle-form')) {
        return;
    }

    event.preventDefault();

    const button = form.querySelector('.task-toggle');
    const statusInput = form.querySelector('[name="status"]');
    const row = form.closest('.task-row');

    if (!button || !statusInput || !row || button.disabled) {
        return;
    }

    const statusLabel = row.querySelector('.task-status-label');
    const nextStatus = statusInput.value;

    button.disabled = true;
    button.classList.add('is-loading');

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Не удалось изменить статус задачи.'
            );
        }

        const completed = nextStatus === 'done';

        button.classList.toggle('checked', completed);
        row.classList.toggle('task-completed', completed);

        button.setAttribute(
            'aria-pressed',
            String(completed)
        );

        const buttonLabel = completed
            ? 'Вернуть задачу в работу'
            : 'Выполнить задачу';

        button.setAttribute('aria-label', buttonLabel);
        button.title = buttonLabel;

        statusInput.value = completed ? 'todo' : 'done';

        if (statusLabel) {
            statusLabel.classList.remove(
                'status-todo',
                'status-in_progress',
                'status-done'
            );

            statusLabel.classList.add('status-' + nextStatus);

            statusLabel.textContent = completed
                ? 'Выполнена'
                : 'Новая';
        }

        if (completed) {
            row.querySelector('.task-date')
                ?.classList.remove('overdue');
        }

        const activeFilter = document.querySelector(
            '.filter-bar [name="status"]'
        );

        if (
            !completed ||
            (activeFilter?.value && activeFilter.value !== nextStatus)
        ) {
            window.location.reload();
        }

    } catch (error) {
        console.error(error);

        window.alert(
            'Не удалось изменить статус задачи. Попробуйте ещё раз.'
        );

    } finally {
        button.disabled = false;
        button.classList.remove('is-loading');
    }

});
