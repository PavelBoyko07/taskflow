<div class="page-heading">
    <div>
        <h1>Администрирование</h1>

        <p class="muted">
            Пользователи, обратная связь и глобальные параметры.
        </p>
    </div>
</div>

<div class="section-heading">
    <div>
        <h2>Пользователи</h2>

        <p class="muted">
            Управление учётными записями
        </p>
    </div>

    <span class="count-badge">
        <?= count($users) ?> аккаунтов
    </span>
</div>


<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Пользователь</th>
                <th>Почта</th>
                <th>Роль</th>
                <th>Статус</th>
                <th>Действие</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <strong>
                            <?= e($u['name']) ?>
                        </strong>

                        <small class="table-sub">
                            С <?= e(date('d.m.Y', strtotime($u['created_at']))) ?>
                        </small>
                    </td>

                    <td>
                        <?= e($u['email']) ?>
                    </td>

                    <td>
                        <?= $u['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?>
                    </td>

                    <td>
                        <span class="pill <?= $u['is_active'] ? 'status-done' : 'status-todo' ?>">
                            <?= $u['is_active'] ? 'Активен' : 'Отключён' ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($u['role'] !== 'admin'): ?>
                            <form
                                method="post"
                                action="<?= e(url('admin/user-toggle')) ?>"
                            >
                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$u['id'] ?>"
                                >

                                <button class="btn btn-small btn-ghost">
                                    <?= $u['is_active'] ? 'Отключить' : 'Включить' ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- Глобальные настройки -->
<div class="section-heading spaced">
    <div>
        <h2>Глобальные настройки</h2>

        <p class="muted">
            Параметры, общие для всех пользователей
        </p>
    </div>
</div>


<div class="form-card">
    <form
        method="post"
        action="<?= e(url('admin/settings')) ?>"
        class="form-stack"
    >
        <?= csrf_field() ?>

        <label>
            Название приложения

            <input
                name="site_title"
                value="<?= e(setting('site_title', 'TaskFlow')) ?>"
                maxlength="80"
            >
        </label>

        <label>
            Приветствие на главной панели

            <textarea
                name="welcome_text"
                rows="3"
                maxlength="250"
            ><?= e(setting('welcome_text', 'Вот что происходит с вашими задачами сегодня.')) ?></textarea>
        </label>

        <button class="btn btn-primary">
            Сохранить настройки
        </button>
    </form>
</div>


<!-- Обратная связь -->
<div class="section-heading spaced">
    <div>
        <h2>Обратная связь</h2>

        <p class="muted">
            Последние сообщения пользователей
        </p>
    </div>
</div>


<div class="feedback-list">

    <?php if (!$feedback): ?>
        <p class="muted">
            Сообщений пока нет.
        </p>
    <?php endif; ?>

    <?php foreach ($feedback as $f): ?>
        <article>
            <div>
                <strong>
                    <?= e($f['name']) ?>
                </strong>

                <small>
                    <?= e($f['email']) ?>
                    ·
                    <?= e(date('d.m.Y H:i', strtotime($f['created_at']))) ?>
                </small>
            </div>

            <p>
                <?= nl2br(e($f['message'])) ?>
            </p>
        </article>
    <?php endforeach; ?>

</div>