<?php
declare(strict_types=1);

function app_config(): array {
    static $config = null;
    if ($config === null) $config = require dirname(__DIR__) . '/config/config.php';
    return $config;
}
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . url($path));
    exit;
}
function url(string $path = ''): string {
    $base = rtrim((string)app_config()['base_url'], '/');
    return $base . '/' . ltrim($path, '/');
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return (current_user()['role'] ?? '') === 'admin'; }
function require_login(): void {
    if (!current_user()) {
        flash('error', 'Для продолжения необходимо войти в аккаунт.');
        redirect('login');
    }
}
function require_admin(): void {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        render('errors/403', ['page_title' => 'Доступ запрещён']);
        exit;
    }
}
function flash(string $type, string $message): void {
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}
function take_flashes(): array {
    $items = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $items;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Сессия формы истекла. Обновите страницу и попробуйте снова.');
    }
}
function render(string $view, array $data = []): void {
    extract($data, EXTR_SKIP);
    $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';
    if (!is_file($viewFile)) throw new RuntimeException('View not found: ' . $view);
    require dirname(__DIR__) . '/views/layout.php';
}
function setting(string $key, string $default = ''): string {
    static $settings = null;
    if ($settings === null) {
        try {
            $rows = Database::connection()->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
            $settings = [];
            foreach ($rows as $row) $settings[$row['setting_key']] = $row['setting_value'];
        } catch (Throwable $e) { $settings = []; }
    }
    return (string)($settings[$key] ?? $default);
}
function format_date(?string $date): string {
    if (!$date) return 'Без срока';
    return date('d.m.Y H:i', strtotime($date));
}
function task_is_overdue(array $task): bool {
    return $task['status'] !== 'done' && !empty($task['deadline']) && strtotime($task['deadline']) < time();
}
function priority_label(string $value): string {
    return ['low'=>'Низкий','medium'=>'Средний','high'=>'Высокий','urgent'=>'Срочный'][$value] ?? $value;
}
function status_label(string $value): string {
    return ['todo'=>'Новая','in_progress'=>'В работе','done'=>'Выполнена'][$value] ?? $value;
}
function safe_filename(string $name): string {
    $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($name));
    return trim((string)$name, '._') ?: 'attachment';
}
