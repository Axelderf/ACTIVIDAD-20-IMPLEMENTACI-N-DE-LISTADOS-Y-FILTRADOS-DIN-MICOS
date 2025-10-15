-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-10-2025 a las 00:32:50
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Base de datos: `viviendas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viviendas`
--

CREATE TABLE `viviendas` (
  `id` int(3) NOT NULL,
  `tipo` varchar(15) DEFAULT NULL,
  `zona` varchar(15) DEFAULT NULL,
  `direccion` varchar(30) DEFAULT NULL,
  `dormitorios` int(1) DEFAULT NULL,
  `precio` float(10,2) DEFAULT NULL,
  `tamano` int(5) DEFAULT NULL,
  `extras` set('Piscina','Jardín','Garage') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viviendas`
--

INSERT INTO `viviendas` (`id`, `tipo`, `zona`, `direccion`, `dormitorios`, `precio`, `tamano`, `extras`) VALUES
(1, 'Casa', 'Centro', 'Calle Falsa 123', 3, 150000.00, 120, 'Piscina,Jardín'),
(2, 'Departamento', 'Norte', 'Av. Siempre Viva 742', 2, 90000.00, 60, ''),
(3, 'Chalet', 'Sur', 'Ruta 8 km 15', 4, 250000.00, 200, 'Piscina,Jardín,Garage'),
(4, 'Casa', 'Este', 'Los Robles 456', 3, 130000.00, 100, 'Jardín'),
(5, 'Departamento', 'Oeste', 'San Martín 789', 1, 70000.00, 40, ''),
(6, 'Casa', 'Centro', 'Belgrano 101', 2, 110000.00, 80, 'Garage'),
(8, 'Casa', 'Norte', 'corriente 1234', 2, 176000.00, 55, 'Jardín');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;
