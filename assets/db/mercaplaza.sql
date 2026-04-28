-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-04-2026 a las 20:37:52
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
-- Base de datos: `mercaplaza`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `categoria_codigo` int(11) NOT NULL,
  `empresa_codigo` int(11) NOT NULL,
  `categoria_nombre` varchar(100) NOT NULL,
  `categoria_estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`categoria_codigo`, `empresa_codigo`, `categoria_nombre`, `categoria_estado`) VALUES
(1, 1, 'bebidas alcoholicas', 1),
(3, 1, 'Papa', 1),
(4, 1, 'Chocolate', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `compra_codigo` int(11) NOT NULL,
  `usuario_codigo` int(11) NOT NULL,
  `empresa_codigo` int(11) NOT NULL,
  `compra_fecha` datetime DEFAULT current_timestamp(),
  `compra_total` decimal(12,2) NOT NULL,
  `compra_metodo_pago` enum('Efectivo','Tarjeta','Transferencia') DEFAULT 'Efectivo',
  `compra_estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_detalles`
--

CREATE TABLE `compras_detalles` (
  `detalle_compra_codigo` int(11) NOT NULL,
  `compra_codigo` int(11) NOT NULL,
  `producto_codigo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresas`
--

CREATE TABLE `empresas` (
  `empresa_codigo` int(11) NOT NULL,
  `empresa_nit` varchar(20) NOT NULL,
  `empresa_nombre` varchar(100) NOT NULL,
  `empresa_direccion` varchar(150) DEFAULT NULL,
  `empresa_telefono` varchar(20) DEFAULT NULL,
  `empresa_logo` varchar(255) DEFAULT 'default.png',
  `empresa_estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `empresas`
--

INSERT INTO `empresas` (`empresa_codigo`, `empresa_nit`, `empresa_nombre`, `empresa_direccion`, `empresa_telefono`, `empresa_logo`, `empresa_estado`) VALUES
(1, '7777777', 'bills pos', 'calle prueba 123', '31254778989', 'logo_1_1776734596.png', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `horario_codigo` int(11) NOT NULL,
  `empresa_codigo` int(11) NOT NULL,
  `dia_semana` enum('Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo') NOT NULL,
  `hora_apertura` time DEFAULT '08:00:00',
  `hora_cierre` time DEFAULT '18:00:00',
  `estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`horario_codigo`, `empresa_codigo`, `dia_semana`, `hora_apertura`, `hora_cierre`, `estado`) VALUES
(1, 1, 'Lunes', '08:00:00', '23:00:00', 1),
(2, 1, 'Martes', '08:00:00', '18:00:00', 1),
(3, 1, 'Miércoles', '08:00:00', '18:00:00', 1),
(4, 1, 'Jueves', '08:00:00', '18:00:00', 1),
(5, 1, 'Viernes', '08:00:00', '18:00:00', 0),
(6, 1, 'Sábado', '08:00:00', '18:00:00', 0),
(7, 1, 'Domingo', '08:00:00', '18:00:00', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `producto_codigo` int(11) NOT NULL,
  `empresa_codigo` int(11) NOT NULL,
  `categoria_codigo` int(11) DEFAULT NULL,
  `producto_nombre` varchar(150) NOT NULL,
  `producto_descripcion` text DEFAULT NULL,
  `producto_precio` decimal(10,2) NOT NULL DEFAULT 0.00,
  `producto_stock` int(11) NOT NULL DEFAULT 0,
  `producto_imagen` varchar(255) DEFAULT 'producto_default.png',
  `producto_estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`producto_codigo`, `empresa_codigo`, `categoria_codigo`, `producto_nombre`, `producto_descripcion`, `producto_precio`, `producto_stock`, `producto_imagen`, `producto_estado`) VALUES
(1, 1, 1, 'cerveza', 'lata 330 ml', 5000.00, 1, 'prod_69e6d202082c5.jpg', 1),
(3, 1, 3, 'Papa Criolla', 'Kg', 1500.00, 2, 'producto_default.png', 1),
(4, 1, 4, 'Chocolatina', 'Und', 5000.00, 20, 'producto_default.png', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `rol_codigo` int(11) NOT NULL,
  `rol_nombre` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`rol_codigo`, `rol_nombre`) VALUES
(1, 'Vendedor'),
(2, 'Comprador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `usuario_codigo` int(11) NOT NULL,
  `rol_codigo` int(11) NOT NULL,
  `empresa_codigo` int(11) DEFAULT NULL,
  `usuario_nombre` varchar(45) NOT NULL,
  `usuario_apellido` varchar(45) NOT NULL,
  `usuario_correo` varchar(45) NOT NULL,
  `usuario_pass` varchar(200) NOT NULL,
  `usuario_estado` tinyint(4) NOT NULL DEFAULT 1,
  `userTerms` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`usuario_codigo`, `rol_codigo`, `empresa_codigo`, `usuario_nombre`, `usuario_apellido`, `usuario_correo`, `usuario_pass`, `usuario_estado`, `userTerms`) VALUES
