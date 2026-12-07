<?php
$user = current_user();

$startUrl = url($user ? 'dashboard' : 'register');
$loginUrl = url($user ? 'dashboard' : 'login');
?>

<!DOCTYPE html>
<html lang="ru" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="TaskFlow — современный планировщик задач для работы, учёбы и личной жизни.">

    <title>TaskFlow — Планируй проще. Успевай больше.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
      href="<?= e(url('assets/css/landing.css')) ?>?v=<?= filemtime(dirname(__DIR__, 2) . '/public/assets/css/landing.css') ?>">
</head>

<body>

<header class="landing-header">

    <a href="<?= e(url('')) ?>" class="landing-logo">
        task<span>flow</span>
    </a>

    <nav class="landing-nav" id="landingNav">

        <a href="#home" class="active">
            Главная
        </a>

        <a href="#preview">
            Интерфейс
        </a>

        <a href="#features">
            Возможности
        </a>

        <a href="<?= e(url('feedback')) ?>">
            Обратная связь
        </a>

    </nav>

    <a href="<?= e($loginUrl) ?>" class="header-button">
        <?= $user ? 'Мой аккаунт' : 'Войти' ?>
    </a>

    <button class="mobile-menu"
            id="mobileMenu"
            type="button"
            aria-label="Открыть меню"
            aria-controls="landingNav"
            aria-expanded="false">

        <span></span>
        <span></span>
        <span></span>

    </button>

</header>

