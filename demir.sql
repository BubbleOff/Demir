-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Май 07 2024 г., 07:43
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `demir`
--

-- --------------------------------------------------------

--
-- Структура таблицы `auto`
--

CREATE TABLE `auto` (
  `ida` int NOT NULL,
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `run` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `auto`
--

INSERT INTO `auto` (`ida`, `brand`, `name`, `run`, `price`) VALUES
(1, 'Skoda', 'Octavia', '13000', '2000'),
(2, 'Toyota', 'Camry', '16000', '3200'),
(3, 'Kia', 'Rio', '10000', '2500'),
(4, 'Hyundai', 'Solaris', '50000', '2600'),
(5, 'Skoda', 'Rapid', '45612', '2700'),
(6, 'Volkswagen', 'Polo', '65482', '3200');

-- --------------------------------------------------------

--
-- Структура таблицы `client`
--

CREATE TABLE `client` (
  `idc` int NOT NULL,
  `fio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `passport` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `login` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `client`
--

INSERT INTO `client` (`idc`, `fio`, `passport`, `phone`, `email`, `login`, `password`) VALUES
(1, 'Иванов Иван Иванович', '6000232323', '+78982888888', '123@mail.ru', 'Ivanll', '123456'),
(2, 'Кунцевич Никита Артемович', '1180179472', '79121152904', 'artemov@gmail.com', 'cl3232', '939393'),
(3, 'Фролов Андрей Иванович', '1180176596', '79121111111', 'gohufreilagrau-3818@yopmail.com', 'cl12345', '123456'),
(4, 'Николаев Даниил Всеволодович', '2280223523', '79121111112', 'xawugosune-1385@yopmail.com', 'cl12346', '654321'),
(5, 'Снегирев Макар Иванович', '4560354155', '79121111113', 'satrahuddusei-4458@yopmail.com', 'cl12347', '222222'),
(6, 'Иванов Иван Ильич', '6501223265', '79121111114', 'boippaxeufrepra-7093@yopmail.com', 'cl12348', '111111'),
(7, 'Филиппова Анна Глебовна', '2367558134', '79121111115', 'zapramaxesu-7741@yopmail.com', 'cl12349', '333333'),
(8, 'Иванов Михаил Владимирович', '2367558174', '79121111116', 'rouzecroummegre-3899@yopmail.com', 'cl12350', '444444'),
(9, 'Власов Дмитрий Александрович', '2367478134', '79121111117', 'ziyeuddocrabri-4748@yopmail.com', 'cl12351', '555555'),
(10, 'Серова Екатерина Львовна', '2311558134', '79121111118', 'ketameissoinnei-1951@yopmail.com', 'cl12352', '666666'),
(11, 'Борисова Ирина Ивановна', '6367558134', '79121111119', 'yipraubaponou-5849@yopmail.com', 'cl12353', '777777'),
(12, 'Зайцев Никита Артёмович', '3500558134', '79121111110', 'crapedocouca-3572@yopmail.com', 'cl12354', '888888');

-- --------------------------------------------------------

--
-- Структура таблицы `manager`
--

CREATE TABLE `manager` (
  `idm` int NOT NULL,
  `fio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `job` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `login` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `manager`
--

INSERT INTO `manager` (`idm`, `fio`, `job`, `login`, `password`) VALUES
(1, 'Фролов Петр Андреевич', 'менеджер', 'frol', '123456'),
(2, 'Иванов Иван Иванович', 'Администратор', 'ivanov@mail.ru', 'hVBjf'),
(3, 'Петров Петр Петрович', 'Администратор', 'petrov@namecomp.ru', 'uzWC67'),
(4, 'Федоров Федор Федорович', 'Администратор', 'fedorov@namecomp.ru', '8NTWUp'),
(5, 'Миринов Вениамин Куприянович', 'менеджер', 'mironov@namecomp.ru', 'YOyhfR');

-- --------------------------------------------------------

--
-- Структура таблицы `rental`
--

CREATE TABLE `rental` (
  `idr` int NOT NULL,
  `ida` int NOT NULL,
  `idc` int NOT NULL,
  `idm` int DEFAULT NULL,
  `date_start` date NOT NULL,
  `date_end` date NOT NULL,
  `total_price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `done` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `rental`
--

INSERT INTO `rental` (`idr`, `ida`, `idc`, `idm`, `date_start`, `date_end`, `total_price`, `done`) VALUES
(1, 1, 1, 1, '2024-01-15', '2024-01-20', '6000', 'Принято'),
(2, 2, 2, 2, '2024-01-15', '2024-01-18', '10000', 'В обработке'),
(3, 3, 3, 3, '2024-01-20', '2024-01-22', '7800', 'Отклонено'),
(4, 4, 4, 4, '2024-01-18', '2024-01-19', '5400', 'В обработке'),
(5, 5, 5, 1, '2024-01-22', '2024-01-30', '28800', 'Принято');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `auto`
--
ALTER TABLE `auto`
  ADD PRIMARY KEY (`ida`);

--
-- Индексы таблицы `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`idc`),
  ADD UNIQUE KEY `passport` (`passport`);

--
-- Индексы таблицы `manager`
--
ALTER TABLE `manager`
  ADD PRIMARY KEY (`idm`);

--
-- Индексы таблицы `rental`
--
ALTER TABLE `rental`
  ADD PRIMARY KEY (`idr`),
  ADD KEY `rental_ibfk_1` (`ida`),
  ADD KEY `rental_ibfk_3` (`idm`),
  ADD KEY `rental_ibfk_2` (`idc`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `auto`
--
ALTER TABLE `auto`
  MODIFY `ida` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `client`
--
ALTER TABLE `client`
  MODIFY `idc` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `manager`
--
ALTER TABLE `manager`
  MODIFY `idm` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `rental`
--
ALTER TABLE `rental`
  MODIFY `idr` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `rental`
--
ALTER TABLE `rental`
  ADD CONSTRAINT `rental_ibfk_1` FOREIGN KEY (`ida`) REFERENCES `auto` (`ida`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `rental_ibfk_2` FOREIGN KEY (`idc`) REFERENCES `client` (`idc`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `rental_ibfk_3` FOREIGN KEY (`idm`) REFERENCES `manager` (`idm`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