(1, 1, 1, 'diego', 'pinzon', 'diegogonzalezprogramador@gmail.com', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 1, '1'),
(2, 1, NULL, 'juan', 'rey', 'juan@gmail.com', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 1, '1'),
(3, 2, NULL, 'franly', 'palacios', 'franly@gmail.com', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 1, '1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `venta_codigo` int(11) NOT NULL,
  `empresa_codigo` int(11) NOT NULL,
  `usuario_codigo` int(11) NOT NULL,
  `venta_fecha` datetime DEFAULT current_timestamp(),
  `venta_total` decimal(12,2) NOT NULL,
  `venta_metodo_pago` enum('Efectivo','Tarjeta','Transferencia') DEFAULT 'Efectivo',
  `venta_estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_detalles`
--

CREATE TABLE `ventas_detalles` (
  `detalle_codigo` int(11) NOT NULL,
  `venta_codigo` int(11) NOT NULL,
  `producto_codigo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`categoria_codigo`),
  ADD UNIQUE KEY `unique_categoria_empresa` (`empresa_codigo`,`categoria_nombre`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`compra_codigo`),
  ADD KEY `fk_compras_usuario` (`usuario_codigo`),
  ADD KEY `fk_compras_empresa` (`empresa_codigo`);

--
-- Indices de la tabla `compras_detalles`
--
ALTER TABLE `compras_detalles`
  ADD PRIMARY KEY (`detalle_compra_codigo`),
  ADD KEY `fk_detalles_compra` (`compra_codigo`),
  ADD KEY `fk_detalles_producto_compra` (`producto_codigo`);

--
-- Indices de la tabla `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`empresa_codigo`),
  ADD UNIQUE KEY `uk_empresa_nit` (`empresa_nit`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`horario_codigo`),
  ADD UNIQUE KEY `uk_empresa_dia` (`empresa_codigo`,`dia_semana`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`producto_codigo`),
  ADD KEY `fk_productos_empresa` (`empresa_codigo`),
  ADD KEY `fk_productos_categoria` (`categoria_codigo`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`rol_codigo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`usuario_codigo`),
  ADD UNIQUE KEY `usuario_correo` (`usuario_correo`),
  ADD UNIQUE KEY `usuario_correo_2` (`usuario_correo`),
  ADD KEY `fk_usuarios_roles_idx` (`rol_codigo`),
  ADD KEY `fk_usuarios_empresas` (`empresa_codigo`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`venta_codigo`),
  ADD KEY `fk_ventas_empresa` (`empresa_codigo`),
  ADD KEY `fk_ventas_usuario` (`usuario_codigo`);

--
-- Indices de la tabla `ventas_detalles`
--
ALTER TABLE `ventas_detalles`
  ADD PRIMARY KEY (`detalle_codigo`),
  ADD KEY `fk_detalles_venta` (`venta_codigo`),
  ADD KEY `fk_detalles_producto` (`producto_codigo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `categoria_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `compra_codigo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `compras_detalles`
--
ALTER TABLE `compras_detalles`
  MODIFY `detalle_compra_codigo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `empresas`
--
ALTER TABLE `empresas`
  MODIFY `empresa_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `horario_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `producto_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `rol_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `usuario_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `venta_codigo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ventas_detalles`
--
ALTER TABLE `ventas_detalles`
  MODIFY `detalle_codigo` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD CONSTRAINT `fk_categorias_empresa` FOREIGN KEY (`empresa_codigo`) REFERENCES `empresas` (`empresa_codigo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_compras_empresa` FOREIGN KEY (`empresa_codigo`) REFERENCES `empresas` (`empresa_codigo`),
  ADD CONSTRAINT `fk_compras_usuario` FOREIGN KEY (`usuario_codigo`) REFERENCES `usuarios` (`usuario_codigo`);

--
-- Filtros para la tabla `compras_detalles`
--
ALTER TABLE `compras_detalles`
  ADD CONSTRAINT `fk_detalles_compra` FOREIGN KEY (`compra_codigo`) REFERENCES `compras` (`compra_codigo`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detalles_producto_compra` FOREIGN KEY (`producto_codigo`) REFERENCES `productos` (`producto_codigo`);

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `fk_horarios_empresas` FOREIGN KEY (`empresa_codigo`) REFERENCES `empresas` (`empresa_codigo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`categoria_codigo`) REFERENCES `categorias` (`categoria_codigo`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_productos_empresa` FOREIGN KEY (`empresa_codigo`) REFERENCES `empresas` (`empresa_codigo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_empresas` FOREIGN KEY (`empresa_codigo`) REFERENCES `empresas` (`empresa_codigo`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usuarios_roles` FOREIGN KEY (`rol_codigo`) REFERENCES `roles` (`rol_codigo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_ventas_empresa` FOREIGN KEY (`empresa_codigo`) REFERENCES `empresas` (`empresa_codigo`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ventas_usuario` FOREIGN KEY (`usuario_codigo`) REFERENCES `usuarios` (`usuario_codigo`);

--
-- Filtros para la tabla `ventas_detalles`
--
ALTER TABLE `ventas_detalles`
  ADD CONSTRAINT `fk_detalles_producto` FOREIGN KEY (`producto_codigo`) REFERENCES `productos` (`producto_codigo`),
  ADD CONSTRAINT `fk_detalles_venta` FOREIGN KEY (`venta_codigo`) REFERENCES `ventas` (`venta_codigo`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
