-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 07 2026 г., 17:46
-- Версия сервера: 10.11.19-MariaDB
-- Версия PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `taskflow`
--

-- --------------------------------------------------------

--
-- Структура таблицы `attachments`
--

CREATE TABLE `attachments` (
  `id` int(10) UNSIGNED NOT NULL,
  `task_id` int(10) UNSIGNED NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `mime_type` varchar(120) NOT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `attachments`
--

INSERT INTO `attachments` (`id`, `task_id`, `original_name`, `stored_name`, `mime_type`, `file_size`, `uploaded_at`) VALUES
(1, 4, 'GweOEV2TrsY7LF4AGYq0PTigNkj8RdZoBx8vYFxZ_kPY2brZ9i7WSnkjSrprvJESANw3hZ3WsdXxZSiVi_woZ0ADyXV_8g.jpg', '9ac760dbcae4c30c95ac7e16e0adcad2acd8.jpg', 'image/jpeg', 147898, '2026-11-24 21:29:06'),
(2, 5, 'GweOEV2TrsY7LF4AGYq0PTigNkj8RdZoBx8vYFxZ_kPY2brZ9i7WSnkjSrprvJESANw3hZ3WsdXxZSiVi_woZ0ADyXV_8g__1_.jpg', '7cd25e3278943ca2d5beb21ce29fbf2c6bb1.jpg', 'image/jpeg', 147898, '2026-11-25 09:16:29');

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `color` varchar(7) NOT NULL DEFAULT '#7664d8',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `user_id`, `name`, `color`, `created_at`) VALUES
(1, 1, 'Учёба', '#7664d8', '2026-12-03 20:16:00'),
(2, 3, 'Учёба', '#7664d8', '2026-12-03 20:16:00'),
(3, 4, 'Учёба', '#7664d8', '2026-12-03 20:16:00'),
(4, 5, 'Учёба', '#7664d8', '2026-12-03 20:16:00'),
(5, 1, 'Работа', '#6495ed', '2026-12-03 20:16:00'),
(6, 3, 'Работа', '#6495ed', '2026-12-03 20:16:00'),
(7, 4, 'Работа', '#6495ed', '2026-12-03 20:16:00'),
(8, 5, 'Работа', '#6495ed', '2026-12-03 20:16:00'),
(9, 1, 'Личное', '#2da77b', '2026-12-03 20:16:00'),
(10, 3, 'Личное', '#2da77b', '2026-12-03 20:16:00'),
(11, 4, 'Личное', '#2da77b', '2026-12-03 20:16:00'),
(12, 5, 'Личное', '#2da77b', '2026-12-03 20:16:00'),
(13, 1, 'Покупки', '#e6a14b', '2026-12-03 20:16:00'),
(14, 3, 'Покупки', '#e6a14b', '2026-12-03 20:16:00'),
(15, 4, 'Покупки', '#e6a14b', '2026-12-03 20:16:00'),
(16, 5, 'Покупки', '#e6a14b', '2026-12-03 20:16:00'),
(17, 1, 'Здоровье', '#df626f', '2026-12-03 20:16:00'),
(18, 3, 'Здоровье', '#df626f', '2026-12-03 20:16:00'),
(19, 4, 'Здоровье', '#df626f', '2026-12-03 20:16:00'),
(20, 5, 'Здоровье', '#df626f', '2026-12-03 20:16:00'),
(21, 1, 'Другое', '#9292a5', '2026-12-03 20:16:00'),
(22, 3, 'Другое', '#9292a5', '2026-12-03 20:16:00'),
(23, 4, 'Другое', '#9292a5', '2026-12-03 20:16:00'),
(24, 5, 'Другое', '#0505f0', '2026-12-03 20:16:00');

-- --------------------------------------------------------

--
-- Структура таблицы `feedback`
--

CREATE TABLE `feedback` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Иван', 'test@mail.com', 'аормаормморамоврмдваром', '2026-11-22 11:37:51');

