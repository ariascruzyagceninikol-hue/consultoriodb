-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-10-2025 a las 05:09:44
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

INSERT INTO `citas` (`id`, `paciente_id`, `odontologo_id`, `fecha`, `duracion_min`, `estado`, `created_at`, `notas`, `updated_at`) VALUES
(3, 2, NULL, '2025-10-24 03:00:00', 30, 'pendiente', '2025-10-24 02:55:12', NULL, NULL);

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
(2, 'NIXON GARCIA', '31395897', '04124898715', 'NIXON@GMAIL.COM', '2006-02-27', '2025-10-23 06:11:35', 'M', 'MORON', '04124898715', '', 'ESTUDIANTE', '', '', 'CHEQUEO', '0000-00-00 00:00:00', 'NO', 'CEPILLADO COMUN', 'NINGUNO', 'BN', 'NO', 'NOO', 'NO', 'si', 'ALTAMIRA, S.A', '');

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
  `odontologo_id` int(11) DEFAULT NULL    -- nuevo: vínculo al odontólogo que recibió/gestiona el pago
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuestos`
--

CREATE TABLE `presupuestos` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `total` decimal(10,2) DEFAULT 0.00,
  `estado` enum('emitido','aceptado','rechazado') DEFAULT 'emitido',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `odontologo_id` int(11) DEFAULT NULL   -- nuevo: odontólogo que genera/elabora el presupuesto
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tratamientos`
--

INSERT INTO `tratamientos` (`id`, `codigo`, `nombre`, `precio`, `descripcion`, `created_at`) VALUES
(1, NULL, 'Blanqueamiento', 30.00, '', '2025-10-24 03:01:45'),
(2, NULL, 'Limpieza dental', 25.00, 'Limpieza profesional: eliminación de sarro y pulido.', '2025-10-24 03:07:01'),
(3, NULL, 'Obturación (Empaste)', 40.00, 'Restauración de cavidad con material compuesto.', '2025-10-24 03:07:01'),
(4, NULL, 'Endodoncia (Tratamiento de conducto)', 120.00, 'Tratamiento de conducto para salvar el diente.', '2025-10-24 03:07:01'),
(5, NULL, 'Extracción simple', 35.00, 'Extracción de diente que no requiere cirugía compleja.', '2025-10-24 03:07:01'),
(6, NULL, 'Blanqueamiento dental', 150.00, 'Blanqueamiento en consultorio con control profesional.', '2025-10-24 03:07:01');

-- --------------------------------------------------------

--
-- Nueva estructura de tabla para la tabla `odontologos`
--

CREATE TABLE `odontologos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `apellido` varchar(150) DEFAULT '',
  `licencia` varchar(100) DEFAULT NULL,
  `especialidad` varchar(150) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` enum('si','no') DEFAULT 'si',
  `perfil` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL   -- nuevo: enlaza al usuario (credenciales) si aplica
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `odontologos`
--

INSERT INTO `odontologos` (`id`, `nombre`, `apellido`, `licencia`, `especialidad`, `telefono`, `email`, `created_at`, `activo`, `perfil`, `user_id`) VALUES
(1, 'Juan', 'Pérez', 'LIC-001', 'General', '04141234567', 'juan.perez@example.com', '2025-10-24 04:00:00', 'si', 'Odontólogo general con 10 años de experiencia.', NULL);

-- --------------------------------------------------------

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `odontologo_id` (`odontologo_id`);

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
  ADD KEY `odontologo_id` (`odontologo_id`);  -- nuevo índice

--
-- Indices de la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `odontologo_id` (`odontologo_id`);  -- nuevo índice

--
-- Indices de la tabla `tratamientos`
--
ALTER TABLE `tratamientos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indices de la tabla `odontologos`
--
ALTER TABLE `odontologos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `licencia` (`licencia`),
  ADD KEY `user_id` (`user_id`);  -- nuevo índice para relación con users

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tratamientos`
--
ALTER TABLE `tratamientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT para la nueva tabla `odontologos`
ALTER TABLE `odontologos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`odontologo_id`) REFERENCES `odontologos` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuestos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pagos_ibfk_2` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pagos_ibfk_3` FOREIGN KEY (`odontologo_id`) REFERENCES `odontologos` (`id`) ON DELETE SET NULL;  -- nuevo FK

--
-- Filtros para la tabla `presupuestos`
--
ALTER TABLE `presupuestos`
  ADD CONSTRAINT `presupuestos_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `presupuestos_ibfk_2` FOREIGN KEY (`odontologo_id`) REFERENCES `odontologos` (`id`) ON DELETE SET NULL;  -- nuevo FK

--
-- Filtros para la tabla `odontologos`
--
ALTER TABLE `odontologos`
  ADD CONSTRAINT `odontologos_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;  -- nuevo FK opcional para mapping a users

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
