<?php
declare(strict_types=1);

final class ExtraController
{
    public static function feedbackForm(): void { render('feedback',['page_title'=>'Обратная связь']); }
    public static function feedback(): void
    {
        verify_csrf();
        // Honeypot: bots often fill hidden fields.
        if (!empty($_POST['website'])) { flash('success','Спасибо! Сообщение принято.'); redirect('feedback'); }
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $answer = (int)($_POST['captcha_answer'] ?? -999);
        $expected = (int)($_SESSION['captcha_answer'] ?? -1);
        if ($answer !== $expected || $name === '' || !filter_var($email,FILTER_VALIDATE_EMAIL) || mb_strlen($message)<10 || mb_strlen($message)>3000) {
            flash('error','Проверьте заполнение формы и ответ на проверочный вопрос.');
            redirect('feedback');
        }
        $stmt = Database::connection()->prepare('INSERT INTO feedback (name,email,message) VALUES (:name,:email,:message)');
        $stmt->execute(['name'=>$name,'email'=>$email,'message'=>$message]);
        flash('success','Сообщение отправлено. Спасибо за обратную связь!');
        redirect('feedback');
    }
    public static function captcha(): void
    {
        $a = random_int(2,9); $b = random_int(1,9);
        $_SESSION['captcha_answer'] = $a+$b;
        $_SESSION['captcha_question'] = "$a + $b";
    }
    public static function admin(): void
    {
        require_admin();
        $users = Database::connection()->query('SELECT id,name,email,role,is_active,created_at FROM users ORDER BY created_at DESC')->fetchAll();
        $feedback = Database::connection()->query('SELECT * FROM feedback ORDER BY created_at DESC LIMIT 30')->fetchAll();
        render('admin/index',['page_title'=>'Администрирование','users'=>$users,'feedback'=>$feedback]);
    }
    public static function toggleUser(): void
    {
        require_admin(); verify_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id !== (int)current_user()['id']) {
            $stmt = Database::connection()->prepare('UPDATE users SET is_active=1-is_active WHERE id=:id AND role<>"admin"');
            $stmt->execute(['id'=>$id]);
        }
        redirect('admin');
    }
    public static function settings(): void
    {
        require_admin(); verify_csrf();
        $title = trim($_POST['site_title'] ?? 'TaskFlow');
        $notice = trim($_POST['welcome_text'] ?? '');
        foreach (['site_title'=>$title,'welcome_text'=>$notice] as $key=>$value) {
            $stmt = Database::connection()->prepare('INSERT INTO settings (setting_key,setting_value) VALUES (:k,:v) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            $stmt->execute(['k'=>$key,'v'=>$value]);
        }
        flash('success','Глобальные настройки сохранены.');
        redirect('admin');
    }
}
