<section class="auth-layout auth-modern">

    <div class="auth-art">
        <div class="art-copy">

            <img
                class="auth-illustration"
                src="<?= e(url('assets/img/planning.webp')) ?>"
                alt="Планирование задач"
            >

            <h1>
                Планируй проще.<br>
                <em>Успевай больше.</em>
            </h1>

            <p>Все важные задачи в одном месте.</p>

        </div>
    </div>

    <div class="auth-panel">
        <div class="auth-card">

            <h2>С возвращением!</h2>

            <p class="muted">
                Войдите в свой аккаунт.
            </p>

            <?php if (!empty($error)): ?>
                <div class="alert error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="post"
                  action="<?= e(url('login')) ?>"
                  class="form-stack">

                <?= csrf_field() ?>

                <label>
                    Электронная почта
                    <input
                        type="email"
                        name="email"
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
                        placeholder="Введите пароль"
                        required
                        autocomplete="current-password"
                    >
                </label>

                <button class="btn btn-primary full" type="submit">
                    Войти
                </button>

            </form>

            <p class="auth-switch">
                Нет аккаунта?
                <a href="<?= e(url('register')) ?>">
                    Зарегистрироваться
                </a>
            </p>

        </div>
    </div>

</section>