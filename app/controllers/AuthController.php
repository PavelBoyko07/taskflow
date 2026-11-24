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

    public static function profile(): void
    {
        require_login();
        $stmt = Database::connection()->prepare('SELECT id, name, email FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => current_user()['id']]);
        $profile = $stmt->fetch();
        if (!$profile) { http_response_code(404); exit('Профиль не найден.'); }
        render('profile/index', ['page_title' => 'Мой профиль', 'profile' => $profile]);
    }

    public static function updateProfile(): void
    {
        require_login();
        verify_csrf();

        $uid = (int) current_user()['id'];
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');
        $errors = [];

        if (mb_strlen($name) < 2 || mb_strlen($name) > 80) $errors[] = 'Имя должно содержать от 2 до 80 символов.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Укажите корректный адрес электронной почты.';
        if ($currentPassword === '') $errors[] = 'Введите текущий пароль для подтверждения изменений.';

        $db = Database::connection();
        $stmt = $db->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $uid]);
        $account = $stmt->fetch();
        if (!$account || !password_verify($currentPassword, $account['password_hash'])) {
            $errors[] = 'Текущий пароль указан неверно.';
        }

        $stmt = $db->prepare('SELECT id FROM users WHERE email = :email AND id <> :id LIMIT 1');
        $stmt->execute(['email' => $email, 'id' => $uid]);
        if ($stmt->fetch()) $errors[] = 'Этот адрес электронной почты уже используется.';

        if ($newPassword !== '') {
            if (strlen($newPassword) < 8) $errors[] = 'Новый пароль должен содержать не менее 8 символов.';
            if ($newPassword !== $confirmPassword) $errors[] = 'Подтверждение нового пароля не совпадает.';
        }

        if ($errors) {
            render('profile/index', [
                'page_title' => 'Мой профиль',
                'profile' => ['id' => $uid, 'name' => $name, 'email' => $email],
                'errors' => $errors
            ]);
            return;
        }

        if ($newPassword !== '') {
            $stmt = $db->prepare('UPDATE users SET name = :name, email = :email, password_hash = :hash WHERE id = :id');
            $stmt->execute(['name' => $name, 'email' => $email, 'hash' => password_hash($newPassword, PASSWORD_DEFAULT), 'id' => $uid]);
        } else {
            $stmt = $db->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
            $stmt->execute(['name' => $name, 'email' => $email, 'id' => $uid]);
        }

        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        flash('success', 'Данные профиля успешно обновлены.');
        redirect('profile');
    }

}
