<style>
    .task-row > button.task-complete-btn {
        appearance: none;
        -webkit-appearance: none;
        display: grid !important;
        place-items: center;
        position: relative;
        box-sizing: border-box;
        width: 23px !important;
        height: 23px !important;
        min-width: 23px !important;
        min-height: 23px !important;
        max-width: 23px;
        max-height: 23px;
        padding: 0 !important;
        margin: 0 !important;
        border: 1.5px solid var(--muted, #9292a5);
        border-radius: 50% !important;
        background: transparent !important;
        box-shadow: none !important;
        color: #ffffff;
        cursor: pointer;
        align-self: center;
        justify-self: center;
        flex-shrink: 0;
        line-height: 1;
        transform: none !important;
        transition: background .2s ease,
                    border-color .2s ease;
    }

    .task-row > button.task-complete-btn svg {
        display: block;
        width: 14px;
        height: 14px;
        margin: 0;
        padding: 0;
        opacity: 0;
        transform: scale(.6);
        pointer-events: none;
        transition: opacity .2s ease,
                    transform .2s ease;
    }

    .task-row > button.task-complete-btn:hover {
        border-color: #2da77b;
        background: rgba(45, 167, 123, .12) !important;
    }

    .task-row > button.task-complete-btn.checked {
        background: #2da77b !important;
        border-color: #2da77b !important;
        color: #ffffff;
    }

    .task-row > button.task-complete-btn.checked svg {
        opacity: 1;
        transform: scale(1);
    }

    .task-row > button.task-complete-btn.checked:hover {
        background: #24936c !important;
        border-color: #24936c !important;
    }

    .task-row > button.task-complete-btn:disabled {
        opacity: .6;
        cursor: wait;
    }

    .task-row > button.task-complete-btn:focus-visible {
        outline: 3px solid rgba(45, 167, 123, .35);
        outline-offset: 3px;
    }

    .task-row.task-completed .task-main > strong {
        color: var(--muted, #9292a5);
        text-decoration: line-through;
        text-decoration-thickness: 1.5px;
    }

    .task-row.task-completed .task-main > small {
        opacity: .65;
    }

    .task-row.task-completed .category-tag {
        opacity: .75;
    }

    .task-row .task-status-label.status-done {
        background: rgba(45, 167, 123, .14);
        color: #2da77b;
    }

    [data-theme="dark"] .task-row > button.task-complete-btn {
        border-color: #555b76;
    }

    [data-theme="dark"] .task-row > button.task-complete-btn:hover {
        border-color: #2da77b;
    }

    [data-theme="dark"] .task-row > button.task-complete-btn.checked {
        background: #2da77b !important;
        border-color: #2da77b !important;
    }

    [data-theme="dark"] .task-row .task-status-label.status-done {
        background: rgba(45, 167, 123, .18);
        color: #65d6ad;
    }

    @media (max-width: 760px) {
        .task-row > button.task-complete-btn {
            width: 26px !important;
            height: 26px !important;
            min-width: 26px !important;
            min-height: 26px !important;
            max-width: 26px;
            max-height: 26px;
        }

        .task-row > button.task-complete-btn svg {
            width: 16px;
            height: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .task-row > button.task-complete-btn,
        .task-row > button.task-complete-btn svg {
            transition: none;
        }
    }
</style>

<div class="page-heading">

    <div>
        <h1>Мои задачи</h1>

        <p class="muted">
            Управляйте планами и следите за результатом.
        </p>
    </div>

    <a class="btn btn-primary"
       href="<?= e(url('tasks/create')) ?>">

        ＋ Добавить задачу

    </a>

</div>

<form
    class="filter-bar"
    method="get"
    action="<?= e(url('tasks')) ?>"
>

    <input
        type="search"
        name="q"
        value="<?= e($filters['q'] ?? '') ?>"
        placeholder="Поиск по названию или описанию..."
    >

    <select
        name="status"
        class="js-custom-select"
        data-placeholder="Все статусы"
    >

        <option value="">Все статусы</option>

        <?php foreach ([
            'todo' => 'Новая',
            'in_progress' => 'В работе',
            'done' => 'Выполнена'
        ] as $k => $v): ?>

            <option
                value="<?= e($k) ?>"
                <?= ($filters['status'] ?? '') === $k
                    ? 'selected' : '' ?>
            >
                <?= e($v) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <select
        name="priority"
        class="js-custom-select"
        data-placeholder="Все приоритеты"
    >

        <option value="">Все приоритеты</option>

        <?php foreach ([
            'low' => 'Низкий',
            'medium' => 'Средний',
            'high' => 'Высокий',
            'urgent' => 'Срочный'
        ] as $k => $v): ?>

            <option
                value="<?= e($k) ?>"
                <?= ($filters['priority'] ?? '') === $k
                    ? 'selected' : '' ?>
            >
                <?= e($v) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <select
        name="category"
        class="js-custom-select"
        data-placeholder="Все категории"
    >

        <option value="">Все категории</option>

        <option
            value="none"
            <?= ($filters['category'] ?? '') === 'none'
                ? 'selected' : '' ?>
        >
            Без категории
        </option>

        <?php foreach (($categories ?? []) as $category): ?>

            <option
                value="<?= (int) $category['id'] ?>"
                <?= (string) ($filters['category'] ?? '')
                    === (string) $category['id']
                    ? 'selected' : '' ?>
            >
                <?= e($category['name']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit" class="btn btn-dark">
        Применить
    </button>

    <a class="btn btn-ghost"
       href="<?= e(url('tasks')) ?>">

        Сбросить

    </a>

</form>

<form id="taskCompleteCsrf" hidden>
    <?= csrf_field() ?>
</form>

<?php if (!$tasks): ?>

    <div class="empty-state">

        <div class="empty-icon">⌕</div>

        <h3>Задачи не найдены</h3>

        <p>
            Измените параметры поиска или создайте новую задачу.
        </p>

        <a
            class="btn btn-primary"
            href="<?= e(url('tasks/create')) ?>"
        >
            Создать задачу
        </a>

    </div>

<?php else: ?>

    <div class="task-list" id="taskList">

        <?php foreach ($tasks as $task): ?>

            <?php
            $isCompleted = $task['status'] === 'done';

            $toggleLabel = $isCompleted
                ? 'Снять отметку о выполнении'
                : 'Отметить задачу выполненной';
            ?>

            <article
                class="task-row <?= $isCompleted
                    ? 'task-completed' : '' ?>"
            >

                <button
                    type="button"
                    class="task-check task-complete-btn <?= $isCompleted
                        ? 'checked' : '' ?>"
                    data-id="<?= (int) $task['id'] ?>"
                    data-status="<?= e($task['status']) ?>"
                    data-url="<?= e(url('tasks/status')) ?>"
                    aria-pressed="<?= $isCompleted
                        ? 'true' : 'false' ?>"
                    aria-label="<?= e($toggleLabel) ?>"
                    title="<?= e($toggleLabel) ?>"
                >

                    <svg
                        width="14"
                        height="14"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="3"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M5 12l4 4L19 6"/>
                    </svg>

                </button>

                <div class="task-main">

                    <strong>
                        <?= e($task['title']) ?>
                    </strong>

                    <?php if (!empty($task['category_name'])): ?>

                        <?php
                        $categoryColor = preg_match(
                            '/^#[0-9a-fA-F]{6}$/D',
                            $task['category_color'] ?? ''
                        )
                            ? $task['category_color']
                            : '#7664d8';
                        ?>

                        <a
                            class="category-tag"
                            style="--category-color: <?= e($categoryColor) ?>"
                            href="<?= e(url(
                                'tasks?category=' .
                                (int) $task['category_id']
                            )) ?>"
                            title="Показать задачи этой категории"
                        >
                            <?= e($task['category_name']) ?>
                        </a>

                    <?php endif; ?>

                    <small>

                        <?= e(mb_strimwidth(
                            $task['description'] ?? '',
                            0,
                            110,
                            '…'
                        )) ?>

                    </small>

                    <?php if (!empty($attachments[$task['id']])): ?>

                        <div class="task-attachments">

                            <?php foreach ($attachments[$task['id']] as $file): ?>

                                <a href="<?= e(url(
                                    'tasks/download?id=' .
                                    (int) $file['id']
                                )) ?>">

                                    ↳ <?= e($file['original_name']) ?>

                                    <small>

                                        (<?= e(number_format(
                                            ((int) $file['file_size']) / 1024,
                                            0,
                                            ',',
                                            ' '
                                        )) ?> КБ)

                                    </small>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </div>

                <span class="pill priority-<?= e($task['priority']) ?>">

                    <?= e(priority_label($task['priority'])) ?>

                </span>

                <span class="pill task-status-label status-<?= e($task['status']) ?>">

                    <?= e(status_label($task['status'])) ?>

                </span>

                <span
                    class="task-date <?= task_is_overdue($task)
                        ? 'overdue' : '' ?>"
                >

                    <?= e(format_date($task['deadline'])) ?>

                </span>

                <a
                    class="icon-link"
                    title="Редактировать"
                    aria-label="Редактировать задачу"
                    href="<?= e(url(
                        'tasks/edit?id=' . (int) $task['id']
                    )) ?>"
                >
                    ✎
                </a>

                <form
                    method="post"
                    action="<?= e(url('tasks/delete')) ?>"
                    data-confirm="Удалить эту задачу?"
                >

                    <?= csrf_field() ?>

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $task['id'] ?>"
                    >

                    <button
                        type="submit"
                        class="icon-button danger"
                        title="Удалить"
                        aria-label="Удалить задачу"
                    >
                        ×
                    </button>

                </form>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<script>
