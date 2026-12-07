<div class="page-heading">
    <div>
        <h1>Категории</h1>
        <p class="muted">
            Организуйте свои задачи по направлениям.
        </p>
    </div>
</div>

<section class="category-create-card">

    <div class="category-section-heading">
        <h2>Новая категория</h2>
        <p>Придумайте название и выберите цвет.</p>
    </div>

    <form method="post"
          action="<?= e(url('categories/create')) ?>"
          class="category-create-form">

        <?= csrf_field() ?>

        <label class="category-name-field">
            Название категории

            <input type="text"
                   name="name"
                   maxlength="80"
                   placeholder="Например, Учёба"
                   required>
        </label>

        <label class="category-color-field">
            Цвет

            <input type="color"
                   name="color"
                   value="#7664d8">
        </label>

        <button type="submit" class="btn btn-primary">
            ＋ Создать
        </button>

    </form>

</section>

<div class="category-list-heading">
    <h2>Мои категории</h2>

    <span class="category-total">
        <?= count($categories) ?>
    </span>
</div>

<?php if (!$categories): ?>

    <div class="empty-state">
        <div class="empty-icon">▱</div>
        <h3>Пока нет категорий</h3>
        <p>Создайте первую категорию для своих задач.</p>
    </div>

<?php else: ?>

    <div class="category-grid">

        <?php foreach ($categories as $category): ?>

            <?php
            $color = preg_match(
                '/^#[0-9a-fA-F]{6}$/D',
                $category['color']
            ) ? $category['color'] : '#7664d8';
            ?>

            <article class="category-card"
                     style="--category-color: <?= e($color) ?>">

                <div class="category-card-top">

                    <div class="category-icon">
                        <svg width="24" height="24"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>

                        </svg>
                    </div>

                    <form method="post"
                          action="<?= e(url('categories/delete')) ?>"
                          data-confirm="Удалить категорию? Задачи будут сохранены.">

                        <?= csrf_field() ?>

                        <input type="hidden"
                               name="id"
                               value="<?= (int) $category['id'] ?>">

                        <button type="submit"
                                class="category-delete"
                                title="Удалить категорию"
                                aria-label="Удалить категорию">
                            ×
                        </button>

                    </form>

                </div>

                <h3><?= e($category['name']) ?></h3>

                <p class="category-task-count">
                    Задач: <?= (int) $category['task_count'] ?>
                </p>

                <details class="category-edit">

                    <summary>Редактировать</summary>

                    <form method="post"
                          action="<?= e(url('categories/update')) ?>"
                          class="category-edit-form">

                        <?= csrf_field() ?>

                        <input type="hidden"
                               name="id"
                               value="<?= (int) $category['id'] ?>">

                        <label>
                            Название

                            <input type="text"
                                   name="name"
                                   maxlength="80"
                                   value="<?= e($category['name']) ?>"
                                   required>
                        </label>

                        <label>
                            Цвет

                            <input type="color"
                                   name="color"
                                   value="<?= e($color) ?>">
                        </label>

                        <button type="submit"
                                class="btn btn-primary">
                            Сохранить
                        </button>

                    </form>

                </details>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>