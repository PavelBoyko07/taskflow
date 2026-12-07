<?php
$user = current_user();

$publicPath = dirname(__DIR__, 2) . '/public';

$cssVersion = filemtime($publicPath . '/assets/css/style.css');
$jsVersion = filemtime($publicPath . '/assets/js/app.js');
?>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= e($page_title ?? 'TaskFlow') ?> ·
        <?= e(setting('site_title', 'TaskFlow')) ?>
    </title>

    <link rel="icon" type="image/svg+xml"
          href="<?= e(url('assets/favicon.svg')) ?>?v=3">

    <script>
        try {
            document.documentElement.dataset.theme =
                localStorage.getItem('taskflow-theme') === 'dark'
                    ? 'dark'
                    : 'light';
        } catch (e) {
            document.documentElement.dataset.theme = 'light';
        }
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/air-datepicker@3.6.0/air-datepicker.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css">

    <link rel="stylesheet"
          href="<?= e(url('assets/css/style.css')) ?>?v=<?= $cssVersion ?>">

    <link rel="stylesheet"
          href="<?= e(url('assets/css/categories.css')) ?>">

    <?php if (($page_title ?? '') === 'Канбан-доска'): ?>
        <link rel="stylesheet"
              href="<?= e(url('assets/css/kanban.css')) ?>">
    <?php endif; ?>

</head>

<body>

<div class="app-shell">

    <?php if ($user): ?>

        <div class="mobile-topbar">

            <a href="<?= e(url('dashboard')) ?>"
               class="mobile-brand">
                TaskFlow
            </a>

            <button class="burger-button"
                    id="burgerButton"
                    type="button"
                    aria-label="Открыть меню"
                    aria-expanded="false"
                    aria-controls="sidebar">

                <span></span>
                <span></span>
                <span></span>

            </button>

        </div>

        <div class="menu-overlay" id="menuOverlay"></div>

        <aside class="sidebar" id="sidebar">

            <a class="brand" href="<?= e(url('dashboard')) ?>">
                <span>taskflow</span>
            </a>

            <div class="side-label">
                РАБОЧЕЕ ПРОСТРАНСТВО
            </div>

            <nav class="side-nav">

                <a class="<?= ($page_title ?? '') === 'Обзор' ? 'active' : '' ?>"
                   href="<?= e(url('dashboard')) ?>">
                    Обзор
                </a>

                <a class="<?= ($page_title ?? '') === 'Календарь' ? 'active' : '' ?>"
                   href="<?= e(url('calendar')) ?>">
                    Календарь
                </a>

                <a class="<?= ($page_title ?? '') === 'Напоминания' ? 'active' : '' ?>"
                   href="<?= e(url('notifications')) ?>">
                    Напоминания
                </a>

                <a class="<?= ($page_title ?? '') === 'Мои задачи' ? 'active' : '' ?>"
                   href="<?= e(url('tasks')) ?>">
                    Мои задачи
                </a>

                <a class="<?= ($page_title ?? '') === 'Канбан-доска' ? 'active' : '' ?>"
                   href="<?= e(url('kanban')) ?>">
                    Канбан-доска
                </a>

                <a class="<?= ($page_title ?? '') === 'Категории' ? 'active' : '' ?>"
                   href="<?= e(url('categories')) ?>">
                    Категории
                </a>

                <a class="<?= ($page_title ?? '') === 'Новая задача' ? 'active' : '' ?>"
                   href="<?= e(url('tasks/create')) ?>">
                    Новая задача
                </a>

            </nav>

            <div class="side-bottom">

                <?php if (is_admin()): ?>

                    <a href="<?= e(url('admin')) ?>">
                        Администрирование
                    </a>

                <?php endif; ?>

                <a href="<?= e(url('feedback')) ?>">
                    Обратная связь
                </a>

                <a class="profile-open-link"
                   href="<?= e(url('profile')) ?>">
                    Мой профиль
                </a>

                <button class="theme-toggle"
                        type="button"
                        data-theme-toggle
                        aria-label="Переключить тему"
                        aria-pressed="false">

                    <span class="theme-icon" hidden></span>

                    <span class="theme-text">
                        Тёмная тема
                    </span>

                    <span class="theme-switch"></span>

                </button>

                <div class="profile-mini">

                    <div class="avatar">
                        <?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?>
                    </div>

                    <div>

                        <strong>
                            <?= e($user['name']) ?>
                        </strong>

                        <small>
                            <?= is_admin() ? 'Администратор' : 'Пользователь' ?>
                        </small>

                    </div>

                </div>

                <form method="post"
                      action="<?= e(url('logout')) ?>">

                    <?= csrf_field() ?>

                    <button class="logout" type="submit">
                        Выйти из аккаунта
                    </button>

                </form>

            </div>

        </aside>

    <?php endif; ?>

    <main class="main-area <?= $user ? 'with-sidebar' : '' ?>">

        <?php if (!$user): ?>

            <header class="public-header">

                <a class="brand" href="<?= e(url('')) ?>">
                    <span>taskflow</span>
                </a>

                <button class="theme-toggle theme-toggle-public"
        type="button"
        data-theme-toggle
        aria-label="Переключить тему"
        aria-pressed="false">

    <span class="theme-icon" aria-hidden="true"></span>

</button>

                <a class="btn btn-ghost"
                   href="<?= e(url('login')) ?>">
                    Войти
                </a>

            </header>

        <?php endif; ?>

        <div class="content-wrap">

            <?php foreach (take_flashes() as $f): ?>

                <div class="alert <?= e($f['type']) ?>">
                    <?= e($f['message']) ?>
                </div>

            <?php endforeach; ?>

            <?php require $viewFile; ?>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.6.0/air-datepicker.js"></script>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script src="<?= e(url('assets/js/app.js')) ?>?v=<?= $jsVersion ?>"></script>

<?php if (($page_title ?? '') === 'Канбан-доска'): ?>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>

    <script src="<?= e(url('assets/js/kanban.js')) ?>"></script>

<?php endif; ?>

</body>
</html>