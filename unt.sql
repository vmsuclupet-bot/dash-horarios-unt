-- Script SQL corregido y normalizado para Sistema de Carga Horaria y Horarios (UNT)
-- Compatible con MySQL 8+ / MariaDB 10.4+ / 11.x (InfinityFree y XAMPP)
-- Codificación uniforme utf8mb4

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
START TRANSACTION;

-- --------------------------------------------------------
-- Tabla: sede
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sede`;
CREATE TABLE `sede` (
  `id_sede` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_sede`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sede` (`id_sede`, `nombre`) VALUES
(1, 'Trujillo'),
(2, 'Valle');

-- --------------------------------------------------------
-- Tabla: docente
-- --------------------------------------------------------
DROP TABLE IF EXISTS `docente`;
CREATE TABLE `docente` (
  `id_docente` int(11) NOT NULL AUTO_INCREMENT,
  `dni` varchar(10) DEFAULT NULL,
  `apellidos` varchar(80) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `condicion` enum('Nombrado','Contratado') NOT NULL,
  `categoria` enum('Principal','Asociado','Auxiliar') DEFAULT NULL,
  `modalidad` enum('DE','TC','TP') NOT NULL,
  `horas_semanales` tinyint(4) NOT NULL DEFAULT 40,
  `cargo` varchar(60) DEFAULT NULL,
  `id_sede` int(11) NOT NULL,
  PRIMARY KEY (`id_docente`),
  KEY `idx_docente_sede` (`id_sede`),
  CONSTRAINT `fk_docente_sede` FOREIGN KEY (`id_sede`) REFERENCES `sede` (`id_sede`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(6866, '0655852', 'Abanto Corcuera', 'Manuel Regilder', 'Contratado', NULL, 'TC', 40, NULL, 1),
(6918, '18077298', 'Alvarado Ramos', 'Jorge Luis', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 2),
(6963, '18206889', 'Urquizo Gomez', 'Yosip Vladimir', 'Contratado', NULL, 'TC', 40, NULL, 1),
(7052, '18010218', 'Salcedo Quiñones', 'Martín Gustavo', 'Nombrado', 'Auxiliar', 'TC', 40, NULL, 2),
(7322, '43529865', 'Apaza Chavez', 'Wilmer Aufredy', 'Contratado', NULL, 'TC', 40, NULL, 1),
(7360, '19096036', 'Castro Rodríguez', 'Max Leovigildo', 'Contratado', NULL, 'TC', 40, NULL, 1);

-- --------------------------------------------------------
-- Tabla: curso
-- --------------------------------------------------------
DROP TABLE IF EXISTS `curso`;
CREATE TABLE `curso` (
  `id_curso` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(15) DEFAULT NULL,
  `nombre` varchar(120) NOT NULL,
  `ciclo` tinyint(4) NOT NULL,
  `horas_teoria` tinyint(4) NOT NULL DEFAULT 0,
  `horas_practica` tinyint(4) NOT NULL DEFAULT 0,
  `horas_lab` tinyint(4) NOT NULL DEFAULT 0,
  `creditos` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id_curso`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Tabla: seccion
