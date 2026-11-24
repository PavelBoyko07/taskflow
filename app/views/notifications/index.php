<div class="page-heading">
    <div>
        <span class="eyebrow">КОНТРОЛЬ СРОКОВ</span>
        <h1>Напоминания</h1>
        <p class="muted">
            Здесь собраны просроченные задачи и задачи,
            срок которых наступит в ближайшие 24 часа.
        </p>
    </div>
</div>

<?php
$upcoming = is_array($upcoming ?? null) ? $upcoming : [];
$overdue = is_array($overdue ?? null) ? $overdue : [];
?>

<div class="reminder-page-grid">

    <!-- Скоро срок -->
    <section class="reminder-card">
        <div class="section-heading">
            <div>
                <h2>Скоро срок</h2>
                <p class="muted">Ближайшие 24 часа</p>
            </div>

            <span class="count-badge">
                <?= count($upcoming) ?>
            </span>
        </div>

        <?php if (empty($upcoming)): ?>

            <div class="empty-state compact">
                <p>Нет задач с приближающимся сроком.</p>
            </div>

        <?php else: ?>

            <?php foreach ($upcoming as $item): ?>
                <a
                    class="reminder-item"
                    href="<?= e(url('tasks/edit?id=' . (int)($item['id'] ?? 0))) ?>"
                >
                    <div>
                        <strong>
                            <?= e($item['title'] ?? 'Без названия') ?>
                        </strong>

                        <span>
                            <?= !empty($item['deadline'])
                                ? e(format_date($item['deadline']))
                                : 'Срок не указан' ?>
                        </span>
                    </div>

                    <span class="reminder-arrow">→</span>
                </a>
            <?php endforeach; ?>

        <?php endif; ?>
    </section>

    <!-- Просроченные задачи -->
    <section class="reminder-card">
        <div class="section-heading">
            <div>
                <h2>Просроченные задачи</h2>
                <p class="muted">Не выполнены в установленный срок</p>
            </div>

            <span class="count-badge overdue-count">
                <?= count($overdue) ?>
            </span>
        </div>

        <?php if (empty($overdue)): ?>

            <div class="empty-state compact">
                <p>Просроченных задач нет.</p>
            </div>

        <?php else: ?>

            <?php foreach ($overdue as $item): ?>
                <a
                    class="reminder-item overdue"
                    href="<?= e(url('tasks/edit?id=' . (int)($item['id'] ?? 0))) ?>"
                >
                    <div>
                        <strong>
                            <?= e($item['title'] ?? 'Без названия') ?>
                        </strong>

                        <span>
                            <?= !empty($item['deadline'])
                                ? e(format_date($item['deadline']))
                                : 'Срок не указан' ?>
                        </span>
                    </div>

                    <span class="reminder-arrow">→</span>
                </a>
            <?php endforeach; ?>

        <?php endif; ?>
    </section>

</div>

<p class="form-hint">
    Напоминания отображаются внутри TaskFlow.
    Для обновления списка откройте эту страницу повторно.
</p>
