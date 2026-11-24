<section class="auth-layout">

    <div class="auth-art">
        <div class="art-orbit"></div>

        <div class="art-copy">
            <h1>
                Начни управлять<br>
                <em>своим временем.</em>
            </h1>

            <p>
                Создайте аккаунт и организуйте учебные,
                рабочие и личные задачи.
            </p>

            <div class="art-check">
                ✓ Все задачи в одном пространстве
            </div>

            <div class="art-check">
                ✓ Ничего важного не потеряется
            </div>
        </div>
    </div>

    <div class="auth-panel">
        <div class="auth-card">
            <h2>Создать аккаунт</h2>

            <p class="muted">
                Заполните форму регистрации.
            </p>

            <?php foreach (($errors ?? []) as $err): ?>
                <div class="alert error">
                    <?= e($err) ?>
                </div>
            <?php endforeach; ?>

            <form
                method="post"
                action="<?= e(url('register')) ?>"
                class="form-stack"
            >
                <?= csrf_field() ?>

                <label>
                    Ваше имя

                    <input
                        type="text"
                        name="name"
                        value="<?= e($old['name'] ?? '') ?>"
                        placeholder="Как к вам обращаться?"
                        required
                        maxlength="80"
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
                    >
                </label>

                <button class="btn btn-primary full">
                    Создать аккаунт <span>→</span>
                </button>
            </form>

            <p class="auth-switch">
                Уже зарегистрированы?
                <a href="<?= e(url('login')) ?>">
                    Войти
                </a>
            </p>

        </div>
    </div>

</section>