-- grupos_teoria, grupos_practica y grupos_lab se definen como columnas
-- normales para ser 100% compatibles con gestion.php
-- --------------------------------------------------------
DROP TABLE IF EXISTS `seccion`;
CREATE TABLE `seccion` (
  `id_seccion` int(11) NOT NULL AUTO_INCREMENT,
  `id_curso` int(11) NOT NULL,
  `semestre` varchar(10) NOT NULL,
  `seccion` char(1) NOT NULL,
  `nro_alumnos` int(11) NOT NULL,
  `aforo_teoria` int(11) NOT NULL DEFAULT 40,
  `aforo_practica` int(11) NOT NULL DEFAULT 40,
  `aforo_lab` int(11) NOT NULL DEFAULT 20,
  `grupos_teoria` int(11) NOT NULL DEFAULT 1,
  `grupos_practica` int(11) NOT NULL DEFAULT 1,
  `grupos_lab` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_seccion`),
  KEY `idx_seccion_curso` (`id_curso`),
  CONSTRAINT `fk_seccion_curso` FOREIGN KEY (`id_curso`) REFERENCES `curso` (`id_curso`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `seccion` (`id_seccion`, `id_curso`, `semestre`, `seccion`, `nro_alumnos`, `aforo_teoria`, `aforo_practica`, `aforo_lab`, `grupos_teoria`, `grupos_practica`, `grupos_lab`) VALUES
(1, 93, '2026-II', 'A', 30, 40, 40, 20, 1, 1, 2);

-- --------------------------------------------------------
-- Tabla: carga_lectiva
-- --------------------------------------------------------
DROP TABLE IF EXISTS `carga_lectiva`;
CREATE TABLE `carga_lectiva` (
  `id_carga` int(11) NOT NULL AUTO_INCREMENT,
  `id_docente` int(11) NOT NULL,
  `id_seccion` int(11) NOT NULL,
  `tipo` enum('Teoría','Práctica','Laboratorio') NOT NULL,
  `grupos` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_carga`),
  KEY `idx_carga_docente` (`id_docente`),
  KEY `idx_carga_seccion` (`id_seccion`),
  CONSTRAINT `fk_carga_docente` FOREIGN KEY (`id_docente`) REFERENCES `docente` (`id_docente`) ON UPDATE CASCADE,
  CONSTRAINT `fk_carga_seccion` FOREIGN KEY (`id_seccion`) REFERENCES `seccion` (`id_seccion`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `carga_lectiva` (`id_carga`, `id_docente`, `id_seccion`, `tipo`, `grupos`) VALUES
(1, 6013, 1, 'Teoría', 1),
(2, 6013, 1, 'Práctica', 1),
(3, 6013, 1, 'Laboratorio', 1);

-- --------------------------------------------------------
-- Tabla: carga_no_lectiva
-- --------------------------------------------------------
DROP TABLE IF EXISTS `carga_no_lectiva`;
CREATE TABLE `carga_no_lectiva` (
  `id_no_lectiva` int(11) NOT NULL AUTO_INCREMENT,
  `id_docente` int(11) NOT NULL,
  `semestre` varchar(10) NOT NULL,
  `actividad` enum('Preparación','Consejería','Investigación','Capacitación','Gobierno','Administración','Asesoría de tesis','Extensión','Comités') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `horas` tinyint(4) NOT NULL,
  PRIMARY KEY (`id_no_lectiva`),
  KEY `idx_nolect_docente` (`id_docente`),
  CONSTRAINT `fk_nolect_docente` FOREIGN KEY (`id_docente`) REFERENCES `docente` (`id_docente`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: regla_carga
-- --------------------------------------------------------
DROP TABLE IF EXISTS `regla_carga`;
CREATE TABLE `regla_carga` (
  `id_regla` int(11) NOT NULL AUTO_INCREMENT,
  `modalidad` enum('DE','TC','TP') NOT NULL,
  `con_cargo` tinyint(1) NOT NULL DEFAULT 0,
  `horas_totales` tinyint(4) NOT NULL,
  `horas_lectivas_min` tinyint(4) NOT NULL,
  PRIMARY KEY (`id_regla`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `regla_carga` (`id_regla`, `modalidad`, `con_cargo`, `horas_totales`, `horas_lectivas_min`) VALUES
(1, 'TC', 0, 40, 16),
(2, 'TC', 1, 40, 12),
(3, 'DE', 0, 40, 16),
(4, 'DE', 1, 40, 12),
(5, 'TP', 0, 20, 12),
(6, 'TP', 0, 10, 8),
(7, 'TP', 0, 8, 8);

-- --------------------------------------------------------
-- Tabla: horario_bloque
-- --------------------------------------------------------
DROP TABLE IF EXISTS `horario_bloque`;
CREATE TABLE `horario_bloque` (
  `id_bloque` int(11) NOT NULL AUTO_INCREMENT,
  `id_seccion` int(11) NOT NULL,
  `id_docente` int(11) NOT NULL,
  `tipo` enum('Teoría','Práctica','Laboratorio') NOT NULL,
  `nro_grupo` tinyint(4) NOT NULL DEFAULT 1,
  `dia` enum('Lunes','Martes','Miércoles','Jueves','Viernes','Sábado') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `ambiente` varchar(60) NOT NULL,
  PRIMARY KEY (`id_bloque`),
  KEY `idx_seccion_dia` (`id_seccion`,`dia`),
  KEY `idx_docente_dia` (`id_docente`,`dia`),
  KEY `idx_ambiente_dia` (`ambiente`,`dia`),
  CONSTRAINT `fk_bloque_seccion` FOREIGN KEY (`id_seccion`) REFERENCES `seccion` (`id_seccion`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_bloque_docente` FOREIGN KEY (`id_docente`) REFERENCES `docente` (`id_docente`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `horario_bloque` (`id_bloque`, `id_seccion`, `id_docente`, `tipo`, `nro_grupo`, `dia`, `hora_inicio`, `hora_fin`, `ambiente`) VALUES
(1, 1, 6013, 'Teoría', 1, 'Viernes', '07:00:00', '09:00:00', 'AULA C 27');

-- --------------------------------------------------------
-- Vista: v_validacion_carga
-- --------------------------------------------------------
DROP TABLE IF EXISTS `v_validacion_carga`;
DROP VIEW IF EXISTS `v_validacion_carga`;
CREATE VIEW `v_validacion_carga` AS
SELECT
  d.id_docente AS id_docente,
  d.apellidos AS apellidos,
  d.nombres AS nombres,
  d.modalidad AS modalidad,
  d.cargo AS cargo,
  COALESCE(lect.horas_lectivas, 0) AS horas_lectivas,
  COALESCE(nolect.horas_no_lectivas, 0) AS horas_no_lectivas,
  (COALESCE(lect.horas_lectivas, 0) + COALESCE(nolect.horas_no_lectivas, 0)) AS horas_total,
  rc.horas_lectivas_min AS horas_lectivas_min,
  rc.horas_totales AS horas_totales,
  CASE
    WHEN rc.horas_totales IS NOT NULL
         AND (COALESCE(lect.horas_lectivas, 0) + COALESCE(nolect.horas_no_lectivas, 0)) = rc.horas_totales
         AND COALESCE(lect.horas_lectivas, 0) >= COALESCE(rc.horas_lectivas_min, 0)
      THEN 'OK'
    ELSE 'Revisar carga'
  END AS estado
FROM `docente` d
LEFT JOIN (
  SELECT
    cl.id_docente,
    COALESCE(SUM(
      cl.grupos * CASE cl.tipo
        WHEN 'Teoría' THEN c.horas_teoria
        WHEN 'Práctica' THEN c.horas_practica
        WHEN 'Laboratorio' THEN c.horas_lab
        ELSE 0
      END
    ), 0) AS horas_lectivas
  FROM `carga_lectiva` cl
  JOIN `seccion` s ON s.id_seccion = cl.id_seccion
  JOIN `curso` c ON c.id_curso = s.id_curso
  GROUP BY cl.id_docente
) lect ON lect.id_docente = d.id_docente
LEFT JOIN (
  SELECT
    id_docente,
    COALESCE(SUM(horas), 0) AS horas_no_lectivas
  FROM `carga_no_lectiva`
  GROUP BY id_docente
) nolect ON nolect.id_docente = d.id_docente
LEFT JOIN `regla_carga` rc
  ON rc.modalidad = d.modalidad
 AND rc.con_cargo = CASE WHEN d.cargo IS NOT NULL AND TRIM(d.cargo) <> '' THEN 1 ELSE 0 END
 AND rc.horas_totales = d.horas_semanales;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
