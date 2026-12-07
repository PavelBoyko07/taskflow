<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

final class ExtraController
{
    public static function feedbackForm(): void
    {
        render('feedback', [
            'page_title' => 'Обратная связь'
        ]);
    }

    public static function feedback(): void
    {
        verify_csrf();

        if (!empty($_POST['website'])) {
            flash('success', 'Спасибо! Сообщение принято.');
            redirect('feedback');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $answer = (int)($_POST['captcha_answer'] ?? -999);
        $expected = (int)($_SESSION['captcha_answer'] ?? -1);

        unset(
            $_SESSION['captcha_answer'],
            $_SESSION['captcha_question']
        );

        if (
            $answer !== $expected ||
            $name === '' ||
            mb_strlen($name) > 100 ||
            mb_strlen($email) > 190 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            mb_strlen($message) < 10 ||
            mb_strlen($message) > 3000
        ) {
            flash(
                'error',
                'Проверьте заполнение формы и ответ на проверочный вопрос.'
            );

            redirect('feedback');
            return;
        }

        $stmt = Database::connection()->prepare(
            'INSERT INTO feedback (name, email, message)
             VALUES (:name, :email, :message)'
        );

        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'message' => $message
        ]);

        try {
            self::sendFeedbackEmail($name, $email, $message);
        } catch (Throwable $e) {
            error_log('TaskFlow SMTP: ' . $e->getMessage());
        }

        flash(
            'success',
            'Сообщение принято. Спасибо за обратную связь!'
        );

        redirect('feedback');
    }

    private static function sendFeedbackEmail(
        string $name,
        string $email,
        string $message
    ): void {
        $root = dirname(__DIR__, 2);

        require_once $root . '/vendor/autoload.php';

        $config = require $root . '/app/config/mail.php';

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int)$config['port'];

        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 15;
        $mail->SMTPDebug = 0;

        $mail->setFrom(
            $config['from_email'],
            $config['from_name']
        );

        $mail->addAddress(
            $config['to_email'],
            $config['to_name']
        );

        $mail->addReplyTo($email, $name);

        $safeName = htmlspecialchars(
            $name,
            ENT_QUOTES,
            'UTF-8'
        );

        $safeEmail = htmlspecialchars(
            $email,
            ENT_QUOTES,
            'UTF-8'
        );

        $safeMessage = nl2br(
            htmlspecialchars(
                $message,
                ENT_QUOTES,
                'UTF-8'
            )
        );

        $date = date('d.m.Y H:i');

        $mail->isHTML(true);
        $mail->Subject = 'Новое обращение — TaskFlow';

        $mail->Body = <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
</head>
<body style="margin:0;padding:24px;background:#f5f6fa;font-family:Arial,sans-serif;color:#252536;">

    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #ececf2;">

        <div style="background:#7664d8;padding:26px;color:#ffffff;">
            <h1 style="margin:0;font-size:26px;">TaskFlow</h1>
            <p style="margin:8px 0 0;font-size:14px;">
                Система обратной связи
            </p>
        </div>

        <div style="padding:28px;">

            <h2 style="margin:0 0 20px;font-size:21px;">
                Новое обращение
            </h2>

            <p><strong>Имя:</strong> {$safeName}</p>

            <p><strong>Почта:</strong> {$safeEmail}</p>

            <p><strong>Дата:</strong> {$date}</p>

            <p style="margin-top:24px;">
                <strong>Сообщение:</strong>
            </p>

            <div style="background:#f5f6fa;border-radius:12px;padding:18px;line-height:1.7;overflow-wrap:anywhere;">
                {$safeMessage}
            </div>

            <p style="margin-top:24px;font-size:14px;color:#9292a5;">
                Чтобы ответить пользователю, нажмите
                «Ответить» в почтовом клиенте.
            </p>

        </div>

        <div style="border-top:1px solid #ececf2;padding:20px;text-align:center;color:#9292a5;font-size:12px;">
            TaskFlow — Планировщик задач
            <br>
            <a href="https://mytaskflow1.ru" style="color:#7664d8;">
                mytaskflow1.ru
            </a>
        </div>

    </div>

</body>
</html>
HTML;

        $mail->AltBody =
            "Новое обращение — TaskFlow\n\n" .
            "Имя: {$name}\n" .
            "Почта: {$email}\n" .
            "Дата: {$date}\n\n" .
            "Сообщение:\n{$message}\n\n" .
            "https://mytaskflow1.ru";

        $mail->send();
    }

    public static function captcha(): void
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);

        $_SESSION['captcha_answer'] = $a + $b;
        $_SESSION['captcha_question'] = "$a + $b";
    }


