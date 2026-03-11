CREATE DATABASE salud_asic;
USE salud_asic;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-02-2026 a las 03:52:29
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `salud_asic`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alto_riesgo_hta`
--

CREATE TABLE `alto_riesgo_hta` (
  `id` int(11) NOT NULL,
  `total_m` varchar(50) NOT NULL,
  `total_f` varchar(50) DEFAULT NULL,
  `consulta_primera` varchar(50) DEFAULT NULL,
  `consulta_sucesivas` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alto_riesgo_hta`
--

INSERT INTO `alto_riesgo_hta` (`id`, `total_m`, `total_f`, `consulta_primera`, `consulta_sucesivas`, `fecha`) VALUES
(3, '5', '2', '2', '3', '2026-01-19'),
(4, '14', '15', '14', '14', '2026-01-21'),
(5, '12', '22', '2', '3', '2026-02-04'),
(6, '4', '4', '3', '3', '2026-02-10'),
(7, '8', '10', '5', '7', '2026-02-02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `causa`
--

CREATE TABLE `causa` (
  `id` int(11) NOT NULL,
  `id_consolidados_renal` int(11) DEFAULT 0,
  `calculos_renales` varchar(50) DEFAULT NULL,
  `anomalias_congenitas` varchar(50) DEFAULT NULL,
  `trastornos_autoinmunitarios` varchar(50) DEFAULT NULL,
  `lesion` varchar(50) DEFAULT NULL,
  `infeccion` varchar(50) DEFAULT NULL,
  `glomerulonefritis` varchar(50) DEFAULT NULL,
  `nefropatia_obstructiva` varchar(50) DEFAULT NULL,
  `nefroangioesclerosis` varchar(50) DEFAULT NULL,
  `poliquistosis_renal` varchar(50) DEFAULT NULL,
  `nefropatia_diabetica` varchar(50) DEFAULT NULL,
  `reacciones_adversas` varchar(50) DEFAULT NULL,
  `trastornos_cardiovasculares` varchar(50) DEFAULT NULL,
  `hiperplasia_prostatica` varchar(50) DEFAULT NULL,
  `ca_prostata` varchar(50) DEFAULT NULL,
  `ca_utero` varchar(50) DEFAULT NULL,
  `diabetes` varchar(50) DEFAULT NULL,
  `toxicos` varchar(50) DEFAULT NULL,
  `otros` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `causa`
--

INSERT INTO `causa` (`id`, `id_consolidados_renal`, `calculos_renales`, `anomalias_congenitas`, `trastornos_autoinmunitarios`, `lesion`, `infeccion`, `glomerulonefritis`, `nefropatia_obstructiva`, `nefroangioesclerosis`, `poliquistosis_renal`, `nefropatia_diabetica`, `reacciones_adversas`, `trastornos_cardiovasculares`, `hiperplasia_prostatica`, `ca_prostata`, `ca_utero`, `diabetes`, `toxicos`, `otros`, `fecha`) VALUES
(1, 0, '1', '2', '24', '44', '24', '4', '42', '0', '22', '22', '4', '44', '44', '4', '4', '14', '4', '4', '2026-01-15'),
(2, 0, '28', '22', '0', '88', '0', '89', '98', '0', '9', '9', '9', '9', '9', '0', '9', '0', '55', '0', '2026-01-29'),
(3, 0, '32', '2', '2', '2', '2', '2', '2', '2', '2', '2', '2', '2', '2', '2', '2', '2', '5', '2', '2026-01-31'),
(4, 0, '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '2026-02-02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `censo_cardiovascular`
--

CREATE TABLE `censo_cardiovascular` (
  `id` int(11) NOT NULL,
  `id_censo_paciente` int(11) NOT NULL,
  `clasificacion_hta` varchar(100) NOT NULL,
  `complicaciones` text DEFAULT NULL,
  `medicamentos` varchar(255) DEFAULT NULL,
  `dosis` varchar(255) DEFAULT NULL,
  `municipio` varchar(100) DEFAULT NULL,
  `centro_salud` varchar(150) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `censo_cardiovascular`
--

INSERT INTO `censo_cardiovascular` (`id`, `id_censo_paciente`, `clasificacion_hta`, `complicaciones`, `medicamentos`, `dosis`, `municipio`, `centro_salud`, `observaciones`, `fecha`) VALUES
(3, 2, 'estadio_uno', 'Arritmia leve, Diabetes tipo 2', 'Enalapril', '10mg', 'bermudez', 'hospital', 'paciente estable, requiere seguimiento en 3 meses.', '2026-02-03'),
(4, 1, 'estadio_uno', 'h', 'fyy', '45mg', 'bermudez', 'amb_pachico', 'hggh', '2026-02-02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `censo_paciente`
--

CREATE TABLE `censo_paciente` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `edad` int(11) DEFAULT NULL,
  `sexo` varchar(20) NOT NULL,
  `peso` decimal(5,2) NOT NULL,
  `talla` decimal(5,2) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `censo_paciente`
--

INSERT INTO `censo_paciente` (`id`, `cedula`, `nombre`, `apellido`, `fecha_nacimiento`, `edad`, `sexo`, `peso`, `talla`, `direccion`, `creado_en`) VALUES
(1, '12654968', 'jane', 'doe', '2002-12-04', NULL, 'femenino', 55.00, 1.90, 'home', '2026-01-18 23:39:02'),
(2, '46464646', 'jhon', 'doe', '2006-07-19', NULL, 'masculino', 87.00, 1.22, 'home', '2026-01-18 23:41:39'),
(3, '57347437', 'hola', 'holis', '2020-01-23', NULL, 'masculino', 15.00, 1.30, 'casa', '2026-01-19 04:05:37'),
(4, '12289654', 'test', 'testing', '1972-01-29', NULL, 'femenino', 55.00, 1.70, 'home', '2026-01-20 23:29:40'),
(5, '12343243', 'prueba', 'prueba', '2026-01-14', NULL, 'femenino', 44.00, 2.23, 'home', '2026-01-29 19:40:22'),
(6, '20450951', 'maría alejandra', 'garcía lópez', '1995-11-22', NULL, 'femenino', 62.00, 1.62, 'av. bolívar, res. el parque, apto 4-b', '2026-02-06 19:59:44'),
(7, '10123545', 'roberto josé', 'martínez sosa', '1972-01-04', NULL, 'masculino', 50.00, 1.90, 'calle 5 de julio, casa nro. 15, sector centro', '2026-02-06 20:27:05'),
(8, '28710713', 'fufufu', 'holaaa', '2026-02-03', NULL, 'femenino', 52.00, 55.00, 'yhomr', '2026-02-06 20:54:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `censo_renal`
--

CREATE TABLE `censo_renal` (
  `id` int(11) NOT NULL,
  `id_censo_paciente` int(11) NOT NULL,
  `tipo_dialisis` varchar(100) NOT NULL,
  `etiologia` varchar(100) NOT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `fecha_egreso` date DEFAULT NULL,
  `causa_egreso` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `censo_renal`
--

INSERT INTO `censo_renal` (`id`, `id_censo_paciente`, `tipo_dialisis`, `etiologia`, `fecha_ingreso`, `fecha_egreso`, `causa_egreso`) VALUES
(7, 1, 'hemodialisis', 'test', '2026-02-02', '2026-02-03', 'test');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `censo_salud_respiratoria`
--

CREATE TABLE `censo_salud_respiratoria` (
  `id` int(11) NOT NULL,
  `id_censo_paciente` int(11) NOT NULL,
  `diagnostico` varchar(100) NOT NULL,
  `tratamiento_actual` varchar(100) NOT NULL,
  `observacion` text DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `censo_salud_respiratoria`
--

INSERT INTO `censo_salud_respiratoria` (`id`, `id_censo_paciente`, `diagnostico`, `tratamiento_actual`, `observacion`, `fecha`) VALUES
(4, 1, 'testst', 'test', 'test', '2026-02-03'),
(5, 4, 'te4s', 'sss', 'aa', '2026-02-11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `complicaciones_cronicas`
--

CREATE TABLE `complicaciones_cronicas` (
  `id` int(11) NOT NULL,
  `id_consolidados_cardiovascular` int(11) NOT NULL,
  `cardiopatia_isquemica_cronica` varchar(50) NOT NULL,
  `nefropatia_hipertensiva` varchar(50) DEFAULT NULL,
  `arritmias` varchar(50) DEFAULT NULL,
  `valvulopatia` varchar(50) DEFAULT NULL,
  `miocardiopatia_dilatada` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `complicaciones_cronicas`
--

INSERT INTO `complicaciones_cronicas` (`id`, `id_consolidados_cardiovascular`, `cardiopatia_isquemica_cronica`, `nefropatia_hipertensiva`, `arritmias`, `valvulopatia`, `miocardiopatia_dilatada`, `fecha`) VALUES
(1, 0, '04', '44', '44', '44', '43', '2026-01-07'),
(2, 0, '7', '2', '4', '5', '5', '2026-01-13'),
(3, 0, '2', '2', '2', '4', '4', '2026-02-10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consolidados_cardiovascular`
--

CREATE TABLE `consolidados_cardiovascular` (
  `id` int(11) NOT NULL,
  `id_otras_complicaciones` int(11) NOT NULL,
  `id_complicaciones_cronicas` int(11) NOT NULL,
  `id_otros_total_cardio` int(11) NOT NULL,
  `id_sesiones` int(11) NOT NULL,
  `id_personas_cardio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consolidados_renal`
--

CREATE TABLE `consolidados_renal` (
  `id` int(11) NOT NULL,
  `id_num_pacientes_censo` int(11) NOT NULL,
  `id_causa` int(11) NOT NULL,
  `id_peritoneal_hemodialisis` int(11) NOT NULL,
  `id_personas_renal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consulta_res`
--

CREATE TABLE `consulta_res` (
  `id` int(11) NOT NULL,
  `id_consolidados_salud` int(11) NOT NULL,
  `primera` varchar(50) DEFAULT NULL,
  `sucesiva` varchar(50) DEFAULT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consulta_res`
--

INSERT INTO `consulta_res` (`id`, `id_consolidados_salud`, `primera`, `sucesiva`, `fecha`) VALUES
(1, 0, '17', '7', '2026-02-04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `egresos`
--

CREATE TABLE `egresos` (
  `id` int(11) NOT NULL,
  `id_consolidados_salud` int(11) NOT NULL,
  `curacion` varchar(50) DEFAULT NULL,
  `defuncion` varchar(50) DEFAULT NULL,
  `abandono` varchar(50) DEFAULT NULL,
  `transferencia` varchar(50) DEFAULT NULL,
  `fracasos` varchar(50) DEFAULT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `egresos`
--

INSERT INTO `egresos` (`id`, `id_consolidados_salud`, `curacion`, `defuncion`, `abandono`, `transferencia`, `fracasos`, `fecha`) VALUES
(1, 0, '14', '6', '5', '10', '9', '2026-02-10'),
(2, 0, '5', '7', '5', '7', '5', '2026-02-03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entrega_medicamento`
--

CREATE TABLE `entrega_medicamento` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `edad` int(3) NOT NULL,
  `sexo` varchar(10) NOT NULL,
  `hipertension_arterial` varchar(50) DEFAULT NULL,
  `direccion` varchar(255) NOT NULL,
  `medicamento` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entrega_medicamento`
--

INSERT INTO `entrega_medicamento` (`id`, `fecha`, `nombre`, `apellido`, `cedula`, `edad`, `sexo`, `hipertension_arterial`, `direccion`, `medicamento`) VALUES
(2, '2026-01-20', 'Jane', 'Doe', '12654968', 23, 'femenino', 'si', 'home', 'Atamel'),
(3, '2026-01-14', 'Irismar', 'Oliveros', '28710713', 23, 'femenino', 'no', 'casa', 'Paracetamol 500mg'),
(4, '2026-01-20', 'Test', 'Testing', '12289654', 53, 'femenino', 'no', 'home', 'Ibuprofeno'),
(5, '2026-01-08', 'Hola', 'Holis', '57347437', 5, 'femenino', 'si', 'casa', 'Atameel'),
(6, '2026-02-06', 'Ana María ', 'Espinoza', '15678910', 45, 'femenino', 'si', 'Caserío La Lucha, Km 12, vía principal', 'Enalapril 20mg'),
(7, '2026-02-06', 'Petra Josefa', ' Gil', '4555666', 45, 'femenino', 'si', 'home', 'Losartán Potásico 50mg'),
(8, '2026-02-06', 'Luis', 'Oconer', '80444555', 55, 'masculino', 'si', 'home', 'Ibuprofeno 600mg'),
(9, '2026-02-01', 'Juan ', 'Del Corral', '28000111', 19, 'masculino', 'no', 'home', 'Loratadina 10mg'),
(10, '2026-02-08', 'Fufufu', 'Holaaa', '28710713', 15, 'femenino', 'no', 'yhomr', 'Atamel'),
(11, '2026-02-08', 'Hola', 'Hola', '28749654', 8, 'femenino', 'si', 'direecioo', 'Atamel');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial`
--

CREATE TABLE `historial` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `accion` varchar(255) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial`
--

INSERT INTO `historial` (`id`, `usuario_id`, `accion`, `fecha`) VALUES
(1, 1, 'Registró un nuevo paciente ID 1', '2026-01-18 23:39:02'),
(2, 1, 'Registró un nuevo paciente ID 2', '2026-01-18 23:41:39'),
(3, 1, 'Cierre de sesion', '2026-01-18 23:43:14'),
(4, 1, 'Inicio de sesión', '2026-01-19 00:07:58'),
(5, 1, 'Cierre de sesion', '2026-01-19 00:08:03'),
(6, 1, 'Inicio de sesión', '2026-01-19 00:08:29'),
(7, 1, 'Cierre de sesion', '2026-01-19 00:08:34'),
(8, 1, 'Inicio de sesión', '2026-01-19 00:12:08'),
(9, 1, 'Cierre de sesion', '2026-01-19 00:12:24'),
(10, 1, 'Inicio de sesión', '2026-01-19 00:20:35'),
(11, 1, 'Cierre de sesion', '2026-01-19 00:21:15'),
(12, 1, 'Inicio de sesión', '2026-01-19 00:21:21'),
(13, 1, 'Cierre de sesion', '2026-01-19 00:21:26'),
(14, 1, 'Inicio de sesión', '2026-01-19 00:28:06'),
(15, 1, 'Cierre de sesion', '2026-01-19 00:28:18'),
(16, 1, 'Inicio de sesión', '2026-01-19 00:44:54'),
(17, 1, 'Cierre de sesion', '2026-01-19 00:45:09'),
(18, 1, 'Inicio de sesión', '2026-01-19 00:53:48'),
(19, 1, 'Cierre de sesion', '2026-01-19 00:53:54'),
(20, 1, 'Inicio de sesión', '2026-01-19 00:54:03'),
(21, 1, 'Cierre de sesion', '2026-01-19 00:54:07'),
(22, 1, 'Inicio de sesión', '2026-01-19 00:56:49'),
(23, 1, 'Cierre de sesion', '2026-01-19 00:56:58'),
(24, 1, 'Inicio de sesión', '2026-01-19 01:00:49'),
(25, 1, 'Cierre de sesion', '2026-01-19 01:01:00'),
(26, 1, 'Inicio de sesión', '2026-01-19 01:01:33'),
(27, 1, 'Cierre de sesion', '2026-01-19 01:01:39'),
(28, 1, 'Inicio de sesión', '2026-01-19 01:13:58'),
(29, 1, 'Cierre de sesion', '2026-01-19 01:14:07'),
(30, 1, 'Inicio de sesión', '2026-01-19 01:16:52'),
(31, 1, 'Cierre de sesion', '2026-01-19 01:17:15'),
(32, 1, 'Inicio de sesión', '2026-01-19 01:24:59'),
(33, 1, 'Cierre de sesion', '2026-01-19 01:25:39'),
(34, 1, 'Inicio de sesión', '2026-01-19 01:26:54'),
(35, 1, 'Cierre de sesion', '2026-01-19 03:26:29'),
(36, 1, 'Inicio de sesión', '2026-01-19 03:31:55'),
(37, 1, 'Cierre de sesion', '2026-01-19 03:36:10'),
(38, 1, 'Inicio de sesión', '2026-01-19 03:36:19'),
(39, 1, 'Cierre de sesion', '2026-01-19 03:36:29'),
(40, 1, 'Inicio de sesión', '2026-01-19 03:53:54'),
(41, 1, 'Registró un nuevo paciente ID 3', '2026-01-19 04:05:37'),
(42, 1, 'Registró una nueva sesión educativa ID 1', '2026-01-19 07:21:41'),
(43, 1, 'Registró una nueva sesión educativa ID 2', '2026-01-19 07:26:37'),
(44, 1, 'Registró una nueva sesión educativa ID 3', '2026-01-19 07:30:17'),
(45, 1, 'Registró una nueva sesión educativa ID 4', '2026-01-19 07:31:54'),
(46, 1, 'Cierre de sesion', '2026-01-19 08:06:08'),
(47, 1, 'Inicio de sesión', '2026-01-19 15:22:26'),
(48, 1, 'Creo un nuevo usuario ID 2', '2026-01-19 20:02:44'),
(49, 1, 'Creo un nuevo usuario ID 3', '2026-01-19 20:04:17'),
(50, 1, 'Editó al usuario ID 3', '2026-01-19 20:06:08'),
(51, 1, 'Creo un nuevo usuario ID 4', '2026-01-19 20:15:06'),
(52, 1, 'Creo un nuevo usuario ID 5', '2026-01-19 20:16:18'),
(53, 1, 'Cambió estado del usuario ID 4 a inactivo', '2026-01-19 20:31:06'),
(54, 1, 'Creo un nuevo usuario ID 6', '2026-01-20 20:06:49'),
(55, 1, 'Creo un nuevo usuario ID 7', '2026-01-20 20:08:07'),
(56, 1, 'Editó al usuario ID 5', '2026-01-20 20:09:57'),
(57, 1, 'Editó al usuario ID 4', '2026-01-20 20:10:08'),
(58, 1, 'Editó al usuario ID 6', '2026-01-20 20:10:21'),
(59, 1, 'Editó al usuario ID 3', '2026-01-20 20:10:28'),
(60, 1, 'Registró una nueva sesión educativa ID 5', '2026-01-20 20:41:59'),
(61, 1, 'Editó la sesión educativa ID 4', '2026-01-20 20:43:24'),
(62, 1, 'Registró una nueva sesión educativa ID 6', '2026-01-20 20:55:21'),
(63, 1, 'Editó la sesión educativa ID 4', '2026-01-20 21:24:52'),
(64, 1, 'Editó la sesión educativa ID 5', '2026-01-20 21:25:06'),
(65, 1, 'Registró un nuevo paciente ID 4', '2026-01-20 23:29:40'),
(66, 1, 'Registró evaluación cardiovascular ID 1', '2026-01-21 00:07:37'),
(67, 1, 'Registró evaluación cardiovascular ID 2', '2026-01-21 00:15:02'),
(68, 1, 'Cierre de sesion', '2026-01-21 05:50:58'),
(69, 1, 'Inicio de sesión', '2026-01-21 05:51:02'),
(70, 1, 'Creo un nuevo usuario ID 8', '2026-01-21 05:54:22'),
(71, 1, 'Cierre de sesion', '2026-01-21 05:54:47'),
(74, 1, 'Inicio de sesión', '2026-01-21 06:09:14'),
(75, 1, 'Inicio de sesión', '2026-01-23 18:14:10'),
(76, 1, 'Inicio de sesión', '2026-01-28 19:12:56'),
(77, 1, 'Cierre de sesion', '2026-01-28 19:13:03'),
(78, 1, 'Inicio de sesión', '2026-01-28 19:13:15'),
(79, 1, 'Inicio de sesión', '2026-01-29 18:42:16'),
(80, 1, 'Registró evaluación renal ID 1', '2026-01-29 19:13:53'),
(81, 1, 'Registró evaluación renal ID 2', '2026-01-29 19:37:49'),
(82, 1, 'Registró evaluación renal ID 3', '2026-01-29 19:39:17'),
(83, 1, 'Registró evaluación renal ID 4', '2026-01-29 19:39:40'),
(84, 1, 'Registró un nuevo paciente ID 5', '2026-01-29 19:40:22'),
(85, 1, 'Registró evaluación renal ID 5', '2026-01-31 01:29:31'),
(86, 1, 'Editó evaluación renal ID 1', '2026-01-31 01:48:45'),
(87, 1, 'Editó evaluación renal ID 1', '2026-01-31 01:49:05'),
(88, 1, 'Editó evaluación renal ID 3', '2026-01-31 01:50:41'),
(89, 1, 'Editó evaluación renal ID 5', '2026-01-31 01:50:56'),
(90, 1, 'Editó evaluación renal ID 2', '2026-01-31 01:52:17'),
(91, 1, 'Editó evaluación renal ID 2', '2026-01-31 01:53:03'),
(92, 1, 'Editó evaluación renal ID 1', '2026-01-31 02:34:21'),
(93, 1, 'Inicio de sesión', '2026-02-03 22:55:36'),
(94, 1, 'Inicio de sesión', '2026-02-04 20:06:47'),
(95, 1, 'Creo un nuevo usuario ID 9', '2026-02-05 03:10:38'),
(96, 1, 'Cierre de sesion', '2026-02-05 03:10:56'),
(97, 9, 'Inicio de sesión', '2026-02-05 03:11:04'),
(98, 9, 'Cierre de sesion', '2026-02-05 03:21:21'),
(99, 1, 'Inicio de sesión', '2026-02-05 03:21:25'),
(100, 1, 'Creo un nuevo usuario ID 10', '2026-02-05 03:22:57'),
(101, 1, 'Cierre de sesion', '2026-02-05 03:23:06'),
(102, 10, 'Inicio de sesión', '2026-02-05 03:23:08'),
(103, 10, 'Cierre de sesion', '2026-02-05 03:42:20'),
(104, 9, 'Inicio de sesión', '2026-02-05 03:42:30'),
(105, 9, 'Cierre de sesion', '2026-02-05 04:17:00'),
(106, 1, 'Inicio de sesión', '2026-02-05 04:17:05'),
(107, 1, 'Cierre de sesion', '2026-02-05 05:13:38'),
(108, 1, 'Inicio de sesión', '2026-02-05 05:13:45'),
(109, 1, 'Canceló la sesión ID 1. Motivo: Falta de personal', '2026-02-05 05:38:38'),
(110, 1, 'Canceló la sesión ID 5. Motivo: Inconveniente logístico', '2026-02-05 05:46:33'),
(111, 1, 'Canceló la sesión ID 2. Motivo: Otro', '2026-02-05 05:48:17'),
(112, 1, 'Reactivó la sesión educativa ID 2', '2026-02-05 05:54:35'),
(113, 1, 'Reactivó la sesión educativa ID 1', '2026-02-05 06:02:46'),
(114, 1, 'Canceló la sesión ID 1. Motivo: Otro', '2026-02-05 06:03:35'),
(115, 1, 'Reactivó la sesión educativa ID 1', '2026-02-05 06:03:43'),
(116, 1, 'Editó la sesión educativa ID 1', '2026-02-05 06:03:54'),
(117, 1, 'Canceló la sesión ID 1. Motivo: Baja asistencia', '2026-02-05 06:06:48'),
(118, 1, 'Reactivó la sesión ID 1 y limpió el motivo.', '2026-02-05 06:06:54'),
(119, 1, 'Canceló la sesión ID 6. Motivo: Falla eléctrica', '2026-02-05 06:12:07'),
(120, 1, 'Cierre de sesion', '2026-02-05 06:55:55'),
(121, 1, 'Inicio de sesión', '2026-02-06 19:50:55'),
(122, 1, 'Editó el medicamento ID 5', '2026-02-08 21:43:33'),
(123, 1, 'Editó el medicamento ID 5', '2026-02-08 22:33:14'),
(124, 1, 'Editó el medicamento ID 5', '2026-02-08 22:36:23'),
(125, 1, 'Cierre de sesion', '2026-02-09 00:23:54'),
(126, 1, 'Inicio de sesión', '2026-02-09 00:36:34'),
(127, 1, 'Registró evaluación respiratoria ID 1', '2026-02-09 18:08:21'),
(128, 1, 'Registró evaluación respiratoria ID 2', '2026-02-09 18:08:22'),
(129, 1, 'Registró evaluación respiratoria ID 3', '2026-02-09 18:15:52'),
(130, 1, 'Inicio de sesión', '2026-02-10 14:01:35'),
(131, 1, 'Registró evaluación cardiovascular ID 3', '2026-02-10 14:06:58'),
(132, 1, 'Inicio de sesión', '2026-02-11 01:32:01'),
(133, 1, 'Registró evaluación renal ID 6', '2026-02-11 02:27:46'),
(134, 1, 'Registró evaluación cardiovascular ID 4', '2026-02-11 02:30:27'),
(135, 1, 'Registró evaluación renal ID 7', '2026-02-11 02:40:53'),
(136, 1, 'Registró evaluación respiratoria ID 4', '2026-02-11 03:24:44'),
(137, 1, 'Editó evaluación respiratoria ID 4', '2026-02-11 03:24:59'),
(138, 1, 'Registró evaluación respiratoria ID 5', '2026-02-11 19:04:59'),
(139, 1, 'Editó evaluación respiratoria ID 4', '2026-02-11 19:05:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos_tb`
--

CREATE TABLE `ingresos_tb` (
  `id` int(11) NOT NULL,
  `id_consolidados_salud` int(11) NOT NULL,
  `serie_p` varchar(50) DEFAULT NULL,
  `serie_ep` varchar(50) DEFAULT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ingresos_tb`
--

INSERT INTO `ingresos_tb` (`id`, `id_consolidados_salud`, `serie_p`, `serie_ep`, `fecha`) VALUES
(1, 0, '5', '10', '2026-02-12'),
(2, 0, '10', '15', '2026-02-12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `num_pacientes_censo`
--

CREATE TABLE `num_pacientes_censo` (
  `id` int(11) NOT NULL,
  `id_consolidados_renal` int(11) DEFAULT 0,
  `consultas_primera_m` varchar(50) DEFAULT NULL,
  `consultas_primera_f` varchar(50) DEFAULT NULL,
  `consultas_sucesivas_m` varchar(50) DEFAULT NULL,
  `consultas_sucesivas_f` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `num_pacientes_censo`
--

INSERT INTO `num_pacientes_censo` (`id`, `id_consolidados_renal`, `consultas_primera_m`, `consultas_primera_f`, `consultas_sucesivas_m`, `consultas_sucesivas_f`, `fecha`) VALUES
(5, 0, '5', '5', '55', '55', '2026-02-03'),
(13, 5, '555', '5', '55', '55', '2026-02-03'),
(14, 0, '1', '2', '3', '4', '2026-02-12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `otras_complicaciones`
--

CREATE TABLE `otras_complicaciones` (
  `id` int(11) NOT NULL,
  `id_consolidados_cardiovascular` int(11) NOT NULL,
  `infarto_miocardio` varchar(50) NOT NULL,
  `angina_inestable` varchar(50) DEFAULT NULL,
  `angina_estable` varchar(50) DEFAULT NULL,
  `angina_prinzmetal` varchar(50) DEFAULT NULL,
  `crisis_hipertensiva` varchar(50) DEFAULT NULL,
  `insuficiencia_cardiaca_hta` varchar(50) DEFAULT NULL,
  `edema_agudo_pulmonar` varchar(50) DEFAULT NULL,
  `accidente_cerebro_vascular` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `otras_complicaciones`
--

INSERT INTO `otras_complicaciones` (`id`, `id_consolidados_cardiovascular`, `infarto_miocardio`, `angina_inestable`, `angina_estable`, `angina_prinzmetal`, `crisis_hipertensiva`, `insuficiencia_cardiaca_hta`, `edema_agudo_pulmonar`, `accidente_cerebro_vascular`, `fecha`) VALUES
(1, 0, '5', '4', '2', '2', '2', '4', '3', '7', '2026-01-06'),
(2, 0, '3', '3', '2', '4', '3', '23', '3', '3', '2026-01-21'),
(3, 0, '5', '23', '3', '2', '3', '23', '15', '11', '2026-02-03'),
(4, 0, '5', '4', '4', '4', '7', '47', '4', '4', '2026-02-10'),
(5, 0, '2', '1', '2', '2', '2', '2', '2', '2', '2026-02-01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `otros_total_cardio`
--

CREATE TABLE `otros_total_cardio` (
  `id` int(11) NOT NULL,
  `hta_estadio_1` varchar(50) NOT NULL,
  `hta_estadio_2` varchar(50) DEFAULT NULL,
  `chagas` varchar(50) DEFAULT NULL,
  `hta_diabetes_tipo_1` varchar(50) DEFAULT NULL,
  `hta_diabetes_tipo_2` varchar(50) DEFAULT NULL,
  `fallecidos` varchar(50) DEFAULT NULL,
  `pesquisados` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `otros_total_cardio`
--

INSERT INTO `otros_total_cardio` (`id`, `hta_estadio_1`, `hta_estadio_2`, `chagas`, `hta_diabetes_tipo_1`, `hta_diabetes_tipo_2`, `fallecidos`, `pesquisados`, `fecha`) VALUES
(1, '7', '5', '53', '3', '34', '3', '43', '2026-02-10'),
(2, '40', '2', '7', '8', '6', '3', '5', '2026-02-11'),
(3, '2', '2', '4', '2', '0', '9', '7', '2026-02-10'),
(4, '3', '3', '4', '4', '4', '5', '5', '2026-02-11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `peritoneal_hemodialisis`
--

CREATE TABLE `peritoneal_hemodialisis` (
  `id` int(11) NOT NULL,
  `id_consolidados_renal` int(11) NOT NULL DEFAULT 0,
  `hemodialisis_peritoneal_f` varchar(50) DEFAULT NULL,
  `hemodialisis_peritoneal_m` varchar(50) DEFAULT NULL,
  `maquinas_hemodialisis_o` varchar(50) DEFAULT NULL,
  `maquinas_hemodialisis_i` varchar(50) DEFAULT NULL,
  `maquinas_peritoneal_o` varchar(50) DEFAULT NULL,
  `maquinas_peritoneal_i` varchar(50) DEFAULT NULL,
  `sillones_o` varchar(50) DEFAULT NULL,
  `sillones_i` varchar(50) DEFAULT NULL,
  `plantas_osmosis_o` varchar(50) DEFAULT NULL,
  `plantas_osmosis_i` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `peritoneal_hemodialisis`
--

INSERT INTO `peritoneal_hemodialisis` (`id`, `id_consolidados_renal`, `hemodialisis_peritoneal_f`, `hemodialisis_peritoneal_m`, `maquinas_hemodialisis_o`, `maquinas_hemodialisis_i`, `maquinas_peritoneal_o`, `maquinas_peritoneal_i`, `sillones_o`, `sillones_i`, `plantas_osmosis_o`, `plantas_osmosis_i`, `fecha`) VALUES
(1, 0, '3', '3', '2', '3', '3', '5', '12', '33', '3', '3', '2026-01-21'),
(2, 0, '5', '11', '11', '44', '44', '11', '44', '11', '44', '44', '2026-01-07'),
(3, 0, '2', '45', '54', '45', '44', '44', '44', '44', '44', '44', '2026-01-20'),
(4, 0, '3', '2', '2', '21', '2', '2', '2', '2', '2', '2', '2026-01-07'),
(5, 0, '2', '3', '4', '5', '6', '7', '8', '9', '10', '22', '2026-02-11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas_cardio`
--

CREATE TABLE `personas_cardio` (
  `id` int(11) NOT NULL,
  `nutricion_higiene` varchar(50) DEFAULT NULL,
  `signos_alarma_embarazo` varchar(50) DEFAULT NULL,
  `consulta_sucesivas` varchar(50) DEFAULT NULL,
  `lactancia_materna` varchar(50) DEFAULT NULL,
  `vida_saludables` varchar(50) DEFAULT NULL,
  `prevencion` varchar(50) DEFAULT NULL,
  `vacunas` varchar(50) DEFAULT NULL,
  `examen_mamas_cancer` varchar(50) DEFAULT NULL,
  `tabaco_otras_drogas` varchar(50) DEFAULT NULL,
  `prevencion_caries_dental` varchar(50) DEFAULT NULL,
  `diabetes_hipertension_arterial` varchar(50) DEFAULT NULL,
  `crecimiento_nino_adolescente` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas_renal`
--

CREATE TABLE `personas_renal` (
  `id` int(11) NOT NULL,
  `nutricion_higiene` varchar(50) DEFAULT NULL,
  `estilos_vida_saludables` varchar(50) DEFAULT NULL,
  `importancias_consulta_sucesivas` varchar(50) DEFAULT NULL,
  `diabetes_hipertension` varchar(50) DEFAULT NULL,
  `otras` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones`
--

CREATE TABLE `sesiones` (
  `id` int(11) NOT NULL,
  `establecimiento_individualmente` varchar(50) DEFAULT NULL,
  `establecimiento_colectivamente` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones_edu`
--

CREATE TABLE `sesiones_edu` (
  `id` int(11) NOT NULL,
  `id_consolidados_salud` int(11) NOT NULL,
  `num_sesiones` varchar(50) DEFAULT NULL,
  `num_participante` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones_educativas`
--

CREATE TABLE `sesiones_educativas` (
  `id` int(11) NOT NULL,
  `programa_salud` varchar(100) NOT NULL,
  `descripcion_actividad` varchar(100) DEFAULT NULL,
  `tema` varchar(150) DEFAULT NULL,
  `fecha_actividad` date NOT NULL,
  `estado` varchar(100) DEFAULT NULL,
  `lugar` varchar(150) DEFAULT NULL,
  `num_participante` int(11) DEFAULT 0,
  `responsables` varchar(255) DEFAULT NULL,
  `individual_colectivamente` varchar(50) DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sesiones_educativas`
--

INSERT INTO `sesiones_educativas` (`id`, `programa_salud`, `descripcion_actividad`, `tema`, `fecha_actividad`, `estado`, `lugar`, `num_participante`, `responsables`, `individual_colectivamente`, `creado_en`) VALUES
(1, 'cardiovascular', 'educación en prevención  ', 'prevención y control de enfermedade', '2026-02-19', 'programada', 'hs', 3, 'dra. maría gonzález (cardiología)  lic. pedro ro', 'colectivamente', '2026-01-19 07:21:41'),
(2, 'cardiovascular', 'hipertensión arterial y alimentación balanceada (MOTIVO: Otro)', 'uj', '2026-01-12', 'programada', 'escuela básica “simón bolívar”, carúpano', 1, 'lic. carmen díaz', 'individual', '2026-01-19 07:26:37'),
(3, 'cardiovascular', 'jjjjj', 'jjjjj\r\njjjjjj\r\njjjjj\r\njjjj', '2026-01-06', 'efsdfdfs', 'fdssdfsdf', 33, 'fsddfsdfs', 'colectivamente', '2026-01-19 07:30:17'),
(4, 'salud respiratoria', 'ssssssssss', 'test', '2026-01-14', 'sdsad drf', 'fdsdf', 33, 'tff', 'colectivamente', '2026-01-19 07:31:54'),
(5, 'salud respiratoria', 'test (MOTIVO: Inconveniente logístico)', 'test', '2026-01-30', 'cancelada', 'test', 15, 'test', 'individual', '2026-01-20 20:41:59'),
(6, 'salud respiratoria', 'testing (MOTIVO: Falla eléctrica)', 'testing', '2026-01-22', 'cancelada', 'testing', 44, 'testing', 'colectivamente', '2026-01-20 20:55:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `estado` varchar(100) NOT NULL DEFAULT 'activo',
  `rol` varchar(50) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `cedula`, `nombre`, `apellido`, `telefono`, `correo`, `clave`, `estado`, `rol`, `creado_en`) VALUES
(1, '1234567', 'Irismar', 'Principal', '04129493027', 'admin@correo.com', '$2y$10$UX.1gIR1rMM660aQEHIyrONfb5zAuwot17.6eo9zAgIAQ0Nre4yNe', 'activo', 'Doctor(a) en Jefe', '2026-01-19 00:46:58'),
(2, '48544545', 'jhon', 'doe', '04158888885', 'jhon@correo.com', '$2y$10$56zSpvfmLnfqPfqSUa1T0ea1PgtfveFxnOGbr0ecJ9igsHEwA4tFS', 'activo', 'Coordinador(a)', '2026-01-19 20:02:44'),
(3, '54524453', 'jane', 'doe', '02945456469', 'jane@correo.com', '$2y$10$urV2PzX5uz/7YGxHs9eZbek2vsvj1QDLTWorjZCxmuoucf3jdAFxi', 'activo', 'Jefe(a) de Programas', '2026-01-19 20:04:17'),
(4, '28710713', 'test', 'testing', '04126445654', 'test@correo.com', '$2y$10$hNe8gT7d8yj5q0M2k41U/.f7GFPhZnajhEFgrEApQjFuCpYwPjfi6', 'inactivo', 'Doctor(a) en Jefe', '2026-01-19 20:15:06'),
(5, '65464564', 'hgfghfcg', 'cdgcfgcb', '65196545451', 'ccn@correo.com', '$2y$10$6VR2U58e/u0VKU1cRFqAxeTNEmCsHfEVG3CKTq1.VdBlfaZCtSp.u', 'activo', 'Jefe(a) de Programas', '2026-01-19 20:16:18'),
(6, '45445464', 'hola', 'como', '04166462565', 'hola@correo.com', '$2y$10$tpnM5qRsd.o/MXedd0VrV.XFeSayXT22uhdcTByVLmRzBppe9pROu', 'activo', 'Jefe(a) de Programas', '2026-01-20 20:06:49'),
(7, '54564565', 'james', 'olsen', '04125855885', 'james@correo.com', '$2y$10$CCXqBjAoeLMLZs6x4QKtOO3RxC491IH/gQVYpuILkaJRgRZNur2va', 'activo', 'Coordinador(a)', '2026-01-20 20:08:07'),
(9, '22222222', 'irismar', 'oliveros', '04112345688', 'irismar@correo.com', '$2y$10$A65M0RZfuItNm0cCd8uOcu2ihnYBXQf7oStevfbYWFGHiMUN6CQPa', 'activo', 'coordinador', '2026-02-05 03:10:38'),
(10, '73462837', 'steve', 'mg', '04128383838', 'steve@correo.com', '$2y$10$Y.tXeTyxPPRTf65jBErcd.KrXQeivX3yv7k3qYsB1PnXoyHLzkwu.', 'activo', 'jefe', '2026-02-05 03:22:57');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alto_riesgo_hta`
--
ALTER TABLE `alto_riesgo_hta`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `causa`
--
ALTER TABLE `causa`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `censo_cardiovascular`
--
ALTER TABLE `censo_cardiovascular`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unico_paciente` (`id_censo_paciente`),
  ADD KEY `id_censo_paciente` (`id_censo_paciente`);

--
-- Indices de la tabla `censo_paciente`
--
ALTER TABLE `censo_paciente`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- Indices de la tabla `censo_renal`
--
ALTER TABLE `censo_renal`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unico_paciente` (`id_censo_paciente`),
  ADD KEY `id_censo_paciente` (`id_censo_paciente`);

--
-- Indices de la tabla `censo_salud_respiratoria`
--
ALTER TABLE `censo_salud_respiratoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_censo_paciente` (`id_censo_paciente`);

--
-- Indices de la tabla `complicaciones_cronicas`
--
ALTER TABLE `complicaciones_cronicas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `consolidados_cardiovascular`
--
ALTER TABLE `consolidados_cardiovascular`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `consolidados_renal`
--
ALTER TABLE `consolidados_renal`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `consulta_res`
--
ALTER TABLE `consulta_res`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `egresos`
--
ALTER TABLE `egresos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `entrega_medicamento`
--
ALTER TABLE `entrega_medicamento`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `historial`
--
ALTER TABLE `historial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `ingresos_tb`
--
ALTER TABLE `ingresos_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `num_pacientes_censo`
--
ALTER TABLE `num_pacientes_censo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `otras_complicaciones`
--
ALTER TABLE `otras_complicaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `otros_total_cardio`
--
ALTER TABLE `otros_total_cardio`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `peritoneal_hemodialisis`
--
ALTER TABLE `peritoneal_hemodialisis`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `personas_cardio`
--
ALTER TABLE `personas_cardio`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `personas_renal`
--
ALTER TABLE `personas_renal`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sesiones`
--
ALTER TABLE `sesiones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sesiones_edu`
--
ALTER TABLE `sesiones_edu`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sesiones_educativas`
--
ALTER TABLE `sesiones_educativas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alto_riesgo_hta`
--
ALTER TABLE `alto_riesgo_hta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `causa`
--
ALTER TABLE `causa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `censo_cardiovascular`
--
ALTER TABLE `censo_cardiovascular`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `censo_paciente`
--
ALTER TABLE `censo_paciente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `censo_renal`
--
ALTER TABLE `censo_renal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `censo_salud_respiratoria`
--
ALTER TABLE `censo_salud_respiratoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `complicaciones_cronicas`
--
ALTER TABLE `complicaciones_cronicas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `consolidados_cardiovascular`
--
ALTER TABLE `consolidados_cardiovascular`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `consolidados_renal`
--
ALTER TABLE `consolidados_renal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `consulta_res`
--
ALTER TABLE `consulta_res`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `egresos`
--
ALTER TABLE `egresos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `entrega_medicamento`
--
ALTER TABLE `entrega_medicamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `historial`
--
ALTER TABLE `historial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;

--
-- AUTO_INCREMENT de la tabla `ingresos_tb`
--
ALTER TABLE `ingresos_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `num_pacientes_censo`
--
ALTER TABLE `num_pacientes_censo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `otras_complicaciones`
--
ALTER TABLE `otras_complicaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `otros_total_cardio`
--
ALTER TABLE `otros_total_cardio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `peritoneal_hemodialisis`
--
ALTER TABLE `peritoneal_hemodialisis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `personas_cardio`
--
ALTER TABLE `personas_cardio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `personas_renal`
--
ALTER TABLE `personas_renal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sesiones`
--
ALTER TABLE `sesiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sesiones_edu`
--
ALTER TABLE `sesiones_edu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sesiones_educativas`
--
ALTER TABLE `sesiones_educativas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `censo_cardiovascular`
--
ALTER TABLE `censo_cardiovascular`
  ADD CONSTRAINT `censo_cardiovascular_ibfk_1` FOREIGN KEY (`id_censo_paciente`) REFERENCES `censo_paciente` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `censo_renal`
--
ALTER TABLE `censo_renal`
  ADD CONSTRAINT `censo_renal_ibfk_1` FOREIGN KEY (`id_censo_paciente`) REFERENCES `censo_paciente` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `censo_salud_respiratoria`
--
ALTER TABLE `censo_salud_respiratoria`
  ADD CONSTRAINT `censo_salud_respiratoria_ibfk_1` FOREIGN KEY (`id_censo_paciente`) REFERENCES `censo_paciente` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `historial`
--
ALTER TABLE `historial`
  ADD CONSTRAINT `historial_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
