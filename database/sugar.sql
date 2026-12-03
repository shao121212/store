-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-12-2026 a las 02:38:09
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
-- Base de datos: `sugar`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bebidas`
--

CREATE TABLE `bebidas` (
  `Bebida` text NOT NULL,
  `Sabor` text NOT NULL,
  `Presentación` text NOT NULL,
  `Tamaño` text NOT NULL,
  `Complemento` text NOT NULL,
  `Accesorio` text NOT NULL,
  `Precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `bebidas`
--

INSERT INTO `bebidas` (`Bebida`, `Sabor`, `Presentación`, `Tamaño`, `Complemento`, `Accesorio`, `Precio`) VALUES
('Frappé', 'Chocolate', 'Vaso', '8*18cm', 'Crema Batida', 'Popote rizado pop-it forma taza', 90),
('Frappé', 'Fresa', 'Vaso', '8*18cm', 'Crema Batida', 'Popote rizado pop-it forma corazón', 90),
('Malteada', 'Vainilla', 'Vaso', '10*20cm', 'Hielo', 'Popote Rallado de color', 70),
('Malteada', 'Chocolate', 'Vaso', '10*20cm', 'Hielo', 'Popote Rallado de color', 70),
('Café Frio', 'Caramelo', 'Vaso', '8*18cm', 'Leche', 'Popote Flexible', 85),
('Chocolate Caliente', 'Chocolate', 'Taza', '10*12cm', 'Malvavisco', 'Porta Vaso', 60),
('Limonada', 'Limón', 'Vaso', '8*18cm', 'Hielo', 'Rebanada de Limón', 30),
('Té Helado', 'Durazno', 'Vaso', '8*18cm', 'Hielo', 'Popote flexible', 50),
('Smoothie', 'Mango', 'Vaso', '8*18cm', 'Fruta', 'Popote Flexible', 100),
('Café', 'Vainilla', 'Taza', '10*12cm', 'Canela', 'Porta vaso', 50);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito_clientes`
--

CREATE TABLE `carrito_clientes` (
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `cantidad` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carrito_clientes`
--

