<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Europe/Riga');
require dirname(__DIR__).'/app/core/helpers.php';
require dirname(__DIR__).'/app/core/Database.php';
require dirname(__DIR__).'/app/models/Task.php';
require dirname(__DIR__).'/app/controllers/AuthController.php';
require dirname(__DIR__).'/app/controllers/TaskController.php';
require dirname(__DIR__).'/app/controllers/ExtraController.php';

try {
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '', '/');
    $script = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
    if ($script !== '' && str_starts_with($path, $script)) $path = trim(substr($path,strlen($script)),'/');
    $method = $_SERVER['REQUEST_METHOD'];
    $routes = [
        'GET' => [
            '' => fn()=> current_user()?redirect('dashboard'):redirect('login'),
            'login' => fn()=>AuthController::showLogin(),
            'register' => fn()=>AuthController::showRegister(),
            'dashboard' => fn()=>TaskController::dashboard(),
            'tasks' => fn()=>TaskController::index(),
            'calendar' => fn()=>TaskController::calendar(),
            'tasks/create' => fn()=>TaskController::createForm(),
            'tasks/edit' => fn()=>TaskController::editForm(),
            'tasks/download' => fn()=>TaskController::download(),
            'feedback' => function(){ ExtraController::captcha(); ExtraController::feedbackForm(); },
            'admin' => fn()=>ExtraController::admin(),
        ],
        'POST' => [
            'login' => fn()=>AuthController::login(),
            'register' => fn()=>AuthController::register(),
            'logout' => fn()=>AuthController::logout(),
            'tasks/create' => fn()=>TaskController::create(),
            'tasks/update' => fn()=>TaskController::update(),
            'tasks/delete' => fn()=>TaskController::delete(),
            'feedback' => fn()=>ExtraController::feedback(),
            'admin/user-toggle' => fn()=>ExtraController::toggleUser(),
            'admin/settings' => fn()=>ExtraController::settings(),
        ],
    ];
    if (isset($routes[$method][$path])) { $routes[$method][$path](); }
    else { http_response_code(404); render('errors/404',['page_title'=>'Не найдено']); }
} catch (Throwable $e) {
    error_log((string)$e);
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><h1>Ошибка приложения</h1><p>Не удалось обработать запрос. Проверьте подключение к базе данных и журнал ошибок Apache.</p>';
}
