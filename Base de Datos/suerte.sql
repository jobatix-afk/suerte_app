-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-11-2025 a las 07:16:49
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
-- Base de datos: `suerte`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `apuesta`
--

CREATE TABLE `apuesta` (
  `id_apuesta` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_sorteo` int(11) NOT NULL,
  `id_usuario_registro` int(11) NOT NULL,
  `numero_jugado` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha_hora` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `apuesta`
--

INSERT INTO `apuesta` (`id_apuesta`, `id_cliente`, `id_sorteo`, `id_usuario_registro`, `numero_jugado`, `monto`, `fecha_hora`) VALUES
(1, 1, 1, 1, 2, 200.00, '2025-11-16 18:10:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `nombre`, `telefono`, `direccion`, `fecha_nacimiento`) VALUES
(1, 'Carlos', '11111111', 'Santa Cruz del Quiché', '2002-11-21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cobropremio`
--

CREATE TABLE `cobropremio` (
  `id_cobro` int(11) NOT NULL,
  `id_apuesta` int(11) NOT NULL,
  `id_usuario_cobro` int(11) NOT NULL,
  `fecha_cobro` datetime NOT NULL,
  `monto_pagado` decimal(10,2) NOT NULL,
  `estado_cobro` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cobropremio`
--

INSERT INTO `cobropremio` (`id_cobro`, `id_apuesta`, `id_usuario_cobro`, `fecha_cobro`, `monto_pagado`, `estado_cobro`) VALUES
(1, 1, 1, '2025-11-17 00:10:44', 5000.00, 'cobrado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sorteo`
--

CREATE TABLE `sorteo` (
  `id_sorteo` int(11) NOT NULL,
  `id_tipo_sorteo` int(11) NOT NULL,
  `fecha_sorteo` date NOT NULL,
  `numero_sorteo_dia` int(11) NOT NULL,
  `numero_ganador` int(11) DEFAULT NULL,
  `estado` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sorteo`
--

INSERT INTO `sorteo` (`id_sorteo`, `id_tipo_sorteo`, `fecha_sorteo`, `numero_sorteo_dia`, `numero_ganador`, `estado`) VALUES
(1, 1, '2025-11-16', 1, 2, 'realizado'),
(2, 1, '2025-11-16', 2, NULL, 'programado'),
(3, 1, '2025-11-16', 3, NULL, 'programado'),
(4, 2, '2025-11-16', 1, NULL, 'programado'),
(5, 3, '2025-11-16', 1, 2, 'realizado'),
(6, 3, '2025-11-16', 2, NULL, 'programado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiposorteo`
--

CREATE TABLE `tiposorteo` (
  `id_tipo_sorteo` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `tasa_pago` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tiposorteo`
--

INSERT INTO `tiposorteo` (`id_tipo_sorteo`, `nombre`, `tasa_pago`) VALUES
(1, 'La Santa', 25.00),
(2, 'La Rifa', 70.00),
(3, 'El Sorteo', 150.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `nombre_completo` varchar(100) DEFAULT NULL,
  `rol` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre_usuario`, `clave`, `nombre_completo`, `rol`) VALUES
(1, 'admin', '1234', 'Administrador del sistema', 'admin');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `apuesta`
--
ALTER TABLE `apuesta`
  ADD PRIMARY KEY (`id_apuesta`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_sorteo` (`id_sorteo`),
  ADD KEY `id_usuario_registro` (`id_usuario_registro`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `cobropremio`
--
ALTER TABLE `cobropremio`
  ADD PRIMARY KEY (`id_cobro`),
  ADD KEY `id_apuesta` (`id_apuesta`),
  ADD KEY `id_usuario_cobro` (`id_usuario_cobro`);

--
-- Indices de la tabla `sorteo`
--
ALTER TABLE `sorteo`
  ADD PRIMARY KEY (`id_sorteo`),
  ADD KEY `id_tipo_sorteo` (`id_tipo_sorteo`);

--
-- Indices de la tabla `tiposorteo`
--
ALTER TABLE `tiposorteo`
  ADD PRIMARY KEY (`id_tipo_sorteo`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `apuesta`
--
ALTER TABLE `apuesta`
  MODIFY `id_apuesta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cobropremio`
--
ALTER TABLE `cobropremio`
  MODIFY `id_cobro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `sorteo`
--
ALTER TABLE `sorteo`
  MODIFY `id_sorteo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tiposorteo`
--
ALTER TABLE `tiposorteo`
  MODIFY `id_tipo_sorteo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `apuesta`
--
ALTER TABLE `apuesta`
  ADD CONSTRAINT `apuesta_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  ADD CONSTRAINT `apuesta_ibfk_2` FOREIGN KEY (`id_sorteo`) REFERENCES `sorteo` (`id_sorteo`),
  ADD CONSTRAINT `apuesta_ibfk_3` FOREIGN KEY (`id_usuario_registro`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `cobropremio`
--
ALTER TABLE `cobropremio`
  ADD CONSTRAINT `cobropremio_ibfk_1` FOREIGN KEY (`id_apuesta`) REFERENCES `apuesta` (`id_apuesta`),
  ADD CONSTRAINT `cobropremio_ibfk_2` FOREIGN KEY (`id_usuario_cobro`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `sorteo`
--
ALTER TABLE `sorteo`
  ADD CONSTRAINT `sorteo_ibfk_1` FOREIGN KEY (`id_tipo_sorteo`) REFERENCES `tiposorteo` (`id_tipo_sorteo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
