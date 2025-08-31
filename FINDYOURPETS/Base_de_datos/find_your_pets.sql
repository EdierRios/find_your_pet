-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-07-2025 a las 06:19:53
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
-- Base de datos: `find_your_pets`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id` int(11) NOT NULL,
  `nombre_mascota` varchar(100) NOT NULL,
  `tipo_mascota` varchar(50) NOT NULL,
  `raza` varchar(100) NOT NULL,
  `edad` int(11) NOT NULL,
  `color` varchar(50) NOT NULL,
  `peso` decimal(5,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `nombre_dueno` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `direccion` text NOT NULL,
  `fecha_registro` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id`, `nombre_mascota`, `tipo_mascota`, `raza`, `edad`, `color`, `peso`, `descripcion`, `nombre_dueno`, `telefono`, `email`, `direccion`, `fecha_registro`) VALUES
(1, 'Sacha', 'perro', 'Pitbull', 2, 'negro', 7.00, 'Perra de estatura mediana negra con manchas blancas', 'Evelin Johana Pérez Correa', '3235157872', 'ep5781665@gmail.com', 'cll83B #27-99', '2025-06-02 19:12:18'),
(2, 'lulu', 'gato', 'nose', 2, 'blanco', 5.00, 'muy linda', 'Evelin Johana Pérez Correa', '3235157872', 'ep5781665@gmail.com', 'cll83B #27-99', '2025-06-02 19:51:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `tipo_usuario` varchar(20) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `telefono`, `password`, `tipo_usuario`, `fecha_registro`) VALUES
(1, 'Evelin Johana Pérez Correa', 'ep5781665@gmail.com', '3235167872', '$2y$10$xBpt8f1/dXGxFnFC20zs9O.rnVdVrmlfnwue7k2dvneGtcNh8RJES', 'dueño', '2025-06-02 18:42:38'),
(2, 'Oriana Sofia Pérez Correa', 'perezcorreaorianasofia@gmail.com', '3018706540', '$2y$10$UktUxWg7Jm19BbabqA7UK.In3ve5oQBXGAno37goAGFi5eAxw45KS', 'voluntario', '2025-06-02 19:00:55');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
