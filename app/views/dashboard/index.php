<div class="page-heading">
    <div>
        <h1>
            Добро пожаловать, <?= e(current_user()['name']) ?>!
        </h1>

        <p class="muted">
            <?= e(setting('welcome_text', 'Вот что происходит с вашими задачами сегодня.')) ?>
        </p>
    </div>

    <a class="btn btn-primary" href="<?= e(url('tasks/create')) ?>">
        ＋ Новая задача
    </a>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon purple">☷</div>

        <span>Всего задач</span>

        <strong>
            <?= (int)($counts['total'] ?? 0) ?>
        </strong>

        <small>Все ваши дела</small>
    </div>


    <div class="stat-card">
        <div class="stat-icon green">✓</div>

        <span>Выполнено</span>

        <strong>
            <?= (int)($counts['done_count'] ?? 0) ?>
        </strong>

        <small>Отличная работа!</small>
    </div>


    <div class="stat-card">
        <div class="stat-icon blue">◷</div>

        <span>В процессе</span>

        <strong>
            <?= (int)($counts['progress_count'] ?? 0) ?>
        </strong>

        <small>Задачи в работе</small>
    </div>


    <div class="stat-card">
        <div class="stat-icon orange">!</div>

        <span>Просрочено</span>

        <strong>
            <?= (int)($counts['overdue_count'] ?? 0) ?>
        </strong>

        <small>Требуют внимания</small>
    </div>

</div>

<div class="reminder-grid">
    <section class="reminder-card">
        <div class="section-heading">
            <div><h2>Скоро срок</h2><p class="muted">Задачи на ближайшие 24 часа</p></div>
            <span class="count-badge"><?= count($upcoming ?? []) ?></span>
        </div>
        <?php if (empty($upcoming)): ?>
            <p class="muted">Нет задач с близким сроком.</p>
        <?php else: ?>
            <?php foreach (array_slice($upcoming, 0, 4) as $item): ?>
                <a class="reminder-item" href="<?= e(url('tasks/edit?id=' . (int)$item['id'])) ?>">
                    <strong><?= e($item['title']) ?></strong><span><?= e(format_date($item['deadline'])) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
    <section class="reminder-card">
        <div class="section-heading">
            <div><h2>Просроченные</h2><p class="muted">Требуют вашего внимания</p></div>
            <span class="count-badge"><?= count($overdue ?? []) ?></span>
        </div>
        <?php if (empty($overdue)): ?>
            <p class="muted">Просроченных задач нет. Отлично!</p>
        <?php else: ?>
            <?php foreach (array_slice($overdue, 0, 4) as $item): ?>
                <a class="reminder-item overdue" href="<?= e(url('tasks/edit?id=' . (int)$item['id'])) ?>">
                    <strong><?= e($item['title']) ?></strong><span><?= e(format_date($item['deadline'])) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

<div class="section-heading">
    <div>
        <h2>Последние задачи</h2>

        <p class="muted">
            Быстрый доступ к вашим делам
        </p>
    </div>

    <a class="text-link" href="<?= e(url('tasks')) ?>">
        Все задачи →
    </a>
</div>


<?php if (!$tasks): ?>

    <div class="empty-state">

        <div class="empty-icon">✦</div>

        <h3>Пока здесь пусто</h3>

        <p>
            Создайте первую задачу — и начните планировать свой день.
        </p>

        <a class="btn btn-primary" href="<?= e(url('tasks/create')) ?>">
            Создать задачу
        </a>

    </div>

<?php else: ?>

    <div class="task-list">

        <?php foreach ($tasks as $task): ?>

            <article class="task-row">

                <div class="task-check <?= $task['status'] === 'done' ? 'checked' : '' ?>">
                    <?= $task['status'] === 'done' ? '✓' : '' ?>
                </div>

                <div class="task-main">

                    <strong>
                        <?= e($task['title']) ?>
                    </strong>

                    <small>
                        <?= e(mb_strimwidth($task['description'], 0, 95, '…')) ?>
                    </small>
                    <?php if (!empty($attachments[$task['id']])): ?>
                        <div class="task-attachments">
                            <?php foreach ($attachments[$task['id']] as $file): ?>
                                <a href="<?= e(url('tasks/download?id=' . (int)$file['id'])) ?>">📎 <?= e($file['original_name']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </div>

                <span class="pill priority-<?= e($task['priority']) ?>">
                    <?= e(priority_label($task['priority'])) ?>
                </span>

                <span class="pill status-<?= e($task['status']) ?>">
                    <?= e(status_label($task['status'])) ?>
                </span>

                <span class="task-date <?= task_is_overdue($task) ? 'overdue' : '' ?>">
                    <?= e(format_date($task['deadline'])) ?>
                </span>

                <a
                    class="icon-link"
                    href="<?= e(url('tasks/edit?id=' . $task['id'])) ?>"
                >
                    ↗
                </a>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>