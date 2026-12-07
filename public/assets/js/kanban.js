document.addEventListener('DOMContentLoaded', () => {
    const board = document.getElementById('kanbanBoard');

    if (!board) return;

    const csrfForm = document.getElementById('kanbanCsrf');
    const lists = [...board.querySelectorAll('.kb-list')];
    const toast = document.getElementById('kbToast');
    const sortables = [];

    let toastTimer;
    let saving = false;

    function notify(message, error = false) {
        clearTimeout(toastTimer);

        toast.textContent = message;
        toast.classList.toggle('error', error);
        toast.hidden = false;

        toastTimer = setTimeout(() => {
            toast.hidden = true;
        }, 3000);
    }

    function refreshBoard() {
        let total = 0;
        let completed = 0;

        lists.forEach(list => {
            const count = list.querySelectorAll('.kb-card').length;
            const column = list.closest('.kb-column');

            column.querySelector('.kb-count').textContent = count;
            column.querySelector('.kb-empty').hidden = count > 0;

            total += count;

            if (list.dataset.status === 'done') {
                completed = count;
            }
        });

        const progress = total
            ? Math.round(completed / total * 100)
            : 0;

        document.getElementById('kbProgressText').textContent =
            `${progress}%`;

        document.getElementById('kbProgressBar').style.width =
            `${progress}%`;

        document.getElementById('kbCompleted').textContent =
            `${completed} из ${total} выполнено`;
    }

    function setBusy(value) {
        saving = value;

        sortables.forEach(sortable => {
            sortable.option('disabled', value);
        });

        board.querySelectorAll('.kb-status').forEach(select => {
            select.disabled = value;
        });
    }

    async function saveStatus(card, status) {
        const data = new FormData(csrfForm);

        data.set('id', card.dataset.id);
        data.set('status', status);

        const response = await fetch(board.dataset.updateUrl, {
            method: 'POST',
            body: data,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            throw new Error('Не удалось сохранить статус.');
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(
                result.message || 'Ошибка сохранения.'
            );
        }
    }

    async function moveCard(card, from, to, oldIndex) {
        const oldStatus = from.dataset.status;
        const newStatus = to.dataset.status;
        const select = card.querySelector('.kb-status');

        if (oldStatus === newStatus) {
            return;
        }

        setBusy(true);
        card.classList.add('kb-saving');

        select.value = newStatus;
        refreshBoard();

        try {
            await saveStatus(card, newStatus);
            notify('Статус задачи обновлён');
        } catch (error) {
            const cards = [...from.querySelectorAll('.kb-card')];

            from.insertBefore(card, cards[oldIndex] || null);

            select.value = oldStatus;

            notify('Не удалось сохранить. Проверьте соединение.', true);
        } finally {
            card.classList.remove('kb-saving');
            setBusy(false);
            refreshBoard();
        }
    }

    if (typeof Sortable !== 'undefined') {
        lists.forEach(list => {
            const sortable = new Sortable(list, {
                group: 'taskflow-kanban',
                animation: 180,
                draggable: '.kb-card',
                filter: 'a, button, select, input, textarea, option',
                preventOnFilter: false,
                ghostClass: 'kb-ghost',
                dragClass: 'kb-drag',

                sort: false,

                forceFallback: true,
                fallbackOnBody: true,
                fallbackTolerance: 4,

                delay: 150,
                delayOnTouchOnly: true,
                touchStartThreshold: 5,

                scroll: true,
                bubbleScroll: true,
                scrollSensitivity: 70,
                scrollSpeed: 12,

                onEnd(event) {
                    if (event.from === event.to) return;

                    moveCard(
                        event.item,
                        event.from,
                        event.to,
                        event.oldDraggableIndex ?? event.oldIndex
                    );
                }
            });

            sortables.push(sortable);
        });
    }

    board.addEventListener('change', event => {
        const select = event.target.closest('.kb-status');

        if (!select) return;

        const card = select.closest('.kb-card');
        const from = card.closest('.kb-list');

        if (saving) {
            select.value = from.dataset.status;
            return;
        }

        const to = lists.find(
            list => list.dataset.status === select.value
        );

        if (!to || from === to) return;

        const oldIndex = [...from.querySelectorAll('.kb-card')]
            .indexOf(card);

        to.appendChild(card);

        moveCard(card, from, to, oldIndex);
    });

    refreshBoard();
});
