
<?php

$statusNames = [
    'todo' => 'К выполнению',
    'in_progress' => 'В процессе',
    'done' => 'Выполнено'
];

$priorityNames = [
    'low' => 'Низкий',
    'medium' => 'Средний',
    'high' => 'Высокий',
    'urgent' => 'Срочный'
];

?>

<div class="page-heading">
    <div>
        <span class="eyebrow">ПАНЕЛЬ УПРАВЛЕНИЯ</span>

        <h1>Администрирование</h1>

        <p class="muted">
            Управление пользователями, задачами
            и настройками системы.
        </p>
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <span>Всего задач</span>
        <strong><?= (int)$stats['total'] ?></strong>
        <small>Задачи всех пользователей</small>
    </div>

    <div class="stat-card">
        <span>Активные</span>
        <strong><?= (int)$stats['active_count'] ?></strong>
        <small>Ожидают выполнения</small>
    </div>

    <div class="stat-card">
        <span>Выполненные</span>
        <strong class="admin-text-green">
            <?= (int)$stats['done_count'] ?>
        </strong>
        <small>Успешно завершены</small>
    </div>

    <div class="stat-card">
        <span>Просроченные</span>
        <strong class="admin-text-red">
            <?= (int)$stats['overdue_count'] ?>
        </strong>
        <small>Требуют внимания</small>
    </div>

</div>

<div class="admin-navigation">

    <a href="#admin-users" class="btn btn-ghost">
        Пользователи
    </a>

    <a href="#admin-tasks" class="btn btn-ghost">
        Все задачи
    </a>

    <a href="#admin-settings" class="btn btn-ghost">
        Настройки
    </a>

    <a href="#admin-feedback" class="btn btn-ghost">
        Обратная связь
    </a>

</div>

<section id="admin-users" class="admin-section">

    <div class="section-heading">
        <div>
            <h2>Пользователи</h2>

            <p class="muted">
                Управление учётными записями
            </p>
        </div>

        <span class="count-badge">
            <?= count($users) ?> аккаунтов
        </span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Пользователь</th>
                    <th>Почта</th>
                    <th>Роль</th>
                    <th>Задачи</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($users as $u): ?>

                    <tr>

                        <td>
                            <strong>
                                <?= e($u['name']) ?>
                            </strong>

                            <small class="table-sub">
                                С <?= e(date(
                                    'd.m.Y',
                                    strtotime($u['created_at'])
                                )) ?>
                            </small>
                        </td>

                        <td>
                            <?= e($u['email']) ?>
                        </td>

                        <td>
                            <?= $u['role'] === 'admin'
                                ? 'Администратор'
                                : 'Пользователь' ?>
                        </td>

                        <td>
                            <a
                                class="admin-task-count"
                                href="<?= e(url('admin')) ?>?user_id=<?= (int)$u['id'] ?>#admin-tasks"
                            >
                                <?= (int)$u['task_count'] ?>
                                задач
                            </a>
                        </td>

                        <td>
                            <span class="pill <?= $u['is_active']
                                ? 'status-done'
                                : 'status-todo' ?>">

                                <?= $u['is_active']
                                    ? 'Активен'
                                    : 'Отключён' ?>

                            </span>
                        </td>

                        <td>

                            <div class="admin-user-actions">

                                <a
                                    class="btn btn-small btn-ghost"
                                    href="<?= e(url('admin')) ?>?user_id=<?= (int)$u['id'] ?>#admin-tasks"
                                >
                                    Задачи
                                </a>

                                <?php if ($u['role'] !== 'admin'): ?>

                                    <form
                                        method="post"
                                        action="<?= e(url('admin/user-toggle')) ?>"
                                    >

                                        <?= csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$u['id'] ?>"
                                        >

                                        <button class="btn btn-small btn-ghost">
                                            <?= $u['is_active']
                                                ? 'Отключить'
                                                : 'Включить' ?>
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

</section>

