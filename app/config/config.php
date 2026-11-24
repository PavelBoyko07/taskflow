<?php
declare(strict_types=1);

return [
    'app_name' => 'TaskFlow',
    'base_url' => '/taskflow/public',
    'timezone' => 'Europe/Riga',
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'taskflow',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'upload_dir' => dirname(__DIR__, 2) . '/storage/uploads',
    'max_upload_bytes' => 5 * 1024 * 1024,
    'allowed_mimes' => [
        'pdf' => ['application/pdf'],
        'png' => ['image/png'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'webp' => ['image/webp'],
        'txt' => ['text/plain'],
        'doc' => ['application/msword'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'xls' => ['application/vnd.ms-excel'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
    ],
];