<main>

    <section class="hero" id="home">

        <div class="hero-glow"></div>

        <svg class="hero-lines"
             viewBox="0 0 1440 600"
             preserveAspectRatio="none"
             aria-hidden="true">

            <path d="M-100 100 Q720 850 1540 100"/>
            <path d="M-100 140 Q720 820 1540 140"/>
            <path d="M-100 180 Q720 790 1540 180"/>
            <path d="M-100 220 Q720 760 1540 220"/>
            <path d="M-100 260 Q720 730 1540 260"/>
            <path d="M-100 300 Q720 700 1540 300"/>
            <path d="M-100 340 Q720 670 1540 340"/>
            <path d="M-100 380 Q720 640 1540 380"/>
            <path d="M-100 420 Q720 610 1540 420"/>

        </svg>

        <div class="hero-content">

            <div class="hero-label">
                <span>TaskFlow</span>
                Твоё пространство продуктивности
            </div>

            <h1>
                Планируй проще.<br>
                <span>Успевай больше.</span>
            </h1>

            <p>
                Современный планировщик задач, который помогает
                организовать день, контролировать сроки
                и сосредоточиться на действительно важном.
            </p>

            <div class="hero-actions">

                <a href="<?= e($startUrl) ?>"
                   class="landing-button primary">

                    <?= $user
                        ? 'Открыть планировщик'
                        : 'Начать бесплатно' ?>

                </a>

                <a href="#features"
                   class="landing-button secondary">

                    Узнать больше

                </a>

            </div>

        </div>

        <div class="hero-symbol">

            <svg width="30"
                 height="30"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2.5"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="m5 12 4 4L19 6"/>

            </svg>

        </div>

    </section>

    <section class="preview-section reveal" id="preview">

        <div class="preview-glow"></div>

        <div class="dashboard-preview">

            <div class="preview-topbar">

                <strong>TaskFlow</strong>

                <div class="preview-navigation">
                    <span class="selected">Обзор</span>
                    <span>Мои задачи</span>
                    <span>Календарь</span>
                    <span>Канбан</span>
                </div>

                <div class="preview-avatar">T</div>

            </div>

            <div class="preview-body">

                <aside class="preview-sidebar">

                    <small>РАБОЧЕЕ ПРОСТРАНСТВО</small>

                    <div class="preview-link selected">
                        Обзор
                    </div>

                    <div class="preview-link">
                        Мои задачи
                    </div>

                    <div class="preview-link">
                        Календарь
                    </div>

                    <div class="preview-link">
                        Канбан-доска
                    </div>

                    <div class="preview-link">
                        Категории
                    </div>

                    <div class="preview-link">
                        Напоминания
                    </div>

                    <div class="preview-link">
                        Настройки
                    </div>

                </aside>

                <div class="preview-content">

                    <div class="preview-heading">

                        <div>
                            <h2>Рабочее пространство</h2>

                            <p>
                                Сегодня отличный день для новых целей.
                            </p>
                        </div>

                        <span class="preview-add">
                            + Новая задача
                        </span>

                    </div>

                    <div class="preview-stats">

                        <div class="preview-stat highlighted">

                            <span>Всего задач</span>

                            <strong>24</strong>

                            <small>Все твои задачи</small>

                            <div class="stat-progress">
                                <i class="progress-total"></i>
                            </div>

                        </div>

                        <div class="preview-stat">

                            <span>В процессе</span>

                            <strong>8</strong>

                            <small>Активные задачи</small>

                            <div class="stat-progress">
                                <i class="progress-active"></i>
                            </div>

                        </div>

                        <div class="preview-stat">

                            <span>Выполнено</span>

                            <strong>16</strong>

                            <small>Отличный результат</small>

                            <div class="stat-progress green">
                                <i class="progress-completed"></i>
                            </div>

                        </div>

                    </div>

                    <div class="preview-bottom">

                        <div class="preview-tasks">

                            <h3>Последние задачи</h3>

                            <div class="demo-task">

                                <span class="task-circle completed"></span>

                                Подготовить проект

                                <span class="status done">
                                    Готово
                                </span>

                            </div>

                            <div class="demo-task">

                                <span class="task-circle"></span>

                                Закончить отчёт

                                <span class="status">
                                    В работе
                                </span>

                            </div>

                            <div class="demo-task">

                                <span class="task-circle"></span>

                                Запланировать неделю

                                <span class="status waiting">
                                    Ожидает
                                </span>

                            </div>

                            <div class="demo-task">

                                <span class="task-circle completed"></span>

                                Обновить документы

                                <span class="status done">
                                    Готово
                                </span>

                            </div>

                        </div>

                        <div class="preview-chart">

                            <h3>Твоя продуктивность</h3>

                            <div class="chart-bars">

                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>

                            </div>

                            <div class="chart-labels">

                                <span>Пн</span>
                                <span>Вт</span>
                                <span>Ср</span>
                                <span>Чт</span>
                                <span>Пт</span>
                                <span>Сб</span>
                                <span>Вс</span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <p class="preview-caption">
            Демонстрация интерфейса TaskFlow
        </p>

    </section>

    <section class="features section-container" id="features">

        <div class="section-heading reveal">

            <span class="eyebrow">
                ВОЗМОЖНОСТИ TASKFLOW
            </span>

            <h2>
                Твой день.<br>
                <span>Твои правила.</span>
            </h2>

            <p>
                Всё для продуктивности в одном пространстве.
            </p>

        </div>

        <div class="bento-grid">

            <article class="bento-card bento-tasks reveal">

                <div class="bento-icon">

                    <svg width="23"
                         height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         aria-hidden="true">

                        <path d="m3 6 2 2 4-4M11 6h10"/>
                        <path d="m3 12 2 2 4-4M11 12h10"/>
                        <path d="m3 18 2 2 4-4M11 18h10"/>

                    </svg>

                </div>

                <h3>Управляй задачами</h3>

                <p>От первой идеи до готового результата.</p>

                <div class="bento-window">

                    <div class="bento-window-header">

                        <strong>Мои задачи</strong>

                        <span>3 задачи</span>

                    </div>

                    <div class="bento-task-row">

                        <span class="bento-check checked">
                            ✓
                        </span>

                        <span class="bento-task-name finished">
                            Подготовить проект
                        </span>

                        <span class="bento-status green">
                            Готово
                        </span>

                    </div>

                    <div class="bento-task-row">

                        <span class="bento-check"></span>

                        <span class="bento-task-name">
                            Закончить отчёт
                        </span>

                        <span class="bento-status purple">
                            В работе
                        </span>

                    </div>

                    <div class="bento-task-row">

                        <span class="bento-check"></span>

                        <span class="bento-task-name">
                            Запланировать неделю
                        </span>

                        <span class="bento-status orange">
                            Ожидает
                        </span>

                    </div>

                    <div class="bento-progress">

                        <div class="bento-progress-label">

                            <span>Общий прогресс</span>

                            <strong>33%</strong>

                        </div>

                        <div class="bento-progress-track">
                            <span></span>
                        </div>

                    </div>

                </div>

            </article>

            <article class="bento-card bento-calendar reveal">

                <div class="bento-icon">

                    <svg width="23"
                         height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         aria-hidden="true">

                        <rect x="3" y="5"
                              width="18" height="16" rx="3"/>

                        <path d="M16 3v4M8 3v4M3 10h18"/>

                    </svg>

                </div>

                <h3>Твой календарь</h3>

                <p>Все важные даты перед глазами.</p>

                <div class="bento-window">

                    <div class="bento-window-header">

                        <strong>Декабрь 2026</strong>

                    </div>

                    <div class="bento-calendar-grid">

                        <?php foreach (
                            ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс']
                            as $weekday
                        ): ?>

                            <span class="calendar-weekday">
                                <?= e($weekday) ?>
                            </span>

                        <?php endforeach; ?>

                        <span></span>

                        <?php for ($day = 1; $day <= 31; $day++): ?>

                            <span class="calendar-day
                                <?= $day === 7 ? 'selected' : '' ?>
                                <?= in_array($day, [12, 18, 24], true)
                                    ? 'event' : '' ?>">

                                <?= $day ?>

                            </span>

                        <?php endfor; ?>

                    </div>

                    <div class="calendar-caption">

                        <span></span>

                        Запланированные задачи

                    </div>

                </div>

            </article>

            <article class="bento-card bento-kanban reveal">

                <div class="bento-icon">

                    <svg width="23"
                         height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         aria-hidden="true">

                        <rect x="3" y="3"
                              width="18" height="18" rx="3"/>

                        <path d="M9 3v18M15 3v18"/>

                    </svg>

                </div>

                <h3>Визуализируй прогресс</h3>

                <p>
                    Управляй рабочим процессом
                    с помощью канбан-доски.
                </p>

                <div class="bento-board">

                    <div class="bento-column">

                        <div class="bento-column-title">

                            <span class="column-dot gray"></span>

                            К выполнению

                            <small>2</small>

                        </div>

                        <div class="bento-board-task">

                            <span class="board-tag orange">
                                Средний
                            </span>

                            <strong>Новый проект</strong>

                            <small>Работа</small>

                        </div>

                        <div class="bento-board-task">

                            <span class="board-tag purple">
                                Низкий
                            </span>

                            <strong>План на неделю</strong>

                            <small>Личное</small>

                        </div>

                    </div>

                    <div class="bento-column">

                        <div class="bento-column-title">

                            <span class="column-dot violet"></span>

                            В процессе

                            <small>2</small>

                        </div>

                        <div class="bento-board-task">

                            <span class="board-tag red">
                                Высокий
                            </span>

                            <strong>Дизайн сайта</strong>

                            <small>Работа</small>

                        </div>

                        <div class="bento-board-task">

                            <span class="board-tag orange">
                                Средний
                            </span>

                            <strong>Курсовая работа</strong>

                            <small>Учёба</small>

                        </div>

                    </div>

                    <div class="bento-column">

                        <div class="bento-column-title">

                            <span class="column-dot green"></span>

                            Готово

                            <small>2</small>

                        </div>

                        <div class="bento-board-task completed">

                            <span class="board-tag green">
                                Выполнено
                            </span>

                            <strong>Настройка профиля</strong>

                            <small>Личное</small>

                        </div>

                        <div class="bento-board-task completed">

                            <span class="board-tag green">
                                Выполнено
                            </span>

                            <strong>Создание задач</strong>

                            <small>Работа</small>

                        </div>

                    </div>

                </div>

            </article>

            <article class="bento-card bento-categories reveal">

                <div class="bento-icon">

                    <svg width="23"
                         height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         aria-hidden="true">

                        <path d="M3 7a2 2 0 0 1 2-2h5l2 3h7a2 2 0 0 1 2 2v9H3z"/>

                    </svg>

                </div>

                <h3>Категории</h3>

                <p>Порядок во всём.</p>

                <div class="bento-category-list">

                    <div class="bento-category">

                        <i class="category-work"></i>

                        Работа

                        <span>8</span>

                    </div>

                    <div class="bento-category">

                        <i class="category-study"></i>

                        Учёба

                        <span>5</span>

                    </div>

                    <div class="bento-category">

                        <i class="category-personal"></i>

                        Личное

                        <span>4</span>

                    </div>

                    <div class="bento-category">

                        <i class="category-important"></i>

                        Важное

                        <span>3</span>

                    </div>

                </div>

            </article>

            <article class="bento-card bento-reminders reveal">

                <div class="bento-icon">

                    <svg width="23"
                         height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         aria-hidden="true">

                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>

                        <path d="M10 21h4"/>

                    </svg>

                </div>

                <h3>Напоминания</h3>

                <p>Не пропускай важное.</p>

                <div class="bento-notifications">

                    <div class="bento-notification">

                        <div class="notification-symbol">
                            !
                        </div>

                        <div>

                            <strong>Срок приближается</strong>

                            <small>Закончить отчёт</small>

                        </div>

                        <span>Сегодня</span>

                    </div>

                    <div class="bento-notification">

                        <div class="notification-symbol blue">

                            <svg width="18"
                                 height="18"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 aria-hidden="true">

                                <circle cx="12" cy="12" r="9"/>

                                <path d="M12 7v5l3 2"/>

                            </svg>

                        </div>

                        <div>

                            <strong>Предстоящая задача</strong>

                            <small>Подготовить проект</small>

                        </div>

                        <span>Завтра</span>

                    </div>

                </div>

            </article>

            <article class="bento-card bento-profile reveal">

                <div class="bento-icon">

                    <svg width="23"
                         height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         aria-hidden="true">

                        <circle cx="12" cy="8" r="4"/>

                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                    </svg>

                </div>

                <h3>Личное пространство</h3>

                <p>Твои задачи. Твой аккаунт.</p>

                <div class="bento-profile-preview">

                    <div class="bento-profile-avatar">
                        T
                    </div>

                    <strong>Мой профиль</strong>

                    <small>Пользователь TaskFlow</small>

                    <div class="bento-profile-stats">

                        <div>

                            <strong>24</strong>

                            <span>Задачи</span>

                        </div>

                        <div>

                            <strong>16</strong>

                            <span>Готово</span>

                        </div>

                    </div>

                </div>

            </article>

        </div>

        <p class="bento-demo-caption">
            Демонстрация возможностей TaskFlow
        </p>

    </section>

    <section class="final-section section-container">

        <div class="final-card reveal">

            <h2>
                Большие цели начинаются<br>
                с маленьких задач.
            </h2>

            <p>
                Организуй свой день вместе с TaskFlow.<br>
                Меньше хаоса. Больше результата.
            </p>

            <a href="<?= e($startUrl) ?>"
               class="landing-button primary">

                <?= $user
                    ? 'Открыть планировщик'
                    : 'Начать бесплатно' ?>

            </a>

        </div>

    </section>

</main>

<footer class="landing-footer">

    <a href="<?= e(url('')) ?>" class="landing-logo">
        task<span>flow</span>
    </a>

    <p>
        © <?= date('Y') ?> TaskFlow. Все права защищены.
    </p>

    <a href="<?= e(url('feedback')) ?>">
        Обратная связь
    </a>

</footer>

<script src="<?= e(url('assets/js/landing.js')) ?>?v=4" defer></script>

</body>

</html>
