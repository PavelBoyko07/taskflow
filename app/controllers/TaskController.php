<?php
declare(strict_types=1);

final class TaskController
{
    private static function validate(): array
    {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priority = $_POST['priority'] ?? 'medium';
        $status = $_POST['status'] ?? 'todo';
        $deadline = trim($_POST['deadline'] ?? '');

        $rawCategory = $_POST['category_id'] ?? '';
        $categoryId = null;

        $uid = (int) current_user()['id'];

        $errors = [];

        if ($title === '' || mb_strlen($title) > 160) {
            $errors[] = 'Название обязательно и должно быть не длиннее 160 символов.';
        }

        if (mb_strlen($description) > 10000) {
            $errors[] = 'Описание слишком длинное.';
        }

        if (!in_array($priority, [
            'low', 'medium', 'high', 'urgent'
        ], true)) {
            $errors[] = 'Выбран недопустимый приоритет.';
        }

        if (!in_array($status, [
            'todo', 'in_progress', 'done'
        ], true)) {
            $errors[] = 'Выбран недопустимый статус.';
        }

        if ($rawCategory !== '') {
            $categoryId = filter_var(
                $rawCategory,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if (
                $categoryId === false ||
                !Category::findForUser($categoryId, $uid)
            ) {
                $errors[] = 'Выбрана недопустимая категория.';
                $categoryId = null;
            }
        }

        if ($deadline !== '') {
            $dt = DateTime::createFromFormat(
                'Y-m-d\TH:i',
                $deadline
            );

            if (!$dt || $dt->format('Y-m-d\TH:i') !== $deadline) {
                $errors[] = 'Укажите корректный срок выполнения.';
            } else {
                $deadline = $dt->format('Y-m-d H:i:s');
            }
        }

        return [
            $errors,
            [
                'title' => $title,
                'description' => $description,
                'priority' => $priority,
                'status' => $status,
                'deadline' => $deadline,
                'category_id' => $categoryId
            ]
        ];
    }

    public static function dashboard(): void
    {
        require_login();

        $uid = (int) current_user()['id'];

        $counts = Task::counts($uid);
        $tasks = array_slice(Task::allForUser($uid), 0, 5);
        $taskIds = array_column($tasks, 'id');

        render('dashboard/index', [
            'page_title' => 'Обзор',
            'counts' => $counts,
            'tasks' => $tasks,
            'attachments' => Task::attachmentsForTasks(
                $taskIds,
                $uid
            ),
            'upcoming' => Task::upcomingForUser($uid),
            'overdue' => Task::overdueForUser($uid)
        ]);
    }

    public static function index(): void
    {
        require_login();

        $filters = [
            'status' => $_GET['status'] ?? '',
            'priority' => $_GET['priority'] ?? '',
            'category' => $_GET['category'] ?? '',
            'q' => trim($_GET['q'] ?? '')
        ];

        $uid = (int) current_user()['id'];

        $tasks = Task::allForUser($uid, $filters);

        render('tasks/index', [
            'page_title' => 'Мои задачи',
            'tasks' => $tasks,
            'attachments' => Task::attachmentsForTasks(
                array_column($tasks, 'id'),
                $uid
            ),
            'filters' => $filters,
            'categories' => Category::allForUser($uid)
        ]);
    }

    public static function createForm(): void
    {
        require_login();

        render('tasks/form', [
            'categories' => Category::allForUser(
                (int) current_user()['id']
            ),
            'page_title' => 'Новая задача',
            'task' => null
        ]);
    }

    public static function create(): void
    {
        require_login();
        verify_csrf();

        [$errors, $data] = self::validate();

        if ($errors) {
            render('tasks/form', [
                'categories' => Category::allForUser(
                    (int) current_user()['id']
                ),
                'page_title' => 'Новая задача',
                'task' => $_POST,
                'errors' => $errors
            ]);

            return;
        }

        $id = Task::create(
            (int) current_user()['id'],
            $data
        );

        self::handleUpload($id);

        flash('success', 'Задача создана.');

        redirect('tasks');
    }

    public static function calendar(): void
    {
        require_login();

        $month = $_GET['month'] ?? date('Y-m');

        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = date('Y-m');
        }

        $firstDay = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $month . '-01'
        );

        if (!$firstDay) {
            $firstDay = new DateTimeImmutable(
                'first day of this month'
            );

            $month = $firstDay->format('Y-m');
        }

        $start = $firstDay->modify('monday this week');

        $lastDay = $firstDay->modify('last day of this month');

        $end = $lastDay
            ->modify('sunday this week')
            ->modify('+1 day');

        $tasks = Task::forCalendar(
            (int) current_user()['id'],
            $start->format('Y-m-d 00:00:00'),
            $end->format('Y-m-d 00:00:00')
        );

        $tasksByDay = [];

        foreach ($tasks as $task) {
            $day = substr($task['deadline'], 0, 10);
            $tasksByDay[$day][] = $task;
        }

