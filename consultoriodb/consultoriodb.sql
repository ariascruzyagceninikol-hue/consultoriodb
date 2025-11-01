-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-11-2025 a las 19:46:37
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
-- Base de datos: `consultoriodb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `odontologo_id` int(11) DEFAULT NULL,
  `tratamiento_id` int(11) DEFAULT NULL,
  `fecha` datetime NOT NULL,
  `duracion_min` int(11) DEFAULT 30,
  `estado` enum('pendiente','confirmado','cancelado','atendido') DEFAULT 'pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `notas` text DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `paciente_id`, `odontologo_id`, `tratamiento_id`, `fecha`, `duracion_min`, `estado`, `created_at`, `notas`, `updated_at`) VALUES
(3, 2, NULL, 3, '2025-10-24 03:00:00', 30, 'confirmado', '2025-10-24 02:55:12', 'testTT', '2025-10-29 01:36:42'),
(6, 2, NULL, 6, '2025-09-30 00:00:00', 60, 'pendiente', '2025-10-31 12:35:39', NULL, NULL),
(8, 4, NULL, 4, '2025-10-29 00:00:00', 60, '', '2025-11-01 15:06:35', NULL, NULL),
(9, 2, NULL, 6, '2025-10-29 00:00:00', 60, 'pendiente', '2025-11-01 15:06:46', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `documento` varchar(50) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sexo` varchar(20) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono_movil` varchar(50) DEFAULT NULL,
  `telefono_fijo` varchar(50) DEFAULT NULL,
  `ocupacion` varchar(150) DEFAULT NULL,
  `contacto_nombre` varchar(150) DEFAULT NULL,
  `contacto_telefono` varchar(50) DEFAULT NULL,
  `motivo_consulta` varchar(255) DEFAULT NULL,
  `fecha_ultima_visita` datetime DEFAULT NULL,
  `antecedentes_dentales` text DEFAULT NULL,
  `habitos_higiene` text DEFAULT NULL,
  `habitos_nocivos` text DEFAULT NULL,
  `estado_salud_general` text DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `enfermedades` text DEFAULT NULL,
  `medicamentos` text DEFAULT NULL,
  `embarazo` enum('no','si','desconocido') DEFAULT 'no',
  `seguro` text DEFAULT NULL,
  `odontograma` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `nombre`, `documento`, `telefono`, `email`, `fecha_nacimiento`, `created_at`, `sexo`, `direccion`, `telefono_movil`, `telefono_fijo`, `ocupacion`, `contacto_nombre`, `contacto_telefono`, `motivo_consulta`, `fecha_ultima_visita`, `antecedentes_dentales`, `habitos_higiene`, `habitos_nocivos`, `estado_salud_general`, `alergias`, `enfermedades`, `medicamentos`, `embarazo`, `seguro`, `odontograma`) VALUES
(2, 'NIXON GARCIA', '31395897', '04124898715', 'NIXON@GMAIL.COM', '2006-02-27', '2025-10-23 06:11:35', 'M', 'MORON', '04124898715', '', 'ESTUDIANTE', '', '', 'CHEQUEO', '0000-00-00 00:00:00', 'NO', 'CEPILLADO COMUN', 'NINGUNO', 'BN', 'NO', 'NOO', 'NO', 'si', 'ALTAMIRA, S.A', ''),
(4, 'juan perez', '31395897', '04124898715', 'juan@perez.com', '2025-11-21', '2025-11-01 15:06:06', 'M', 'puerto cabello', '04124898715', '', 'trabajador', '', '', '', '2025-11-15 00:00:00', '', '', '', '', '', '', '', 'no', '', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `presupuesto_id` int(11) DEFAULT NULL,
  `paciente_id` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo` varchar(50) DEFAULT NULL,
  `fecha_pago` datetime DEFAULT current_timestamp(),
  `cita_id` int(11) DEFAULT NULL,
  `tratamiento_id` int(11) DEFAULT NULL,
  `is_insurance` tinyint(1) DEFAULT 0,
  `insurance_company` varchar(255) DEFAULT NULL,
  `comprobante_tipo` varchar(50) DEFAULT NULL,
  `comprobante_num` varchar(100) DEFAULT NULL,
  `comprobante_text` text DEFAULT NULL,
  `nota` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `presupuesto_id`, `paciente_id`, `monto`, `metodo`, `fecha_pago`, `cita_id`, `tratamiento_id`, `is_insurance`, `insurance_company`, `comprobante_tipo`, `comprobante_num`, `comprobante_text`, `nota`) VALUES
