
<?php
$errors = is_array($errors ?? null) ? $errors : [];
$profile = is_array($profile ?? null) ? $profile : [];
?>

<div class="page-heading">
    <div>
        <span class="eyebrow">АККАУНТ</span>
        <h1>Мой профиль</h1>
        <p class="muted">
            Изменение личных данных и пароля.
        </p>
    </div>
</div>

<div class="form-card narrow">

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $err): ?>
                <p><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form
        method="post"
        action="<?= e(url('profile/update')) ?>"
        class="form-stack"
    >

        <?= csrf_field() ?>

        <div class="profile-section">
            <h3>Личные данные</h3>
            <p class="muted">Основная информация вашего аккаунта.</p>
        </div>

        <label>
            Имя
            <input
                type="text"
                name="name"
                required
                minlength="2"
                maxlength="80"
                value="<?= e($profile['name'] ?? '') ?>"
                placeholder="Введите ваше имя"
                autocomplete="name"
            >
        </label>

        <label>
            Электронная почта
            <input
                type="email"
                name="email"
                required
                maxlength="190"
                value="<?= e($profile['email'] ?? '') ?>"
                placeholder="example@mail.com"
                autocomplete="email"
            >
        </label>

        <div class="profile-separator">
            <strong>Смена пароля</strong>
            <small class="muted">
                Заполнять необязательно. Оставьте поля пустыми,
                если не хотите менять пароль.
            </small>
        </div>

        <label>
            Новый пароль
            <input
                type="password"
                name="new_password"
                minlength="8"
                autocomplete="new-password"
                placeholder="Не менее 8 символов"
            >
        </label>

        <label>
            Повторите новый пароль
            <input
                type="password"
                name="confirm_password"
                minlength="8"
                autocomplete="new-password"
                placeholder="Повторите новый пароль"
            >
        </label>

        <div class="profile-separator">
            <strong>Подтверждение изменений</strong>
            <small class="muted">
                Для сохранения данных введите текущий пароль.
            </small>
        </div>

        <label>
            Текущий пароль <span class="required">*</span>
            <input
                type="password"
                name="current_password"
                required
                autocomplete="current-password"
                placeholder="Введите текущий пароль"
            >
        </label>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                Сохранить изменения →
            </button>
        </div>

    </form>
</div>
