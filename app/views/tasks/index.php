
<!-- Заголовок страницы -->
<div class="page-heading">

    <div>
        <span class="eyebrow">МОИ ПЛАНЫ</span>

        <h1>Мои задачи</h1>

        <p class="muted">
            Управляйте планами и следите за результатом.
        </p>
    </div>

    <a class="btn btn-primary" href="<?= e(url('tasks/create')) ?>">
        ＋ Добавить задачу
    </a>

</div>


<!-- Панель фильтрации -->
<form
    class="filter-bar"
    method="get"
    action="<?= e(url('tasks')) ?>"
>

    <!-- Поиск -->
    <input
        type="search"
        name="q"
        value="<?= e($filters['q'] ?? '') ?>"
        placeholder="Поиск по названию или описанию..."
    >


    <!-- Статус -->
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
                <?= ($filters['status'] ?? '') === $k ? 'selected' : '' ?>
            >
                <?= e($v) ?>
            </option>

        <?php endforeach; ?>

    </select>


    <!-- Приоритет -->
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
                <?= ($filters['priority'] ?? '') === $k ? 'selected' : '' ?>
            >
                <?= e($v) ?>
            </option>

        <?php endforeach; ?>

    </select>


    <!-- Кнопки -->
    <button type="submit" class="btn btn-dark">
        Применить
    </button>

    <a class="btn btn-ghost" href="<?= e(url('tasks')) ?>">
        Сбросить
    </a>

</form>


<!-- Список задач -->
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

    <div class="task-list">

        <?php foreach ($tasks as $task): ?>

            <article class="task-row">

                <!-- Выполнение -->
                <div class="task-check <?= $task['status'] === 'done' ? 'checked' : '' ?>">
                    <?= $task['status'] === 'done' ? '✓' : '' ?>
                </div>


                <!-- Информация -->
                <div class="task-main">

                    <strong>
                        <?= e($task['title']) ?>
                    </strong>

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
                                <a href="<?= e(url('tasks/download?id=' . (int)$file['id'])) ?>">
                                    ↳ <?= e($file['original_name']) ?>
                                    <small>(<?= e(number_format(((int)$file['file_size']) / 1024, 0, ',', ' ')) ?> КБ)</small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </div>


                <!-- Приоритет -->
                <span class="pill priority-<?= e($task['priority']) ?>">
                    <?= e(priority_label($task['priority'])) ?>
                </span>


                <!-- Статус -->
                <span class="pill status-<?= e($task['status']) ?>">
                    <?= e(status_label($task['status'])) ?>
                </span>


                <!-- Дата -->
                <span class="task-date <?= task_is_overdue($task) ? 'overdue' : '' ?>">
                    <?= e(format_date($task['deadline'])) ?>
                </span>


                <!-- Редактирование -->
                <a
                    class="icon-link"
                    title="Редактировать"
                    href="<?= e(url('tasks/edit?id=' . $task['id'])) ?>"
                >
                    ✎
                </a>


                <!-- Удаление -->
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
                    >
                        ×
                    </button>

                </form>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