(2, NULL, 2, 300.00, 'efectivo', '2025-10-28 23:18:00', 3, NULL, 1, 'VENCOL CA', 'recibo', 'RC-20251029-000002', 'Recibo de pago\nRecibo Nº: RC-20251029-000002\nFecha: 2025-10-29 04:18:16\nPaciente: \nMonto: 300,00\nCompañía de seguro: VENCOL CA\nRelacionado a: Cita ID 3', NULL),
(4, NULL, 4, 180.00, 'transferencia', '2025-11-01 11:08:00', 8, 6, 1, 'seguros puerba', 'recibo', 'RC-20251101-000004', 'Recibo de pago\nRecibo Nº: RC-20251101-000004\nFecha: 2025-11-01 16:08:19\nPaciente: juan perez\nMonto: 180,00\nCompañía de seguro: seguros puerba\nRelacionado a: Tratamiento ID 6', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuestos`
--

CREATE TABLE `presupuestos` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `total` decimal(10,2) DEFAULT 0.00,
  `estado` enum('emitido','aceptado','rechazado') DEFAULT 'emitido',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `presupuestos`
--

INSERT INTO `presupuestos` (`id`, `paciente_id`, `total`, `estado`, `created_at`) VALUES
(2, 2, 258.00, '', '2025-10-29 00:17:47'),
(3, 2, 500.00, '', '2025-10-29 01:37:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuesto_items`
--

CREATE TABLE `presupuesto_items` (
  `id` int(11) NOT NULL,
  `presupuesto_id` int(11) NOT NULL,
  `tratamiento_id` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT 1,
  `precio_unitario` decimal(10,2) DEFAULT 0.00,
  `subtotal` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `presupuesto_items`
--

INSERT INTO `presupuesto_items` (`id`, `presupuesto_id`, `tratamiento_id`, `cantidad`, `precio_unitario`, `subtotal`, `created_at`) VALUES
(1, 3, 5, 1, 500.00, 500.00, '2025-10-29 01:37:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tratamientos`
--

CREATE TABLE `tratamientos` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `precio` decimal(10,2) DEFAULT 0.00,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tratamientos`
--

INSERT INTO `tratamientos` (`id`, `codigo`, `nombre`, `precio`, `descripcion`, `created_at`, `updated_at`) VALUES
(2, NULL, 'Limpieza dental', 25.00, 'Limpieza profesional: eliminación de sarro y pulido.', '2025-10-24 03:07:01', NULL),
(3, NULL, 'Obturación (Empaste)', 40.00, 'Restauración de cavidad con material compuesto.', '2025-10-24 03:07:01', NULL),
(4, NULL, 'Endodoncia (Tratamiento de conducto)', 120.00, 'Tratamiento de conducto para salvar el diente.', '2025-10-24 03:07:01', NULL),
(5, NULL, 'Extracción simple', 35.00, 'Extracción de diente que no requiere cirugía compleja.', '2025-10-24 03:07:01', NULL),
(6, NULL, 'Blanqueamiento dental', 150.00, 'Blanqueamiento en consultorio con control profesional.', '2025-10-24 03:07:01', NULL),
(7, NULL, 'extraccion', 1000.00, '', '2025-11-01 15:07:30', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tratamientos_realizados`
--

CREATE TABLE `tratamientos_realizados` (
  `id` int(11) NOT NULL,
  `tratamiento_id` int(11) NOT NULL,
  `paciente_id` int(11) DEFAULT NULL,
  `cita_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) DEFAULT '',
  `password` varchar(255) NOT NULL,
  `role` enum('admin','recepcionista','odontologo','developer') DEFAULT 'recepcionista',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `nombre`, `apellido`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'Nixon', 'developer', '$2y$10$LQoymV4/nRzJOQFbeZZ9SOYZzCdQYc1koA.JXH3abzq4IH183Q1VK', 'developer', '2025-10-23 03:19:05'),
(2, 'recep', 'recepcionista', 'test', '$2y$10$yLVk5AqWuA8xI3t2SInKB.b0eIIr18mvDyiDh4AWDlmoi4prFIYwi', 'recepcionista', '2025-10-29 04:22:53');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `idx_citas_tratamiento` (`tratamiento_id`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `presupuesto_id` (`presupuesto_id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `cita_id` (`cita_id`),
  ADD KEY `tratamiento_id` (`tratamiento_id`);

--
-- Indices de la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Indices de la tabla `presupuesto_items`
--
ALTER TABLE `presupuesto_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `presupuesto_id` (`presupuesto_id`),
  ADD KEY `tratamiento_id` (`tratamiento_id`);

--
-- Indices de la tabla `tratamientos`
--
ALTER TABLE `tratamientos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tratamientos_realizados`
--
ALTER TABLE `tratamientos_realizados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tratamiento_id` (`tratamiento_id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `cita_id` (`cita_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `presupuesto_items`
--
ALTER TABLE `presupuesto_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tratamientos`
--
ALTER TABLE `tratamientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tratamientos_realizados`
--
ALTER TABLE `tratamientos_realizados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_citas_tratamiento` FOREIGN KEY (`tratamiento_id`) REFERENCES `tratamientos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuestos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pagos_ibfk_2` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pagos_ibfk_3` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pagos_ibfk_4` FOREIGN KEY (`tratamiento_id`) REFERENCES `tratamientos` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  ADD CONSTRAINT `presupuestos_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `presupuesto_items`
--
ALTER TABLE `presupuesto_items`
  ADD CONSTRAINT `presupuesto_items_ibfk_1` FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuestos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `presupuesto_items_ibfk_2` FOREIGN KEY (`tratamiento_id`) REFERENCES `tratamientos` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `tratamientos_realizados`
--
ALTER TABLE `tratamientos_realizados`
  ADD CONSTRAINT `tratamientos_realizados_ibfk_1` FOREIGN KEY (`tratamiento_id`) REFERENCES `tratamientos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tratamientos_realizados_ibfk_2` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tratamientos_realizados_ibfk_3` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
