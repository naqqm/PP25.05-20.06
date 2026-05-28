-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Май 28 2026 г., 10:44
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `citrus_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contact_requests`
--

CREATE TABLE `contact_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `message` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `contact_requests`
--

INSERT INTO `contact_requests` (`id`, `user_id`, `username`, `email`, `phone`, `message`, `status`, `created_at`) VALUES
(1, NULL, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', 'генегнегенгее', 'email_sent', '2026-05-28 07:30:50'),
(2, 2, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', 'ыувкукйцуй', 'new', '2026-05-28 07:37:55'),
(3, 2, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', 'ыувкукйцуй', 'email_sent', '2026-05-28 07:55:31'),
(4, 3, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', '33333333', 'closed', '2026-05-28 08:22:52'),
(5, 3, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', 'fgdfgdfgdfgddgdfgd123', 'closed', '2026-05-28 08:37:01');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `role`, `created_at`) VALUES
(1, 'naqqm', '$2y$10$jrAbYsZEEMg0tEtt6sZRtuVjcV3eAaZtOVFROz9t1Tgu26143Z8pu', 'admin', '2026-05-28 06:37:15'),
(2, 'admin', '$2y$10$05pQ.sg7gEj5fmXkl33ahecEmoMP.ePCHe8SJeflR5lU9VtdCjwXu', 'user', '2026-05-28 07:32:23'),
(3, 'naqqm2', '$2y$10$SixCQfzD0jELdUWmfMNc4OFizDYXCcXsnA8UajTMZUJ1HNd5wlWQK', 'user', '2026-05-28 08:22:43');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contact_requests`
--
ALTER TABLE `contact_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `contact_requests`
--
ALTER TABLE `contact_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `contact_requests`
--
ALTER TABLE `contact_requests`
  ADD CONSTRAINT `contact_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