<section id="admin-tasks" class="admin-section">

    <div class="section-heading spaced">

        <div>
            <h2>Задачи пользователей</h2>

            <p class="muted">
                Просмотр и фильтрация всех задач системы
            </p>
        </div>

        <span class="count-badge">
            Найдено: <?= count($tasks) ?>
        </span>

    </div>

    <form
        method="get"
        action="<?= e(url('admin')) ?>#admin-tasks"
        class="admin-filter-panel"
    >

        <div class="admin-filter-grid">

            <label class="admin-filter-search">
                Поиск

                <input
                    type="search"
                    name="q"
                    placeholder="Задача, имя или почта..."
                    value="<?= e($filters['q']) ?>"
                    maxlength="160"
                >
            </label>

            <label>
                Пользователь

                <select name="user_id">

                    <option value="0">
                        Все пользователи
                    </option>

                    <?php foreach ($users as $u): ?>

                        <option
                            value="<?= (int)$u['id'] ?>"
                            <?= $filters['user_id'] === (int)$u['id']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($u['name']) ?>
                            (<?= e($u['email']) ?>)
                        </option>

                    <?php endforeach; ?>

                </select>
            </label>

            <label>
                Статус

                <select name="status">

                    <option value="">
                        Все статусы
                    </option>

                    <?php foreach ($statusNames as $code => $name): ?>

                        <option
                            value="<?= e($code) ?>"
                            <?= $filters['status'] === $code
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </label>

            <label>
                Приоритет

                <select name="priority">

                    <option value="">
                        Все приоритеты
                    </option>

                    <?php foreach ($priorityNames as $code => $name): ?>

                        <option
                            value="<?= e($code) ?>"
                            <?= $filters['priority'] === $code
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </label>

        </div>

        <div class="admin-filter-bottom">

            <label class="admin-checkbox">

                <input
                    type="checkbox"
                    name="overdue"
                    value="1"
                    <?= $filters['overdue'] ? 'checked' : '' ?>
                >

                Только просроченные

            </label>

            <div class="admin-filter-actions">

                <a
                    href="<?= e(url('admin')) ?>#admin-tasks"
                    class="btn btn-ghost"
                >
                    Сбросить
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Применить фильтры
                </button>

            </div>

        </div>

    </form>

    <?php if (!$tasks): ?>

        <div class="empty-state">

            <h3>Задачи не найдены</h3>

            <p>
                Измените параметры поиска или сбросьте фильтры.
            </p>

            <a
                href="<?= e(url('admin')) ?>#admin-tasks"
                class="btn btn-primary"
            >
                Показать все задачи
            </a>

        </div>

    <?php else: ?>

        <div class="table-wrap admin-tasks-table">

            <table>

                <thead>
                    <tr>
                        <th>Задача</th>
                        <th>Пользователь</th>
                        <th>Категория</th>
                        <th>Приоритет</th>
                        <th>Статус</th>
                        <th>Срок выполнения</th>
                        <th>Создана</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($tasks as $task): ?>

                        <tr>

                            <td class="admin-task-title">

                                <strong>
                                    <?= e($task['title']) ?>
                                </strong>

                                <?php if (!empty($task['description'])): ?>

                                    <details class="admin-task-description">

                                        <summary>
                                            Описание
                                        </summary>

                                        <p>
                                            <?= nl2br(e($task['description'])) ?>
                                        </p>

                                    </details>

                                <?php endif; ?>

                            </td>

                            <td>

                                <strong>
                                    <?= e($task['user_name']) ?>
                                </strong>

                                <small class="table-sub">
                                    <?= e($task['user_email']) ?>
                                </small>

                            </td>

                            <td>
                                <?= e($task['category_name']
                                    ?? 'Без категории') ?>
                            </td>

                            <td>

                                <span class="pill priority-<?= e($task['priority']) ?>">

                                    <?= e(
                                        $priorityNames[$task['priority']]
                                        ?? $task['priority']
                                    ) ?>

                                </span>

                            </td>

                            <td>

                                <span class="pill status-<?= e($task['status']) ?>">

                                    <?= e(
                                        $statusNames[$task['status']]
                                        ?? $task['status']
                                    ) ?>

                                </span>

                            </td>

                            <td>

                                <?php if ($task['deadline']): ?>

                                    <span class="<?= $task['is_overdue']
                                        ? 'admin-text-red'
                                        : '' ?>">

                                        <?= e(date(
                                            'd.m.Y H:i',
                                            strtotime($task['deadline'])
                                        )) ?>

                                    </span>

                                    <?php if ($task['is_overdue']): ?>

                                        <small class="admin-overdue-label">
                                            Просрочена
                                        </small>

                                    <?php endif; ?>

                                <?php else: ?>

                                    <span class="muted">
                                        Не установлен
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <?= e(date(
                                    'd.m.Y',
                                    strtotime($task['created_at'])
                                )) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>

<section id="admin-settings" class="admin-section">

    <div class="section-heading spaced">

        <div>
            <h2>Глобальные настройки</h2>

            <p class="muted">
                Параметры, общие для всех пользователей
            </p>
        </div>

    </div>

    <div class="form-card">

        <form
            method="post"
            action="<?= e(url('admin/settings')) ?>"
            class="form-stack"
        >

            <?= csrf_field() ?>

            <label>

                Название приложения

                <input
                    name="site_title"
                    value="<?= e(setting('site_title', 'TaskFlow')) ?>"
                    maxlength="80"
                >

            </label>

            <label>

                Приветствие на главной панели

                <textarea
                    name="welcome_text"
                    rows="3"
                    maxlength="250"
                ><?= e(setting(
                    'welcome_text',
                    'Вот что происходит с вашими задачами сегодня.'
                )) ?></textarea>

            </label>

            <button class="btn btn-primary">
                Сохранить настройки
            </button>

        </form>

    </div>

</section>

<section id="admin-feedback" class="admin-section">

    <div class="section-heading spaced">

        <div>
            <h2>Обратная связь</h2>

            <p class="muted">
                Последние сообщения пользователей
            </p>
        </div>

        <span class="count-badge">
            <?= count($feedback) ?> сообщений
        </span>

    </div>

    <div class="feedback-list">

        <?php if (!$feedback): ?>

            <div class="empty-state compact">
                <p class="muted">
                    Сообщений пока нет.
                </p>
            </div>

        <?php endif; ?>

        <?php foreach ($feedback as $f): ?>

            <article>

                <div>

                    <strong>
                        <?= e($f['name']) ?>
                    </strong>

                    <small>

                        <?= e($f['email']) ?>

                        ·

                        <?= e(date(
                            'd.m.Y H:i',
                            strtotime($f['created_at'])
                        )) ?>

                    </small>

                </div>

                <p>
                    <?= nl2br(e($f['message'])) ?>
                </p>

            </article>

        <?php endforeach; ?>

    </div>

</section>
