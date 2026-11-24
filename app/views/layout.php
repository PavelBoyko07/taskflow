
<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= e($page_title ?? 'TaskFlow') ?> ·
        <?= e(setting('site_title', 'TaskFlow')) ?>
    </title>

    <!-- Основные стили TaskFlow -->
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">

    <!-- Air Datepicker: стили календаря -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/air-datepicker@3.6.0/air-datepicker.css"
    >

    <!-- Tom Select: стили выпадающих списков -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css"
    >

</head>

<body>

<?php $user = current_user(); ?>

<div class="app-shell">

<div class="mobile-topbar">
    <a href="<?= e(url('dashboard')) ?>" class="mobile-brand">
        <span class="brand-mark">✦</span>
        <span>TaskFlow</span>
    </a>

    <button
        class="burger-button"
        id="burgerButton"
        type="button"
        aria-label="Открыть меню"
        aria-expanded="false"
        aria-controls="sidebar"
    >
        <span></span>
        <span></span>
        <span></span>
    </button>
</div>

<div class="menu-overlay" id="menuOverlay"></div>

    <?php if ($user): ?>

        <!-- Боковая панель -->
        <aside class="sidebar" id="sidebar">

            <a class="brand" href="<?= e(url('dashboard')) ?>">
                <span class="brand-mark">T</span>
                <span>taskflow</span>
            </a>

            <div class="side-label">
                РАБОЧЕЕ ПРОСТРАНСТВО
            </div>

            <!-- Навигация -->
            <nav class="side-nav">

                <a
                    class="<?= ($page_title ?? '') === 'Обзор' ? 'active' : '' ?>"
                    href="<?= e(url('dashboard')) ?>"
                >
                    <span>▦</span>
                    Обзор
                </a>

                <a
                    class="<?= ($page_title ?? '') === 'Календарь' ? 'active' : '' ?>"
                    href="<?= e(url('calendar')) ?>"
                >
                    <span>▦</span>
                    Календарь
                </a>

                <a href="<?= e(url('notifications')) ?>" class="<?= ($page_title ?? '') === 'Напоминания' ? 'active' : '' ?>">
                    <span>◷</span>
                    Напоминания
                </a>

                <a
                    class="<?= ($page_title ?? '') === 'Мои задачи' ? 'active' : '' ?>"
                    href="<?= e(url('tasks')) ?>"
                >
                    <span>☷</span>
                    Мои задачи
                </a>

                <a href="<?= e(url('tasks/create')) ?>">
                    <span>＋</span>
                    Новая задача
                </a>

            </nav>

            <!-- Нижняя часть панели -->
            <div class="side-bottom">

                <?php if (is_admin()): ?>
                    <a href="<?= e(url('admin')) ?>">
                        <span>⚙</span>
                        Администрирование
                    </a>
                <?php endif; ?>

                <a href="<?= e(url('feedback')) ?>">
                    <span>✉</span>
                    Обратная связь
                </a>

                <a class="profile-open-link" href="<?= e(url('profile')) ?>">
                    <span>⚙</span> Мой профиль
                </a>

                <!-- Профиль пользователя -->
                <div class="profile-mini">

                    <div class="avatar">
                        <?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?>
                    </div>

                    <div>
                        <strong><?= e($user['name']) ?></strong>

                        <small>
                            <?= is_admin() ? 'Администратор' : 'Пользователь' ?>
                        </small>
                    </div>

                </div>

                <!-- Выход из аккаунта -->
                <form method="post" action="<?= e(url('logout')) ?>">

                    <?= csrf_field() ?>

                    <button class="logout" type="submit">
                        ↪ Выйти из аккаунта
                    </button>

                </form>

            </div>

        </aside>

    <?php endif; ?>


    <!-- Основная область -->
    <main class="main-area <?= $user ? 'with-sidebar' : '' ?>">

        <?php if (!$user): ?>

            <!-- Шапка для гостей -->
            <header class="public-header">

                <a class="brand" href="<?= e(url('')) ?>">
                    <span class="brand-mark">T</span>
                    <span>taskflow</span>
                </a>

                <a class="btn btn-ghost" href="<?= e(url('login')) ?>">
                    Войти
                </a>

            </header>

        <?php endif; ?>


        <!-- Контент страницы -->
        <div class="content-wrap">

            <!-- Уведомления -->
            <?php foreach (take_flashes() as $f): ?>

                <div class="alert <?= e($f['type']) ?>">
                    <?= e($f['message']) ?>
                </div>

            <?php endforeach; ?>

            <!-- Подключение представления -->
            <?php require $viewFile; ?>

        </div>

    </main>

</div>


<!-- =====================================
     JAVASCRIPT БИБЛИОТЕКИ
===================================== -->

<!-- Air Datepicker -->
<script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.6.0/air-datepicker.js"></script>

<!-- Tom Select -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<!-- Основной JavaScript TaskFlow -->
<script src="<?= e(url('assets/js/app.js')) ?>"></script>

</body>
</html>
