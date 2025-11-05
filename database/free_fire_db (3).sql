-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-11-2025 a las 16:34:40
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `free_fire_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `avatar`
--

CREATE TABLE `avatar` (
  `id_avatar` int(11) NOT NULL,
  `location_img` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `characters`
--

CREATE TABLE `characters` (
  `id_character` int(11) NOT NULL,
  `name` varchar(60) NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `fk_id_level` int(11) DEFAULT NULL,
  `location_img_lobby` varchar(60) DEFAULT NULL,
  `location_img_match` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `characters`
--

INSERT INTO `characters` (`id_character`, `name`, `description`, `fk_id_level`, `location_img_lobby`, `location_img_match`) VALUES
(1, 'Maxim ', 'Maxim es un joven apasionado por la comida y los videojuegos. Su habilidad para consumir hongos y ut', 1, 'uploads/personajes/lobby/68fc4f2616a20_maxime_lobby.png', 'uploads/personajes/batalla/68fc4f2618828_maxime_batalla.png'),
(2, 'Tatsuya', 'Un personaje de videojuego ágil con una habilidad de movimiento rápido', 1, 'uploads/personajes/lobby/68ff8ca7cdbab_tatsuya.png', 'uploads/personajes/batalla/68ff8ca7d1a32_tatsuya_batalla.png'),
(4, 'Profesor K', 'Profesor K es un personaje inteligente y misterioso. Es un experto en energía eléctrica y usa su con', 2, 'uploads/personajes/lobby/690afd1b26d58_profesork.png', 'uploads/personajes/batalla/690afd1b2c50f_profesorklobby.png'),
(5, 'Shirou', 'Shirou es un repartidor tranquilo pero fuerte. Cuando lo atacan, puede ver al enemigo y causar más d', 3, 'uploads/personajes/lobby/690afe57e137f_shirou.png', 'uploads/personajes/batalla/690afe57e2686_shiroubatalla.png'),
(6, 'Hayato', 'Hayato es un samurái valiente que busca la gloria en la batalla. Cuanto menos vida tiene, más podero', 4, 'uploads/personajes/lobby/690aff59f20e2_hayato.png', 'uploads/personajes/batalla/690aff59f3842_hayatobatalla.png'),
(7, 'Kelly', 'Kelly es una atleta veloz y decidida. Su habilidad le permite correr más rápido que los demás, ideal', 5, 'uploads/personajes/lobby/690b02602c599_kelly.png', 'uploads/personajes/batalla/690b02602d8f1_kellybatalla.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `level`
--

CREATE TABLE `level` (
  `id_level` int(11) NOT NULL,
  `max_points` int(11) NOT NULL,
  `min_points` int(11) NOT NULL,
  `number_level` int(11) NOT NULL,
  `name_level` varchar(60) NOT NULL,
  `location_img` varchar(60) DEFAULT NULL,
  `fk_id_world` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `level`
--

INSERT INTO `level` (`id_level`, `max_points`, `min_points`, `number_level`, `name_level`, `location_img`, `fk_id_world`) VALUES
(1, 499, 0, 1, 'Bronce I', 'uploads/niveles/68fc3bf534580_broncei.png', NULL),
(2, 749, 500, 2, 'Oro I', 'uploads/niveles/68fc3d0852e58_oroi.png', NULL),
(3, 999, 750, 3, 'Platino 2', 'uploads/niveles/68fc3d6ebe85c_platino2.webp', NULL),
(4, 1249, 1000, 4, 'Diamante I', 'uploads/niveles/68fc3f6f3285d_diamante1.png', NULL),
(5, 1499, 1250, 5, 'Heroico 2', 'uploads/niveles/68fc400f72ae3_heroico2.png', NULL),
(6, 1749, 1500, 6, 'Maestro III', 'uploads/niveles/68fc40c67e49f_maestro3.png', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `matchs`
--

CREATE TABLE `matchs` (
  `id_match` int(11) NOT NULL,
  `fk_id_world` int(11) DEFAULT NULL,
  `creation_date` datetime DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `fk_id_state` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `matchs`
--

INSERT INTO `matchs` (`id_match`, `fk_id_world`, `creation_date`, `start_time`, `fk_id_state`) VALUES
(1, 1, '2025-10-25 19:36:27', NULL, NULL),
(2, 1, '2025-10-25 19:36:27', NULL, NULL),
(3, 1, '2025-10-25 19:59:29', NULL, 5),
(4, 1, '2025-10-25 19:59:29', NULL, 5),
(5, 2, '2025-10-26 16:33:31', NULL, 3),
(6, 2, '2025-10-26 16:33:31', NULL, 3),
(7, 1, '2025-10-26 16:54:04', NULL, 5),
(8, 1, '2025-10-26 16:57:28', NULL, 5),
(9, 1, '2025-10-26 17:16:32', NULL, 5),
(10, 1, '2025-10-26 17:55:06', NULL, 5),
(11, 1, '2025-10-26 18:34:30', NULL, 5),
(12, 1, '2025-10-26 18:37:42', NULL, 5),
(18, 1, '2025-10-26 23:18:43', NULL, 5),
(23, 1, '2025-10-27 10:43:58', NULL, 5),
(25, 1, '2025-10-27 10:45:23', NULL, 5),
(26, 1, '2025-10-28 22:48:22', NULL, 5),
(27, 1, '2025-10-28 23:04:58', NULL, 5),
(28, 1, '2025-10-28 23:06:33', NULL, 5),
(29, 1, '2025-10-28 23:06:49', NULL, 5),
(30, 1, '2025-10-28 23:27:00', NULL, 5),
(31, 1, '2025-10-28 23:35:31', NULL, 5),
(32, 1, '2025-10-28 23:35:47', NULL, 5),
(33, 1, '2025-10-28 23:37:27', NULL, 5),
(34, 1, '2025-10-28 23:59:50', NULL, 5),
(35, 1, '2025-10-29 00:10:51', NULL, 5),
(36, 1, '2025-10-29 01:13:09', NULL, 5),
(37, 1, '2025-10-29 01:15:20', NULL, 5),
(38, 1, '2025-10-29 01:20:43', NULL, 5),
(40, 1, '2025-10-29 01:34:46', NULL, 5),
(41, 1, '2025-10-29 01:35:08', NULL, 5),
(42, 1, '2025-10-29 01:37:40', NULL, 5),
(43, 1, '2025-10-29 01:38:03', NULL, 5),
(44, 1, '2025-10-29 01:52:37', NULL, 5),
(45, 1, '2025-10-29 01:53:07', NULL, 5),
(46, 1, '2025-10-29 01:53:25', NULL, 5),
(47, 1, '2025-10-29 01:57:55', NULL, 5),
(48, 1, '2025-10-29 01:58:17', NULL, 5),
(49, 1, '2025-10-29 01:58:34', NULL, 5),
(50, 1, '2025-10-29 01:59:20', NULL, 5),
(51, 1, '2025-10-29 02:02:27', NULL, 5),
(52, 1, '2025-10-29 02:05:22', NULL, 5),
(53, 1, '2025-10-29 02:08:09', NULL, 5),
(54, 1, '2025-10-29 02:09:12', NULL, 5),
(55, 1, '2025-10-29 02:11:26', NULL, 5),
(56, 1, '2025-10-29 02:11:34', NULL, 5),
(57, 1, '2025-10-29 02:11:40', NULL, 5),
(58, 1, '2025-10-29 02:11:57', NULL, 5),
(59, 1, '2025-10-29 02:13:28', NULL, 5),
(60, 1, '2025-10-29 02:21:22', NULL, 5),
(62, 1, '2025-10-30 11:48:00', NULL, 5),
(63, 1, '2025-10-30 12:02:16', NULL, 5),
(64, 1, '2025-10-30 12:06:35', NULL, 5),
(65, 1, '2025-10-30 12:38:52', NULL, 5),
(66, 1, '2025-10-30 12:47:14', NULL, 5),
(67, 1, '2025-10-30 12:52:15', NULL, 5),
(68, 1, '2025-10-30 12:59:52', NULL, 5),
(69, 1, '2025-10-30 13:28:19', NULL, 5),
(70, 1, '2025-10-30 13:37:22', NULL, 5),
(71, 1, '2025-10-30 13:38:51', NULL, 5),
(72, 1, '2025-10-30 13:40:36', NULL, 5),
(73, 1, '2025-10-30 13:50:17', NULL, 5),
(74, 1, '2025-10-31 14:10:35', NULL, 5),
(75, 1, '2025-10-31 20:04:33', NULL, 5),
(76, 1, '2025-10-31 22:03:59', NULL, 5),
(77, 1, '2025-10-31 22:11:37', NULL, 5),
(78, 1, '2025-10-31 22:14:33', NULL, 5),
(79, 1, '2025-10-31 22:30:37', NULL, 5),
(80, 1, '2025-10-31 22:31:27', NULL, 5),
(81, 1, '2025-10-31 22:56:31', '2025-10-31 22:56:39', 5),
(82, 1, '2025-10-31 22:56:50', '2025-10-31 22:57:01', 5),
(83, 1, '2025-10-31 22:57:35', '2025-10-31 22:57:42', 5),
(84, 1, '2025-10-31 23:00:02', '2025-10-31 23:00:09', 5),
(85, 1, '2025-10-31 23:18:04', '2025-10-31 23:18:15', 5),
(86, 1, '2025-10-31 23:18:27', '2025-10-31 23:18:36', 5),
(87, 1, '2025-10-31 23:25:15', '2025-10-31 23:25:23', 5),
(88, 1, '2025-10-31 23:25:35', '2025-10-31 23:25:44', 5),
(89, 1, '2025-10-31 23:27:28', '2025-10-31 23:27:37', 5),
(90, 1, '2025-10-31 23:28:22', '2025-10-31 23:28:33', 5),
(91, 1, '2025-10-31 23:38:25', '2025-10-31 23:38:33', 5),
(92, 1, '2025-10-31 23:38:44', '2025-10-31 23:38:52', 5),
(93, 1, '2025-10-31 23:41:05', '2025-10-31 23:41:15', 5),
(94, 1, '2025-10-31 23:50:24', '2025-10-31 23:50:32', 5),
(95, 1, '2025-10-31 23:50:40', '2025-10-31 23:50:50', 5),
(96, 1, '2025-10-31 23:51:24', '2025-10-31 23:51:36', 5),
(97, 1, '2025-10-31 23:52:28', '2025-10-31 23:52:34', 5),
(98, 1, '2025-10-31 23:53:10', '2025-10-31 23:53:20', 5),
(99, 1, '2025-10-31 23:53:48', '2025-10-31 23:53:58', 5),
(100, 1, '2025-10-31 23:54:03', '2025-10-31 23:54:12', 5),
(101, 1, '2025-10-31 23:54:32', '2025-10-31 23:54:40', 5),
(102, 1, '2025-11-01 00:17:44', '2025-11-01 00:17:52', 5),
(103, 1, '2025-11-01 00:24:51', '2025-11-01 00:25:00', 5),
(104, 1, '2025-11-01 00:30:31', '2025-11-01 00:30:39', 5),
(105, 1, '2025-11-01 00:35:48', '2025-11-01 00:35:56', 5),
(106, 1, '2025-11-01 00:42:08', '2025-11-01 00:42:16', 5),
(107, 1, '2025-11-01 00:56:16', '2025-11-01 00:56:21', 5),
(108, 1, '2025-11-01 16:40:29', '2025-11-01 16:40:56', 5),
(109, 1, '2025-11-01 20:00:18', '2025-11-01 20:00:28', 5),
(110, 1, '2025-11-01 20:00:53', '2025-11-01 20:01:02', 5),
(111, 1, '2025-11-01 20:07:50', '2025-11-01 20:08:03', 5),
(112, 1, '2025-11-01 20:08:26', '2025-11-01 20:08:38', 5),
(113, 1, '2025-11-01 20:18:24', '2025-11-01 20:39:58', 5),
(114, 1, '2025-11-01 21:29:17', '2025-11-01 21:29:37', 5),
(115, 1, '2025-11-01 22:58:50', '2025-11-02 15:38:23', 5),
(116, 1, '2025-11-02 17:33:36', '2025-11-02 17:33:45', 5),
(117, 1, '2025-11-02 17:34:22', '2025-11-02 17:34:29', 5),
(118, 1, '2025-11-02 17:35:01', '2025-11-02 17:35:08', 5),
(119, 1, '2025-11-02 17:40:53', '2025-11-02 17:41:02', 5),
(120, 1, '2025-11-02 17:43:33', '2025-11-02 17:43:41', 5),
(121, 1, '2025-11-02 17:46:08', '2025-11-02 17:46:15', 5),
(122, 1, '2025-11-02 17:46:48', '2025-11-02 17:46:56', 5),
(123, 1, '2025-11-02 17:55:36', '2025-11-02 17:55:45', 5),
(124, 1, '2025-11-02 17:58:45', '2025-11-02 17:58:54', 5),
(125, 1, '2025-11-02 18:04:17', '2025-11-02 18:04:24', 5),
(126, 1, '2025-11-02 18:14:33', '2025-11-02 18:14:40', 5),
(127, 1, '2025-11-02 20:28:12', '2025-11-02 20:28:19', 5),
(128, 1, '2025-11-02 20:28:25', '2025-11-02 20:28:37', 5),
(129, 1, '2025-11-02 20:31:48', '2025-11-02 20:31:57', 5),
(130, 1, '2025-11-02 20:34:44', '2025-11-02 20:34:59', 5),
(131, 1, '2025-11-02 20:49:17', '2025-11-02 20:49:26', 5),
(132, 1, '2025-11-02 20:53:02', '2025-11-02 20:53:10', 5),
(133, 1, '2025-11-02 21:11:47', '2025-11-02 21:11:54', 5),
(134, 1, '2025-11-02 21:27:42', '2025-11-02 21:27:51', 5),
(135, 1, '2025-11-02 21:47:51', '2025-11-02 21:47:58', 5),
(136, 1, '2025-11-02 21:51:04', '2025-11-02 21:51:13', 5),
(137, 1, '2025-11-02 21:56:01', '2025-11-02 21:56:09', 5),
(138, 1, '2025-11-02 22:36:39', '2025-11-02 22:36:47', 5),
(139, 1, '2025-11-02 22:39:23', '2025-11-02 22:39:43', 5),
(140, 1, '2025-11-02 22:41:41', '2025-11-02 22:41:48', 5),
(141, 1, '2025-11-02 22:48:22', '2025-11-02 22:48:31', 5),
(142, 1, '2025-11-02 22:50:08', '2025-11-02 22:50:15', 5),
(143, 1, '2025-11-02 23:33:05', '2025-11-02 23:33:36', 5),
(144, 1, '2025-11-02 23:34:18', '2025-11-02 23:34:26', 5),
(145, 1, '2025-11-02 23:35:18', '2025-11-02 23:35:25', 5),
(147, 1, '2025-11-03 15:57:45', '2025-11-03 15:58:02', 5),
(148, 1, '2025-11-03 15:59:03', '2025-11-03 15:59:21', 5),
(149, 1, '2025-11-03 16:00:32', '2025-11-03 16:00:45', 5),
(150, 1, '2025-11-03 16:01:25', '2025-11-03 16:01:46', 5),
(151, 1, '2025-11-03 21:08:28', '2025-11-03 22:21:28', 5),
(152, 1, '2025-11-03 23:43:41', '2025-11-03 23:44:06', 5),
(153, 1, '2025-11-03 23:44:24', '2025-11-03 23:44:32', 5),
(154, 1, '2025-11-03 23:51:06', '2025-11-03 23:51:18', 5),
(155, 1, '2025-11-03 23:51:46', '2025-11-03 23:51:53', 5),
(156, 1, '2025-11-05 01:04:51', '2025-11-05 01:05:08', 5),
(157, 1, '2025-11-05 01:11:29', '2025-11-05 01:11:39', 5),
(158, 1, '2025-11-05 01:17:58', '2025-11-05 01:18:07', 5),
(159, 1, '2025-11-05 01:38:53', '2025-11-05 01:38:59', 5),
(160, 1, '2025-11-05 01:50:24', '2025-11-05 01:51:02', 5),
(161, 1, '2025-11-05 04:09:22', '2025-11-05 04:09:33', 5),
(162, 1, '2025-11-05 04:11:16', '2025-11-05 04:11:31', 5),
(163, 1, '2025-11-05 04:17:32', '2025-11-05 04:17:53', 5),
(164, 1, '2025-11-05 04:18:20', '2025-11-05 04:18:38', 5),
(165, 1, '2025-11-05 04:24:06', '2025-11-05 04:24:21', 5),
(166, 1, '2025-11-05 04:33:02', '2025-11-05 04:33:11', 5),
(167, 1, '2025-11-05 04:35:29', '2025-11-05 04:35:36', 5),
(168, 1, '2025-11-05 04:36:21', '2025-11-05 04:38:34', 5),
(169, 1, '2025-11-05 04:38:36', '2025-11-05 04:40:11', 5),
(170, 1, '2025-11-05 04:40:11', '2025-11-05 04:41:52', 5),
(171, 1, '2025-11-05 04:44:34', '2025-11-05 04:44:47', 5),
(172, 1, '2025-11-05 04:48:52', '2025-11-05 04:49:01', 5),
(173, 1, '2025-11-05 04:55:27', '2025-11-05 04:58:44', 5),
(174, 1, '2025-11-05 04:58:44', '2025-11-05 05:03:21', 5),
(175, 1, '2025-11-05 05:03:23', '2025-11-05 05:13:56', 5),
(176, 1, '2025-11-05 05:13:57', '2025-11-05 05:14:29', 5),
(177, 1, '2025-11-05 05:14:29', '2025-11-05 05:30:42', 5),
(178, 1, '2025-11-05 05:36:15', '2025-11-05 05:36:28', 5),
(179, 1, '2025-11-05 05:37:09', '2025-11-05 05:37:17', 5),
(180, 1, '2025-11-05 05:37:20', '2025-11-05 05:43:48', 5),
(181, 1, '2025-11-05 06:48:45', '2025-11-05 06:48:54', 5),
(182, 1, '2025-11-05 07:02:28', NULL, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `match_detail`
--

CREATE TABLE `match_detail` (
  `id_detail` int(11) NOT NULL,
  `fk_id_match` int(11) DEFAULT NULL,
  `fk_doc` int(11) DEFAULT NULL,
  `health` int(11) DEFAULT 100,
  `pts_user` int(11) DEFAULT 0,
  `head_shots` int(11) DEFAULT 0,
  `body_shots` int(11) DEFAULT 0,
  `fk_id_state` tinyint(4) DEFAULT 1,
  `bonus_head` int(11) NOT NULL,
  `bonus_body` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `match_detail`
--

INSERT INTO `match_detail` (`id_detail`, `fk_id_match`, `fk_doc`, `health`, `pts_user`, `head_shots`, `body_shots`, `fk_id_state`, `bonus_head`, `bonus_body`) VALUES
(1, 3, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(2, 4, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(3, 7, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(4, 8, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(11, 9, 1070599001, 100, 0, 0, 0, 6, 0, 0),
(14, 10, 1070599001, 100, 0, 0, 0, 6, 0, 0),
(15, 11, 1070599001, 100, 0, 0, 0, 9, 0, 0),
(16, 11, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(17, 12, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(18, 12, 1070599001, 100, 0, 0, 0, 3, 0, 0),
(45, 18, 1070599004, 100, 0, 0, 0, 3, 0, 0),
(46, 18, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(55, 23, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(56, 23, 1070599003, 100, 0, 0, 0, 3, 0, 0),
(59, 25, 1070599004, 100, 1034, 0, 0, 6, 0, 0),
(60, 25, 1070599003, 0, 0, 61, 1, 7, 0, 0),
(61, 26, 1070599001, 94, 230, 0, 3, 6, 0, 0),
(62, 26, 1070599003, 0, 402, 45, 5, 7, 0, 0),
(63, 26, 1070599004, 0, 16, 26, 30, 7, 0, 0),
(64, 27, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(65, 27, 1070599003, 100, 0, 0, 0, 9, 0, 0),
(66, 28, 1070599004, 0, 8, 50, 1, 7, 0, 0),
(67, 28, 1070599003, 92, 242, 4, 0, 6, 0, 0),
(69, 29, 1070599001, 100, 0, 0, 0, 6, 0, 0),
(70, 29, 1070599004, 0, 0, 99, 2, 7, 0, 0),
(71, 30, 1070599004, 100, 2, 0, 0, 3, 0, 0),
(73, 31, 1070599003, 96, 0, 2, 0, 6, 0, 0),
(74, 31, 1070599004, 100, 4, 0, 0, 3, 0, 0),
(75, 32, 1070599003, 100, 1178, 0, 0, 6, 0, 0),
(76, 32, 1070599004, 0, 0, 64, 0, 7, 0, 0),
(79, 33, 1070599004, 0, 86, 17, 33, 7, 0, 0),
(80, 33, 1070599003, 14, 105, 31, 12, 6, 0, 0),
(81, 34, 1070599004, 100, 170, 0, 0, 6, 0, 0),
(82, 34, 1070599001, 0, 0, 50, 0, 7, 0, 0),
(83, 35, 1070599004, 100, 260, 0, 0, 6, 0, 0),
(84, 35, 1070599003, 0, 0, 6, 0, 7, 0, 0),
(85, 36, 1070599004, 77, 160, 23, 0, 6, 0, 0),
(86, 36, 1070599003, 0, 0, 8, 3, 7, 0, 0),
(87, 37, 1070599004, 90, 160, 3, 2, 6, 0, 0),
(88, 37, 1070599003, 0, 0, 5, 6, 7, 0, 0),
(89, 38, 1070599001, 0, 0, 0, 14, 7, 0, 0),
(90, 38, 1070599004, 84, 25, 0, 8, 6, 0, 0),
(91, 38, 1070599003, 0, 0, 0, 5, 7, 0, 0),
(94, 40, 1070599003, 100, 0, 0, 0, 3, 0, 0),
(95, 40, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(97, 41, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(98, 42, 1070599003, 100, 0, 0, 0, 9, 0, 0),
(99, 42, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(100, 43, 1070599003, 0, 18, 0, 6, 7, 0, 0),
(101, 43, 1070599004, 82, 180, 0, 9, 6, 0, 0),
(102, 44, 1070599004, 100, 0, 0, 0, 9, 0, 0),
(103, 44, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(104, 45, 1070599004, 100, 0, 0, 0, 9, 0, 0),
(105, 45, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(106, 46, 1070599004, 100, 120, 0, 0, 6, 0, 0),
(107, 46, 1070599003, 0, 0, 0, 10, 7, 0, 0),
(108, 47, 1070599004, 100, 0, 0, 0, 9, 0, 0),
(109, 47, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(110, 48, 1070599003, 100, 0, 0, 0, 9, 0, 0),
(111, 48, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(112, 49, 1070599004, 100, 0, 0, 0, 9, 0, 0),
(113, 49, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(114, 50, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(116, 51, 1070599003, 0, 0, 5, 0, 7, 0, 0),
(117, 51, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(118, 52, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(119, 52, 1070599003, 0, 0, 5, 0, 7, 0, 0),
(120, 53, 1070599003, 0, 0, 5, 0, 7, 0, 0),
(121, 53, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(122, 54, 1070599003, 0, 0, 5, 0, 7, 0, 0),
(123, 54, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(124, 55, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(125, 56, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(126, 57, 1070599004, 100, 0, 0, 0, 9, 0, 0),
(127, 57, 1070599003, 100, 0, 0, 0, 6, 0, 0),
(128, 58, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(129, 58, 1070599003, 0, 0, 5, 0, 7, 0, 0),
(130, 59, 1070599004, 100, 0, 0, 0, 6, 0, 0),
(131, 59, 1070599003, 0, 0, 5, 0, 7, 0, 0),
(132, 60, 1070599004, 100, 170, 0, 0, 6, 0, 0),
(133, 60, 1070599003, 0, 0, 5, 0, 7, 0, 0),
(137, 62, 2147483647, 0, 0, 51, 0, 7, 0, 0),
(138, 62, 1103901930, 100, 196, 0, 0, 6, 0, 0),
(139, 62, 1070599123, 0, 0, 58, 0, 7, 0, 0),
(140, 63, 2147483647, 0, 0, 52, 8, 7, 0, 0),
(141, 63, 1070599123, 100, 1060, 0, 0, 6, 840, 0),
(142, 63, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(143, 64, 1070599123, 100, 1924, 0, 0, 6, 1680, 0),
(144, 64, 1103901930, 0, 0, 63, 0, 7, 0, 0),
(145, 64, 2147483647, 0, 0, 59, 0, 7, 0, 0),
(146, 65, 2147483647, 100, 340, 0, 0, 6, 140, 0),
(147, 65, 1070599123, 0, 0, 50, 0, 7, 0, 0),
(148, 65, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(149, 66, 1070599123, 0, 0, 50, 0, 7, 0, 0),
(150, 66, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(151, 66, 2147483647, 100, 340, 0, 0, 6, 140, 0),
(152, 67, 2147483647, 100, 340, 0, 0, 6, 140, 0),
(153, 67, 1070599123, 0, 0, 50, 0, 7, 0, 0),
(154, 67, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(155, 68, 2147483647, 100, 368, 0, 0, 6, 140, 20),
(156, 68, 1070599123, 0, 0, 51, 0, 7, 0, 0),
(158, 68, 1103901930, 0, 0, 0, 53, 7, 0, 0),
(159, 69, 2147483647, 100, 275, 0, 0, 6, 70, 5),
(160, 69, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(161, 69, 1070599123, 0, 0, 0, 50, 7, 0, 0),
(162, 70, 2147483647, 100, 275, 0, 0, 6, 70, 5),
(163, 70, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(164, 70, 1070599123, 0, 0, 0, 50, 7, 0, 0),
(165, 71, 1103901930, 100, 412, 0, 0, 6, 210, 0),
(166, 71, 1070599123, 0, 0, 51, 0, 7, 0, 0),
(169, 71, 2147483647, 0, 0, 50, 0, 7, 0, 0),
(170, 72, 1070599123, 0, 0, 50, 0, 7, 0, 0),
(171, 72, 1103901930, 100, 340, 0, 0, 6, 140, 0),
(172, 72, 2147483647, 0, 0, 49, 1, 7, 0, 0),
(173, 73, 2147483647, 100, 340, 0, 0, 6, 140, 0),
(174, 73, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(175, 73, 1070599123, 0, 0, 50, 0, 7, 0, 0),
(178, 74, 1103901930, 100, 170, 0, 0, 6, 70, 0),
(179, 74, 1070599123, 0, 0, 50, 0, 7, 0, 0),
(180, 75, 2147483647, 0, 44, 0, 50, 7, 0, 0),
(181, 75, 1070599123, 56, 105, 22, 0, 6, 0, 5),
(182, 76, 1070599123, 0, 28, 0, 50, 7, 0, 0),
(183, 76, 1103901930, 72, 105, 0, 14, 6, 0, 5),
(184, 77, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(185, 77, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(186, 78, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(187, 78, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(188, 79, 1103901930, 100, 105, 0, 0, 6, 0, 5),
(189, 79, 1070599123, 0, 0, 32, 18, 7, 0, 0),
(190, 80, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(191, 80, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(193, 81, 1103901930, 100, 0, 0, 0, 7, 0, 0),
(194, 82, 1103901930, 100, 0, 0, 0, 8, 0, 0),
(195, 82, 1070599123, 100, 0, 0, 0, 7, 0, 0),
(196, 83, 1103901930, 100, 105, 0, 0, 6, 0, 5),
(197, 83, 1070599123, 0, 0, 41, 9, 7, 0, 0),
(198, 84, 1070599123, 100, 0, 0, 0, 8, 0, 0),
(199, 84, 1103901930, 100, 0, 0, 0, 7, 0, 0),
(201, 85, 1070599123, 100, 0, 0, 0, 7, 0, 0),
(202, 86, 1070599123, 100, 0, 0, 0, 8, 0, 0),
(203, 86, 1103901930, 100, 0, 0, 0, 7, 0, 0),
(205, 87, 1070599123, 100, 0, 0, 0, 7, 0, 0),
(207, 88, 1103901930, 100, 0, 0, 0, 7, 0, 0),
(209, 89, 1103901930, 100, 0, 0, 0, 7, 0, 0),
(210, 90, 1103901930, 80, 170, 10, 0, 6, 70, 0),
(211, 90, 1070599123, 0, 20, 50, 0, 7, 0, 0),
(213, 91, 1070599123, 100, 0, 0, 0, 7, 0, 0),
(215, 92, 1103901930, 100, 0, 0, 0, 7, 0, 0),
(217, 93, 1070599123, 100, 0, 0, 0, 7, 0, 0),
(218, 94, 1103901930, 100, 0, 0, 0, 9, 0, 0),
(219, 94, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(220, 95, 1103901930, 100, 0, 0, 0, 9, 0, 0),
(221, 95, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(222, 96, 1070599123, 100, 0, 0, 0, 9, 0, 0),
(223, 96, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(224, 97, 1070599123, 100, 0, 0, 0, 9, 0, 0),
(225, 97, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(226, 98, 1070599123, 100, 0, 0, 0, 3, 0, 0),
(227, 98, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(228, 99, 1070599123, 100, 0, 0, 0, 9, 0, 0),
(229, 99, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(230, 100, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(231, 100, 1103901930, 100, 0, 0, 0, 9, 0, 0),
(232, 101, 1103901930, 70, 170, 0, 15, 6, 70, 0),
(233, 101, 1070599123, 0, 30, 50, 0, 7, 0, 0),
(234, 102, 1070599123, 92, 24, 0, 4, 6, 0, 0),
(236, 103, 1103901930, 40, 62, 0, 30, 6, 0, 0),
(238, 104, 1070599123, 0, 0, 50, 0, 7, 0, 0),
(239, 104, 1103901930, 100, 170, 0, 0, 6, 70, 0),
(241, 105, 1070599123, 86, 0, 0, 7, 6, 0, 0),
(242, 106, 1103901930, 100, 22, 0, 0, 6, 0, 0),
(243, 106, 1070599123, 78, 0, 0, 11, 6, 0, 0),
(244, 107, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(245, 108, 1070599123, 50, 52, 25, 0, 6, 0, 0),
(246, 108, 1103901930, 48, 50, 0, 26, 6, 0, 0),
(247, 109, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(248, 109, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(249, 110, 1070599123, 0, 84, 24, 26, 7, 0, 0),
(250, 110, 1103901930, 16, 105, 42, 0, 6, 0, 5),
(252, 111, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(253, 111, 1103901930, 0, 0, 50, 0, 7, 0, 0),
(254, 112, 1070599123, 0, 50, 0, 50, 7, 0, 0),
(255, 112, 1103901930, 50, 105, 25, 0, 6, 0, 5),
(256, 113, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(257, 113, 1103901930, 0, 0, 5, 0, 7, 0, 0),
(258, 114, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(259, 114, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(262, 115, 1103901930, 40, 0, 0, 3, 6, 0, 0),
(263, 115, 1070599123, 100, 60, 0, 0, 6, 0, 0),
(265, 116, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(266, 117, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(268, 118, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(269, 118, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(270, 119, 1070599123, 100, 30, 0, 0, 6, 0, 0),
(272, 120, 1103901930, 60, 0, 0, 4, 6, 0, 0),
(274, 121, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(276, 122, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(278, 123, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(280, 124, 1070599123, 0, 0, 45, 5, 7, 0, 0),
(281, 124, 1103901930, 100, 170, 0, 0, 6, 70, 0),
(282, 125, 1070599123, 100, 6, 0, 0, 6, 0, 0),
(283, 125, 1103901930, 94, 0, 0, 3, 6, 0, 0),
(284, 126, 1103901930, 100, 170, 0, 0, 6, 70, 0),
(285, 126, 1070599123, 0, 0, 50, 0, 7, 0, 0),
(286, 127, 1070599123, 100, 0, 0, 0, 9, 0, 0),
(287, 127, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(289, 128, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(291, 129, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(292, 130, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(293, 130, 1070599123, 100, 0, 0, 0, 9, 0, 0),
(295, 131, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(296, 132, 1103901930, 100, 0, 0, 0, 6, 0, 0),
(297, 132, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(298, 133, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(299, 133, 1103901930, 0, 0, 5, 0, 7, 0, 0),
(300, 134, 1103901930, 0, 0, 5, 0, 7, 0, 0),
(301, 134, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(302, 135, 1070599123, 86, 170, 0, 7, 6, 70, 0),
(303, 135, 1103901930, 0, 14, 10, 0, 7, 0, 0),
(304, 136, 1103901930, 0, 0, 5, 0, 7, 0, 0),
(305, 136, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(306, 137, 1103901930, 100, 20, 0, 0, 6, 0, 0),
(308, 138, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(309, 138, 1103901930, 0, 0, 5, 0, 7, 0, 0),
(310, 139, 1103901930, 0, 0, 5, 0, 7, 0, 0),
(311, 139, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(314, 141, 1070599123, 100, 0, 0, 0, 6, 0, 0),
(315, 141, 1103901930, 100, 0, 0, 0, 9, 0, 0),
(316, 142, 1103901930, 80, 0, 1, 0, 6, 0, 0),
(317, 142, 1070599123, 100, 20, 0, 0, 6, 0, 0),
(318, 143, 1103901930, 0, 0, 5, 0, 7, 0, 0),
(319, 143, 1070599123, 100, 170, 0, 0, 6, 70, 0),
(320, 144, 1070599123, 96, 170, 2, 0, 6, 70, 0),
(321, 144, 1103901930, 0, 4, 5, 0, 7, 0, 0),
(322, 145, 1070599123, 0, 20, 50, 0, 7, 0, 0),
(323, 145, 1103901930, 80, 170, 1, 0, 6, 70, 0),
(327, 147, 1070599412, 100, 275, 0, 0, 6, 70, 5),
(328, 147, 1070591231, 0, 0, 50, 0, 7, 0, 0),
(329, 147, 2030020010, 0, 0, 0, 50, 7, 0, 0),
(330, 148, 2030020010, 0, 16, 45, 5, 7, 0, 0),
(331, 148, 1070591231, 0, 0, 50, 0, 7, 0, 0),
(333, 148, 1070599412, 100, 324, 0, 0, 6, 140, 0),
(334, 149, 2030020010, 100, 340, 0, 0, 6, 140, 0),
(335, 149, 1070599412, 0, 0, 50, 0, 7, 0, 0),
(336, 149, 1070591231, 0, 0, 50, 0, 7, 0, 0),
(337, 150, 1070599412, 0, 0, 50, 0, 7, 0, 0),
(338, 150, 1070591231, 0, 42, 50, 0, 7, 0, 0),
(339, 150, 2030020010, 58, 340, 21, 0, 6, 140, 0),
(340, 151, 1070599412, 88, 0, 3, 3, 6, 0, 0),
(341, 151, 1070591231, 100, 12, 0, 0, 6, 0, 0),
(342, 152, 1070591231, 100, 170, 0, 0, 6, 70, 0),
(343, 152, 1070599412, 0, 0, 50, 0, 7, 0, 0),
(344, 153, 1070591231, 100, 170, 0, 0, 6, 70, 0),
(345, 153, 1070599412, 0, 0, 50, 0, 7, 0, 0),
(346, 154, 1070591231, 0, 0, 50, 0, 7, 0, 0),
(347, 154, 1070599412, 100, 170, 0, 0, 6, 70, 0),
(348, 155, 1070591231, 100, 170, 0, 0, 6, 70, 0),
(349, 155, 1070599412, 0, 0, 50, 0, 7, 0, 0),
(351, 156, 1070591231, 96, 0, 2, 0, 7, 0, 0),
(353, 157, 1070599412, 96, 0, 2, 0, 7, 0, 0),
(354, 158, 1070591231, 100, 4, 0, 0, 6, 0, 0),
(355, 158, 1070599412, 96, 0, 2, 0, 6, 0, 0),
(357, 159, 1070599412, 96, 0, 2, 0, 7, 0, 0),
(358, 160, 1070591231, 100, 6, 0, 0, 6, 0, 0),
(359, 160, 1070599412, 94, 0, 3, 0, 6, 0, 0),
(361, 161, 1070599412, 100, 170, 0, 0, 6, 70, 0),
(363, 162, 1070599412, 100, 170, 0, 0, 6, 70, 0),
(364, 163, 1070591231, 100, 170, 0, 0, 6, 70, 0),
(367, 164, 1070599312, 100, 340, 0, 0, 6, 140, 0),
(369, 165, 1070599412, 100, 170, 0, 0, 6, 70, 0),
(371, 166, 1070591231, 100, 170, 0, 0, 6, 70, 0),
(373, 167, 1070599312, 100, 170, 0, 0, 6, 70, 0),
(376, 168, 1070591231, 80, 105, 10, 0, 6, 0, 5),
(377, 169, 1070591231, 100, 170, 0, 0, 6, 70, 0),
(379, 170, 1070599412, 58, 306, 21, 0, 6, 140, 0),
(382, 171, 1070599412, 100, 170, 0, 0, 6, 70, 0),
(387, 173, 1070591231, 90, 170, 5, 0, 6, 70, 0),
(390, 175, 1070599312, 100, 170, 0, 0, 6, 70, 0),
(391, 175, 1070591231, 0, 0, 50, 0, 7, 0, 0),
(392, 176, 1070591231, 94, 0, 3, 0, 7, 0, 0),
(394, 176, 1070599312, 100, 6, 0, 0, 6, 0, 0),
(395, 177, 1070599412, 100, 340, 0, 0, 6, 140, 0),
(396, 177, 1070591231, 0, 0, 50, 0, 7, 0, 0),
(397, 177, 1070599312, 0, 0, 50, 0, 7, 0, 0),
(398, 178, 1070599412, 0, 0, 49, 1, 7, 0, 0),
(399, 178, 1070591231, 0, 170, 50, 0, 7, 70, 0),
(400, 178, 1070599312, 100, 170, 0, 0, 6, 70, 0),
(401, 179, 1070591231, 94, 0, 3, 0, 7, 0, 0),
(402, 179, 1070599412, 100, 6, 0, 0, 6, 0, 0),
(403, 180, 1070591231, 0, 0, 48, 2, 7, 0, 0),
(404, 180, 1070599312, 100, 170, 0, 0, 6, 70, 0),
(405, 181, 1070599312, 100, 8, 0, 0, 6, 0, 0),
(406, 181, 1070591231, 92, 0, 4, 0, 7, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` tinyint(4) NOT NULL,
  `rol` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `rol`) VALUES