public static function admin(): void
{
    require_admin();

    $db = Database::connection();

    $users = $db->query(
        "SELECT u.id, u.name, u.email, u.role,
                u.is_active, u.created_at,
                (SELECT COUNT(*) FROM tasks t
                 WHERE t.user_id = u.id) AS task_count
         FROM users u
         ORDER BY u.created_at DESC"
    )->fetchAll();

    $get = static function (string $key): string {
        $value = $_GET[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    };

    $filters = [
        'user_id' => max(0, (int)$get('user_id')),
        'status' => $get('status'),
        'priority' => $get('priority'),
        'q' => mb_substr($get('q'), 0, 160),
        'overdue' => $get('overdue') === '1'
    ];

    if (!in_array($filters['status'], [
        '', 'todo', 'in_progress', 'done'
    ], true)) {
        $filters['status'] = '';
    }

    if (!in_array($filters['priority'], [
        '', 'low', 'medium', 'high', 'urgent'
    ], true)) {
        $filters['priority'] = '';
    }

    $sql = "SELECT t.*,
                   u.name AS user_name,
                   u.email AS user_email,
                   p.name AS priority_name,
                   c.name AS category_name,
                   CASE
                       WHEN t.status <> 'done'
                       AND t.deadline IS NOT NULL
                       AND t.deadline < NOW()
                       THEN 1 ELSE 0
                   END AS is_overdue
            FROM tasks t
            INNER JOIN users u ON u.id = t.user_id
            LEFT JOIN priorities p ON p.code = t.priority
            LEFT JOIN categories c
                ON c.id = t.category_id
                AND c.user_id = t.user_id
            WHERE 1 = 1";

    $params = [];

    if ($filters['user_id'] > 0) {
        $sql .= ' AND t.user_id = :uid';
        $params['uid'] = $filters['user_id'];
    }

    if ($filters['status'] !== '') {
        $sql .= ' AND t.status = :status';
        $params['status'] = $filters['status'];
    }

    if ($filters['priority'] !== '') {
        $sql .= ' AND t.priority = :priority';
        $params['priority'] = $filters['priority'];
    }

    if ($filters['q'] !== '') {
        $sql .= ' AND (
            t.title LIKE :q1
            OR t.description LIKE :q2
            OR u.name LIKE :q3
            OR u.email LIKE :q4
        )';

        $search = '%' . $filters['q'] . '%';

        $params['q1'] = $search;
        $params['q2'] = $search;
        $params['q3'] = $search;
        $params['q4'] = $search;
    }

    if ($filters['overdue']) {
        $sql .= " AND t.status <> 'done'
                  AND t.deadline IS NOT NULL
                  AND t.deadline < NOW()";
    }

    $sql .= ' ORDER BY t.created_at DESC, t.id DESC';

    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    $tasks = $stmt->fetchAll();

    $stats = $db->query(
        "SELECT
            COUNT(*) AS total,
            COALESCE(SUM(status = 'done'), 0) AS done_count,
            COALESCE(SUM(status <> 'done'), 0) AS active_count,
            COALESCE(SUM(
                status <> 'done'
                AND deadline IS NOT NULL
                AND deadline < NOW()
            ), 0) AS overdue_count
         FROM tasks"
    )->fetch();

    $feedback = $db->query(
        'SELECT * FROM feedback
         ORDER BY created_at DESC
         LIMIT 30'
    )->fetchAll();

    render('admin/index', [
        'page_title' => 'Администрирование',
        'users' => $users,
        'feedback' => $feedback,
        'tasks' => $tasks,
        'stats' => $stats,
        'filters' => $filters
    ]);
}


    public static function toggleUser(): void
    {
        require_admin();
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);

        if ($id !== (int)current_user()['id']) {
            $stmt = Database::connection()->prepare(
                'UPDATE users
                 SET is_active = 1 - is_active
                 WHERE id = :id AND role <> "admin"'
            );

            $stmt->execute(['id' => $id]);
        }

        redirect('admin');
    }

    public static function settings(): void
    {
        require_admin();
        verify_csrf();

        $title = trim($_POST['site_title'] ?? 'TaskFlow');
        $notice = trim($_POST['welcome_text'] ?? '');

        foreach ([
            'site_title' => $title,
            'welcome_text' => $notice
        ] as $key => $value) {
            $stmt = Database::connection()->prepare(
                'INSERT INTO settings (setting_key, setting_value)
                 VALUES (:k, :v)
                 ON DUPLICATE KEY UPDATE
                 setting_value = VALUES(setting_value)'
            );

            $stmt->execute([
                'k' => $key,
                'v' => $value
            ]);
        }

        flash('success', 'Глобальные настройки сохранены.');

        redirect('admin');
    }
}