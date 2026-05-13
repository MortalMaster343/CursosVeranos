-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 06-05-2026 a las 16:32:12
-- Versión del servidor: 9.1.0
-- Versión de PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cursoverano`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos_verano`
--

DROP TABLE IF EXISTS `alumnos_verano`;
CREATE TABLE IF NOT EXISTS `alumnos_verano` (
  `id_alumno` int NOT NULL AUTO_INCREMENT,
  `id_solicitud` int DEFAULT NULL,
  `no_control` varchar(20) DEFAULT NULL,
  `nombre_completo` varchar(150) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_alumno`),
  KEY `id_solicitud` (`id_solicitud`)
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bajas_alumnos`
--

DROP TABLE IF EXISTS `bajas_alumnos`;
CREATE TABLE IF NOT EXISTS `bajas_alumnos` (
  `id_baja` int NOT NULL AUTO_INCREMENT,
  `id_alumno` int DEFAULT NULL,
  `id_solicitud` int DEFAULT NULL,
  `motivo` text,
  `fecha_baja` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_baja`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones_admin`
--

DROP TABLE IF EXISTS `notificaciones_admin`;
CREATE TABLE IF NOT EXISTS `notificaciones_admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_solicitud` int DEFAULT NULL,
  `mensaje` text,
  `visto` tinyint DEFAULT '0',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_verano`
--

DROP TABLE IF EXISTS `solicitudes_verano`;
CREATE TABLE IF NOT EXISTS `solicitudes_verano` (
  `id_solicitud` int NOT NULL AUTO_INCREMENT,
  `folio_dep` varchar(50) DEFAULT NULL,
  `fecha_solicitud` date DEFAULT NULL,
  `nombre_asignatura` varchar(150) DEFAULT NULL,
  `clave_asignatura` varchar(20) DEFAULT NULL,
  `carrera` varchar(100) DEFAULT NULL,
  `turno` varchar(20) DEFAULT NULL,
  `plan_estudios` varchar(50) DEFAULT NULL,
  `horario_inicio` time DEFAULT NULL,
  `horario_fin` time DEFAULT NULL,
  `motivo_apertura` text,
  `alumno_responsable` varchar(150) DEFAULT NULL,
  `celular_responsable` varchar(15) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `estatus_aprobacion` enum('Pendiente','Aprobado','Rechazado') DEFAULT 'Pendiente',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_solicitud`),
  UNIQUE KEY `folio_dep` (`folio_dep`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `rol` enum('admin','editor') DEFAULT 'editor',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `clave`, `rol`, `creado_en`) VALUES
(2, 'admin', '$2y$10$OOCACK61jsXz1s.IMODtn.hs.NejlsRIRPI8DxIwKo665B6i/zZX6', 'admin', '2026-05-06 15:40:40');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