(1, 'jugador'),
(2, 'administrador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `state`
--

CREATE TABLE `state` (
  `id_state` tinyint(4) NOT NULL,
  `name_state` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `state`
--

INSERT INTO `state` (`id_state`, `name_state`) VALUES
(1, 'activado'),
(2, 'bloqueado'),
(3, 'en_espera'),
(4, 'en_juego'),
(5, 'finalizada'),
(6, 'vivo'),
(7, 'eliminado'),
(8, 'desconectado'),
(9, 'listo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `doc` int(11) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `others_names` varchar(60) DEFAULT NULL,
  `first_last_name` varchar(60) NOT NULL,
  `others_last_names` varchar(60) DEFAULT NULL,
  `nickname` varchar(60) NOT NULL,
  `email` varchar(60) NOT NULL,
  `password` varchar(500) NOT NULL,
  `fk_id_level` int(11) DEFAULT NULL,
  `points` int(11) DEFAULT 0,
  `entry_date` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `fk_id_state` tinyint(4) DEFAULT 2,
  `fk_id_avatar` int(11) DEFAULT NULL,
  `fk_id_weapon_slot` int(11) DEFAULT NULL,
  `fk_id_character` int(11) DEFAULT NULL,
  `fk_id_world` int(11) DEFAULT NULL,
  `fk_id_rol` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`doc`, `first_name`, `others_names`, `first_last_name`, `others_last_names`, `nickname`, `email`, `password`, `fk_id_level`, `points`, `entry_date`, `last_login`, `fk_id_state`, `fk_id_avatar`, `fk_id_weapon_slot`, `fk_id_character`, `fk_id_world`, `fk_id_rol`) VALUES
(1070591231, 'clarence', '', 'toronja', '', 'clarence', 'clarence@gmail.com', '$2y$12$hu6qngXts4s1TqqVa56lmOA9mfvNJasxlFRzf44uadKNdgztWF4cC', 6, 2007, '2025-11-03 15:52:10', '2025-11-05 04:17:28', 1, NULL, NULL, 6, 1, 1),
(1070599002, 'Juan', '', 'Rojas', '', 'sebasdinger3', 'sebassalazar027@gmail.com', '$2y$12$mZwZpF1iT0Hikr4pG1MVbuVlqrQnvQsKc6rZICGvX4xN1CMe4wI2a', NULL, 0, '2025-10-24 17:26:21', '2025-11-05 02:07:42', 2, NULL, NULL, NULL, NULL, 2),
(1070599312, 'martin', '', 'londoño', '', 'martin', 'martin@gmail.com', '$2y$12$Yn.OFxoa3lDbGNiEnr/u0OkDmzd5grS96.2LVJqPrrfCnP3DEyqs6', 4, 1048, '2025-11-03 15:51:13', '2025-11-05 05:21:02', 1, NULL, NULL, 1, 1, 1),
(1070599412, 'sofia', '', 'vegara', '', 'sofis', 'sofis@gmail.com', '$2y$12$kIZzgw0kfjSwb28u7PyPoer0OOwGgDguSzVgZM8zfsOsjAiZEemJK', 6, 2595, '2025-11-03 15:50:31', '2025-11-05 07:02:25', 1, NULL, NULL, 1, 1, 1),
(2030020010, 'andrew', '', 'nuñez', '', 'andreW', 'andrew@gmail.com', '$2y$12$5i66UQ2mhuxeLIqSPCzrReYdJVdtrbHXS2dmOPjRgjxjGvLagvFH6', 2, 1360, '2025-11-03 15:49:41', NULL, 1, NULL, NULL, 2, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `weapon`
--

CREATE TABLE `weapon` (
  `id_weapon` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `bullets` int(11) NOT NULL,
  `location_img` varchar(60) DEFAULT NULL,
  `fk_id_level` int(11) DEFAULT NULL,
  `fk_id_category` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `weapon`
--

INSERT INTO `weapon` (`id_weapon`, `name`, `bullets`, `location_img`, `fk_id_level`, `fk_id_category`) VALUES
(1, 'Puño', 0, 'uploads/armas/68fc41bbe6824_puño.png', 1, 1),
(2, 'G18', 120, 'uploads/armas/68fc42ad19e66_pistola.png', 1, 2),
(3, 'M60', 250, 'uploads/armas/68fc43d97ef2c_metralladoras.png', 2, 3),
(4, 'AWP', 5, 'uploads/armas/68fc44527ad1e_awp.png', 2, 4),
(5, 'M500', 120, 'uploads/armas/68fc44b307501_m500.png', 2, 2),
(6, 'Deagle', 30, 'uploads/armas/690b02dda5984_deagle.png', 3, 2),
(7, 'AN94', 120, 'uploads/armas/690b034b1cecf_an94.png', 4, 3),
(8, 'M82B', 20, 'uploads/armas/690b03f66449b_m82b.png', 5, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `weapon_category`
--

CREATE TABLE `weapon_category` (
  `id_category` int(11) NOT NULL,
  `category` varchar(60) NOT NULL,
  `points` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `weapon_category`
--

INSERT INTO `weapon_category` (`id_category`, `category`, `points`) VALUES
(1, 'Puño', 1),
(2, 'Pistola', 2),
(3, 'Ametralladora', 10),
(4, 'Francotirador', 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `weapon_slot`
--

CREATE TABLE `weapon_slot` (
  `id_slot` int(11) NOT NULL,
  `fk_id_doc` int(11) DEFAULT NULL,
  `fk_id_weapon` int(11) DEFAULT NULL,
  `slot_number` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `weapon_slot`
--

INSERT INTO `weapon_slot` (`id_slot`, `fk_id_doc`, `fk_id_weapon`, `slot_number`) VALUES
(1, 1070599004, 4, 1),
(2, 1070599004, 3, 2),
(3, 1070599004, 5, 3),
(4, 1070599004, 1, 4),
(5, 1070599001, 2, 1),
(6, 1070599001, 1, 2),
(7, 1070599003, 2, 1),
(8, 1070599003, 1, 2),
(9, 1070599123, 2, 1),
(10, 1070599123, 1, 2),
(11, 1103901930, 2, 1),
(12, 1103901930, 1, 2),
(13, 2147483647, 1, 1),
(14, 2147483647, 2, 2),
(15, 1070599123, 3, 3),
(16, 1070599123, 4, 4),
(17, 2030020010, 2, 1),
(18, 2030020010, 1, 2),
(19, 1070591231, 2, 1),
(20, 1070591231, 1, 2),
(21, 1070599412, 2, 1),
(22, 1070599412, 1, 2),
(23, 1070599412, 1, 3),
(24, 1070599412, 1, 4),
(25, 1070599312, 2, 1),
(26, 1070599312, 1, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `world`
--

CREATE TABLE `world` (
  `id_world` int(11) NOT NULL,
  `world` varchar(60) NOT NULL,
  `name_world` varchar(60) NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `location_img` varchar(60) DEFAULT NULL,
  `unlock_level` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `world`
--

INSERT INTO `world` (`id_world`, `world`, `name_world`, `description`, `location_img`, `unlock_level`) VALUES
(1, '', 'BR-Clasificatoria', 'BR-Clasificatoria es un campo de batalla diseñado para poner a prueba la habilidad estratégica y la ', 'uploads/mundos/68fc46974b023_br-clasificatoria.webp', 1),
(2, '', 'DE-Clasificatoria ', 'DE-Clasificatoria es un mundo donde la acción es constante y el combate no da respiro. Diseñado para', 'uploads/mundos/68fc46f8a62a1_dr-clasificatoria.webp', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `avatar`
--
ALTER TABLE `avatar`
  ADD PRIMARY KEY (`id_avatar`);

--
-- Indices de la tabla `characters`
--
ALTER TABLE `characters`
  ADD PRIMARY KEY (`id_character`),
  ADD KEY `fk_id_level` (`fk_id_level`);

--
-- Indices de la tabla `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`),
  ADD KEY `fk_id_world` (`fk_id_world`);

--
-- Indices de la tabla `matchs`
--
ALTER TABLE `matchs`
  ADD PRIMARY KEY (`id_match`),
  ADD KEY `matchs_ibfk_1` (`fk_id_world`);

--
-- Indices de la tabla `match_detail`
--
ALTER TABLE `match_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `match_detail_ibfk_1` (`fk_id_match`),
  ADD KEY `fk_matchdetail_user` (`fk_doc`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `state`
--
ALTER TABLE `state`
  ADD PRIMARY KEY (`id_state`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`doc`),
  ADD KEY `fk_id_level` (`fk_id_level`),
  ADD KEY `fk_id_avatar` (`fk_id_avatar`),
  ADD KEY `fk_id_world` (`fk_id_world`),
  ADD KEY `fk_id_state` (`fk_id_state`),
  ADD KEY `fk_users_rol` (`fk_id_rol`),
  ADD KEY `users_ibfk_3` (`fk_id_character`);

--
-- Indices de la tabla `weapon`
--
ALTER TABLE `weapon`
  ADD PRIMARY KEY (`id_weapon`),
  ADD KEY `fk_id_level` (`fk_id_level`),
  ADD KEY `fk_id_category` (`fk_id_category`);

--
-- Indices de la tabla `weapon_category`
--
ALTER TABLE `weapon_category`
  ADD PRIMARY KEY (`id_category`);

--
-- Indices de la tabla `weapon_slot`
--
ALTER TABLE `weapon_slot`
  ADD PRIMARY KEY (`id_slot`),
  ADD KEY `fk_id_doc` (`fk_id_doc`),
  ADD KEY `fk_id_weapon` (`fk_id_weapon`);

--
-- Indices de la tabla `world`
--
ALTER TABLE `world`
  ADD PRIMARY KEY (`id_world`),
  ADD KEY `fk_world_unlock_level` (`unlock_level`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `avatar`
--
ALTER TABLE `avatar`
  MODIFY `id_avatar` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `characters`
--
ALTER TABLE `characters`
  MODIFY `id_character` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `level`
--
ALTER TABLE `level`
  MODIFY `id_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `matchs`
--
ALTER TABLE `matchs`
  MODIFY `id_match` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=183;

--
-- AUTO_INCREMENT de la tabla `match_detail`
--
ALTER TABLE `match_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=410;

--
-- AUTO_INCREMENT de la tabla `weapon`
--
ALTER TABLE `weapon`
  MODIFY `id_weapon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `weapon_category`
--
ALTER TABLE `weapon_category`
  MODIFY `id_category` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `weapon_slot`
--
ALTER TABLE `weapon_slot`
  MODIFY `id_slot` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `world`
--
ALTER TABLE `world`
  MODIFY `id_world` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `characters`
--
ALTER TABLE `characters`
  ADD CONSTRAINT `characters_ibfk_1` FOREIGN KEY (`fk_id_level`) REFERENCES `level` (`id_level`);

--
-- Filtros para la tabla `level`
--
ALTER TABLE `level`
  ADD CONSTRAINT `level_ibfk_1` FOREIGN KEY (`fk_id_world`) REFERENCES `world` (`id_world`);

--
-- Filtros para la tabla `matchs`
--
ALTER TABLE `matchs`
  ADD CONSTRAINT `matchs_ibfk_1` FOREIGN KEY (`fk_id_world`) REFERENCES `world` (`id_world`);

--
-- Filtros para la tabla `match_detail`
--
ALTER TABLE `match_detail`
  ADD CONSTRAINT `fk_matchdetail_user` FOREIGN KEY (`fk_doc`) REFERENCES `users` (`doc`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `match_detail_ibfk_1` FOREIGN KEY (`fk_id_match`) REFERENCES `matchs` (`id_match`) ON DELETE CASCADE;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_rol` FOREIGN KEY (`fk_id_rol`) REFERENCES `rol` (`id_rol`),
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`fk_id_level`) REFERENCES `level` (`id_level`),
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`fk_id_avatar`) REFERENCES `avatar` (`id_avatar`),
  ADD CONSTRAINT `users_ibfk_3` FOREIGN KEY (`fk_id_character`) REFERENCES `characters` (`id_character`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_ibfk_4` FOREIGN KEY (`fk_id_world`) REFERENCES `world` (`id_world`),
  ADD CONSTRAINT `users_ibfk_5` FOREIGN KEY (`fk_id_state`) REFERENCES `state` (`id_state`);

--
-- Filtros para la tabla `weapon`
--
ALTER TABLE `weapon`
  ADD CONSTRAINT `weapon_ibfk_1` FOREIGN KEY (`fk_id_level`) REFERENCES `level` (`id_level`),
  ADD CONSTRAINT `weapon_ibfk_2` FOREIGN KEY (`fk_id_category`) REFERENCES `weapon_category` (`id_category`);

--
-- Filtros para la tabla `weapon_slot`
--
ALTER TABLE `weapon_slot`
  ADD CONSTRAINT `weapon_slot_ibfk_1` FOREIGN KEY (`fk_id_doc`) REFERENCES `users` (`doc`),
  ADD CONSTRAINT `weapon_slot_ibfk_2` FOREIGN KEY (`fk_id_weapon`) REFERENCES `weapon` (`id_weapon`);

--
-- Filtros para la tabla `world`
--
ALTER TABLE `world`
  ADD CONSTRAINT `fk_world_unlock_level` FOREIGN KEY (`unlock_level`) REFERENCES `level` (`id_level`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
