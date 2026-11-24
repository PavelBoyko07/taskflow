<?php
declare(strict_types=1);

final class AuthController
{
    public static function showRegister(): void { render('auth/register', ['page_title'=>'Регистрация']); }
    public static function register(): void
    {
        verify_csrf();
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 80) $errors[] = 'Имя должно содержать от 2 до 80 символов.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Укажите корректный адрес электронной почты.';
        if (strlen($password) < 8) $errors[] = 'Пароль должен содержать не менее 8 символов.';
        if (!$errors) {
            $stmt = Database::connection()->prepare('SELECT id FROM users WHERE email=:email');
            $stmt->execute(['email'=>$email]);
            if ($stmt->fetch()) $errors[] = 'Пользователь с такой почтой уже существует.';
        }
        if ($errors) { render('auth/register', ['page_title'=>'Регистрация','errors'=>$errors,'old'=>['name'=>$name,'email'=>$email]]); return; }
        $stmt = Database::connection()->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (:name,:email,:hash,"user")');
        $stmt->execute(['name'=>$name,'email'=>$email,'hash'=>password_hash($password, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)Database::connection()->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'user'];
        flash('success','Аккаунт успешно создан. Добро пожаловать в TaskFlow!');
        redirect('dashboard');
    }
    public static function showLogin(): void { render('auth/login', ['page_title'=>'Вход']); }
    public static function login(): void
    {
        verify_csrf();
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $stmt = Database::connection()->prepare('SELECT id,name,email,password_hash,role,is_active FROM users WHERE email=:email LIMIT 1');
        $stmt->execute(['email'=>$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash']) || !(int)$user['is_active']) {
            render('auth/login', ['page_title'=>'Вход','error'=>'Неверная почта или пароль.']); return;
        }
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
        flash('success','Рады видеть вас снова!');
        redirect('dashboard');
    }
    public static function logout(): void
    {
        verify_csrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        redirect('login');
    }
}
