-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 27-11-2026 a las 16:43:29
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
-- Base de datos: `unt`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carga_lectiva`
--

CREATE TABLE `carga_lectiva` (
  `id_carga` int(11) NOT NULL,
  `id_docente` int(11) NOT NULL,
  `id_seccion` int(11) NOT NULL,
  `tipo` enum('Teoría','Práctica','Laboratorio') NOT NULL,
  `grupos` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carga_no_lectiva`
--

CREATE TABLE `carga_no_lectiva` (
  `id_no_lectiva` int(11) NOT NULL,
  `id_docente` int(11) NOT NULL,
  `semestre` varchar(8) NOT NULL,
  `actividad` enum('Preparación','Consejería','Investigación','Capacitación','Gobierno','Administración','Asesoría de tesis','Extensión','Comités') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `horas` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `curso`
--

CREATE TABLE `curso` (
  `id_curso` int(11) NOT NULL,
  `codigo` varchar(10) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `ciclo` tinyint(4) NOT NULL,
  `horas_teoria` tinyint(4) DEFAULT 0,
  `horas_practica` tinyint(4) DEFAULT 0,
  `horas_lab` tinyint(4) DEFAULT 0,
  `creditos` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `curso`
--

INSERT INTO `curso` (`id_curso`, `codigo`, `nombre`, `ciclo`, `horas_teoria`, `horas_practica`, `horas_lab`, `creditos`) VALUES
(60, '13024', 'Desarrollo Personal', 1, 2, 2, 0, 3),
(61, '13029', 'Lectura Crítica y Redacción de Textos Académicos', 1, 2, 2, 0, 3),
(62, '13027', 'Física General', 1, 2, 4, 0, 4),
(63, '13021', 'Algoritmos y Programación', 1, 2, 2, 2, 4),
(64, '13023', 'Desarrollo del Pensamiento Lógico Matemático', 1, 1, 4, 0, 3),
(65, '13028', 'Introducción al Análisis Matemático', 1, 2, 4, 0, 4),
(66, '13031', 'Taller de Liderazgo y Trabajo en Equipo', 1, 0, 2, 0, 1),
(67, '13040', 'Ética, Convivencia Humana y Ciudadanía', 2, 2, 2, 0, 3),
(68, '13043', 'Sociedad, Cultura y Ecología', 2, 1, 4, 0, 3),
(69, '13036', 'Cultura Investigativa y Pensamiento Crítico', 2, 2, 2, 0, 3),
(70, '13039', 'Estructura de Datos', 2, 2, 2, 2, 4),
(71, '13038', 'Estadística General', 2, 2, 4, 0, 4),
(72, '13034', 'Análisis Matemático', 2, 2, 4, 0, 4),
(73, '13046', 'Taller de Manejo de TIC', 2, 0, 2, 0, 1),
(74, '13629', 'Geometría Analítica', 3, 2, 4, 0, 4),
(75, '13630', 'Paradigmas de Lenguajes de Programación', 3, 2, 2, 2, 4),
(76, '13631', 'Estrategias Algorítmicas', 3, 2, 2, 2, 4),
(77, '13632', 'Matemática Discreta', 3, 2, 4, 0, 4),
(78, '13633', 'Física para Ciencia de la Computación', 3, 2, 2, 0, 3),
(79, '13634', 'Análisis Numérico', 3, 2, 2, 0, 3),
(80, '13635', 'Computación Gráfica', 4, 2, 2, 2, 4),
(81, '13636', 'Organización de Archivos', 4, 2, 2, 0, 3),
(82, '13637', 'Algoritmos y Complejidad', 4, 2, 2, 2, 4),
(83, '13638', 'Lenguajes Formales y Autómatas', 4, 2, 2, 2, 4),
(84, '13639', 'Electrónica para Computación', 4, 2, 2, 2, 4),
(85, '13640', 'Innovación y Emprendimiento', 4, 2, 2, 0, 3),
(86, '13641', 'Base de Datos I', 5, 2, 2, 2, 4),
(87, '13642', 'Ingeniería de Software I', 5, 2, 2, 2, 4),
(88, '13643', 'Inteligencia Artificial I', 5, 2, 2, 2, 4),
(89, '13644', 'Compiladores', 5, 2, 2, 2, 4),
(90, '13645', 'Técnicas Digitales para Computación', 5, 2, 2, 2, 4),
(91, '13646', 'Metodología de la Investigación Científica', 5, 2, 0, 0, 2),
(92, '14068', 'Computación Gráfica Avanzada', 6, 2, 2, 2, 4),
(93, '14069', 'Base de Datos II', 6, 2, 2, 2, 4),
(94, '14070', 'Ingeniería de Software II', 6, 2, 2, 2, 4),
(95, '14071', 'Inteligencia Artificial II', 6, 2, 2, 0, 2),
(96, '14072', 'Comunicación de Datos', 6, 2, 2, 2, 4),
(97, '14073', 'Arquitectura y Organización de Computadoras', 6, 2, 2, 2, 4),
(98, '14074', 'Base de Datos Avanzada', 7, 2, 2, 2, 4),
(99, '14075', 'Desarrollo de Software', 7, 2, 2, 2, 4),
(100, '14076', 'Percepción y Visión por Computadora', 7, 2, 2, 2, 4),
(101, '14077', 'Redes de Computadoras I', 7, 2, 2, 2, 4),
(102, '14078', 'Sistemas Operativos I', 7, 2, 2, 2, 4),
(103, '14079', 'Gestión de Proyectos Informáticos', 7, 2, 2, 0, 2),
(104, '14080', 'Robótica', 8, 2, 2, 2, 4),
(105, '14081', 'Redes de Computadoras II', 8, 2, 2, 2, 4),
(106, '14082', 'Sistemas Operativos II', 8, 2, 2, 2, 4),
(107, '14083', 'Prácticas Pre-Profesionales', 8, 1, 9, 9, 10),
(108, '14084', 'Interacción Humano-Computador', 9, 2, 2, 2, 4),
(109, '14085', 'Tópicos en Base de Datos', 9, 2, 2, 2, 4),
(110, 'INF34', 'Tópicos en Ingeniería de Software', 9, 2, 2, 2, 4),
(111, '14087', 'Ingeniería de Software Avanzada', 9, 2, 2, 2, 4),
(112, '14088', 'Seguridad Informática', 9, 2, 2, 2, 4),
(113, '14089', 'Proyecto de Tesis', 9, 1, 2, 0, 2),
(114, '14090', 'Tópicos en Tecnologías Inmersivas', 10, 2, 2, 2, 4),
(115, '14091', 'Sistemas de Información', 10, 2, 2, 0, 3),
(116, '14092', 'Ética para Profesionales en Informática', 10, 2, 2, 0, 3),
(117, '14093', 'Proyecto de Competencia', 10, 2, 2, 0, 2),
(118, '14094', 'Proyecto Integrador', 10, 2, 4, 0, 4),
(119, 'INF43', 'Tesis', 10, 0, 2, 0, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docente`
--

CREATE TABLE `docente` (
  `id_docente` int(11) NOT NULL,
  `dni` char(8) DEFAULT NULL,
  `apellidos` varchar(80) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `condicion` enum('Nombrado','Contratado') NOT NULL,
  `categoria` enum('Principal','Asociado','Auxiliar') DEFAULT NULL,
  `modalidad` enum('DE','TC','TP') NOT NULL,
  `horas_semanales` tinyint(4) NOT NULL DEFAULT 40,
  `cargo` varchar(60) DEFAULT NULL,
  `id_sede` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `docente`
--

INSERT INTO `docente` (`id_docente`, `dni`, `apellidos`, `nombres`, `condicion`, `categoria`, `modalidad`, `horas_semanales`, `cargo`, `id_sede`) VALUES
(4779, '02694073', 'Cruz Silva', 'José Gabriel', 'Nombrado', 'Asociado', 'TC', 40, NULL, 1),
(4798, '18097348', 'Castillo Diestra', 'Carlos Enrique', 'Nombrado', 'Asociado', 'TC', 40, 'Consejero', 1),
(4891, '17809561', 'Rodríguez Melquiades', 'José Antonio', 'Nombrado', 'Principal', 'TC', 40, NULL, 1),
(4893, '18135227', 'Gutierrez Gutierrez', 'Jorge Luis', 'Nombrado', 'Principal', 'TC', 40, 'Director de Departamento', 1),
(5263, '18084808', 'Cruz Florián', 'Iris Aurea', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 1),
(5408, '18214760', 'Guevara Ruiz', 'Ricardo Manuel', 'Nombrado', 'Asociado', 'TC', 40, NULL, 1),
(5443, '18090919', 'Sifuentes Díaz', 'Yenny Milagritos', 'Nombrado', 'Principal', 'DE', 40, 'Jefa de Calidad', 1),
(5572, '18176210', 'Mendoza Torres', 'Edwin Raúl', 'Nombrado', 'Asociado', 'TC', 40, 'Director de Escuela', 1),
(5702, '41999296', 'Bravo Escalante', 'Jorge David', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 1),
(5703, '42054630', 'Peralta Luján', 'José Luis', 'Nombrado', 'Asociado', 'TC', 40, NULL, 1),
(5799, '41852940', 'Salazar Campos', 'Juan Orlando', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 1),
(5920, '18226169', 'Gómez Morales', 'Anthony José', 'Nombrado', 'Asociado', 'TC', 40, NULL, 1),
(5978, '18078027', 'Polo Romero', 'Víctor Jaime', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 1),
(6013, '18159083', 'Díaz Pulido', 'José Arturo', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 2),
(6173, '46016108', 'Pedro Huaman', 'Liz Sofía Raymunda', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 1),
(6326, '18167212', 'Pacheco Torres', 'Juan Francisco', 'Nombrado', 'Auxiliar', 'TP', 10, NULL, 1),
(6461, '19700588', 'Quispe Varón', 'Celestino Medardo', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 1),
(6483, '44665640', 'Álvarez Campos', 'Daniel Augusto', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 2),
(6529, '45722209', 'Ramírez Cerna', 'Lourdes', 'Contratado', NULL, 'TC', 40, NULL, 1),
(6866, ' 0655852', 'Abanto Corcuera', 'Manuel Regilder', 'Contratado', NULL, 'TC', 40, NULL, 1),
(6918, '18077298', 'Alvarado Ramos', 'Jorge Luis', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 2),
(6963, '18206889', 'Urquizo Gomez', 'Yosip Vladimir', 'Contratado', NULL, 'TC', 40, NULL, 1),
(7052, '18010218', 'Salcedo Quiñones', 'Martín Gustavo', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 2),
(7322, '43529865', 'Apaza Chavez', 'Wilmer  Aufredy', 'Contratado', NULL, 'TC', 40, NULL, 1),
(7360, '19096036', 'Castro Rodríguez', 'Max Leovigildo', 'Contratado', NULL, 'TC', 40, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `regla_carga`
--

CREATE TABLE `regla_carga` (
  `id_regla` int(11) NOT NULL,
  `modalidad` enum('DE','TC','TP') NOT NULL,
  `con_cargo` tinyint(1) NOT NULL DEFAULT 0,
  `horas_totales` tinyint(4) NOT NULL,
  `horas_lectivas_min` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `regla_carga`
--

INSERT INTO `regla_carga` (`id_regla`, `modalidad`, `con_cargo`, `horas_totales`, `horas_lectivas_min`) VALUES
(1, 'TC', 0, 40, 16),
(2, 'TC', 1, 40, 12),
(3, 'DE', 0, 40, 16),
(4, 'DE', 1, 40, 12),
(5, 'TP', 0, 20, 12),
(6, 'TP', 0, 10, 8),
(7, 'TP', 0, 8, 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seccion`
--

CREATE TABLE `seccion` (
  `id_seccion` int(11) NOT NULL,
  `id_curso` int(11) NOT NULL,
  `semestre` varchar(8) NOT NULL,
  `seccion` char(1) NOT NULL,
  `nro_alumnos` int(11) NOT NULL,
  `aforo_teoria` int(11) NOT NULL DEFAULT 40,
  `aforo_practica` int(11) NOT NULL DEFAULT 40,
  `aforo_lab` int(11) NOT NULL DEFAULT 20,
  `grupos_teoria` int(11) GENERATED ALWAYS AS (ceiling(`nro_alumnos` / `aforo_teoria`)) STORED,
  `grupos_practica` int(11) GENERATED ALWAYS AS (ceiling(`nro_alumnos` / `aforo_practica`)) STORED,
  `grupos_lab` int(11) GENERATED ALWAYS AS (ceiling(`nro_alumnos` / `aforo_lab`)) STORED
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sede`
--

CREATE TABLE `sede` (
  `id_sede` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sede`
--

INSERT INTO `sede` (`id_sede`, `nombre`) VALUES
(1, 'Trujillo'),
(2, 'Valle');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_carga_docente`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_carga_docente` (
`id_docente` int(11)
,`apellidos` varchar(80)
,`nombres` varchar(80)
,`modalidad` enum('DE','TC','TP')
,`horas_semanales` tinyint(4)
,`horas_lectivas` decimal(28,0)
,`horas_no_lectivas` decimal(25,0)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_horas_seccion`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_horas_seccion` (
`id_seccion` int(11)
,`ciclo` tinyint(4)
,`curso` varchar(100)
,`semestre` varchar(8)
,`seccion` char(1)
,`nro_alumnos` int(11)
,`grupos_teoria` int(11)
,`horas_teoria` bigint(14)
,`grupos_practica` int(11)
,`horas_practica` bigint(14)
,`grupos_lab` int(11)
,`horas_lab` bigint(14)
,`horas_total` bigint(16)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_validacion_carga`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_validacion_carga` (
`id_docente` int(11)
,`apellidos` varchar(80)
,`nombres` varchar(80)
,`modalidad` enum('DE','TC','TP')
,`cargo` varchar(60)
,`horas_lectivas` decimal(28,0)
,`horas_no_lectivas` decimal(25,0)
,`horas_total` decimal(29,0)
,`horas_lectivas_min` tinyint(4)
,`horas_totales` tinyint(4)
,`estado` varchar(44)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `v_carga_docente`
--
DROP TABLE IF EXISTS `v_carga_docente`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_carga_docente`  AS SELECT `d`.`id_docente` AS `id_docente`, `d`.`apellidos` AS `apellidos`, `d`.`nombres` AS `nombres`, `d`.`modalidad` AS `modalidad`, `d`.`horas_semanales` AS `horas_semanales`, coalesce((select sum(`cl`.`grupos` * case `cl`.`tipo` when 'Teoría' then `c`.`horas_teoria` when 'Práctica' then `c`.`horas_practica` else `c`.`horas_lab` end) from ((`carga_lectiva` `cl` join `seccion` `s` on(`s`.`id_seccion` = `cl`.`id_seccion`)) join `curso` `c` on(`c`.`id_curso` = `s`.`id_curso`)) where `cl`.`id_docente` = `d`.`id_docente`),0) AS `horas_lectivas`, coalesce((select sum(`n`.`horas`) from `carga_no_lectiva` `n` where `n`.`id_docente` = `d`.`id_docente`),0) AS `horas_no_lectivas` FROM `docente` AS `d` ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_horas_seccion`
--
DROP TABLE IF EXISTS `v_horas_seccion`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_horas_seccion`  AS SELECT `s`.`id_seccion` AS `id_seccion`, `c`.`ciclo` AS `ciclo`, `c`.`nombre` AS `curso`, `s`.`semestre` AS `semestre`, `s`.`seccion` AS `seccion`, `s`.`nro_alumnos` AS `nro_alumnos`, `s`.`grupos_teoria` AS `grupos_teoria`, `s`.`grupos_teoria`* `c`.`horas_teoria` AS `horas_teoria`, `s`.`grupos_practica` AS `grupos_practica`, `s`.`grupos_practica`* `c`.`horas_practica` AS `horas_practica`, `s`.`grupos_lab` AS `grupos_lab`, `s`.`grupos_lab`* `c`.`horas_lab` AS `horas_lab`, `s`.`grupos_teoria`* `c`.`horas_teoria` + `s`.`grupos_practica` * `c`.`horas_practica` + `s`.`grupos_lab` * `c`.`horas_lab` AS `horas_total` FROM (`seccion` `s` join `curso` `c` on(`c`.`id_curso` = `s`.`id_curso`)) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_validacion_carga`
--
DROP TABLE IF EXISTS `v_validacion_carga`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_validacion_carga`  AS SELECT `v`.`id_docente` AS `id_docente`, `v`.`apellidos` AS `apellidos`, `v`.`nombres` AS `nombres`, `v`.`modalidad` AS `modalidad`, `d`.`cargo` AS `cargo`, `v`.`horas_lectivas` AS `horas_lectivas`, `v`.`horas_no_lectivas` AS `horas_no_lectivas`, `v`.`horas_lectivas`+ `v`.`horas_no_lectivas` AS `horas_total`, `r`.`horas_lectivas_min` AS `horas_lectivas_min`, `r`.`horas_totales` AS `horas_totales`, CASE WHEN `r`.`id_regla` is null THEN 'Sin regla para esta modalidad' WHEN `v`.`horas_lectivas` < `r`.`horas_lectivas_min` THEN 'Faltan horas lectivas' WHEN `v`.`horas_lectivas` + `v`.`horas_no_lectivas` <> `r`.`horas_totales` THEN 'El total no coincide con las horas semanales' ELSE 'OK' END AS `estado` FROM ((`v_carga_docente` `v` join `docente` `d` on(`d`.`id_docente` = `v`.`id_docente`)) left join `regla_carga` `r` on(`r`.`modalidad` = `d`.`modalidad` and `r`.`con_cargo` = (`d`.`cargo` is not null) and `r`.`horas_totales` = `d`.`horas_semanales`)) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carga_lectiva`
--
ALTER TABLE `carga_lectiva`
  ADD PRIMARY KEY (`id_carga`),
  ADD KEY `id_docente` (`id_docente`),
  ADD KEY `id_seccion` (`id_seccion`);

--
-- Indices de la tabla `carga_no_lectiva`
--
ALTER TABLE `carga_no_lectiva`
  ADD PRIMARY KEY (`id_no_lectiva`),
  ADD KEY `id_docente` (`id_docente`);

--
-- Indices de la tabla `curso`
--
ALTER TABLE `curso`
  ADD PRIMARY KEY (`id_curso`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `docente`
--
ALTER TABLE `docente`
  ADD PRIMARY KEY (`id_docente`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD KEY `id_sede` (`id_sede`);

--
-- Indices de la tabla `regla_carga`
--
ALTER TABLE `regla_carga`
  ADD PRIMARY KEY (`id_regla`);

--
-- Indices de la tabla `seccion`
--
ALTER TABLE `seccion`
  ADD PRIMARY KEY (`id_seccion`),
  ADD KEY `id_curso` (`id_curso`);

--
-- Indices de la tabla `sede`
--
ALTER TABLE `sede`
  ADD PRIMARY KEY (`id_sede`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carga_lectiva`
--
ALTER TABLE `carga_lectiva`
  MODIFY `id_carga` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `carga_no_lectiva`
--
ALTER TABLE `carga_no_lectiva`
  MODIFY `id_no_lectiva` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `curso`
--
ALTER TABLE `curso`
  MODIFY `id_curso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT de la tabla `regla_carga`
--
ALTER TABLE `regla_carga`
  MODIFY `id_regla` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `seccion`
--
ALTER TABLE `seccion`
  MODIFY `id_seccion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sede`
--
ALTER TABLE `sede`
  MODIFY `id_sede` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carga_lectiva`
--
ALTER TABLE `carga_lectiva`
  ADD CONSTRAINT `carga_lectiva_ibfk_1` FOREIGN KEY (`id_docente`) REFERENCES `docente` (`id_docente`) ON UPDATE CASCADE,
  ADD CONSTRAINT `carga_lectiva_ibfk_2` FOREIGN KEY (`id_seccion`) REFERENCES `seccion` (`id_seccion`);

--
-- Filtros para la tabla `carga_no_lectiva`
--
ALTER TABLE `carga_no_lectiva`
  ADD CONSTRAINT `carga_no_lectiva_ibfk_1` FOREIGN KEY (`id_docente`) REFERENCES `docente` (`id_docente`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `docente`
--
ALTER TABLE `docente`
  ADD CONSTRAINT `docente_ibfk_1` FOREIGN KEY (`id_sede`) REFERENCES `sede` (`id_sede`);

--
-- Filtros para la tabla `seccion`
--
ALTER TABLE `seccion`
  ADD CONSTRAINT `seccion_ibfk_1` FOREIGN KEY (`id_curso`) REFERENCES `curso` (`id_curso`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
