-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 15-12-2026 a las 14:09:49
-- Versión del servidor: 10.3.39-MariaDB-cll-lve
-- Versión de PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `servicios`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id` int(11) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `galeriaFotos` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `categoria`, `titulo`, `galeriaFotos`) VALUES
(2, 'MEDIOS', 'Publicidad en Camiones Urbanos', ''),
(5, 'MEDIOS', 'Videowalls', ''),
(7, 'IMPRESOS', 'Lona Impresa', ''),
(8, 'IMPRESOS', 'Vinil Impreso', ''),
(9, 'IMPRESOS', 'Rotulación Integral', ''),
(10, 'IMPRESOS', 'Offset Volantes-Tripticos', ''),
(21, 'IMPRESOS', 'Impresión Forma Continua Facturas / Cataportes', ''),
(22, 'IMPRESOS', 'Rotulación de Autos / Buses / Trailers', 'rotulacionbuses'),
(23, 'IMPRESOS', 'Cinta Adhesiva Impresa de Seguridad', 'cintaadhesiva'),
(24, 'IMPRESOS', 'Vinil Floor Graphic', ''),
(25, 'IMPRESOS', 'Vinil Microperforado\r\n', ''),
(26, 'IMPRESOS', 'Etiquetas en Lexan', ''),
(27, 'BTL', 'Sampling de producto', ''),
(28, 'BTL', 'Muestreo', ''),
(29, 'BTL', 'Degustación', ''),
(30, 'BTL', 'Edecanes', ''),
(41, 'BTL', 'Gios', ''),
(42, 'BTL', 'Activaciones de Marca', ''),
(43, 'BTL', 'Promotoria', ''),
(44, 'PROMOCIONALES', 'Carpas Árabes', ''),
(45, 'PROMOCIONALES', 'Arcos Meta', ''),
(46, 'PROMOCIONALES', 'Pelotas para eventos', ''),
(47, 'PROMOCIONALES', 'Inflables Personalizados', ''),
(48, 'PROMOCIONALES', 'Caminantes con Inflable Luz', ''),
(49, 'PROMOCIONALES', 'Sky Dancers', ''),
(50, 'PROMOCIONALES', 'Carpas Personalizadas', ''),
(63, 'MEDIOS', 'Publicidad en Terminales de Autobuses', ''),
(64, 'IMPRESOS', 'Impresión en rígidos', 'impresionRigidos'),
(61, 'PROMOCIONALES', 'Banderas Tipo Vela', ''),
(62, 'PROMOCIONALES', 'Banners/Roll Up/Backdrop', '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