(function () {
    'use strict';

    const taskList = document.getElementById('taskList');
    const csrfForm = document.getElementById('taskCompleteCsrf');

    if (!taskList || !csrfForm) {
        return;
    }

    taskList.addEventListener('click', async function (event) {

        const button = event.target.closest('.task-complete-btn');

        if (!button || button.disabled) {
            return;
        }

        event.preventDefault();

        const row = button.closest('.task-row');

        if (!row) {
            return;
        }

        const currentStatus = button.dataset.status;

        const nextStatus = currentStatus === 'done'
            ? 'todo'
            : 'done';

        const formData = new FormData(csrfForm);

        formData.set('id', button.dataset.id);
        formData.set('status', nextStatus);

        button.disabled = true;

        try {

            const response = await fetch(button.dataset.url, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(
                    'Ошибка сервера: ' + response.status
                );
            }

            const result = await response.json();

            if (!result.success) {
                throw new Error(
                    result.message ||
                    'Не удалось изменить статус задачи.'
                );
            }

            const savedStatus = result.status || nextStatus;

            const completed = savedStatus === 'done';

            button.dataset.status = savedStatus;

            button.classList.toggle(
                'checked',
                completed
            );

            row.classList.toggle(
                'task-completed',
                completed
            );

            button.setAttribute(
                'aria-pressed',
                String(completed)
            );

            const buttonLabel = completed
                ? 'Снять отметку о выполнении'
                : 'Отметить задачу выполненной';

            button.setAttribute(
                'aria-label',
                buttonLabel
            );

            button.title = buttonLabel;

            const statusLabel = row.querySelector(
                '.task-status-label'
            );

            if (statusLabel) {

                statusLabel.classList.remove(
                    'status-todo',
                    'status-in_progress',
                    'status-done'
                );

                statusLabel.classList.add(
                    'status-' + savedStatus
                );

                const labels = {
                    todo: 'Новая',
                    in_progress: 'В работе',
                    done: 'Выполнена'
                };

                statusLabel.textContent =
                    labels[savedStatus] || savedStatus;
            }

            const deadline = row.querySelector('.task-date');

            if (deadline && completed) {
                deadline.classList.remove('overdue');
            }

            const statusFilter = document.querySelector(
                '.filter-bar [name="status"]'
            );

            if (
                !completed ||
                (
                    statusFilter &&
                    statusFilter.value &&
                    statusFilter.value !== savedStatus
                )
            ) {
                window.location.reload();
            }

        } catch (error) {

            console.error(
                'Ошибка изменения статуса:',
                error
            );

            alert(
                'Не удалось изменить статус задачи. ' +
                'Попробуйте ещё раз.'
            );

        } finally {

            button.disabled = false;

        }

    });

})();
</script>