-- --------------------------------------------------------

--
-- Структура таблицы `priorities`
--

CREATE TABLE `priorities` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `priorities`
--

INSERT INTO `priorities` (`id`, `code`, `name`) VALUES
(1, 'low', 'Низкий'),
(2, 'medium', 'Средний'),
(3, 'high', 'Высокий'),
(4, 'urgent', 'Срочный');

-- --------------------------------------------------------

--
-- Структура таблицы `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'site_title', 'TaskFlow'),
(2, 'welcome_text', 'Вот что происходит с вашими задачами сегодня.');

-- --------------------------------------------------------

--
-- Структура таблицы `tasks`
--

CREATE TABLE `tasks` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(160) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `deadline` datetime DEFAULT NULL,
  `status` enum('todo','in_progress','done') NOT NULL DEFAULT 'todo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `category_id`, `title`, `description`, `priority`, `deadline`, `status`, `created_at`, `updated_at`) VALUES
(2, 1, NULL, 'Игровая клавиатура dark project cm 81 zeno', '', 'medium', '2026-11-12 00:00:00', 'todo', '2026-11-22 11:16:00', NULL),
(3, 3, NULL, 'Сделать курсовую работу', 'Все нормально было', 'low', '2026-11-11 00:26:00', 'in_progress', '2026-11-24 21:27:08', NULL),
(4, 3, NULL, 'Игровая клавиатура dark project cm 81 zeno', 'рпарапврвчра', 'medium', '2026-11-04 00:28:00', 'todo', '2026-11-24 21:29:06', NULL),
(5, 1, NULL, 'rtgrhdrthrthrsthsr', 'hgrfthgsrhrthsr', 'medium', '2026-11-25 16:05:00', 'todo', '2026-11-25 09:16:29', NULL),
(6, 5, NULL, 'Подготовить курсовую работу', 'Все сделать вовремя', 'low', '2026-12-31 19:01:00', 'todo', '2026-12-03 16:03:01', '2026-12-03 21:15:12'),
(7, 5, 24, 'Проверка категорий', 'Тестирование нового функционала', 'medium', '2026-12-10 23:52:00', 'todo', '2026-12-03 20:52:39', '2026-12-03 21:15:10');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`) VALUES
(1, 'Администратор', 'admin@taskflow.local', '$2y$12$35SPS513RZ8qkQz9y8peM.q3qSg.2oJ2RZMiLkCzdDJxy5veDNaNG', 'admin', 1, '2026-11-21 11:34:22'),
(3, 'Паша', 'paha99@gmail.com', '$2y$12$.DnnDKHNoUICxTTbDPihYOGKznAPf36WLfqaVA/i0qZCKWpDgmDOu', 'user', 1, '2026-11-22 11:36:56'),
(4, 'admin01.local', 'pbojko67@gmail.com', '$2y$12$vWt4L5VprExU3N7S8L27MeF.Aesuur3CkghLrMHF9rrHYzI5zXseq', 'admin', 1, '2026-12-03 14:11:53'),
(5, 'яыувауыфуау', 'pdfpsdpfsp@gmail.com', '$2y$12$3cSgHCq32k.px9YUsy5..uISpsggbG2j5aqTuZlEnIb1Ye4QGEGoW', 'user', 1, '2026-12-03 16:01:29');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stored_name` (`stored_name`),
  ADD KEY `fk_attachments_task` (`task_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_categories_user_name` (`user_id`,`name`);

--
-- Индексы таблицы `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `priorities`
--
ALTER TABLE `priorities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Индексы таблицы `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Индексы таблицы `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tasks_user_status` (`user_id`,`status`),
  ADD KEY `idx_tasks_deadline` (`deadline`),
  ADD KEY `idx_tasks_category` (`category_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `priorities`
--
ALTER TABLE `priorities`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `fk_attachments_task` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `fk_tasks_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tasks_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
