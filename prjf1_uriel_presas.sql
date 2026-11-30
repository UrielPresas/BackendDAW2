-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 15:54:44
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `prjf1_uriel_presas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articles`
--

CREATE TABLE `articles` (
  `id` int(255) NOT NULL,
  `titol` varchar(255) NOT NULL,
  `cos` text NOT NULL,
  `id_user` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `articles`
--

INSERT INTO `articles` (`id`, `titol`, `cos`, `id_user`) VALUES
(2, 'article1', 'article1', 5),
(3, 'article2', 'article2', 5),
(4, 'article3', 'article3', 5),
(5, 'articleUriel', 'urrielelre2', 6),
(6, 'hola buneos dias', 'hoy hace sol', 6),
(7, 'hola buenas tardes', 'ya no hace tanto sol :(', 6),
(8, 'test2020', 'holaaa', 7),
(9, 'test2131', 'holaa', 7),
(10, 'tet342', 'rdr', 7),
(11, 'holaa34', 'fsdfe', 7),
(12, 'holabuneodsidas', '432432', 7),
(13, 'quediustuara', '324234', 7),
(14, 'holabuenosdias', 'rewrewr', 7),
(15, 'queiceere24', 'FHef', 7),
(16, '543543543', 'regre', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `nickname` varchar(100) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image_pfp` mediumblob DEFAULT NULL,
  `reset_token` text DEFAULT NULL,
  `remember_me_token` text DEFAULT NULL,
  `social_provider` enum('','GitHub','Google','Amazon','Telegram','Twitter','Reddit','Linkedin') DEFAULT NULL,
  `admin` tinyint(1) DEFAULT NULL,
  `reset_token_expire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `nickname`, `fullname`, `email`, `password`, `image_pfp`, `reset_token`, `remember_me_token`, `social_provider`, `admin`, `reset_token_expire`) VALUES
(5, 'urielo', NULL, 'upresasp@gmail.com', '$2y$10$5V.0.kdolLpYJhAoOTPfM.EjpQCL5Mi90XpYYCWeySknYw/LkH8wC', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'Uriel', NULL, 'hola12@gmail.com', '$2y$10$VlQW.F70OZ4mf1LNcQw2WuV0n62G1g8jcKQdMvpy1dqoJvkffW2R6', NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'CanBenet', NULL, 'u.presas@sapalomera.cat', '$2y$10$m41csGdMO8j0bSzSWTenDuF4P8GRLMFEEzd5jMOvaVipJdOVfMmne', NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`) USING BTREE,
  ADD UNIQUE KEY `nickname` (`nickname`) USING BTREE;

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `fk_idUser` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
