-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-11-2025 a las 19:33:26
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
-- Base de datos: `tienda_mascotas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `adopciones`
--

CREATE TABLE `adopciones` (
  `id` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `nombre_apellido` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(40) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `experiencia_animales` text DEFAULT NULL,
  `vive_con` varchar(255) DEFAULT NULL,
  `espacio_disponible` text DEFAULT NULL,
  `estado` enum('Pendiente','Aprobada','Rechazada') DEFAULT 'Pendiente',
  `fecha_solicitud` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `adopciones`
--

INSERT INTO `adopciones` (`id`, `id_mascota`, `nombre_apellido`, `email`, `telefono`, `direccion`, `motivo`, `experiencia_animales`, `vive_con`, `espacio_disponible`, `estado`, `fecha_solicitud`) VALUES
(1, 1, 'cele', 'celeste@gmail', '34224242424', 'Río Bermejo 790', 'ukghkg', 'hjkhjk', 'hjkhjk', 'kgk', 'Pendiente', '2025-11-21 00:56:30'),
(2, 1, 'cele', 'celeste@gmail', '34224242424', 'Río Bermejo 790', 'ukghkg', 'hjkhjk', 'hjkhjk', 'kgk', 'Pendiente', '2025-11-21 00:56:36'),
(3, 1, 'cele', 'celeste@gmail', '34224242424', 'Río Bermejo 790', 'ukghkg', 'hjkhjk', 'hjkhjk', 'kgk', 'Pendiente', '2025-11-21 00:56:46'),
(4, 1, 'cele', 'celeste@gmail', '34224242424', 'Río Bermejo 790', 'ukghkg', 'hjkhjk', 'hjkhjk', 'kgk', 'Pendiente', '2025-11-21 00:57:42'),
(5, 1, 'cele', 'celeste@gmail', '34224242424', 'Río Bermejo 790', 'ukghkg', 'hjkhjk', 'hjkhjk', 'kgk', 'Pendiente', '2025-11-21 00:58:47'),
(6, 1, 'cele', 'celeste@gmail', '34224242424', 'Río Bermejo 790', 'ukghkg', 'hjkhjk', 'hjkhjk', 'kgk', 'Pendiente', '2025-11-21 00:58:53'),
(7, 1, 'cele', 'celeste@gmail', '434344', 'Río Bermejo 790', 'effdvdv', 'vsdvbbf', 'fvsfdvs', 'fvsfdv', 'Pendiente', '2025-11-21 02:27:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `raza` varchar(50) DEFAULT NULL,
  `sexo` varchar(10) DEFAULT NULL,
  `tamaño` enum('Pequeño','Mediano','Grande') DEFAULT NULL,
  `personalidad` varchar(100) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `edad` int(11) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('Disponible','Adoptado') DEFAULT 'Disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id`, `nombre`, `tipo`, `raza`, `sexo`, `tamaño`, `personalidad`, `imagen`, `edad`, `descripcion`, `estado`) VALUES
(1, 'Reina', 'Perro', 'Caniche', 'Femenino', 'Pequeño', 'Boluda', 'perro.jpg', 8, 'no se', 'Disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `categoria`, `precio`, `stock`, `descripcion`, `imagen`, `fecha_registro`) VALUES
(1, 'Pack de juguetes', NULL, 5000.00, 4, NULL, 'juguetes1.jpg', '2025-11-20 21:02:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `telefono` varchar(40) DEFAULT NULL,
  `tipo` enum('Visita','Castracion') NOT NULL,
  `fecha` date NOT NULL,
  `hora` time DEFAULT NULL,
  `estado` enum('Confirmado','En espera','Cancelado') DEFAULT 'En espera',
  `posicion` int(11) DEFAULT NULL,
  `fecha_solicitud` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `turnos`
--

INSERT INTO `turnos` (`id`, `id_cliente`, `nombre`, `telefono`, `tipo`, `fecha`, `hora`, `estado`, `posicion`, `fecha_solicitud`) VALUES
(1, NULL, 'chai', '34224242424', 'Castracion', '9778-09-08', NULL, 'Confirmado', NULL, '2025-11-20 21:22:55'),
(2, NULL, 'chai', '34224242424', 'Castracion', '2024-05-05', NULL, 'Confirmado', NULL, '2025-11-20 21:23:17'),
(3, NULL, 'mimi', '2324424', 'Castracion', '2025-04-12', NULL, 'Confirmado', NULL, '2025-11-20 22:05:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta`
--

CREATE TABLE `venta` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `nombre_apellido` varchar(255) DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `cantidad` int(11) DEFAULT 1,
  `total` decimal(10,2) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `telefono` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `venta`
--

INSERT INTO `venta` (`id`, `id_cliente`, `id_producto`, `nombre_apellido`, `fecha`, `cantidad`, `total`, `email`, `telefono`) VALUES
(1, NULL, 1, NULL, '2025-11-20 18:39:16', 1, 0.00, 'ghfhfgh@d', 'h563463'),
(2, NULL, 1, 'hhgf', '2025-11-20 22:45:02', 1, 5000.00, 'ghfhfgh@d', 'h563463'),
(3, NULL, 1, 'hhgf', '2025-11-20 22:46:01', 1, 5000.00, 'ghfhfgh@d', 'h563463'),
(4, NULL, 1, 'cele', '2025-11-20 23:26:12', 1, 5000.00, 'ghfhfgh@d', '34224242424');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `adopciones`
--
ALTER TABLE `adopciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_mascota` (`id_mascota`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `venta`
--
ALTER TABLE `venta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_producto` (`id_producto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `adopciones`
--
ALTER TABLE `adopciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `turnos`
--
ALTER TABLE `turnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `venta`
--
ALTER TABLE `venta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `adopciones`
--
ALTER TABLE `adopciones`
  ADD CONSTRAINT `adopciones_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id`);

--
-- Filtros para la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD CONSTRAINT `turnos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`);

--
-- Filtros para la tabla `venta`
--
ALTER TABLE `venta`
  ADD CONSTRAINT `venta_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `venta_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
