<?php
declare(strict_types=1);

final class CategoryController
{
    private static function validate(): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $color = trim((string) ($_POST['color'] ?? '#7664d8'));

        $errors = [];

        if ($name === '' || mb_strlen($name) > 80) {
            $errors[] = 'Введите название категории до 80 символов.';
        }

        if (!preg_match('/^#[0-9a-fA-F]{6}$/D', $color)) {
            $errors[] = 'Выберите корректный цвет.';
        }

        return [$errors, $name, $color];
    }

    public static function index(): void
    {
        require_login();

        $uid = (int) current_user()['id'];

        render('categories/index', [
            'page_title' => 'Категории',
            'categories' => Category::allForUser($uid)
        ]);
    }

    public static function create(): void
    {
        require_login();
        verify_csrf();

        $uid = (int) current_user()['id'];

        [$errors, $name, $color] = self::validate();

        if (Category::exists($uid, $name)) {
            $errors[] = 'Категория с таким названием уже существует.';
        }

        if ($errors) {
            flash('error', implode(' ', $errors));
            redirect('categories');
            return;
        }

        try {
            Category::create($uid, $name, $color);
            flash('success', 'Категория успешно создана.');
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }

            flash('error', 'Такая категория уже существует.');
        }

        redirect('categories');
    }

    public static function update(): void
    {
        require_login();
        verify_csrf();

        $uid = (int) current_user()['id'];
        $id = (int) ($_POST['id'] ?? 0);

        if (!Category::findForUser($id, $uid)) {
            flash('error', 'Категория не найдена.');
            redirect('categories');
            return;
        }

        [$errors, $name, $color] = self::validate();

        if (Category::exists($uid, $name, $id)) {
            $errors[] = 'Категория с таким названием уже существует.';
        }

        if ($errors) {
            flash('error', implode(' ', $errors));
            redirect('categories');
            return;
        }

        try {
            Category::update($id, $uid, $name, $color);
            flash('success', 'Категория обновлена.');
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }

            flash('error', 'Такая категория уже существует.');
        }

        redirect('categories');
    }

    public static function delete(): void
    {
        require_login();
        verify_csrf();

        $uid = (int) current_user()['id'];
        $id = (int) ($_POST['id'] ?? 0);

        if (!Category::findForUser($id, $uid)) {
            flash('error', 'Категория не найдена.');
            redirect('categories');
            return;
        }

        Category::delete($id, $uid);

        flash('success', 'Категория удалена. Задачи сохранены.');

        redirect('categories');
    }
}