        render('calendar/index', [
            'page_title' => 'Календарь',
            'month' => $month,
            'firstDay' => $firstDay,
            'start' => $start,
            'end' => $end,
            'tasksByDay' => $tasksByDay
        ]);
    }

    public static function notifications(): void
    {
        require_login();

        $uid = (int) current_user()['id'];

        render('notifications/index', [
            'page_title' => 'Напоминания',
            'upcoming' => Task::upcomingForUser($uid),
            'overdue' => Task::overdueForUser($uid)
        ]);
    }

    public static function editForm(): void
    {
        require_login();

        $task = Task::findForUser(
            (int) ($_GET['id'] ?? 0),
            (int) current_user()['id']
        );

        if (!$task) {
            http_response_code(404);

            render('errors/404', [
                'page_title' => 'Не найдено'
            ]);

            return;
        }

        render('tasks/form', [
            'categories' => Category::allForUser(
                (int) current_user()['id']
            ),
            'page_title' => 'Редактирование задачи',
            'task' => $task
        ]);
    }

    public static function update(): void
    {
        require_login();
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);

        $task = Task::findForUser(
            $id,
            (int) current_user()['id']
        );

        if (!$task) {
            http_response_code(404);
            exit('Задача не найдена.');
        }

        [$errors, $data] = self::validate();

        if ($errors) {
            render('tasks/form', [
                'categories' => Category::allForUser(
                    (int) current_user()['id']
                ),
                'page_title' => 'Редактирование задачи',
                'task' => array_merge($task, $_POST),
                'errors' => $errors
            ]);

            return;
        }

        Task::update(
            $id,
            (int) current_user()['id'],
            $data
        );

        self::handleUpload($id);

        flash('success', 'Изменения сохранены.');

        redirect('tasks');
    }

    public static function delete(): void
    {
        require_login();
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);

        $task = Task::findForUser(
            $id,
            (int) current_user()['id']
        );

        if ($task) {
            $stmt = Database::connection()->prepare(
                'SELECT stored_name
                 FROM attachments
                 WHERE task_id = :id'
            );

            $stmt->execute([
                'id' => $id
            ]);

            foreach ($stmt->fetchAll() as $file) {
                $path = app_config()['upload_dir']
                    . '/'
                    . $file['stored_name'];

                if (is_file($path)) {
                    unlink($path);
                }
            }

            Task::delete(
                $id,
                (int) current_user()['id']
            );

            flash('success', 'Задача удалена.');
        }

        redirect('tasks');
    }

    private static function handleUpload(int $taskId): void
    {
        if (empty($_FILES['attachment']['name'])) {
            return;
        }

        $file = $_FILES['attachment'];
        $config = app_config();

        if ($file['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Не удалось загрузить файл.');
            return;
        }

        if ($file['size'] > $config['max_upload_bytes']) {
            flash('error', 'Максимальный размер файла — 5 МБ.');
            return;
        }

        $original = safe_filename($file['name']);

        $ext = strtolower(
            pathinfo($original, PATHINFO_EXTENSION)
        );

        $mime = (new finfo(FILEINFO_MIME_TYPE))
            ->file($file['tmp_name']);

        if (
            !isset($config['allowed_mimes'][$ext]) ||
            !in_array(
                $mime,
                $config['allowed_mimes'][$ext],
                true
            )
        ) {
            flash('error', 'Формат файла не поддерживается.');
            return;
        }

        if (!is_dir($config['upload_dir'])) {
            mkdir(
                $config['upload_dir'],
                0700,
                true
            );
        }

        $stored = bin2hex(random_bytes(18)) . '.' . $ext;

        if (
            !move_uploaded_file(
                $file['tmp_name'],
                $config['upload_dir'] . '/' . $stored
            )
        ) {
            flash('error', 'Не удалось сохранить файл.');
            return;
        }

        $stmt = Database::connection()->prepare(
            'INSERT INTO attachments (
                task_id,
                original_name,
                stored_name,
                mime_type,
                file_size
            ) VALUES (
                :tid,
                :name,
                :stored,
                :mime,
                :size
            )'
        );

        $stmt->execute([
            'tid' => $taskId,
            'name' => $original,
            'stored' => $stored,
            'mime' => $mime,
            'size' => $file['size']
        ]);
    }

    public static function download(): void
    {
        require_login();

        $id = (int) ($_GET['id'] ?? 0);

        $stmt = Database::connection()->prepare(
            'SELECT a.*
             FROM attachments a
             JOIN tasks t ON t.id = a.task_id
             WHERE a.id = :id
             AND t.user_id = :uid'
        );

        $stmt->execute([
            'id' => $id,
            'uid' => current_user()['id']
        ]);

        $file = $stmt->fetch();

        if (!$file) {
            http_response_code(404);
            exit('Файл не найден.');
        }

        $path = app_config()['upload_dir']
            . '/'
            . $file['stored_name'];

        if (!is_file($path)) {
            http_response_code(404);
            exit('Файл отсутствует.');
        }

        header('Content-Type: ' . $file['mime_type']);

        header('Content-Length: ' . filesize($path));

        header(
            'Content-Disposition: attachment; filename="' .
            rawurlencode($file['original_name']) . '"'
        );

        header('X-Content-Type-Options: nosniff');

        readfile($path);

        exit;
    }

    public static function kanban(): void
    {
        require_login();

        $uid = (int) current_user()['id'];

        $columns = [
            'todo' => [],
            'in_progress' => [],
            'done' => []
        ];

        foreach (Task::allForUser($uid) as $task) {
            if (isset($columns[$task['status']])) {
                $columns[$task['status']][] = $task;
            }
        }

        render('tasks/kanban', [
            'page_title' => 'Канбан-доска',
            'columns' => $columns
        ]);
    }

    public static function updateStatus(): void
    {
        require_login();
        verify_csrf();

        header('Content-Type: application/json; charset=utf-8');

        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $uid = (int) current_user()['id'];

        if (
            $id <= 0 ||
            !in_array($status, [
                'todo',
                'in_progress',
                'done'
            ], true)
        ) {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Недопустимый статус задачи.'
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        if (!Task::findForUser($id, $uid)) {
            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'Задача не найдена.'
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        Task::updateStatus(
            $id,
            $uid,
            $status
        );

        echo json_encode([
            'success' => true,
            'status' => $status
        ], JSON_UNESCAPED_UNICODE);
    }
}