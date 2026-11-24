<?php
$monthNames = [
    1 => 'Январь',
    2 => 'Февраль',
    3 => 'Март',
    4 => 'Апрель',
    5 => 'Май',
    6 => 'Июнь',
    7 => 'Июль',
    8 => 'Август',
    9 => 'Сентябрь',
    10 => 'Октябрь',
    11 => 'Ноябрь',
    12 => 'Декабрь'
];

$monthTitle = $monthNames[(int)$firstDay->format('n')]
    . ' ' . $firstDay->format('Y');

$previousMonth = $firstDay->modify('-1 month')->format('Y-m');
$nextMonth = $firstDay->modify('+1 month')->format('Y-m');

$today = date('Y-m-d');

$weekdays = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
?>

<div class="page-heading calendar-heading">
    <div>
        <h1>Календарь</h1>
        <p class="muted">
            Следите за сроками и планируйте свои дела.
        </p>
    </div>

    <a class="btn btn-primary"
       href="<?= e(url('tasks/create')) ?>">
        ＋ Новая задача
    </a>
</div>

<section class="calendar-card">

    <!-- Верхняя панель -->
    <div class="calendar-toolbar">
        <div>
            <h2><?= e($monthTitle) ?></h2>
            <p class="muted">
                Задачи распределены по срокам выполнения
            </p>
        </div>

        <div class="calendar-controls">

            <a class="calendar-nav"
               href="<?= e(url('calendar?month=' . $previousMonth)) ?>">
                ‹
            </a>

            <a class="calendar-today"
               href="<?= e(url('calendar?month=' . date('Y-m'))) ?>">
                Сегодня
            </a>

            <a class="calendar-nav"
               href="<?= e(url('calendar?month=' . $nextMonth)) ?>">
                ›
            </a>

        </div>
    </div>

    <!-- Сетка календаря -->
    <div class="calendar-grid">

        <?php foreach ($weekdays as $weekday): ?>
            <div class="calendar-weekday">
                <?= e($weekday) ?>
            </div>
        <?php endforeach; ?>

        <?php for (
            $day = $start;
            $day < $end;
            $day = $day->modify('+1 day')
        ): ?>

            <?php
                $dateKey = $day->format('Y-m-d');

                $isOutside = $day->format('m')
                    !== $firstDay->format('m');

                $dayTasks = $tasksByDay[$dateKey] ?? [];
            ?>

            <div class="calendar-day
                <?= $isOutside ? 'is-outside' : '' ?>
                <?= $dateKey === $today ? 'is-today' : '' ?>">

                <!-- Число месяца -->
                <div class="calendar-day-number">
                    <?= e($day->format('j')) ?>
                </div>

                <!-- Задачи на этот день -->
                <div class="calendar-day-tasks">

                    <?php foreach (array_slice($dayTasks, 0, 3) as $task): ?>

                        <a class="calendar-task
                            priority-<?= e($task['priority']) ?>
                            <?= $task['status'] === 'done' ? 'is-complete' : '' ?>"
                           href="<?= e(url('tasks/edit?id=' . $task['id'])) ?>"
                           title="<?= e($task['title']) ?>">

                            <span>
                                <?= e(date(
                                    'H:i',
                                    strtotime($task['deadline'])
                                )) ?>
                            </span>

                            <?= e($task['title']) ?>

                        </a>

                    <?php endforeach; ?>

                    <!-- Если задач больше трёх -->
                    <?php if (count($dayTasks) > 3): ?>
                        <span class="calendar-more">
                            Ещё <?= count($dayTasks) - 3 ?>
                        </span>
                    <?php endif; ?>

                </div>

                <!-- Добавление задачи -->
                <a class="calendar-add"
                   href="<?= e(url('tasks/create')) ?>"
                   title="Создать задачу">
                    ＋
                </a>

            </div>

        <?php endfor; ?>

    </div>

    <!-- Обозначения приоритетов -->
    <div class="calendar-legend">

        <span>
            <i class="legend-dot low"></i>
            Низкий
        </span>

        <span>
            <i class="legend-dot medium"></i>
            Средний
        </span>

        <span>
            <i class="legend-dot high"></i>
            Высокий
        </span>

        <span>
            <i class="legend-dot urgent"></i>
            Срочный
        </span>

    </div>

</section>