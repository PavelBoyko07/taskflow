<?php
$isEdit = !empty($task['id']);

$deadlineTimestamp = !empty($task['deadline'])
    ? strtotime($task['deadline'])
    : false;

$deadlineValue = $deadlineTimestamp !== false
    ? date('Y-m-d\TH:i', $deadlineTimestamp)
    : '';
?>

<div class="page-heading">

    <div>
        <h1>
            <?= $isEdit ? 'Редактировать задачу' : 'Создать задачу' ?>
        </h1>

        <p class="muted">
            Заполните основные данные и сохраните изменения.
        </p>
    </div>

    <a class="btn btn-ghost" href="<?= e(url('tasks')) ?>">
        ← К задачам
    </a>

</div>

<div class="form-card">

    <?php foreach (($errors ?? []) as $err): ?>

        <div class="alert error">
            <?= e($err) ?>
        </div>

    <?php endforeach; ?>

    <form
        method="post"
        enctype="multipart/form-data"
        action="<?= e(url($isEdit ? 'tasks/update' : 'tasks/create')) ?>"
        class="form-stack"
    >

        <?= csrf_field() ?>

        <?php if ($isEdit): ?>

            <input
                type="hidden"
                name="id"
                value="<?= (int) $task['id'] ?>"
            >

        <?php endif; ?>

        <label>
            Название задачи
            <span class="required">*</span>

            <input
                type="text"
                name="title"
                maxlength="160"
                required
                value="<?= e($task['title'] ?? '') ?>"
                placeholder="Например, подготовить курсовую работу"
            >
        </label>

        <label>
            Описание

            <textarea
                name="description"
                rows="5"
                maxlength="10000"
                placeholder="Добавьте подробности, ссылки или заметки..."
            ><?= e($task['description'] ?? '') ?></textarea>
        </label>

        <div class="form-grid">

            <label>
                Приоритет

                <select
                    name="priority"
                    class="js-custom-select"
                    data-placeholder="Выберите приоритет"
                >

                    <?php foreach ([
                        'low' => 'Низкий',
                        'medium' => 'Средний',
                        'high' => 'Высокий',
                        'urgent' => 'Срочный'
                    ] as $k => $v): ?>

                        <option
                            value="<?= e($k) ?>"
                            <?= ($task['priority'] ?? 'medium') === $k
                                ? 'selected' : '' ?>
                        >
                            <?= e($v) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </label>

            <label>
                Статус

                <select
                    name="status"
                    class="js-custom-select"
                    data-placeholder="Выберите статус"
                >

                    <?php foreach ([
                        'todo' => 'Новая',
                        'in_progress' => 'В работе',
                        'done' => 'Выполнена'
                    ] as $k => $v): ?>

                        <option
                            value="<?= e($k) ?>"
                            <?= ($task['status'] ?? 'todo') === $k
                                ? 'selected' : '' ?>
                        >
                            <?= e($v) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </label>

        </div>

        <label>
            Категория

            <select
                name="category_id"
                class="js-custom-select"
                data-placeholder="Выберите категорию"
            >

                <option value="">Без категории</option>

                <?php foreach (($categories ?? []) as $category): ?>

                    <option
                        value="<?= (int) $category['id'] ?>"
                        <?= (int) ($task['category_id'] ?? 0)
                            === (int) $category['id']
                            ? 'selected' : '' ?>
                    >
                        <?= e($category['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <small class="form-hint">
                Управлять категориями можно в
                <a class="category-manage-link"
                   href="<?= e(url('categories')) ?>">
                    разделе «Категории»
                </a>.
            </small>
        </label>

        <label>
            Срок выполнения

            <div class="custom-date-wrapper">

                <input
                    type="text"
                    id="deadline"
                    name="deadline"
                    class="custom-date-input"
                    value="<?= e($deadlineValue) ?>"
                    placeholder="Выберите дату и время"
                    autocomplete="off"
                    readonly
                    inputmode="none"
                >

            </div>

            <small class="form-hint">
                Нажмите на поле, чтобы открыть календарь.
            </small>
        </label>

        <label>
            Прикрепить файл

            <span class="muted">
                (до 5 МБ; PDF, изображения, DOCX, XLSX, TXT)
            </span>

            <input
                type="file"
                name="attachment"
                accept=".pdf,.png,.jpg,.jpeg,.webp,.txt,.doc,.docx,.xls,.xlsx"
            >
        </label>

        <div class="form-actions">

            <a class="btn btn-ghost" href="<?= e(url('tasks')) ?>">
                Отмена
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                <?= $isEdit
                    ? 'Сохранить изменения'
                    : 'Создать задачу' ?>

                <span>→</span>
            </button>

        </div>

    </form>

</div>