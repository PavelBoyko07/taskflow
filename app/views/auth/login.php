<section class="auth-layout">

    <div class="auth-art">
        <div class="art-orbit"></div>

        <div class="art-copy">
            <h1>
                Порядок в задачах.<br>
                <em>Свобода в голове.</em>
            </h1>

            <p>
                Соберите важные дела в одном месте и двигайтесь
                к целям шаг за шагом.
            </p>

            <div class="art-check">
                ✓ Простое управление задачами
            </div>

            <div class="art-check">
                ✓ Контроль сроков и приоритетов
            </div>
        </div>
    </div>

    <div class="auth-panel">
        <div class="auth-card">

            <h2>Войти в аккаунт</h2>

            <p class="muted">
                Введите данные, чтобы продолжить работу.
            </p>

            <?php if (!empty($error)): ?>
                <div class="alert error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form
                method="post"
                action="<?= e(url('login')) ?>"
                class="form-stack"
            >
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

                <button class="btn btn-primary full">
                    Войти в TaskFlow <span>→</span>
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