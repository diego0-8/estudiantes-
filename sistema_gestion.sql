-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-08-2025 a las 23:00:12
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
-- Base de datos: `sistema_gestion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaciones_masivas`
--

CREATE TABLE `asignaciones_masivas` (
  `id` int(11) NOT NULL,
  `coordinador_id` int(11) NOT NULL,
  `asesor_id` int(11) NOT NULL,
  `cantidad_asignada` int(11) NOT NULL,
  `fecha_asignacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','completada','cancelada') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `celular` varchar(20) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `direccion` text DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `asesor_id` int(11) DEFAULT NULL,
  `estado` enum('pendiente','en_gestion','gestionado','no_contactado') DEFAULT 'pendiente',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiantes`
--

INSERT INTO `estudiantes` (`id`, `nombre`, `celular`, `correo`, `direccion`, `ciudad`, `asesor_id`, `estado`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(1, 'Juan Pérez', '3001234567', 'juan@email.com', 'Calle 123 #45-67', 'Bogotá', NULL, 'pendiente', '2025-08-26 19:32:09', '2025-08-26 19:32:09'),
(2, 'María García', '3002345678', 'maria@email.com', 'Carrera 78 #90-12', 'Medellín', NULL, 'pendiente', '2025-08-26 19:32:09', '2025-08-26 19:32:09'),
(3, 'Carlos López', '3003456789', 'carlos@email.com', 'Avenida 56 #78-90', 'Cali', NULL, 'pendiente', '2025-08-26 19:32:09', '2025-08-26 19:32:09'),
(4, 'Ana Rodríguez', '3004567890', 'ana@email.com', 'Calle 34 #56-78', 'Barranquilla', NULL, 'pendiente', '2025-08-26 19:32:09', '2025-08-26 19:32:09'),
(5, 'Luis Martínez', '3005678901', 'luis@email.com', 'Carrera 12 #34-56', 'Cartagena', NULL, 'pendiente', '2025-08-26 19:32:09', '2025-08-26 19:32:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs_sistema`
--

CREATE TABLE `logs_sistema` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `logs_sistema`
--

INSERT INTO `logs_sistema` (`id`, `usuario_id`, `accion`, `descripcion`, `ip_address`, `fecha`) VALUES
(1, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 19:52:16'),
(2, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 19:52:56'),
(3, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 19:54:59'),
(4, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 19:55:17'),
(5, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 19:57:53'),
(6, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 19:58:39'),
(7, 2, 'login_exitoso', 'Usuario coord1 inició sesión correctamente', '::1', '2025-08-26 19:59:33'),
(8, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 20:02:11'),
(9, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 20:02:25'),
(10, 2, 'login_exitoso', 'Usuario coord1 inició sesión correctamente', '::1', '2025-08-26 20:04:11'),
(11, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 20:06:28'),
(12, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 20:07:48'),
(13, 1, 'login_exitoso', 'Usuario admin inició sesión correctamente', '::1', '2025-08-26 20:15:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipificaciones`
--

CREATE TABLE `tipificaciones` (
  `id` int(11) NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `asesor_id` int(11) NOT NULL,
  `tipo_llamada` enum('inbound','outbound') NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `subcategoria` varchar(100) DEFAULT NULL,
  `subsubcategoria` varchar(100) DEFAULT NULL,
  `observaciones` text NOT NULL,
  `fecha_llamada` timestamp NOT NULL DEFAULT current_timestamp(),
  `duracion_llamada` int(11) DEFAULT NULL,
  `resultado` enum('exitoso','no_contesto','ocupado','numero_incorrecto','buzon_voz') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `rol` enum('administrador','coordinador','asesor') NOT NULL,
  `coordinador_id` int(11) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `email`, `password`, `nombre_completo`, `rol`, `coordinador_id`, `estado`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(1, 'admin', 'admin@sistema.com', '$2y$10$Ywb6zPL119yAAUK/UQzGNeSqNg9Xd/xe6mpvxOlZuRIKKlH7VpEp2', 'Administrador del Sistema', 'administrador', NULL, 'activo', '2025-08-26 19:32:09', '2025-08-26 20:23:46'),
(2, 'coord1', 'coord1@sistema.com', '$2y$10$q04UJq7tbh5cy6gjj8TtCeiDSSvz00R8ygSDqCk5iEvAnF.RRvfuO', 'Coordinador 1', 'coordinador', NULL, 'activo', '2025-08-26 19:32:09', '2025-08-26 20:23:46'),
(3, 'coord2', 'coord2@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Coordinador 2', 'coordinador', NULL, 'activo', '2025-08-26 19:32:09', '2025-08-26 19:32:09'),
(4, 'asesor1', 'asesor1@sistema.com', '$2y$10$1.uYGh2RJQ8ngQIx0uUnMOC3pvwPy6Q886egYrQ51Uxuut98GF66i', 'Asesor 1', 'asesor', 2, 'activo', '2025-08-26 19:32:09', '2025-08-26 20:23:46'),
(5, 'asesor2', 'asesor2@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Asesor 2', 'asesor', 2, 'activo', '2025-08-26 19:32:09', '2025-08-26 19:32:09'),
(6, 'asesor3', 'asesor3@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Asesor 3', 'asesor', 3, 'activo', '2025-08-26 19:32:09', '2025-08-26 19:32:09');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignaciones_masivas`
--
ALTER TABLE `asignaciones_masivas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `coordinador_id` (`coordinador_id`),
  ADD KEY `asesor_id` (`asesor_id`);

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_estudiantes_asesor` (`asesor_id`),
  ADD KEY `idx_estudiantes_estado` (`estado`);

--
-- Indices de la tabla `logs_sistema`
--
ALTER TABLE `logs_sistema`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `tipificaciones`
--
ALTER TABLE `tipificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `idx_tipificaciones_fecha` (`fecha_llamada`),
  ADD KEY `idx_tipificaciones_asesor` (`asesor_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `coordinador_id` (`coordinador_id`),
  ADD KEY `idx_usuarios_rol` (`rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignaciones_masivas`
--
ALTER TABLE `asignaciones_masivas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `logs_sistema`
--
ALTER TABLE `logs_sistema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `tipificaciones`
--
ALTER TABLE `tipificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignaciones_masivas`
--
ALTER TABLE `asignaciones_masivas`
  ADD CONSTRAINT `asignaciones_masivas_ibfk_1` FOREIGN KEY (`coordinador_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asignaciones_masivas_ibfk_2` FOREIGN KEY (`asesor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`asesor_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `logs_sistema`
--
ALTER TABLE `logs_sistema`
  ADD CONSTRAINT `logs_sistema_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `tipificaciones`
--
ALTER TABLE `tipificaciones`
  ADD CONSTRAINT `tipificaciones_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tipificaciones_ibfk_2` FOREIGN KEY (`asesor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`coordinador_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
