<?php
require __DIR__.'/../app/core/helpers.php';
require __DIR__.'/../app/core/Database.php';
$name = 'Администратор';
$email = 'admin@taskflow.local';
$password = 'Admin12345!';
$stmt = Database::connection()->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (:n,:e,:p,"admin") ON DUPLICATE KEY UPDATE role="admin", is_active=1');
$stmt->execute(['n'=>$name,'e'=>$email,'p'=>password_hash($password,PASSWORD_DEFAULT)]);
echo "Администратор создан.\nЛогин: $email\nПароль: $password\nСмените пароль после первого входа.\n";