INSERT INTO `carrito_clientes` (`cliente_id`, `producto_id`, `cantidad`) VALUES
(3, '5ca6bc3b18f5211a17e4444c5b6d8a0292de86474ed25015c12e8880f2c94b27', 1),
(3, 'f90dd103e95f9c0faa6369621827b645e69276b2827ad1550907bb9855e5d893', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_clientes`
--

CREATE TABLE `cuentas_clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(254) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cuentas_clientes`
--

INSERT INTO `cuentas_clientes` (`id`, `email`, `username`, `password_hash`, `created_at`) VALUES
(2, 'zuemmyhernandez29.c111@gmail.com', 'zuzu', '$2y$10$uFq0GPnmEok/ynT8C6I4BOIqNY7Ve9iAMWYQC.d0o/iH.bEVQnBoi', '2026-11-03 19:49:35'),
(3, 'yuliethinojosa09@gmail.com', 'yuli', '$2y$10$v.dQK3yp8rcAAeh/ezO0nem1ZASuMyt3XQ2iBZgJKDbajadTIiPwi', '2026-11-09 14:31:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cupcakes`
--

CREATE TABLE `cupcakes` (
  `Sabor pan` text NOT NULL,
  `Diseño` text NOT NULL,
  `Forma` text NOT NULL,
  `Tamaño` text NOT NULL,
  `Relleno` text NOT NULL,
  `Accesorios` text NOT NULL,
  `Precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cupcakes`
--

INSERT INTO `cupcakes` (`Sabor pan`, `Diseño`, `Forma`, `Tamaño`, `Relleno`, `Accesorios`, `Precio`) VALUES
('Vainilla', 'Flores', 'Cupcakes', '7*7cm', 'Fresa', 'Perlas', 450),
('Chocolate', 'Chocolate', 'cupcakes', '7*7cm', 'Chocolate', 'Chispas', 350),
('Ret velvet', 'Corazon', 'Cupcakes', '7*7cm', '', 'Queso crema', 500),
('Limón ', 'Flores', 'Cupcakes', '7*7cm', 'Limon', 'Merengue', 550),
('Fresa', 'Rosa', 'Cupcakes', '7*7cm', 'Fresa', 'Fresa', 400),
('Vainilla', 'Unicornio', 'Cupcakes', '7*7cm', 'Cajeta', 'Azucar', 500),
('Chocolate', 'Cumpleaños ', 'Cupcakes', '7*7cm', 'Queso crema ', 'Confeti', 550),
('Zanahoria', 'Rustico', 'Cupcakes', '7*7cm', 'Cocolate', 'Nueces', 700),
('Coco', 'Tropical', 'Cupcakes', '7*7cm', 'Coco', 'Coco rallado', 600),
('Oreo', 'Decorado', 'Cupcakes', '7*7cm', 'Oreo', 'Galleta oreo', 650);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones_clientes`
--

CREATE TABLE `direcciones_clientes` (
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `nombre_completo` varchar(120) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `direccion_detalle` varchar(255) NOT NULL DEFAULT '',
  `ciudad` varchar(100) NOT NULL,
  `estado` varchar(100) NOT NULL,
  `codigo_postal` varchar(20) NOT NULL,
  `indicaciones` varchar(500) NOT NULL DEFAULT '',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `direcciones_clientes`
--

INSERT INTO `direcciones_clientes` (`cliente_id`, `nombre_completo`, `telefono`, `direccion`, `direccion_detalle`, `ciudad`, `estado`, `codigo_postal`, `indicaciones`, `updated_at`) VALUES
(2, 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', '', '2026-11-04 22:00:07'),
(3, 'yuliet reyes hinojosa de zuemmy', '7831527101', 'rivera del pescador s/n', 'la mata', 'tuxpan', 'veracruz', '1121', 'porton rojo', '2026-11-09 14:35:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `donas`
--

CREATE TABLE `donas` (
  `Sabor Pan` text NOT NULL,
  `Diseño` text NOT NULL,
  `Forma` text NOT NULL,
  `Tamaño` text NOT NULL,
  `Relleno` text NOT NULL,
  `Accesorios` text NOT NULL,
  `Precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `donas`
--

INSERT INTO `donas` (`Sabor Pan`, `Diseño`, `Forma`, `Tamaño`, `Relleno`, `Accesorios`, `Precio`) VALUES
('Chocolate', 'Glaseado', 'Redondo', '9*3cm', 'Chocolate', 'Chispas', 16),
('Vainilla', 'Decorado', 'Redondo', '9*3cm', 'Vainilla', 'Sprinkles', 20),
('Fresa', 'Rosa', 'Redondo', '9*3cm', 'Fresa', 'Chispas', 16),
('Chocolate', 'Rellena', 'Redondo', '9*3cm', 'Crema de chocolate', 'Chocolate', 20),
('Canela', 'Azucarada', 'Redondo', '9*3cm', 'Cajeta', 'Canela', 17),
('Oreo', 'Decorada', 'Redondo', '9*3cm', 'Crema', 'Oreo', 25),
('Limón ', 'Glaseda', 'Redondo', '9*3cm', 'Limón', 'Ralladora', 20),
('Cajeta', 'Rellena', 'Redondo', '9*3cm', 'Cajeta ', 'Canela', 17),
('Coco', 'Decorada', 'Redondo ', '9*3cm', 'Coco', 'Oreo', 20),
('Red velvet', 'decorada', 'Redondo ', '9*3cm', 'Queso crema ', 'Chocolate', 30);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galletas`
--

CREATE TABLE `galletas` (
  `Sabor` text NOT NULL,
  `Diseño` text NOT NULL,
  `Forma` text NOT NULL,
  `Tamaño` text NOT NULL,
  `Relleno` text NOT NULL,
  `Accesorios` text NOT NULL,
  `Precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `galletas`
--

INSERT INTO `galletas` (`Sabor`, `Diseño`, `Forma`, `Tamaño`, `Relleno`, `Accesorios`, `Precio`) VALUES
('Chocolate', 'Decorado', 'Redondo', '8*2cm', 'Chocolate', 'Chispas', 15),
('Vainilla', 'Corazon', 'Corazon', '8*2cm', 'Mermelada', 'Azucar', 10),
('Mantequilla', 'Flor', 'Flor', '8*2cm', 'Sin relleno', 'Glaseadas', 10),
('Chispas', 'Clásico', 'Redondo', '8*2cm', 'Chocolate', 'Chispas', 10),
('Ret velvet ', 'Corazon', 'Corazon', '8*2cm', 'Queso crema', 'Sprinkles', 15),
('Limon', 'Estrella', 'Estrella', '8*2cm', 'Limon ', 'Azucar', 17),
('Avena', 'Rustica', 'Redondo', '8*2cm', 'Sin relleno', 'Pasas', 10),
('Coco', 'Decorado', 'Redondo', '8*2cm', 'Coco', 'Coco rallado', 10),
('Canela', 'Carros', 'Estrella', '8*2cm', 'Canela', 'Azucar', 17),
('Fresa', 'Decorado', 'Corazon', '8*2cm', 'Fresa', 'Chispas', 17);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumos`
--

CREATE TABLE `insumos` (
  `inventario_id` bigint(20) UNSIGNED NOT NULL,
  `Codigo` text NOT NULL,
  `Insumo` text NOT NULL,
  `Capacidad` text NOT NULL,
  `Existencia` text NOT NULL,
  `Minimo` text NOT NULL,
  `Caducidad` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `insumos`
--

INSERT INTO `insumos` (`inventario_id`, `Codigo`, `Insumo`, `Capacidad`, `Existencia`, `Minimo`, `Caducidad`) VALUES
(1, 'PLF-01', 'Leche', '15000 ml', '48', '15', '15/12/2028'),
(2, 'PLF-02', 'Vainilla ', '10000 ml', '24', '7', '06/07/2029'),
(3, 'PLF-03', 'Chocolate liquido', '5000 ml ', '30', '10', '11/12/2028'),
(4, 'PLM-04', 'Hielo', '15000 g', '30', '10', '12/12/2030'),
(5, 'PLM-05', 'Crema batida ', '4000 g', '10', '5', '12/01/2027'),
(6, 'PLM-06', 'Caramelo', '7000 ml', '35', '15', '06/03/2027'),
(7, 'PLM-07', 'Liquido de fresa ', '4000 ml', '20', '5', '10/10/2027'),
(8, 'PLC-08', 'Café', '5000 g', '30', '10', '07/08/2028'),
(9, 'PLL-09', 'Agua ', '80 000 ml', '20', '5', '15/02/2029'),
(10, 'PLT-10', 'Té', '9000 ml', '20', '5', '22/07/2028'),
(11, 'PLCC-11', 'Agua de coco', '500 pz', '16', '3', '13/02/2027'),
(12, 'PLCn-12', 'Canela en polvo', '1000 g', '30', '10', '06/12/2027'),
(13, 'PLF-13', ' Fruta ', '3000 g ', '50', '20', '11/12/2026'),
(14, 'HPP-01', 'Harina para hornear ', '10 000 g', '10', '3', '05/12/27'),
(15, 'HPP-02', 'Mantequilla', '15 000 g', '12', '5', '06/09/2027'),
(16, 'HPP-03', 'Leche condensada ', '5000 ml', '10', '3', '03/02/2027'),
(17, 'HPP-04', 'crema de leche ', '4000 ml', '12', '5', '13/03/2027'),
(18, 'HPP-05', 'Huevo', '850 Pz ', '5', '2', '15/06/2027'),
(19, 'HPP-06', 'Leche evaporada ', '6000 ml ', '30', '9', '04/01/27'),
(20, 'HPP-07', 'Azucar', '20 000 g', '6', '2', '09/07/2027'),
(21, 'HPP-08', 'Queso crema ', '6000 g ', '20', '8', '17/12/2027'),
(22, 'HPP-09', 'Nueces ', '4000 g ', '6', '2', '22/02/2027'),
(23, 'HPP-10', 'Limon', '1000 g ', '50', '15', '24/04/27'),
(24, 'HPP-11', 'Zanahoria ', '2000 g ', '40', '12', '12/12/2027'),
(25, 'HPP-12', 'Chispas de chocolate ', '10 000 g ', '4', '2', '15/01/2027'),
(26, 'HPP-13', 'Frutos rojos ', '4000 g', '5', '2', '31/05/2027'),
(27, 'HPP-13', 'Frutos rojos ', '4000 g', '40', '10', '31/05/2027'),
(28, 'PG-01', 'Avena ', '5000 g ', '6', '2', '12/12/2028'),
(29, 'PG-02', 'Pasas', '3000  g', '10', '2', '12/04/27'),
(30, 'PG-03', 'Cobertura chocolate ', '1000 ml ', '7', '2', '28/02/2027'),
(31, 'PG-04', 'Aceite ', '2000 ml ', '17', '5', '13/09/28'),
(32, 'PG-05', 'Azucar morena ', '10 000 g ', '13', '5', '17/04/2027'),
(33, 'PG-06', 'Aceite en spray ', '350 ml', '20', '5', '14/03/2028'),
(34, 'PG-07', 'Mantequilla sin sal ', '4000 g ', '20', '9', '19/07/2028'),
(35, 'PG-08', 'Mantequilla de mani', '2000 g ', '30', '10', '16/07/2028'),
(36, 'PG-09', 'Levadura ', '4 mg ', '20', '10', '15/05/2028'),
(37, 'PG-10', 'Chispas de galletas ', '10 Pz', '25', '10', '29/05/2028'),
(38, 'PPH-01', 'Azucar glass', '6000 g', '5', '2', '23/07/2028'),
(39, 'PPH-02', 'Sal ', '300 g ', '10', '3', '16/08/2029'),
(40, 'PPH-03', 'crema de avellana ', '900 g ', '7', '2', '16/05/28'),
(41, 'PPH-04', 'Huevo ', '14 Pz ', '12', '3', '12/05/2027'),
(42, 'PPH-05', 'Platano ', '10 000 g ', '6', '2', '13/12/2026'),
(43, 'PPH-06', 'Gas ', '1 tanque ', '10', '5', ''),
(44, 'PC-01', 'Masa para hornear ', '500 Pz ', '29', '10', '12/12/2018'),
(45, 'PC-02', 'Colorante comestible ', '5 Pz ', '30', '10', ''),
(46, 'PC-03', 'Pasas', '3000 g', '20', '5', '12/07/2029'),
(47, 'PC-04', 'Zanahoria rallada ', '5000 g ', '30', '10', '12/12/2026'),
(48, 'PC-05', 'Molde de cupcakes ', '6 Pz ', '30', '10', ''),
(49, 'PP-01', 'Manzana', '5000 g ', '20', '2', '13/04/2026'),
(50, 'PP-02 ', 'Galleta molida ', '5000 g ', '14', '4', '18/02/2027'),
(51, 'PP-03', 'Mermelada de fresa ', '15 000 g', '5', '2', '17/07/2029'),
(52, 'PP-04', 'Mermelada de mango ', '15 000 g ', '6', '2', '15/09/2029'),
(53, 'PP-05', 'Galleta oreo ', '3000 g ', '12', '3', '17/07/2027'),
(54, 'PP-06', 'Café', '4000 g ', '22', '5', '12/05/2028'),
(55, 'PP-07', 'Coco rallado ', '1000 g', '5', '2', '12/01/2027'),
(56, 'PP-08', 'Durazno en almibar ', '12 Pz ', '36', '6', '26/07/2028'),
(57, 'PP-09', 'Crema ', '5000 g', '12 ', '5', '11/10/2028'),
(58, 'PP-10', 'Queso crema ', '10 Pz ', '40', '10', '30/08/2028'),
(273, 'AUTO-F13C7E2F9D75', 'Polvo para hornear', '5000 g', '20', '4', ''),
(274, 'AUTO-5C93243113C0', 'Merengue', '5000 g', '20', '4', ''),
(275, 'AUTO-085167F465C0', 'Cacao en polvo', '5000 g', '20', '4', ''),
(276, 'AUTO-8885BBB86C55', 'Chocolate', '5000 g', '20', '4', ''),
(277, 'AUTO-639165AF643F', 'Café líquido', '5000 ml', '20', '4', ''),
(278, 'AUTO-B767EC5588F0', 'Durazno en almíbar', '5000 g', '20', '4', ''),
(279, 'AUTO-D42B4F69BD39', 'Jugo de fruta', '5000 ml', '20', '4', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumo_consumos`
--

CREATE TABLE `insumo_consumos` (
  `insumo_id` bigint(20) UNSIGNED NOT NULL,
  `remanente` decimal(14,3) NOT NULL DEFAULT 0.000
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `insumo_consumos`
--

INSERT INTO `insumo_consumos` (`insumo_id`, `remanente`) VALUES
(1, 1565.000),
(2, 10.000),
(3, 20.000),
(5, 180.000),
(7, 75.000),
(9, 370.000),
(12, 6.000),
(13, 650.000),
(14, 580.000),
(15, 320.000),
(17, 400.000),
(18, 4.000),
(20, 540.000),
(22, 15.000),
(25, 15.000),
(47, 30.000),
(273, 24.000),
(274, 15.000),
(275, 8.000),
(276, 85.000),
(277, 60.000),
(278, 100.000),
(279, 40.000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `panes`
--

CREATE TABLE `panes` (
  `Sabor pan` text NOT NULL,
  `Diseño` text NOT NULL,
  `Forma` text NOT NULL,
  `Tamaño` text NOT NULL,
  `Relleno` text NOT NULL,
  `Accesorios` text NOT NULL,
  `Precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `panes`
--

INSERT INTO `panes` (`Sabor pan`, `Diseño`, `Forma`, `Tamaño`, `Relleno`, `Accesorios`, `Precio`) VALUES
('Vainilla', 'Clasico', 'Redondo', '15*8cm', 'Crema', 'Azucar', 350),
('Chocolate', 'Trenzado', 'Rectangular', '20*8cm', 'Chocolate', 'Chispas', 900),
('Canela', 'Espiral', 'Redondo', '20*8cm', 'Chocolate', 'Glaceado', 450),
('Nuez', 'Rustico\r\n', 'Ovalado', '18*8cm', 'Nuez', 'Nueces', 500),
('Leche', 'Clasico', 'Cuadrado', '20*10cm', 'Crema', 'Azúcar Glas', 700),
('Coco', 'Clásico', 'Ovalado', '15*7cm', 'Coco', 'Coco Rallado', 470),
('Chocolate', 'Clásico', 'Ovalado', '18*8cm', 'Nutella', 'Chispas', 550),
('Fresa', 'Glaseado', 'Redondo', '15*7cm', 'Fresa', 'Fresas', 500),
('Elote', 'Casero', 'Cuadrado', '20*9cm', 'Sin Relleno', 'Azúcar', 650),
('Platano', 'Rustico', 'Ovalado', '18*8cm', 'Cajeta', 'Nueces', 750);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pasteles`
--

CREATE TABLE `pasteles` (
  `Sabor pan` text NOT NULL,
  `Diseño` text NOT NULL,
  `Forma` text NOT NULL,
  `Tamaño` text NOT NULL,
  `Relleno` text NOT NULL,
  `Accesorio` text NOT NULL,
  `Precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pasteles`
--

INSERT INTO `pasteles` (`Sabor pan`, `Diseño`, `Forma`, `Tamaño`, `Relleno`, `Accesorio`, `Precio`) VALUES
('Vainilla', 'Flores rosas', 'Redondo', '15*10cm', 'Fresa', 'Perlas', 450),
('Chocolate', 'Drip', 'Redondo', '20*12cm', 'Chocolate', 'Fresas', 500),
('Tres leches ', 'Elegante', 'Redondo', '20*12cm', 'Durazno', 'Flores', 600),
('Red velvet', 'Corazones ', 'Corazón ', '15*10cm', 'Frutos rojos', 'Frutos rojos', 700),
('Vainilla', 'Cumpleños', 'Redondo', '20*15cm', 'Queso crema', 'Nueces', 750),
('Chocolate', 'Unicornio', 'Redondo', '20*15cm', 'Durazno', 'Figuras', 750),
('Zanaoria', 'Dinosaurio', 'Redondo', '20*12cm', 'Fresas', 'Velas', 840),
('Limon', 'Rustico', 'Redondo', '20*12cm', 'Chocolate', 'Coronas', 750),
('Vainilla', 'Princesa', 'Redondo', '20*12cm', 'Queso crema', 'Merengue', 850),
('Chocolate', 'Rustico', 'Rectangular', '30*15cm', 'Cajeta', 'Conchitas', 800);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pays`
--

CREATE TABLE `pays` (
  `Sabor pan` text NOT NULL,
  `Diseño` text NOT NULL,
  `Forma` text NOT NULL,
  `Tamaño` text NOT NULL,
  `Relleno` text NOT NULL,
  `Accesorio` text NOT NULL,
  `Precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pays`
--

INSERT INTO `pays` (`Sabor pan`, `Diseño`, `Forma`, `Tamaño`, `Relleno`, `Accesorio`, `Precio`) VALUES
('Limón ', 'Clasico', 'Redondo', '20*6cm', 'Limon ', 'Merengue', 600),
('Manzana', 'Rustico', 'Redondo', '20*6cm', 'Manzana', 'Canela', 700),
('Queso', 'Elegante', 'Redondo', '20*6cm', 'Queso crema', 'Fresas', 550),
('Chocolate', 'Frutal', 'Redondo', '20*6cm', 'Chocolate', 'Chispas', 450),
('Fresa', 'Decorado', 'Redondo', '20*6cm', 'Fresa', 'Fresas', 550),
('Mango', 'Tropical', 'Redondo', '20*6cm', 'Mango', 'Mango', 550),
('Oreo', 'Chocolate', 'Redondo', '20*6cm', 'Oreo', 'Chispas', 650),
('Cajeta', 'Rustico', 'Redondo', '20*6cm', 'Cajeta', 'Nueces', 550),
('Coco', 'Tropical', 'Redondo', '20*6cm', 'Coco', 'Coco rallado ', 600),
('Durazno', 'Frutal', 'Redondo', '20*6cm', 'Durazno', 'Durazno', 650);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetario`
--

CREATE TABLE `recetario` (
  `Receta` text NOT NULL,
  `Liquido` text NOT NULL,
  `Ingrediente 1` text NOT NULL,
  `Ingrediente 2` text NOT NULL,
  `Ingrediente 3` text NOT NULL,
  `Ingrediente 4` text NOT NULL,
  `Ingrediente 5` text NOT NULL,
  `Ingrediente 6` text NOT NULL,
  `Ingrediente 7` text NOT NULL,
  `Ingrediente 8` text NOT NULL,
  `Ingrediente 9` text NOT NULL,
  `Ingrediente 10` text NOT NULL,
  `Ingrediente 11` text NOT NULL,
  `Ingrediente 12` text NOT NULL,
  `Ingrediente 13` text NOT NULL,
  `Ingrediente 14` text NOT NULL,
  `Ingrediente 15` text NOT NULL,
  `Ingrediente 16` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recetario`
--

INSERT INTO `recetario` (`Receta`, `Liquido`, `Ingrediente 1`, `Ingrediente 2`, `Ingrediente 3`, `Ingrediente 4`, `Ingrediente 5`, `Ingrediente 6`, `Ingrediente 7`, `Ingrediente 8`, `Ingrediente 9`, `Ingrediente 10`, `Ingrediente 11`, `Ingrediente 12`, `Ingrediente 13`, `Ingrediente 14`, `Ingrediente 15`, `Ingrediente 16`) VALUES
('Frappé de Chocolate', 'Leche', 'Chocolate Liquido', 'Esencia de Vainilla', 'Crema Batida', 'Hielo', 'Azúcar', 'Chocolate', '', '', '', '', '', '', '', '', '', ''),
('Frappé de Fresa', 'Leche', 'Liquido de Fresa', 'Fresa', 'Hielo', 'Crema Batida', 'Azúcar', '', '', '', '', '', '', '', '', '', '', ''),
('Malteada de Vainilla ', 'Leche', 'Esencia de Vainilla', 'Hielo', 'Crema Batida', 'Azúcar', '', '', '', '', '', '', '', '', '', '', '', ''),
('Malteada de Chocolate', 'Leche', 'Chocolate liquido', 'Chocolate', 'Hielo', 'Crema Batida', 'Azúcar', '', '', '', '', '', '', '', '', '', '', ''),
('Café frio de caramelo', 'Leche', 'Café', 'Caramelo', 'Hielo', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('Chocolate Caliente', 'Leche', 'Chocolate (Tablilla)', 'Malvavisco', 'Canela en polvo', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('Limonada', 'Agua', 'Jugo de limón', 'Hielo', 'Azúcar', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('Té helado de durazno', 'Agua', 'Té', 'Durazno', 'Hielo', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('Smoothie de Mango', 'Leche', 'Mango', 'Hielo', 'Azúcar', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('Café de Vainilla', 'Leche', 'Agua', 'Café', 'Esencia de vainilla', 'Canela en polvo', '', '', '', '', '', '', '', '', '', '', '', ''),
('Pastel de vainilla con relleno de fresa', 'Leche', 'Crema de leche', 'Harina', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Esencia de vainilla', 'Fresa', '', '', '', '', '', '', '', ''),
('Pastel de chocolate', 'Leche', 'Crema de leche', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Fresa', 'Chispas de chocolate', '', '', '', '', '', '', ''),
('Pastel de tres leches con relleno de durazno', 'Leche evaporada', 'Leche condensada', 'Crema de leche', 'Durazno', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Harina', 'Esencia de vainilla', '', '', '', '', '', '', '', ''),
('Pastel Red Velvet con relleno de frutos rojos', 'Leche', 'Crema de leche', 'Harina', 'Cacao en polvo', 'polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Queso crema', 'Frutos rojos', '', '', '', '', '', '', ''),
('Pastel de vainilla (Unicornio) con relleno de durazno', 'Leche', 'Crema de leche', 'Esencia de vainilla', 'Harina', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Durazno', '', '', '', '', '', '', '', ''),
('Pastel de chocolate (Dinosaurios) con relleno de queso crema', 'Leche', 'Crema de leche', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Queso crema', 'Nueces', '', '', '', '', '', '', ''),
('Pastel de zanahoria con relleno de fresa', 'Crema de leche', 'Harina', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Zanahoria', 'Canela en polvo', 'Nueces', 'Fresa', '', '', '', '', '', '', ''),
('Pastel de chocolate(Cumpleaños)', 'Leche', 'Harina', 'Crema de leche', 'Chispas de chocolate', 'Huevo', 'Azúcar', 'Mantequilla', 'Polvo para hornear', 'Cacao en polvo', '', '', '', '', '', '', '', ''),
('Pastel de vainilla(Princesa) con relleno de queso crema', 'Leche', 'Crema de leche', 'Esencia de vainilla', 'Queso crema', 'Huevo', 'Azúcar', 'Mantequilla', 'Polvo para hornear', 'Harina', '', '', '', '', '', '', '', ''),
('Pastel de limón con relleno de cajeta', 'Leche', 'Leche condensada', 'Limón', 'Crema de leche', 'Huevo', 'Azúcar', 'Mantequilla', 'Polvo para hornear', 'Harina', '', '', '', '', '', '', '', ''),
('Pastel moka con relleno de cajeta', 'Leche', 'Leche condensada', 'Crema de leche', 'Café', 'Moka', 'Azúcar', 'Huevo', 'Mantequilla', 'Polvo para hornear', 'Cacao en polvo', 'Harina', '', '', '', '', '', ''),
('Pastel Choco-vainilla Drip con relleno de choco-fresa', 'Leche', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Esencia de vainilla', 'Chocolate', 'Chocolate liquido', 'Fresa', 'Crema de leche', '', '', '', '', ''),
('Pay de limón', 'Leche', 'Harina', 'Crema de leche', 'Merengue ', 'Limón', 'Huevo', 'Azúcar', 'Mantequilla', 'Polvo para hornear', '', '', '', '', '', '', '', ''),
('Pay de manzana ', 'Leche', 'Crema de leche', 'Manzana', 'Canela en polvo', 'Huevo', 'Azúcar', 'Mantequilla', 'Polvo para hornear', 'Harina', '', '', '', '', '', '', '', ''),
('Pay de queso', 'Leche', 'Crema de leche', 'fresa', 'Queso crema', 'Huevo', 'Azúcar', 'Mantequilla', 'Polvo para hornear', 'Harina', '', '', '', '', '', '', '', ''),
('Pay de chocolate', 'Leche', 'Crema de leche', 'chocolate', 'Chispas de chocolate', 'Huevo', 'Azúcar', 'Mantequilla', 'Polvo para hornear', 'Cacao en polvo', 'Harina', '', '', '', '', '', '', ''),
('Pay de fresa', 'Leche', 'Crema de leche', 'Liquido de fresa', 'Huevo', 'Mantequilla', 'Polvo para hornear', 'Harina', 'Fresa', 'Azúcar', '', '', '', '', '', '', '', ''),
('Pay de mango', 'Leche', 'Crema de leche', 'Harina', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Mango', '', '', '', '', '', '', '', '', ''),
('Pay de oreo', 'Leche', 'Crema de leche', 'Chispas de chocolate', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Mantequilla', 'Huevo', 'Galleta oreo', 'Azúcar', '', '', '', '', '', '', ''),
('Pay de cajeta', 'Leche', 'Harina', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Leche condensada', 'Nueces', 'Crema de leche', '', '', '', '', '', '', '', ''),
('Pay de coco', 'Leche', 'crema de leche', 'Esencia de vainilla', 'Coco rallado', 'Huevo', 'Azúcar', 'Mantequilla', 'Polvo para hornear', 'Harina', '', '', '', '', '', '', '', ''),
('Pay de durazno', 'Leche', 'Crema de leche', 'Harina', 'Polvo para hornear', 'Mantequilla', 'Huevo', 'Azúcar', 'Durazno', 'Durazno en almibar', '', '', '', '', '', '', '', ''),
('Pan de vainilla', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', 'Esencia de vainilla', 'Crema de leche', '', '', '', '', '', '', '', ''),
('Pan de chocolate trenzado', 'Leche', 'Cacao en polvo', 'Sal', 'Harina', 'Polvo para hornear', 'Mantequilla', 'Azúcar', 'Huevo', 'Chocolate', 'Chispas de chocolate', '', '', '', '', '', '', ''),
('Pan de canela espiral', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', 'Canela en polvo', 'Azúcar glass', '', '', '', '', '', '', '', ''),
('Pan de nuez', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', 'Nueces', '', '', '', '', '', '', '', '', ''),
('Pan de leche', 'Leche', 'Crema de leche', 'Azúcar glass', 'Harina', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', '', '', '', '', '', '', '', ''),
('Pan de coco', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', 'Coco rallado', '', '', '', '', '', '', '', '', ''),
('Pan de chocolate con relleno de nutella', 'Leche', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', 'Crema de avellana (Nutella)', 'Chispas de chocolate', '', '', '', '', '', '', ''),
('Pan de fresa glaseado', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', 'Fresa', 'Liquido de fresa', 'Azúcar glass', '', '', '', '', '', '', ''),
('Pan de elote', 'Leche', 'Leche condensada', 'Harina', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', 'Elote', '', '', '', '', '', '', '', ''),
('Pan de plátano', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Mantequilla', 'Azúcar', 'Huevo', 'Plátano', 'Nueces', '', '', '', '', '', '', '', ''),
('Dona de chocolate', 'Leche', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Bicarbonato de sodio', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Aceite', 'Azúcar glass', 'Chocolate', 'Chispas de chocolate', 'Chocolate liquido', '', '', ''),
('Dona de vainilla', 'Leche', 'Crema de leche', 'Azúcar glass', 'Sprinkles', 'Aceite', 'Esencia de vainilla', 'Mantequilla', 'Huevo', 'Azúcar', 'Sal', 'Bicarbonato de sodio', 'Polvo para hornear', 'Harina', '', '', '', ''),
('Dona de fresa', 'Leche', 'Chispas de chocolate', 'Colorante comestible', 'Azúcar glass', 'Mermelada de fresa', 'Aceite', 'Esencia de fresa', 'Mantequilla', 'Huevo', 'Azúcar', 'Sal', 'Bicarbonato de sodio', 'Polvo para hornear', 'Harina', '', '', ''),
('Dona de chocolate rellena', 'Leche', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Bicarbonato de sodio', 'Sal', 'Azúcar', 'Huevo', 'Leche', 'Mantequilla', 'Aceite', 'Media crema', 'Chocolate', '', '', '', ''),
('Dona de canela azucarada', 'Leche', 'Aceite', 'Mantequilla', 'Canela en polvo', 'Cajeta', 'Huevo', 'Azúcar', 'Bicarbonato de sodio', 'Sal', 'Polvo para hornear', 'Harina', '', '', '', '', '', ''),
('Dona de oreo', 'Leche', 'Media crema', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Bicarbonato de sodio', 'Sal', 'Azúcar', 'Mantequilla', 'Huevo', 'Aceite', 'Azúcar glass', 'Galleta Oreo', 'Leche evaporada', 'Leche condensada', 'Cocoa', 'Glaseado'),
('Dona de limón', 'Leche', 'Crema de leche', 'Harina', 'Polvo para hornear', 'Bicarbonato de sodio', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Aceite', 'Limón', 'Azúcar glass', '', '', '', '', ''),
('Dona de cajeta', 'Leche', 'Harina', 'Polvo para hornear', 'Bicarbonato de sodio', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Aceite', 'Cajeta', 'Canela en polvo', '', '', '', '', '', ''),
('Dona de coco', 'Leche', 'Harina', 'Polvo para hornear', 'Bicarbonato de sodio', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Aceite', 'Coco rallado', '', '', '', '', '', '', ''),
('Dona Red Velvet', 'Leche', 'Queso crema', 'Harina red velvet', 'Polvo para hornear', 'Bicarbonato de sodio', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Aceite', 'Leche evaporada', 'Azúcar glass', 'Chocolate blanco', '', '', '', ''),
('Galleta de chocolate decorada', 'Leche', 'Mantequilla', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Chocolate', 'Chispas de chocolate', 'Cobertura de chocolate', '', '', '', '', '', ''),
('Galleta de vainilla', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Esencia de vainilla', 'Aceite en spray', 'Azúcar glass', '', '', '', '', '', '', ''),
('Galleta de mantequilla', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Aceite en spray', 'Mermelada de fresa', '', '', '', '', '', '', '', ''),
('Galleta clásica con chispas', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Aceite en spray', 'Mermelada de fresa', '', '', '', '', '', '', '', ''),
('Galleta Red Velvet', 'Leche', 'Harina red velvet', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Esencia de fresa', 'Queso crema', 'Sprinkles', '', '', '', '', '', '', ''),
('Galleta de limón ', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Limón ', 'Azúcar glass', '', '', '', '', '', '', '', ''),
('Galleta de avena', 'Leche', 'Aceite de coco', 'Harina', 'Avena', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', '', '', '', '', '', '', '', ''),
('Galleta de Coco', 'Leche', 'Esencia de vainilla', 'Coco rallado', 'Mantequilla', 'Huevo', 'Azúcar', 'Sal', 'Polvo para hornear', 'Harina', '', '', '', '', '', '', '', ''),
('Galleta de canela', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Canela en polvo', 'Azúcar glass', '', '', '', '', '', '', '', ''),
('Galleta de fresa decorada', 'Leche', 'Harina', 'Polvo para hornear', 'Sal', 'Azúcar', 'Huevo', 'Mantequilla', 'Mermelada de fresa', 'Liquido de fresa', 'Chispas de chocolate', '', '', '', '', '', '', ''),
('Cupcake de vainilla con relleno de fresa', 'Leche', 'Harina', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'Esencia de vainilla', 'Mermelada de fresa', 'Perlas decorativas', '', '', '', '', '', '', '', ''),
('Cupcake de chocolate', 'Leche', 'Harina', 'Cacao', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'Chocolate', 'chispas de chocolate', 'Chocolate liquido', '', '', '', '', '', '', ''),
('Cupcake Red Velvet con relleno de queso crema', 'Leche', 'Harina Red velvet', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'Queso crema', 'Sprinkles', '', '', '', '', '', '', '', '', ''),
('Cupcake de limón', 'Leche', 'Harina', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'limón', 'Merengue', '', '', '', '', '', '', '', '', ''),
('Cupcake de fresa', 'Leche', 'Harina', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'Esencia de fresa', 'Liquido de fresa', 'Mermelada de fresa', 'Fresas naturales', '', '', '', '', '', '', ''),
('Cupcake de vainilla (Unicornio) con relleno de cajeta', 'Leche', 'Harina', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'Vainilla', 'Cajeta', 'Fondant comestible', 'Azúcar glass', '', '', '', '', '', '', ''),
('Cupcake de chocolate (Cumpleaños) con relleno de queso crema', 'Leche', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'Queso crema', 'Confeti comestible (fondant)', '', '', '', '', '', '', '', ''),
('Cupcake de zanahoria', 'Leche', 'Harina', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'Zanahoria rallada', 'Canela en polvo', 'Nueces', '', '', '', '', '', '', '', ''),
('Cupcake de coco tropical', 'Leche', 'Harina', 'Polvo para hornear ', 'Azúcar', 'Huevo', 'Mantequilla', 'Coco rallado', '', '', '', '', '', '', '', '', '', ''),
('Cupcake de oreo decorado', 'Leche', 'Harina', 'Cacao en polvo', 'Polvo para hornear', 'Azúcar', 'Huevo', 'Mantequilla', 'Galleta oreo', '', '', '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `total` decimal(12,2) UNSIGNED NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `metodo_pago` varchar(20) DEFAULT NULL,
  `estado_pago` varchar(20) NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `total`, `fecha`, `metodo_pago`, `estado_pago`) VALUES
(2, 90.00, '2026-10-25 21:41:45', NULL, 'pendiente'),
(3, 140.00, '2026-10-25 22:09:47', NULL, 'pendiente'),
(4, 110.00, '2026-10-25 22:53:59', NULL, 'pendiente'),
(5, 140.00, '2026-10-26 13:35:11', NULL, 'pendiente'),
(6, 32215.00, '2026-11-03 16:35:34', NULL, 'pendiente'),
(7, 1184238.00, '2026-11-03 16:49:43', NULL, 'pendiente'),
(8, 140.00, '2026-11-04 21:17:30', 'tarjeta', 'pendiente'),
(9, 70.00, '2026-11-04 21:26:11', 'tarjeta', 'pendiente'),
(10, 70.00, '2026-11-04 21:34:01', 'tarjeta', 'pendiente'),
(11, 70.00, '2026-11-04 21:40:10', 'tarjeta', 'pendiente'),
(12, 70.00, '2026-11-04 21:48:14', 'transferencia', 'pendiente'),
(13, 70.00, '2026-11-04 21:50:11', 'oxxo', 'pendiente'),
(14, 160.00, '2026-11-04 21:58:05', 'transferencia', 'pendiente'),
(15, 580.00, '2026-11-04 22:00:07', 'oxxo', 'pendiente'),
(16, 140.00, '2026-11-04 22:01:27', 'tarjeta', 'pendiente'),
(17, 70.00, '2026-11-09 13:47:32', 'tarjeta', 'pendiente'),
(18, 640.00, '2026-11-09 14:35:32', 'oxxo', 'pendiente'),
(19, 90.00, '2026-11-10 13:33:00', 'oxxo', 'pendiente'),
(20, 1090.00, '2026-11-19 21:04:16', 'transferencia', 'pendiente'),
(21, 180.00, '2026-11-19 21:59:34', 'efectivo', 'pendiente'),
(22, 90.00, '2026-11-19 21:59:49', 'efectivo', 'pendiente'),
(23, 90.00, '2026-11-19 22:00:05', 'oxxo', 'pendiente'),
(24, 90.00, '2026-11-22 18:29:47', 'efectivo', 'pendiente'),
(25, 710.00, '2026-11-23 14:13:02', 'tarjeta', 'pendiente'),
(26, 730.00, '2026-11-23 14:30:18', 'efectivo', 'pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_detalles`
--

CREATE TABLE `venta_detalles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `categoria` varchar(60) NOT NULL,
  `producto` varchar(120) NOT NULL,
  `descripcion` text NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_unitario` decimal(10,2) UNSIGNED NOT NULL,
  `subtotal` decimal(12,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `venta_detalles`
--

INSERT INTO `venta_detalles` (`id`, `venta_id`, `categoria`, `producto`, `descripcion`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(2, 2, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(3, 3, 'Bebidas', 'Malteada', 'Chocolate · Vaso · 10*20cm · Hielo · Popote Rallado de color', 2, 70.00, 140.00),
(4, 4, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(5, 4, 'Galletas', 'Galleta', 'Mantequilla · Flor · Flor · 8*2cm · Sin relleno · Glaseadas', 2, 10.00, 20.00),
(6, 5, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 2, 70.00, 140.00),
(7, 6, 'Pays', 'Pay', 'Queso · Elegante · Redondo · 20*6cm · Queso crema · Fresas', 33, 550.00, 18150.00),
(8, 6, 'Pays', 'Pay', 'Limón · Clasico · Redondo · 20*6cm · Limon · Merengue', 5, 600.00, 3000.00),
(9, 6, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 10, 90.00, 900.00),
(10, 6, 'Galletas', 'Galleta', 'Vainilla · Corazon · Corazon · 8*2cm · Mermelada · Azucar', 6, 10.00, 60.00),
(11, 6, 'Donas', 'Dona', 'Oreo · Decorada · Redondo · 9*3cm · Crema · Oreo', 7, 25.00, 175.00),
(12, 6, 'Donas', 'Dona', 'Limón · Glaseda · Redondo · 9*3cm · Limón · Ralladora', 1, 20.00, 20.00),
(13, 6, 'Donas', 'Dona', 'Chocolate · Rellena · Redondo · 9*3cm · Crema de chocolate · Chocolate', 3, 20.00, 60.00),
(14, 6, 'Cupcakes', 'Cupcake', 'Fresa · Rosa · Cupcakes · 7*7cm · Fresa · Fresa', 8, 400.00, 3200.00),
(15, 6, 'Cupcakes', 'Cupcake', 'Ret velvet · Corazon · Cupcakes · 7*7cm · Queso crema', 4, 500.00, 2000.00),
(16, 6, 'Cupcakes', 'Cupcake', 'Oreo · Decorado · Cupcakes · 7*7cm · Oreo · Galleta oreo', 5, 650.00, 3250.00),
(17, 6, 'Cupcakes', 'Cupcake', 'Zanahoria · Rustico · Cupcakes · 7*7cm · Cocolate · Nueces', 2, 700.00, 1400.00),
(18, 7, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 99, 70.00, 6930.00),
(19, 7, 'Bebidas', 'Malteada', 'Chocolate · Vaso · 10*20cm · Hielo · Popote Rallado de color', 99, 70.00, 6930.00),
(20, 7, 'Bebidas', 'Frappé', 'Chocolate · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma taza', 99, 90.00, 8910.00),
(21, 7, 'Galletas', 'Galleta', 'Fresa · Decorado · Corazon · 8*2cm · Fresa · Chispas', 99, 17.00, 1683.00),
(22, 7, 'Galletas', 'Galleta', 'Ret velvet · Corazon · Corazon · 8*2cm · Queso crema · Sprinkles', 99, 15.00, 1485.00),
(23, 7, 'Galletas', 'Galleta', 'Chispas · Clásico · Redondo · 8*2cm · Chocolate · Chispas', 99, 10.00, 990.00),
(24, 7, 'Pasteles', 'Pastel', 'Red velvet · Corazones · Corazón · 15*10cm · Frutos rojos · Frutos rojos', 99, 700.00, 69300.00),
(25, 7, 'Pasteles', 'Pastel', 'Chocolate · Rustico · Rectangular · 30*15cm · Cajeta · Conchitas', 99, 800.00, 79200.00),
(26, 7, 'Pasteles', 'Pastel', 'Zanaoria · Dinosaurio · Redondo · 20*12cm · Fresas · Velas', 99, 840.00, 83160.00),
(27, 7, 'Pasteles', 'Pastel', 'Vainilla · Princesa · Redondo · 20*12cm · Queso crema · Merengue', 99, 850.00, 84150.00),
(28, 7, 'Cupcakes', 'Cupcake', 'Zanahoria · Rustico · Cupcakes · 7*7cm · Cocolate · Nueces', 99, 700.00, 69300.00),
(29, 7, 'Cupcakes', 'Cupcake', 'Oreo · Decorado · Cupcakes · 7*7cm · Oreo · Galleta oreo', 99, 650.00, 64350.00),
(30, 7, 'Cupcakes', 'Cupcake', 'Coco · Tropical · Cupcakes · 7*7cm · Coco · Coco rallado', 99, 600.00, 59400.00),
(31, 7, 'Cupcakes', 'Cupcake', 'Chocolate · Cumpleaños · Cupcakes · 7*7cm · Queso crema · Confeti', 99, 550.00, 54450.00),
(32, 7, 'Pasteles', 'Pastel', 'Vainilla · Flores rosas · Redondo · 15*10cm · Fresa · Perlas', 99, 450.00, 44550.00),
(33, 7, 'Pasteles', 'Pastel', 'Chocolate · Drip · Redondo · 20*12cm · Chocolate · Fresas', 99, 500.00, 49500.00),
(34, 7, 'Pasteles', 'Pastel', 'Chocolate · Unicornio · Redondo · 20*15cm · Durazno · Figuras', 99, 750.00, 74250.00),
(35, 7, 'Pasteles', 'Pastel', 'Limon · Rustico · Redondo · 20*12cm · Chocolate · Coronas', 99, 750.00, 74250.00),
(36, 7, 'Pays', 'Pay', 'Durazno · Frutal · Redondo · 20*6cm · Durazno · Durazno', 99, 650.00, 64350.00),
(37, 7, 'Pays', 'Pay', 'Mango · Tropical · Redondo · 20*6cm · Mango · Mango', 99, 550.00, 54450.00),
(38, 7, 'Pays', 'Pay', 'Oreo · Chocolate · Redondo · 20*6cm · Oreo · Chispas', 99, 650.00, 64350.00),
(39, 7, 'Pays', 'Pay', 'Cajeta · Rustico · Redondo · 20*6cm · Cajeta · Nueces', 99, 550.00, 54450.00),
(40, 7, 'Pays', 'Pay', 'Fresa · Decorado · Redondo · 20*6cm · Fresa · Fresas', 99, 550.00, 54450.00),
(41, 7, 'Pays', 'Pay', 'Coco · Tropical · Redondo · 20*6cm · Coco · Coco rallado', 99, 600.00, 59400.00),
(42, 8, 'Bebidas', 'Malteada', 'Chocolate · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(43, 8, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(44, 9, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(45, 10, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(46, 11, 'Bebidas', 'Malteada', 'Chocolate · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(47, 12, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(48, 13, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(49, 14, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(50, 14, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(51, 15, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(52, 15, 'Bebidas', 'Malteada', 'Chocolate · Vaso · 10*20cm · Hielo · Popote Rallado de color', 4, 70.00, 280.00),
(53, 15, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 3, 70.00, 210.00),
(54, 16, 'Bebidas', 'Malteada', 'Chocolate · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(55, 16, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(56, 17, 'Bebidas', 'Malteada', 'Vainilla · Vaso · 10*20cm · Hielo · Popote Rallado de color', 1, 70.00, 70.00),
(57, 18, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(58, 18, 'Pays', 'Pay', 'Queso · Elegante · Redondo · 20*6cm · Queso crema · Fresas', 1, 550.00, 550.00),
(59, 19, 'Bebidas', 'Frappé', 'Chocolate · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma taza', 1, 90.00, 90.00),
(60, 20, 'Pays', 'Pay', 'Limón · Clasico · Redondo · 20*6cm · Limon · Merengue', 1, 600.00, 600.00),
(61, 20, 'Cupcakes', 'Cupcake', 'Chocolate · Chocolate · cupcakes · 7*7cm · Chocolate · Chispas', 1, 350.00, 350.00),
(62, 20, 'Bebidas', 'Café', 'Vainilla · Taza · 10*12cm · Canela · Porta vaso', 1, 50.00, 50.00),
(63, 20, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(64, 21, 'Bebidas', 'Frappé', 'Chocolate · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma taza', 1, 90.00, 90.00),
(65, 21, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(66, 22, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(67, 23, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(68, 24, 'Bebidas', 'Frappé', 'Fresa · Vaso · 8*18cm · Crema Batida · Popote rizado pop-it forma corazón', 1, 90.00, 90.00),
(69, 25, 'Bebidas', 'Chocolate Caliente', 'Chocolate · Taza · 10*12cm · Malvavisco · Porta Vaso', 1, 60.00, 60.00),
(70, 25, 'Pays', 'Pay', 'Durazno · Frutal · Redondo · 20*6cm · Durazno · Durazno', 1, 650.00, 650.00),
(71, 26, 'Cupcakes', 'Cupcake', 'Zanahoria · Rustico · Cupcakes · 7*7cm · Cocolate · Nueces', 1, 700.00, 700.00),
(72, 26, 'Bebidas', 'Limonada', 'Limón · Vaso · 8*18cm · Hielo · Rebanada de Limón', 1, 30.00, 30.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_envios`
--

CREATE TABLE `venta_envios` (
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `correo` varchar(254) NOT NULL,
  `nombre_completo` varchar(120) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `direccion_detalle` varchar(255) NOT NULL DEFAULT '',
  `ciudad` varchar(100) NOT NULL,
  `estado` varchar(100) NOT NULL,
  `codigo_postal` varchar(20) NOT NULL,
  `indicaciones` varchar(500) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `venta_envios`
--

INSERT INTO `venta_envios` (`venta_id`, `correo`, `nombre_completo`, `telefono`, `direccion`, `direccion_detalle`, `ciudad`, `estado`, `codigo_postal`, `indicaciones`) VALUES
(8, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', '1235134514314361', 'sdovnasjdvn', 'kjshkjsdchkjsdnj', 'jdsvnasijd', 'jscnhsjh', ''),
(9, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', 'wfdgsdgasd', 'dsgadasgd', 'dgasdgdsfg', 'adfgadfh', 'afhadfhh', ''),
(10, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', ''),
(11, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', ''),
(12, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', ''),
(13, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', ''),
(14, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', ''),
(15, 'zuemmyhernandez29.c111@gmail.com', 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', ''),
(16, 'zuemmyhernandez29.c111@gmail.com', 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', ''),
(17, 'yuliethinojosa09@gmail.com', 'juliet', '78315271012', 'rivera del pescador s/n', 'La mata lona de verduleria', 'tuxpan', 'veracruz', '7767', 'porton rojo'),
(18, 'yuliethinojosa09@gmail.com', 'yuliet reyes hinojosa de zuemmy', '7831527101', 'rivera del pescador s/n', 'la mata', 'tuxpan', 'veracruz', '1121', 'porton rojo'),
(19, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', 'rivera del pescador s/n', 'la mata', 'tuxpan', 'veracruz', '23432', ''),
(20, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', 'rivera del pescador s/n', 'la mata', 'tuxpan', 'veracruz', '23432', ''),
(23, 'zuemmyhernandez29.c111@gmail.com', 'Zuzu', '7838312019', '1235134514314361', '1436352', '23523523', '2355323423', '23432', ''),
(25, 'zuemmy015@gmail.com', 'Zuzu', '7838312019', 'rivera del pescador s/n', 'la mata', 'tuxpan', 'veracruz', '23432', 'en el cetis 111');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito_clientes`
--
ALTER TABLE `carrito_clientes`
  ADD PRIMARY KEY (`cliente_id`,`producto_id`);

--
-- Indices de la tabla `cuentas_clientes`
--
ALTER TABLE `cuentas_clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cuentas_clientes_email` (`email`),
  ADD UNIQUE KEY `uq_cuentas_clientes_username` (`username`);

--
-- Indices de la tabla `direcciones_clientes`
--
ALTER TABLE `direcciones_clientes`
  ADD PRIMARY KEY (`cliente_id`);

--
-- Indices de la tabla `insumos`
--
ALTER TABLE `insumos`
  ADD UNIQUE KEY `inventario_id` (`inventario_id`);

--
-- Indices de la tabla `insumo_consumos`
--
ALTER TABLE `insumo_consumos`
  ADD PRIMARY KEY (`insumo_id`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `venta_detalles`
--
ALTER TABLE `venta_detalles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_venta_detalles_venta_id` (`venta_id`);

--
-- Indices de la tabla `venta_envios`
--
ALTER TABLE `venta_envios`
  ADD PRIMARY KEY (`venta_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cuentas_clientes`
--
ALTER TABLE `cuentas_clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `insumos`
--
ALTER TABLE `insumos`
  MODIFY `inventario_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=280;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `venta_detalles`
--
ALTER TABLE `venta_detalles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito_clientes`
--
ALTER TABLE `carrito_clientes`
  ADD CONSTRAINT `fk_carrito_clientes_cuenta` FOREIGN KEY (`cliente_id`) REFERENCES `cuentas_clientes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `direcciones_clientes`
--
ALTER TABLE `direcciones_clientes`
  ADD CONSTRAINT `fk_direcciones_clientes_cuenta` FOREIGN KEY (`cliente_id`) REFERENCES `cuentas_clientes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `insumo_consumos`
--
ALTER TABLE `insumo_consumos`
  ADD CONSTRAINT `fk_insumo_consumos_insumo` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`inventario_id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `venta_detalles`
--
ALTER TABLE `venta_detalles`
  ADD CONSTRAINT `fk_venta_detalles_venta` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `venta_envios`
--
ALTER TABLE `venta_envios`
  ADD CONSTRAINT `fk_venta_envios_venta` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
