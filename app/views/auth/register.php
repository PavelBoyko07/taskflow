<section class="auth-layout auth-modern">

    <div class="auth-art">
        <div class="art-copy">

            <img
                class="auth-illustration"
                src="<?= e(url('assets/img/planning.webp')) ?>"
                alt="Планирование задач"
            >

            <h1>
                Твоё время.<br>
                <em>Твои возможности.</em>
            </h1>

            <p>Начни планировать уже сегодня.</p>

        </div>
    </div>

    <div class="auth-panel">
        <div class="auth-card">

            <h2>Создать аккаунт</h2>

            <p class="muted">
                Начните работу с TaskFlow.
            </p>

            <?php foreach (($errors ?? []) as $err): ?>
                <div class="alert error">
                    <?= e($err) ?>
                </div>
            <?php endforeach; ?>

            <form method="post"
                  action="<?= e(url('register')) ?>"
                  class="form-stack">

                <?= csrf_field() ?>

                <label>
                    Ваше имя
                    <input
                        type="text"
                        name="name"
                        value="<?= e($old['name'] ?? '') ?>"
                        placeholder="Введите имя"
                        required
                        maxlength="80"
                        autocomplete="name"
                    >
                </label>

                <label>
                    Электронная почта
                    <input
                        type="email"
                        name="email"
                        value="<?= e($old['email'] ?? '') ?>"
                        placeholder="name@example.com"
                        required
                        autocomplete="email"
                    >
                </label>

                <label>
                    Пароль
                    <input
                        type="password"
                        name="password"
                        placeholder="Минимум 8 символов"
                        minlength="8"
                        required
                        autocomplete="new-password"
                    >
                </label>

                <button class="btn btn-primary full" type="submit">
                    Создать аккаунт
                </button>

            </form>

            <p class="auth-switch">
                Уже есть аккаунт?
                <a href="<?= e(url('login')) ?>">
                    Войти
                </a>
            </p>

        </div>
    </div>

</section>