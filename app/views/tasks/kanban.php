<?php

$statuses = [
    'todo' => 'К выполнению',
    'in_progress' => 'В процессе',
    'done' => 'Выполнено'
];

$priorities = [
    'low' => 'Низкий',
    'medium' => 'Средний',
    'high' => 'Высокий',
    'urgent' => 'Срочный'
];

$total = array_sum(array_map('count', $columns));
$completed = count($columns['done']);

$progress = $total > 0
    ? round($completed / $total * 100)
    : 0;

?>

<section class="kb-page"
         id="kanbanBoard"
         data-update-url="<?= e(url('tasks/status')) ?>">

    <form id="kanbanCsrf" hidden>
        <?= csrf_field() ?>
    </form>

    <div class="kb-header">

        <div>
            <h1>Канбан-доска</h1>

            <p>
                Управляйте задачами и отслеживайте прогресс.
            </p>
        </div>

        <a class="kb-add"
           href="<?= e(url('tasks/create')) ?>">
            + Новая задача
        </a>

    </div>

    <div class="kb-summary">

        <div class="kb-summary-top">

            <div>
                <span>Общий прогресс</span>

                <strong id="kbProgressText">
                    <?= $progress ?>%
                </strong>
            </div>

            <span id="kbCompleted">
                <?= $completed ?> из <?= $total ?> выполнено
            </span>

        </div>

        <div class="kb-progress">

            <div id="kbProgressBar"
                 style="width: <?= $progress ?>%">
            </div>

        </div>

    </div>

    <div class="kb-hint">
        Перетаскивайте карточки между колонками
        или меняйте статус через меню задачи.
    </div>

    <div class="kb-board">

        <?php foreach ($statuses as $status => $name): ?>

            <section class="kb-column"
                     data-column="<?= e($status) ?>">

                <div class="kb-column-header">

                    <div class="kb-column-title">

                        <span class="kb-dot <?= e($status) ?>"></span>

                        <h2><?= e($name) ?></h2>

                        <span class="kb-count">
                            <?= count($columns[$status]) ?>
                        </span>

                    </div>

                </div>

                <div class="kb-list"
                     data-status="<?= e($status) ?>">

                    <?php foreach ($columns[$status] as $task): ?>

                        <article class="kb-card"
                                 data-id="<?= (int) $task['id'] ?>">

                            <div class="kb-card-top">

                                <span class="kb-priority <?= e($task['priority']) ?>">

                                    <?= e(
                                        $priorities[$task['priority']]
                                        ?? 'Средний'
                                    ) ?>

                                </span>

                                <?php if (!empty($task['category_name'])): ?>

                                    <?php
                                    $categoryColor = preg_match(
                                        '/^#[0-9a-fA-F]{6}$/D',
                                        $task['category_color'] ?? ''
                                    )
                                        ? $task['category_color']
                                        : '#7664d8';
                                    ?>

                                    <span
                                        class="category-tag"
                                        style="--category-color: <?= e($categoryColor) ?>"
                                        title="<?= e($task['category_name']) ?>"
                                    >
                                        <?= e($task['category_name']) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <a class="kb-task-title"
                               href="<?= e(url(
                                   'tasks/edit?id=' . (int) $task['id']
                               )) ?>">

                                <?= e($task['title']) ?>

                            </a>

                            <?php if (!empty($task['description'])): ?>

                                <p class="kb-description">
                                    <?= e($task['description']) ?>
                                </p>

                            <?php endif; ?>

                            <div class="kb-deadline">

                                <?php if (!empty($task['deadline'])): ?>

                                    <span>
                                        ◷ <?= e(date(
                                            'd.m.Y H:i',
                                            strtotime($task['deadline'])
                                        )) ?>
                                    </span>

                                <?php else: ?>

                                    <span>Без срока</span>

                                <?php endif; ?>

                            </div>

                            <select class="kb-status"
                                    aria-label="Статус задачи">

                                <?php foreach ($statuses as $value => $label): ?>

                                    <option
                                        value="<?= e($value) ?>"
                                        <?= $status === $value
                                            ? 'selected' : '' ?>
                                    >

                                        <?= e($label) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </article>

                    <?php endforeach; ?>

                </div>

                <div class="kb-empty"
                     <?= count($columns[$status]) ? 'hidden' : '' ?>>

                    Здесь пока нет задач

                </div>

            </section>

        <?php endforeach; ?>

    </div>

    <div class="kb-toast"
         id="kbToast"
         role="status"
         aria-live="polite"
         hidden>
    </div>

</section>