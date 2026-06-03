-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql110.infinityfree.com
-- Tiempo de generación: 17-04-2026 a las 02:09:03
-- Versión del servidor: 11.4.10-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `if0_41242028_historial_clinico`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alergias`
--

CREATE TABLE `alergias` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `tipo` enum('medicamento','alimento','ambiental','material','otro') NOT NULL,
  `alergeno` varchar(200) NOT NULL,
  `reaccion` varchar(300) DEFAULT NULL,
  `severidad` enum('leve','moderada','grave','anafilaxia') DEFAULT 'leve',
  `confirmada` tinyint(1) DEFAULT 0,
  `activa` tinyint(1) DEFAULT 1,
  `registrado_por` int(11) DEFAULT NULL,
  `fecha_registro` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `antecedentes_heredo_familiares`
--

CREATE TABLE `antecedentes_heredo_familiares` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `enfermedad` varchar(200) NOT NULL,
  `familiar` enum('madre','padre','abuelo_paterno','abuela_paterna','abuelo_materno','abuela_materna','hermano','hermana','tio','tia','otro') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `registrado_por` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `antecedentes_no_patologicos`
--

CREATE TABLE `antecedentes_no_patologicos` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `tabaquismo` tinyint(1) DEFAULT 0,
  `tabaquismo_cantidad` varchar(100) DEFAULT NULL,
  `tabaquismo_tiempo` varchar(100) DEFAULT NULL,
  `tabaquismo_ex` tinyint(1) DEFAULT 0,
  `alcoholismo` tinyint(1) DEFAULT 0,
  `alcoholismo_tipo` varchar(100) DEFAULT NULL,
  `alcoholismo_cantidad` varchar(100) DEFAULT NULL,
  `alcoholismo_tiempo` varchar(100) DEFAULT NULL,
  `alcoholismo_ex` tinyint(1) DEFAULT 0,
  `toxicomanias` tinyint(1) DEFAULT 0,
  `toxicomanias_cual` varchar(200) DEFAULT NULL,
  `toxicomanias_cantidad` varchar(100) DEFAULT NULL,
  `toxicomanias_tiempo` varchar(100) DEFAULT NULL,
  `toxicomanias_ex` tinyint(1) DEFAULT 0,
  `alimentacion` text DEFAULT NULL,
  `actividad_fisica` text DEFAULT NULL,
  `higiene` text DEFAULT NULL,
  `vivienda` text DEFAULT NULL,
  `zoonosis` text DEFAULT NULL,
  `registrado_por` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `certificado_medico`
--

CREATE TABLE `certificado_medico` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `tipo_certificado` enum('incapacidad','salud','defuncion','nacimiento','otro') NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `fecha_inicio_incapacidad` date DEFAULT NULL,
  `fecha_fin_incapacidad` date DEFAULT NULL,
  `dias_incapacidad` int(11) DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `destino` varchar(200) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `cedula_medico` varchar(50) DEFAULT NULL,
  `numero_certificado` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `fecha_hora` datetime NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `consultorio` varchar(80) DEFAULT NULL,
  `nombre_clinica` varchar(200) DEFAULT NULL,
  `direccion_clinica` varchar(300) DEFAULT NULL,
  `notas_doctor` text DEFAULT NULL,
  `estado` enum('pendiente','confirmada','cancelada','completada') DEFAULT 'pendiente',
  `token_confirmacion` varchar(100) DEFAULT NULL,
  `motivo_cancelacion` text DEFAULT NULL,
  `correo_enviado` tinyint(1) DEFAULT 0,
  `fecha_envio_correo` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `paciente_id`, `medico_id`, `fecha`, `hora`, `fecha_hora`, `motivo`, `consultorio`, `nombre_clinica`, `direccion_clinica`, `notas_doctor`, `estado`, `token_confirmacion`, `motivo_cancelacion`, `correo_enviado`, `fecha_envio_correo`, `created_at`, `updated_at`) VALUES
(1, 2, 26, '2026-10-11', '14:30:00', '0000-00-00 00:00:00', 'Convulsiones, perdida de memoria', '12-B', '', '', '', 'pendiente', 'a161064f1839c142ad829fdd50b88139', NULL, 0, NULL, '2026-03-12 17:38:27', '2026-03-12 17:38:27'),
(2, 10, 36, '2026-03-26', '13:30:00', '0000-00-00 00:00:00', 'Consulta general', '12-B', '', '', '', 'pendiente', 'd421fbd4532261a2f96dea6d5e5744d9', NULL, 0, NULL, '2026-03-17 15:26:33', '2026-03-17 15:26:33'),
(3, 10, 36, '2026-03-26', '13:30:00', '0000-00-00 00:00:00', 'Consulta general', '12-B', '', '', '', 'pendiente', '5276de01febe32c08ed0cccd4094f6a2', NULL, 0, NULL, '2026-03-17 15:26:39', '2026-03-17 15:26:39'),
(4, 10, 36, '2026-03-26', '13:30:00', '0000-00-00 00:00:00', 'Consulta general', '12-B', '', '', '', 'cancelada', '9440385698957d764a3d3d023ef49071', NULL, 0, NULL, '2026-03-17 15:26:40', '2026-03-17 15:27:25'),
(5, 10, 36, '2026-03-26', '13:30:00', '0000-00-00 00:00:00', 'Consulta general', '12-B', '', '', '', 'confirmada', 'e00e6d179ee1bad89473eec6f1fbbc72', NULL, 0, NULL, '2026-03-17 15:26:40', '2026-03-17 15:27:16'),
(6, 19, 45, '2026-03-18', '20:06:00', '2026-03-18 20:06:00', 'Consulta general', '', '', '', '', 'completada', '1e178d960bcb87b5492f04719d647653', NULL, 0, NULL, '2026-03-19 02:06:25', '2026-03-19 02:06:45'),
(7, 20, 35, '2026-03-20', '12:44:00', '2026-03-20 12:44:00', 'revision medica', '16', '', '', 'ir en ayunas', 'confirmada', '0171dbaeb749f6cb1e1041faf86d47b9', NULL, 0, NULL, '2026-03-19 14:43:19', '2026-03-19 14:43:43'),
(8, 14, 14, '2026-03-23', '15:30:00', '2026-03-23 15:30:00', 'Seguimiento', '13C', '', '', 'Instrucciones previas', 'confirmada', 'b29ae3e01efc69813fcdde1e19be9958', NULL, 0, NULL, '2026-03-24 00:29:25', '2026-03-24 00:29:39'),
(9, 16, 1, '2026-04-13', '16:00:00', '2026-04-13 16:00:00', 'Dolor abdominal', '15A', '', '', 'venir en ayunas', 'pendiente', 'bac07de93f960886b01bcbe654c85bce', NULL, 0, NULL, '2026-04-13 19:15:55', '2026-04-13 19:15:55'),
(10, 25, 18, '2026-04-13', '16:00:00', '2026-04-13 16:00:00', 'Dolor abdominal', '15A', '', '', 'venir en ayunas', 'pendiente', '8aa88df00ea748ac5abeb46b5d70c853', NULL, 0, NULL, '2026-04-13 19:24:12', '2026-04-13 19:24:12'),
(11, 21, 18, '2026-04-17', '10:00:00', '2026-04-17 10:00:00', 'Cita medica', 'P18', '', '', 'Ayunas', 'pendiente', '6baba7de0b7581f8b113f01cd261d873', NULL, 0, NULL, '2026-04-17 04:55:49', '2026-04-17 04:55:49'),
(12, 26, 4, '2026-04-17', '11:00:00', '2026-04-17 11:00:00', 'Cita medica', 'P18', '', '', 'Ayunas', 'pendiente', '2759aef8b46826b1073e81c0a2235623', NULL, 0, NULL, '2026-04-17 05:01:00', '2026-04-17 05:01:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consentimiento_informado`
--

CREATE TABLE `consentimiento_informado` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `tipo_procedimiento` varchar(200) NOT NULL,
  `descripcion_procedimiento` text DEFAULT NULL,
  `riesgos` text DEFAULT NULL,
  `beneficios` text DEFAULT NULL,
  `alternativas` text DEFAULT NULL,
  `preguntas_resueltas` tinyint(1) DEFAULT 0,
  `firma_paciente` varchar(200) DEFAULT NULL,
  `firma_testigo1` varchar(200) DEFAULT NULL,
  `firma_testigo2` varchar(200) DEFAULT NULL,
  `parentesco_responsable` varchar(100) DEFAULT NULL,
  `nombre_responsable` varchar(200) DEFAULT NULL,
  `firma_responsable` varchar(200) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `escala_dolor`
--

CREATE TABLE `escala_dolor` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `consulta_id` int(11) DEFAULT NULL,
  `fecha_hora` datetime NOT NULL,
  `nivel` tinyint(4) NOT NULL,
  `tipo_dolor` varchar(100) DEFAULT NULL,
  `ubicacion` varchar(200) DEFAULT NULL,
  `irradiacion` varchar(200) DEFAULT NULL,
  `factores_agravantes` text DEFAULT NULL,
  `factores_aliviantes` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evolucion_signos`
--

CREATE TABLE `evolucion_signos` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `talla` decimal(5,2) DEFAULT NULL,
  `imc` decimal(5,2) DEFAULT NULL,
  `ta_sistolica` int(11) DEFAULT NULL,
  `ta_diastolica` int(11) DEFAULT NULL,
  `fc` int(11) DEFAULT NULL,
  `fr` int(11) DEFAULT NULL,
  `temperatura` decimal(4,1) DEFAULT NULL,
  `spo2` decimal(4,1) DEFAULT NULL,
  `glucosa` decimal(5,1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historia_clinica_general`
--

CREATE TABLE `historia_clinica_general` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `motivo_consulta` text NOT NULL,
  `ahf_diabetes` tinyint(1) DEFAULT 0,
  `ahf_hipertension` tinyint(1) DEFAULT 0,
  `ahf_cancer` tinyint(1) DEFAULT 0,
  `ahf_cardiopatia` tinyint(1) DEFAULT 0,
  `ahf_nefropatia` tinyint(1) DEFAULT 0,
  `ahf_psiquiatrico` tinyint(1) DEFAULT 0,
  `ahf_otros` text DEFAULT NULL,
  `apnp_tabaquismo` tinyint(1) DEFAULT 0,
  `apnp_tabaquismo_cantidad` varchar(50) DEFAULT NULL,
  `apnp_tabaquismo_tiempo` varchar(50) DEFAULT NULL,
  `apnp_alcoholismo` tinyint(1) DEFAULT 0,
  `apnp_alcoholismo_frecuencia` varchar(50) DEFAULT NULL,
  `apnp_alcoholismo_tiempo` varchar(50) DEFAULT NULL,
  `apnp_toxicomanias` tinyint(1) DEFAULT 0,
  `apnp_toxicomanias_cual` varchar(100) DEFAULT NULL,
  `apnp_toxicomanias_cantidad` varchar(100) DEFAULT NULL,
  `apnp_toxicomanias_tiempo` varchar(50) DEFAULT NULL,
  `apnp_alimentacion` text DEFAULT NULL,
  `apnp_actividad_fisica` text DEFAULT NULL,
  `apnp_higiene` text DEFAULT NULL,
  `apnp_vivienda` text DEFAULT NULL,
  `apnp_zoonosis` text DEFAULT NULL,
  `app_diabetes` tinyint(1) DEFAULT 0,
  `app_hipertension` tinyint(1) DEFAULT 0,
  `app_asma` tinyint(1) DEFAULT 0,
  `app_alergias` text DEFAULT NULL,
  `app_cirugias_previas` text DEFAULT NULL,
  `app_hospitalizaciones_previas` text DEFAULT NULL,
  `app_traumatismos` text DEFAULT NULL,
  `app_transfusiones` tinyint(1) DEFAULT 0,
  `app_medicamentos_actuales` text DEFAULT NULL,
  `app_otros` text DEFAULT NULL,
  `ago_menarca` varchar(10) DEFAULT NULL,
  `ago_ritmo_menstrual` varchar(50) DEFAULT NULL,
  `ago_fum` date DEFAULT NULL,
  `ago_gestas` int(11) DEFAULT NULL,
  `ago_partos` int(11) DEFAULT NULL,
  `ago_cesareas` int(11) DEFAULT NULL,
  `ago_abortos` int(11) DEFAULT NULL,
  `ago_hijos_vivos` int(11) DEFAULT NULL,
  `ago_anticonceptivos` text DEFAULT NULL,
  `ago_ivsa` varchar(10) DEFAULT NULL,
  `ago_num_parejas` int(11) DEFAULT NULL,
  `ago_papanicolaou` text DEFAULT NULL,
  `ago_menopausia` varchar(50) DEFAULT NULL,
  `padecimiento_actual` text DEFAULT NULL,
  `escala_dolor` tinyint(4) DEFAULT NULL,
  `tipo_dolor` varchar(100) DEFAULT NULL,
  `ubicacion_dolor` varchar(200) DEFAULT NULL,
  `ias_cardiovascular` text DEFAULT NULL,
  `ias_respiratorio` text DEFAULT NULL,
  `ias_digestivo` text DEFAULT NULL,
  `ias_genitourinario` text DEFAULT NULL,
  `ias_endocrino` text DEFAULT NULL,
  `ias_neurologico` text DEFAULT NULL,
  `ias_musculoesqueletico` text DEFAULT NULL,
  `ias_tegumentario` text DEFAULT NULL,
  `ias_hematologico` text DEFAULT NULL,
  `ias_psiquiatrico` text DEFAULT NULL,
  `ef_peso` decimal(5,2) DEFAULT NULL,
  `ef_talla` decimal(5,2) DEFAULT NULL,
  `ef_imc` decimal(5,2) DEFAULT NULL,
  `ef_temperatura` decimal(4,1) DEFAULT NULL,
  `ef_ta_sistolica` int(11) DEFAULT NULL,
  `ef_ta_diastolica` int(11) DEFAULT NULL,
  `ef_fc` int(11) DEFAULT NULL,
  `ef_fr` int(11) DEFAULT NULL,
  `ef_spo2` decimal(4,1) DEFAULT NULL,
  `ef_glucosa` decimal(5,1) DEFAULT NULL,
  `ef_perimetro_cefalico` decimal(5,2) DEFAULT NULL,
  `ef_perimetro_abdominal` decimal(5,2) DEFAULT NULL,
  `ef_habitus_exterior` text DEFAULT NULL,
  `ef_cabeza_cuello` text DEFAULT NULL,
  `ef_torax` text DEFAULT NULL,
  `ef_abdomen` text DEFAULT NULL,
  `ef_extremidades` text DEFAULT NULL,
  `ef_genitales` text DEFAULT NULL,
  `ef_neurologico` text DEFAULT NULL,
  `ef_piel_tegumentos` text DEFAULT NULL,
  `diagnostico` text NOT NULL,
  `cie10_codigo` varchar(10) DEFAULT NULL,
  `plan_terapeutico` text DEFAULT NULL,
  `pronostico` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `cedula_medico` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `historia_clinica_general`
--

INSERT INTO `historia_clinica_general` (`id`, `paciente_id`, `medico_id`, `fecha_elaboracion`, `motivo_consulta`, `ahf_diabetes`, `ahf_hipertension`, `ahf_cancer`, `ahf_cardiopatia`, `ahf_nefropatia`, `ahf_psiquiatrico`, `ahf_otros`, `apnp_tabaquismo`, `apnp_tabaquismo_cantidad`, `apnp_tabaquismo_tiempo`, `apnp_alcoholismo`, `apnp_alcoholismo_frecuencia`, `apnp_alcoholismo_tiempo`, `apnp_toxicomanias`, `apnp_toxicomanias_cual`, `apnp_toxicomanias_cantidad`, `apnp_toxicomanias_tiempo`, `apnp_alimentacion`, `apnp_actividad_fisica`, `apnp_higiene`, `apnp_vivienda`, `apnp_zoonosis`, `app_diabetes`, `app_hipertension`, `app_asma`, `app_alergias`, `app_cirugias_previas`, `app_hospitalizaciones_previas`, `app_traumatismos`, `app_transfusiones`, `app_medicamentos_actuales`, `app_otros`, `ago_menarca`, `ago_ritmo_menstrual`, `ago_fum`, `ago_gestas`, `ago_partos`, `ago_cesareas`, `ago_abortos`, `ago_hijos_vivos`, `ago_anticonceptivos`, `ago_ivsa`, `ago_num_parejas`, `ago_papanicolaou`, `ago_menopausia`, `padecimiento_actual`, `escala_dolor`, `tipo_dolor`, `ubicacion_dolor`, `ias_cardiovascular`, `ias_respiratorio`, `ias_digestivo`, `ias_genitourinario`, `ias_endocrino`, `ias_neurologico`, `ias_musculoesqueletico`, `ias_tegumentario`, `ias_hematologico`, `ias_psiquiatrico`, `ef_peso`, `ef_talla`, `ef_imc`, `ef_temperatura`, `ef_ta_sistolica`, `ef_ta_diastolica`, `ef_fc`, `ef_fr`, `ef_spo2`, `ef_glucosa`, `ef_perimetro_cefalico`, `ef_perimetro_abdominal`, `ef_habitus_exterior`, `ef_cabeza_cuello`, `ef_torax`, `ef_abdomen`, `ef_extremidades`, `ef_genitales`, `ef_neurologico`, `ef_piel_tegumentos`, `diagnostico`, `cie10_codigo`, `plan_terapeutico`, `pronostico`, `medico_firma`, `cedula_medico`, `created_at`) VALUES
(1, 19, 45, '2026-03-18', 'Fiebre muy alta ', 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, 1, NULL, 'Ninguna ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 'Punzante', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '54.00', '34.00', '467.13', '36.0', 23, 31, 7, 5, '12.0', '13.0', '8.00', '23.00', '2009', 'Largo ', 'Mmm', 'Mmmm', 'Muchas ', NULL, 'Mmm', NULL, 'Principal ', '11.9', '3', '3', NULL, NULL, '2026-03-19 02:10:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historia_clinica_ginecologia`
--

CREATE TABLE `historia_clinica_ginecologia` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `motivo_consulta` text NOT NULL,
  `menarca` varchar(10) DEFAULT NULL,
  `ritmo_menstrual` varchar(50) DEFAULT NULL,
  `caracteristicas_menstrual` text DEFAULT NULL,
  `dismenorrea` tinyint(1) DEFAULT NULL,
  `sindrome_premenstrual` tinyint(1) DEFAULT NULL,
  `fum` date DEFAULT NULL,
  `fpp` date DEFAULT NULL,
  `sdg` int(11) DEFAULT NULL,
  `ivsa` varchar(10) DEFAULT NULL,
  `num_parejas` int(11) DEFAULT NULL,
  `metodo_anticonceptivo` text DEFAULT NULL,
  `gestas` int(11) DEFAULT NULL,
  `partos` int(11) DEFAULT NULL,
  `partos_eutocicos` int(11) DEFAULT NULL,
  `partos_distocicos` int(11) DEFAULT NULL,
  `cesareas` int(11) DEFAULT NULL,
  `abortos` int(11) DEFAULT NULL,
  `abortos_espontaneos` int(11) DEFAULT NULL,
  `abortos_inducidos` int(11) DEFAULT NULL,
  `hijos_vivos` int(11) DEFAULT NULL,
  `hijos_muertos` int(11) DEFAULT NULL,
  `recien_nacidos_term` int(11) DEFAULT NULL,
  `recien_nacidos_preterm` int(11) DEFAULT NULL,
  `ultimo_parto` varchar(50) DEFAULT NULL,
  `peso_ultimo_rn` decimal(5,2) DEFAULT NULL,
  `papanicolaou_fecha` date DEFAULT NULL,
  `papanicolaou_resultado` text DEFAULT NULL,
  `colposcopia_fecha` date DEFAULT NULL,
  `colposcopia_resultado` text DEFAULT NULL,
  `mastografia_fecha` date DEFAULT NULL,
  `mastografia_resultado` text DEFAULT NULL,
  `us_obstetrico_fecha` date DEFAULT NULL,
  `us_obstetrico_resultado` text DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `enfermedades_cronicas` text DEFAULT NULL,
  `cirugias_previas` text DEFAULT NULL,
  `medicamentos_actuales` text DEFAULT NULL,
  `escala_dolor` tinyint(4) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `talla` decimal(5,2) DEFAULT NULL,
  `ta` varchar(20) DEFAULT NULL,
  `fc` int(11) DEFAULT NULL,
  `mamas` text DEFAULT NULL,
  `abdomen` text DEFAULT NULL,
  `genitales_externos` text DEFAULT NULL,
  `vagina` text DEFAULT NULL,
  `cervix` text DEFAULT NULL,
  `utero` text DEFAULT NULL,
  `anexos` text DEFAULT NULL,
  `diagnostico` text NOT NULL,
  `cie10_codigo` varchar(10) DEFAULT NULL,
  `plan_terapeutico` text DEFAULT NULL,
  `pronostico` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `cedula_medico` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historia_clinica_nutricion`
--

CREATE TABLE `historia_clinica_nutricion` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `motivo_consulta` text NOT NULL,
  `escala_dolor` tinyint(4) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `talla` decimal(5,2) DEFAULT NULL,
  `imc` decimal(5,2) DEFAULT NULL,
  `clasificacion_imc` varchar(50) DEFAULT NULL,
  `perimetro_cintura` decimal(5,2) DEFAULT NULL,
  `perimetro_cadera` decimal(5,2) DEFAULT NULL,
  `icc` decimal(4,2) DEFAULT NULL,
  `perimetro_brazo` decimal(5,2) DEFAULT NULL,
  `pliegue_triceps` decimal(5,2) DEFAULT NULL,
  `pliegue_biceps` decimal(5,2) DEFAULT NULL,
  `pliegue_subescapular` decimal(5,2) DEFAULT NULL,
  `pliegue_iliaco` decimal(5,2) DEFAULT NULL,
  `grasa_corporal` decimal(5,2) DEFAULT NULL,
  `masa_muscular` decimal(5,2) DEFAULT NULL,
  `peso_ideal` decimal(5,2) DEFAULT NULL,
  `peso_usual` decimal(5,2) DEFAULT NULL,
  `perdida_peso_porcentaje` decimal(5,2) DEFAULT NULL,
  `frecuencia_comidas` int(11) DEFAULT NULL,
  `horarios_comida` text DEFAULT NULL,
  `alimentos_consumidos_frecuentes` text DEFAULT NULL,
  `alimentos_rechazados` text DEFAULT NULL,
  `alimentos_alergias` text DEFAULT NULL,
  `intolerancia_alimentos` text DEFAULT NULL,
  `consumo_agua` decimal(4,1) DEFAULT NULL,
  `consumo_alcohol` text DEFAULT NULL,
  `consumo_refrescos` text DEFAULT NULL,
  `actividad_fisica` text DEFAULT NULL,
  `tabaquismo` tinyint(1) DEFAULT NULL,
  `diabetes` tinyint(1) DEFAULT NULL,
  `hipertension` tinyint(1) DEFAULT NULL,
  `dislipidemia` tinyint(1) DEFAULT NULL,
  `hipotiroidismo` tinyint(1) DEFAULT NULL,
  `enfermedad_renal` tinyint(1) DEFAULT NULL,
  `enfermedades_otros` text DEFAULT NULL,
  `medicamentos_actuales` text DEFAULT NULL,
  `suplementos` text DEFAULT NULL,
  `recordatorio_24h` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historia_clinica_odontologica`
--

CREATE TABLE `historia_clinica_odontologica` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `motivo_consulta` text NOT NULL,
  `alergias_medicamentos` text DEFAULT NULL,
  `alergias_materiales` text DEFAULT NULL,
  `enfermedades_sistemicas` text DEFAULT NULL,
  `medicamentos_actuales` text DEFAULT NULL,
  `habito_bruxismo` tinyint(1) DEFAULT NULL,
  `habito_onicofagia` tinyint(1) DEFAULT NULL,
  `habito_succion` tinyint(1) DEFAULT NULL,
  `habito_otros` text DEFAULT NULL,
  `frecuencia_cepillado` varchar(50) DEFAULT NULL,
  `tipo_cepillo` varchar(50) DEFAULT NULL,
  `uso_hilo_dental` tinyint(1) DEFAULT NULL,
  `uso_enjuague` tinyint(1) DEFAULT NULL,
  `escala_dolor` tinyint(4) DEFAULT NULL,
  `odontograma` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historia_clinica_pediatrica`
--

CREATE TABLE `historia_clinica_pediatrica` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `edad_actual` varchar(20) DEFAULT NULL,
  `peso_actual` decimal(5,2) DEFAULT NULL,
  `talla_actual` decimal(5,2) DEFAULT NULL,
  `perimetro_cefalico` decimal(5,2) DEFAULT NULL,
  `semanas_gestacion` int(11) DEFAULT NULL,
  `tipo_parto` enum('eutocico','distocico','cesarea') DEFAULT NULL,
  `lugar_atencion_parto` varchar(100) DEFAULT NULL,
  `peso_nacer` decimal(5,2) DEFAULT NULL,
  `talla_nacer` decimal(5,2) DEFAULT NULL,
  `apgar_1min` int(11) DEFAULT NULL,
  `apgar_5min` int(11) DEFAULT NULL,
  `llanto_inmediato` tinyint(1) DEFAULT NULL,
  `cianosis_neonatal` tinyint(1) DEFAULT NULL,
  `ictericia_neonatal` tinyint(1) DEFAULT NULL,
  `lactancia_materna` tinyint(1) DEFAULT NULL,
  `duracion_lactancia` varchar(50) DEFAULT NULL,
  `ablactacion_inicio` varchar(50) DEFAULT NULL,
  `sostuvo_cabeza` varchar(50) DEFAULT NULL,
  `se_sento` varchar(50) DEFAULT NULL,
  `gatea` varchar(50) DEFAULT NULL,
  `camino` varchar(50) DEFAULT NULL,
  `primeras_palabras` varchar(50) DEFAULT NULL,
  `control_esfinteres` varchar(50) DEFAULT NULL,
  `vacuna_bcg` tinyint(1) DEFAULT NULL,
  `vacuna_hepatitis_b` tinyint(1) DEFAULT NULL,
  `vacuna_pentavalente` varchar(50) DEFAULT NULL,
  `vacuna_rotavirus` varchar(50) DEFAULT NULL,
  `vacuna_neumococo` varchar(50) DEFAULT NULL,
  `vacuna_influenza` varchar(50) DEFAULT NULL,
  `vacuna_srp` varchar(50) DEFAULT NULL,
  `vacuna_varicela` varchar(50) DEFAULT NULL,
  `vacuna_vph` varchar(50) DEFAULT NULL,
  `cartilla_actualizada` tinyint(1) DEFAULT NULL,
  `ahf_diabetes` tinyint(1) DEFAULT NULL,
  `ahf_hipertension` tinyint(1) DEFAULT NULL,
  `ahf_otros` text DEFAULT NULL,
  `enfermedades_previas` text DEFAULT NULL,
  `hospitalizaciones` text DEFAULT NULL,
  `cirugias` text DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `medicamentos_actuales` text DEFAULT NULL,
  `motivo_consulta` text NOT NULL,
  `padecimiento_actual` text DEFAULT NULL,
  `escala_dolor` tinyint(4) DEFAULT NULL,
  `ef_ta` varchar(20) DEFAULT NULL,
  `ef_fc` int(11) DEFAULT NULL,
  `ef_fr` int(11) DEFAULT NULL,
  `ef_temp` decimal(4,1) DEFAULT NULL,
  `ef_spo2` decimal(4,1) DEFAULT NULL,
  `ef_habitus_exterior` text DEFAULT NULL,
  `ef_cabeza` text DEFAULT NULL,
  `ef_ojos` text DEFAULT NULL,
  `ef_oidos` text DEFAULT NULL,
  `ef_nariz` text DEFAULT NULL,
  `ef_boca_garganta` text DEFAULT NULL,
  `ef_cuello` text DEFAULT NULL,
  `ef_torax` text DEFAULT NULL,
  `ef_abdomen` text DEFAULT NULL,
  `ef_genitales` text DEFAULT NULL,
  `ef_extremidades` text DEFAULT NULL,
  `ef_neurologico` text DEFAULT NULL,
  `ef_piel` text DEFAULT NULL,
  `diagnostico` text NOT NULL,
  `cie10_codigo` varchar(10) DEFAULT NULL,
  `plan_terapeutico` text DEFAULT NULL,
  `pronostico` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `cedula_medico` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historia_clinica_psiquiatrica`
--

CREATE TABLE `historia_clinica_psiquiatrica` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `motivo_consulta` text NOT NULL,
  `antecedentes_psiquiatricos_personales` text DEFAULT NULL,
  `antecedentes_psiquiatricos_familiares` text DEFAULT NULL,
  `hospitalizaciones_psiquiatricas` text DEFAULT NULL,
  `intentos_suicidio` text DEFAULT NULL,
  `tratamientos_previos` text DEFAULT NULL,
  `historia_infancia` text DEFAULT NULL,
  `historia_escolar` text DEFAULT NULL,
  `historia_laboral` text DEFAULT NULL,
  `historia_sexual` text DEFAULT NULL,
  `historia_relaciones` text DEFAULT NULL,
  `tabaquismo` text DEFAULT NULL,
  `alcoholismo` text DEFAULT NULL,
  `sustancias` text DEFAULT NULL,
  `padecimiento_actual` text DEFAULT NULL,
  `inicio_sintomas` varchar(100) DEFAULT NULL,
  `escala_dolor` tinyint(4) DEFAULT NULL,
  `em_apariencia` text DEFAULT NULL,
  `em_actitud` text DEFAULT NULL,
  `em_nivel_conciencia` text DEFAULT NULL,
  `em_orientacion` text DEFAULT NULL,
  `em_atencion_concentracion` text DEFAULT NULL,
  `em_memoria` text DEFAULT NULL,
  `em_lenguaje` text DEFAULT NULL,
  `em_pensamiento_forma` text DEFAULT NULL,
  `em_pensamiento_contenido` text DEFAULT NULL,
  `em_alucinaciones` text DEFAULT NULL,
  `em_afecto` text DEFAULT NULL,
  `em_humor` text DEFAULT NULL,
  `em_insight` text DEFAULT NULL,
  `em_juicio` text DEFAULT NULL,
  `em_funciones_ejecutivas` text DEFAULT NULL,
  `diagnostico_dsm` text DEFAULT NULL,
  `diagnostico_cie11` text DEFAULT NULL,
  `eje_biologico` text DEFAULT NULL,
  `eje_psicologico` text DEFAULT NULL,
  `eje_social` text DEFAULT NULL,
  `plan_farmacologico` text DEFAULT NULL,
  `plan_psicoterapeutico` text DEFAULT NULL,
  `plan_social` text DEFAULT NULL,
  `pronostico` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `cedula_medico` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hoja_enfermeria`
--

CREATE TABLE `hoja_enfermeria` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `enfermera_id` int(11) NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `turno` enum('matutino','vespertino','nocturno') NOT NULL,
  `signos_vitales_ta` varchar(20) DEFAULT NULL,
  `signos_vitales_fc` int(11) DEFAULT NULL,
  `signos_vitales_fr` int(11) DEFAULT NULL,
  `signos_vitales_temp` decimal(4,1) DEFAULT NULL,
  `signos_vitales_spo2` decimal(4,1) DEFAULT NULL,
  `glucosa` decimal(5,1) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `escala_dolor` tinyint(4) DEFAULT NULL,
  `balance_hidrico_ingresos` decimal(7,2) DEFAULT NULL,
  `balance_hidrico_egresos` decimal(7,2) DEFAULT NULL,
  `balance_hidrico_total` decimal(7,2) DEFAULT NULL,
  `diuresis` decimal(6,2) DEFAULT NULL,
  `deposiciones` int(11) DEFAULT NULL,
  `medicamentos_administrados` text DEFAULT NULL,
  `procedimientos` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `enfermera_firma` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs_correo`
--

CREATE TABLE `logs_correo` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` varchar(40) NOT NULL COMMENT 'cita, resultado, recordatorio',
  `asunto` varchar(255) DEFAULT NULL,
  `enviado_ok` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `logs_correo`
--

INSERT INTO `logs_correo` (`id`, `paciente_id`, `usuario_id`, `tipo`, `asunto`, `enviado_ok`, `created_at`) VALUES
(1, 16, 1, 'cita', 'Recordatorio de cita — 13/04/2026 a las 16:00', 0, '2026-04-13 19:16:07'),
(2, 25, 18, 'cita', 'Recordatorio de cita — 13/04/2026 a las 16:00', 0, '2026-04-13 19:24:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs_historial`
--

CREATE TABLE `logs_historial` (
  `id` int(11) NOT NULL,
  `tipo` varchar(80) NOT NULL,
  `historial_id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_egreso`
--

CREATE TABLE `nota_egreso` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `ingreso_id` int(11) DEFAULT NULL,
  `fecha_egreso` datetime NOT NULL,
  `tipo_egreso` enum('voluntario','alta_medica','traslado','defuncion','otro') NOT NULL,
  `dias_estancia` int(11) DEFAULT NULL,
  `resumen_evolucion` text DEFAULT NULL,
  `condicion_egreso` text DEFAULT NULL,
  `diagnostico_final` text DEFAULT NULL,
  `cie10_codigo` varchar(10) DEFAULT NULL,
  `tratamiento_egreso` text DEFAULT NULL,
  `indicaciones` text DEFAULT NULL,
  `citas_seguimiento` text DEFAULT NULL,
  `pronostico` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_evolucion`
--

CREATE TABLE `nota_evolucion` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `ingreso_id` int(11) DEFAULT NULL,
  `fecha_hora` datetime NOT NULL,
  `escala_dolor` tinyint(4) DEFAULT NULL,
  `subjetivo` text DEFAULT NULL,
  `ta_sistolica` int(11) DEFAULT NULL,
  `ta_diastolica` int(11) DEFAULT NULL,
  `fc` int(11) DEFAULT NULL,
  `fr` int(11) DEFAULT NULL,
  `temperatura` decimal(4,1) DEFAULT NULL,
  `spo2` decimal(4,1) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `objetivo_exploracion` text DEFAULT NULL,
  `analisis` text DEFAULT NULL,
  `plan` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_ingreso`
--

CREATE TABLE `nota_ingreso` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_ingreso` datetime NOT NULL,
  `servicio` varchar(100) DEFAULT NULL,
  `numero_cama` varchar(20) DEFAULT NULL,
  `motivo_ingreso` text NOT NULL,
  `resumen_historia_clinica` text DEFAULT NULL,
  `exploracion_fisica` text DEFAULT NULL,
  `resultados_estudios` text DEFAULT NULL,
  `diagnosticos_ingreso` text DEFAULT NULL,
  `plan_manejo` text DEFAULT NULL,
  `pronostico` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_postoperatoria`
--

CREATE TABLE `nota_postoperatoria` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `preoperatoria_id` int(11) DEFAULT NULL,
  `fecha_hora_inicio` datetime NOT NULL,
  `fecha_hora_fin` datetime NOT NULL,
  `diagnostico_preoperatorio` text DEFAULT NULL,
  `diagnostico_postoperatorio` text DEFAULT NULL,
  `operacion_planeada` text DEFAULT NULL,
  `operacion_realizada` text DEFAULT NULL,
  `hallazgos` text DEFAULT NULL,
  `tecnica_quirurgica` text DEFAULT NULL,
  `tipo_anestesia` enum('general','regional','local','sedacion') NOT NULL,
  `incidencias_transoperatorias` text DEFAULT NULL,
  `sangrado_estimado` int(11) DEFAULT NULL,
  `soluciones_administradas` text DEFAULT NULL,
  `especimen_enviado` text DEFAULT NULL,
  `conteo_gasas` text DEFAULT NULL,
  `estado_egreso_quirofano` text DEFAULT NULL,
  `plan_postoperatorio` text DEFAULT NULL,
  `cirujano` varchar(200) DEFAULT NULL,
  `ayudante` varchar(200) DEFAULT NULL,
  `instrumentista` varchar(200) DEFAULT NULL,
  `anestesiologo` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_preoperatoria`
--

CREATE TABLE `nota_preoperatoria` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_elaboracion` date NOT NULL,
  `diagnostico_preoperatorio` text NOT NULL,
  `procedimiento_planeado` text NOT NULL,
  `tipo_cirugia` enum('electiva','urgencia','urgente') NOT NULL,
  `riesgo_quirurgico` text DEFAULT NULL,
  `riesgo_anestesico` text DEFAULT NULL,
  `clasificacion_asa` enum('I','II','III','IV','V','VI') DEFAULT NULL,
  `consentimiento_informado` tinyint(1) DEFAULT 0,
  `ayuno_horas` int(11) DEFAULT NULL,
  `premedicacion` text DEFAULT NULL,
  `estudios_preoperatorios` text DEFAULT NULL,
  `grupo_rh` varchar(10) DEFAULT NULL,
  `hemoglobina` decimal(4,1) DEFAULT NULL,
  `hematocrito` decimal(4,1) DEFAULT NULL,
  `plaquetas` int(11) DEFAULT NULL,
  `tp` decimal(5,1) DEFAULT NULL,
  `tpt` decimal(5,1) DEFAULT NULL,
  `creatinina` decimal(4,2) DEFAULT NULL,
  `glucosa_pre` decimal(5,1) DEFAULT NULL,
  `ecg_resultado` text DEFAULT NULL,
  `rx_torax_resultado` text DEFAULT NULL,
  `plan_anestesico` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `cirujano` varchar(200) DEFAULT NULL,
  `anestesiologo` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `numero_expediente` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido_paterno` varchar(100) NOT NULL,
  `apellido_materno` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` enum('masculino','femenino') NOT NULL,
  `curp` varchar(18) DEFAULT NULL,
  `nss` varchar(20) DEFAULT NULL,
  `estado_civil` enum('soltero','casado','divorciado','viudo','union_libre') DEFAULT 'soltero',
  `escolaridad` varchar(100) DEFAULT NULL,
  `ocupacion` varchar(100) DEFAULT NULL,
  `religion` varchar(100) DEFAULT NULL,
  `grupo_etnico` varchar(100) DEFAULT NULL,
  `lugar_nacimiento` varchar(150) DEFAULT NULL,
  `nacionalidad` varchar(100) DEFAULT 'Mexicana',
  `calle` varchar(200) DEFAULT NULL,
  `numero_exterior` varchar(20) DEFAULT NULL,
  `numero_interior` varchar(20) DEFAULT NULL,
  `colonia` varchar(100) DEFAULT NULL,
  `municipio` varchar(100) DEFAULT NULL,
  `estado` varchar(100) DEFAULT NULL,
  `cp` varchar(10) DEFAULT NULL,
  `telefono_casa` varchar(15) DEFAULT NULL,
  `telefono_celular` varchar(15) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `contacto_emergencia_nombre` varchar(200) DEFAULT NULL,
  `contacto_emergencia_parentesco` varchar(50) DEFAULT NULL,
  `contacto_emergencia_telefono` varchar(15) DEFAULT NULL,
  `derechohabiencia` enum('IMSS','ISSSTE','Seguro Popular','PEMEX','SEDENA','SEMAR','Privado','Ninguno') DEFAULT 'Ninguno',
  `numero_derechohabiencia` varchar(50) DEFAULT NULL,
  `archivado` tinyint(1) DEFAULT 0,
  `archivado_motivo` text DEFAULT NULL,
  `archivado_fecha` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `expediente` varchar(20) DEFAULT NULL,
  `medico_id` int(11) DEFAULT NULL,
  `eliminado` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_eliminacion` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `usuario_id`, `numero_expediente`, `nombre`, `apellido_paterno`, `apellido_materno`, `fecha_nacimiento`, `sexo`, `curp`, `nss`, `estado_civil`, `escolaridad`, `ocupacion`, `religion`, `grupo_etnico`, `lugar_nacimiento`, `nacionalidad`, `calle`, `numero_exterior`, `numero_interior`, `colonia`, `municipio`, `estado`, `cp`, `telefono_casa`, `telefono_celular`, `email`, `contacto_emergencia_nombre`, `contacto_emergencia_parentesco`, `contacto_emergencia_telefono`, `derechohabiencia`, `numero_derechohabiencia`, `archivado`, `archivado_motivo`, `archivado_fecha`, `created_at`, `updated_at`, `expediente`, `medico_id`, `eliminado`, `fecha_eliminacion`) VALUES
(1, NULL, '2026-00001', 'Angel Marino', 'Ramos ', 'De la rosa', '2006-12-29', 'masculino', 'GOZC061229HPLNNRA3', 'ASDFGHJJHGFDSDFGHJKL', 'soltero', 'Licenciatura', 'Diseñador de software', 'NO hay', NULL, 'Puebla', 'Mexicana', 'Duraznos ', '6', NULL, 'San MAteo Mendizabal', 'Amozoc', 'Puebla', '72992', '1111111111', '2223989482', 'correo@gmail.com', 'Jovany MUños', 'Padre', '1234567891', 'IMSS', 'no hay', 0, NULL, NULL, '2026-02-25 18:05:59', '2026-02-25 18:05:59', NULL, NULL, 0, NULL),
(2, NULL, '2026-00002', 'martin', 'ramos', 'de la rosa', '2037-03-31', 'masculino', 'mrrsq245', '0987654321', 'soltero', 'Técnico/Tecnológico', 'maestro', 'Musulmana ', NULL, 'Campo', 'Mexicana', '5 calle norte bugambilias 45', '0', '0', 'Siempre viva', 'Puebla', 'Puebla', '45688', '4561237890', '554632870', 'paciente@123.com', '2211793894', 'hermano', '4567890852', 'Ninguno', '', 0, NULL, NULL, '2026-03-12 04:51:13', '2026-03-12 17:29:31', NULL, 26, 0, NULL),
(4, NULL, '2026-00004', 'marino', 'ramos', 'de la rosa', '2026-03-21', 'masculino', 'araaraa4545nad', '0987654321', 'soltero', 'Técnico/Tecnológico', 'estudiante', NULL, NULL, 'puebla', 'Mexicana', '5 calle norte bugambilias 44', '0', '0', 'Siempre viva', 'Puebla', 'Puebla', '45688', '', '', '', '', '', '', 'IMSS', '', 0, NULL, NULL, '2026-03-12 17:32:29', '2026-03-19 16:02:01', NULL, 18, 0, NULL),
(3, NULL, '2026-00003', 'Joaquin ', 'Mendoza ', 'Lopez', '2005-03-12', 'masculino', 'JOAQU68HLMY2N23', '12344', 'soltero', 'Técnico/Tecnológico', 'Estudiante ', 'Católica ', NULL, 'México Puebla', 'Mexicana', 'Calle Ignacio Zaragoza ', '45', '12', 'Las Animas', 'Amozoc', 'Puebla', '72980', '2256369821', '2245689473', 'joaquin@gmail.com', 'Alejandro Leonidez ', 'Padre', '2212686119', 'IMSS', '45688119', 0, NULL, NULL, '2026-03-12 16:13:46', '2026-03-12 16:13:46', NULL, NULL, 0, NULL),
(11, NULL, '2026-00011', 'ricardo ', 'calderon ', 'aguilar ', '1999-07-23', 'masculino', 'AURN640205MPLGMT05', NULL, 'soltero', 'Posgrado', 'trabajador ', 'catolico ', NULL, 'puebla ', 'Mexicana', NULL, NULL, NULL, 'paraiso ', NULL, 'Puebla', '72360', '2223456789', '2213145634', 'ricardo23@gmail.com', NULL, NULL, NULL, 'Ninguno', '143456', 1, 'Archivado por el médico', '2026-03-16', '2026-03-17 01:08:54', '2026-03-17 01:10:08', NULL, 35, 0, NULL),
(5, NULL, '2026-00005', 'Alan', 'Mendez', NULL, '2003-03-19', 'masculino', 'MaMG060f22PLuNVpO', '52200612233', 'casado', 'Licenciatura', 'Abogado', 'Católico ', NULL, 'Puebla', 'Mexicana', '20 de noviembre ', '10090', '15', 'Flor del bosque ', 'Puebla Zaragoza ', 'Puebla', '72222', '221115588', '665221996', 'jdkdkdldk@hfkf.com', 'José ', 'Hermano', '22558877', 'IMSS', '552338383883', 0, NULL, NULL, '2026-03-16 23:26:54', '2026-03-16 23:26:54', NULL, NULL, 0, NULL),
(6, NULL, '2026-00006', 'Ever', 'Ortega ', 'Flores ', '2026-03-16', 'masculino', 'Holeirjf', '22336373', 'soltero', 'Técnico/Tecnológico', 'Estudiante', 'Ninguna ', NULL, 'Puebla', 'Mexicana', 'Calle 3', '2', '13', 'Las luces ', 'Amozoc', 'Puebla', '72980', '222364615', '222354516', '2222@alumno.utp.pue.edu.mx', 'Melissa ', 'Hermana', '2228886146', 'IMSS', '333877373', 0, NULL, NULL, '2026-03-16 23:32:07', '2026-03-16 23:32:07', NULL, NULL, 0, NULL),
(7, NULL, '2026-00007', 'Karla ', 'Najera ', 'Linares ', '2005-09-28', 'femenino', 'NALK050928MPLJNRA9', '86200533254', 'soltero', 'Técnico/Tecnológico', 'Estudiante', 'Cristiana / Catolica', NULL, 'Puebla', 'Mexicana', 'Av.minerales ', '108 B', '108 B', 'San Miguel ', 'Amozoc ', 'Puebla', '72980', '2226420775', '2213585819', 'karlalina06@gmail.com', 'Rosalinda Najera Linares ', 'Hermana', '2226420775', 'IMSS', '17696383082701623844853', 0, NULL, NULL, '2026-03-16 23:35:06', '2026-03-16 23:35:06', NULL, NULL, 0, NULL),
(8, NULL, '2026-00008', 'Ever', 'Ortega ', 'Flores ', '2005-10-19', 'masculino', 'HOLFIRJFUF1957', '22336373', 'soltero', 'Técnico/Tecnológico', 'Estudiante', 'Católica ', NULL, 'Puebla', 'Mexicana', 'Calle 2', '13', '2', 'Las cruces ', 'Amozoc', 'Puebla', '72980', '2223816415', '2223816510', '2222@alumno.utp.pue.edu.mx', 'Melissa ', 'Hermana', '2223816408', 'IMSS', '2223633', 0, NULL, NULL, '2026-03-16 23:47:45', '2026-03-16 23:47:45', NULL, NULL, 0, NULL),
(9, NULL, '2026-00009', 'Selene', 'Chávez', 'Báez', '2006-03-15', 'masculino', 'CABS060315MDFHZN01', '37384738875', 'soltero', 'Técnico/Tecnológico', 'Estudiante', 'Catolica', NULL, 'Puebla, Pue.', 'Mexicana', 'Reforma', '101', '65', 'Centro', 'Amozoc', 'Puebla', '72980', '645343564543', '2212456776', 'selen@gmail.com', 'Camila Chavez Baez', 'Hermana', '6545676545', 'IMSS', '654567645678765', 0, NULL, NULL, '2026-03-17 00:26:23', '2026-03-17 00:26:23', NULL, NULL, 0, NULL),
(10, NULL, '2026-00010', 'Alma ', 'Ramos ', 'Roque', '1998-10-12', 'femenino', 'RARA981012MOCQLRA8', '46210507516', 'soltero', 'Posgrado', 'Química Farmacobióloga ', 'Cristiana', NULL, 'Salina Cruz, Oaxaca', 'Mexicana', 'AV 11 ORIENTE', '6', NULL, 'San José Victoria', 'Amozoc de Mota', 'Puebla', '72980', '97113276890', '2213527590', 'alma.r@gmail.com', 'Angel', 'Papa', '2211793894', 'IMSS', '12345678910', 0, NULL, NULL, '2026-03-17 00:33:15', '2026-03-17 00:59:26', NULL, 36, 0, NULL),
(12, NULL, '2026-00012', 'maria andrea', 'garcia', 'aguilar', '2003-11-07', 'femenino', 'AURN640205MPLGMT05', '', 'casado', 'Primaria incompleta', 'limpiadora', 'cristiana ', NULL, 'puebla ', 'Mexicana', '', '', NULL, 'paraiso', '', 'Puebla', '72360', '2223456789', '2213145634', 'maria34@gmail.com', '', '', '', 'Ninguno', '143456', 0, NULL, NULL, '2026-03-17 01:15:54', '2026-03-17 01:25:43', NULL, 35, 0, NULL),
(13, NULL, '2026-00013', 'Alan', 'Merchan', 'Mata', '2005-07-22', 'masculino', 'MEMA050722HDFRRN02', NULL, 'soltero', 'Técnico/Tecnológico', 'Estudiante', 'Católica', NULL, 'San Martín, Pue.', 'Mexicana', NULL, NULL, NULL, 'Centro', NULL, 'Puebla', '72990', '6543456543', '65445654565', 'alan@upam.edu.mx', NULL, NULL, NULL, 'Ninguno', '34567890987654', 1, 'Archivado por el médico', '2026-03-19', '2026-03-17 01:20:39', '2026-03-19 19:17:26', NULL, 34, 0, NULL),
(14, NULL, '2026-00014', 'Karla', 'Najera ', 'Linares', '2005-09-28', 'femenino', 'NALK050928MPLJNRA9', NULL, 'soltero', 'Técnico/Tecnológico', 'Estudiante y deportista ', 'Cristiana / Catolica', NULL, 'Puebla', 'Mexicana', NULL, NULL, NULL, 'San Miguel ', NULL, 'Puebla', '72980', '2226420775', '2213585819', 'karlalina06@gmail.com', NULL, NULL, NULL, 'Ninguno', '17696383082701623844853', 0, NULL, NULL, '2026-03-17 02:12:28', '2026-03-17 02:12:28', NULL, 14, 0, NULL),
(15, NULL, '2026-00015', 'Juan Pablo ', 'García ', 'Torres', '1992-05-14', 'masculino', 'GATJ920514HDFRRN01', NULL, 'soltero', 'Licenciatura', 'Diseñador gráfico', 'ninguna ', NULL, 'Ciudad de México', 'Mexicana', NULL, NULL, NULL, 'las cruces', NULL, 'Puebla', '72980', ' 22 5678 1234', '22 1234 5678', NULL, NULL, NULL, NULL, 'Ninguno', '9912-92-1234-5', 0, NULL, NULL, '2026-03-17 03:51:28', '2026-03-17 03:51:28', NULL, 41, 0, NULL),
(16, NULL, '2026-00016', 'Juanjo', 'Martines', 'Medina', '2006-07-20', 'masculino', 'MALM200730JJMTOTHA', NULL, 'soltero', 'Técnico/Tecnológico', 'estudiante', 'catolico', NULL, 'puebla', 'Mexicana', NULL, NULL, NULL, 'San Bartolo', NULL, 'Puebla', '75112', '2230689010', '2231203502', 'Juanjo2007@gmail.com', NULL, NULL, NULL, 'Ninguno', 'GMM-2024-987654', 0, NULL, NULL, '2026-03-17 03:52:20', '2026-03-17 03:52:20', NULL, 11, 0, NULL),
(17, NULL, '2026-00017', 'Valeria Sofía', 'Méndez', 'Luna', '1992-08-28', 'femenino', 'MELV920828MDFNNL0', NULL, 'soltero', 'Posgrado', 'Arquitecta', 'catolica', NULL, 'Ciudad de México', 'Mexicana', 'Calle Colima', '220', NULL, 'Copilco Universidad', 'Coyoacán', 'Ciudad de México', '04360', '5552071190', '5598765432', 'val.mendez.arq@outlook.com', 'Carlos Méndez Luna', 'Hermano', '5544332211', 'IMSS', '22458620768', 0, NULL, NULL, '2026-03-17 15:57:42', '2026-03-17 15:57:42', NULL, 42, 0, NULL),
(18, NULL, '2026-00018', 'Ricardo Arturo', 'Jaramillo', 'Ortiz', '1980-01-15', 'masculino', 'JAOR800115HDFRRC0', NULL, 'casado', 'Preparatoria/Bachillerato', 'Operador Logistico', 'catolica', NULL, 'Ciudad de México', 'Mexicana', 'Av. Industrias', '4505', NULL, 'Bella Vista', 'Monterrey', 'Nuevo León', '64410', '8183742050', '8115223344', 'ricardo.jaramillo80@yahoo.com', 'Elena Rivas', 'Esposa', '8199887766', 'IMSS', '22548796232', 0, NULL, NULL, '2026-03-17 16:10:15', '2026-03-17 16:10:15', NULL, 42, 0, NULL),
(19, NULL, '2026-00019', 'Ismael', 'Ortega', 'Mendez', '2006-03-28', 'masculino', 'OEMI060328HMCRNSA6', NULL, 'soltero', 'Licenciatura', 'Técnico', NULL, NULL, 'Estado de México', 'Mexicana', NULL, '209', NULL, 'La santísima', 'Tepeaca', 'Puebla', '75200', '2231020240', '2491219305', 'ismaelortegamendez28@gmail.com', 'Daniela Ortega Mendez', 'Hermana', '2491219305', 'IMSS', NULL, 0, NULL, NULL, '2026-03-19 02:04:46', '2026-03-19 02:04:46', NULL, 45, 0, NULL),
(20, NULL, '2026-00020', 'María', 'Aguilar', 'Ramírez', '1964-02-05', 'femenino', 'AURM640205MPLGMR0', NULL, 'casado', 'Primaria incompleta', 'Limpiadora', 'Puebla', NULL, 'Puebla', 'Mexicana', 'Durazno', '14', NULL, 'Paraiso', 'Puebla', 'Puebla', '72360', '2214144267', '2223313762', 'perribi@icloud.com', 'Andrea', 'Nieta', '2214144267', 'IMSS', 'No tengo', 0, NULL, NULL, '2026-03-19 02:10:14', '2026-03-19 02:10:14', NULL, 35, 0, NULL),
(21, NULL, '2026-00021', 'Cristian', 'Gonzalez', 'Zane', '2006-12-29', 'masculino', 'GOZC061229HPLNNRA', NULL, 'soltero', NULL, NULL, NULL, NULL, 'Puebla', 'Mexicana', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Ninguno', NULL, 0, NULL, NULL, '2026-04-13 19:20:10', '2026-04-13 19:20:10', NULL, 18, 0, NULL),
(22, NULL, '2026-00022', 'Cristian', 'Gonzalez', 'Zane', '2006-12-29', 'masculino', 'GOZC061229HPLNNRA', NULL, 'soltero', NULL, NULL, NULL, NULL, 'Puebla', 'Mexicana', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Ninguno', NULL, 0, NULL, NULL, '2026-04-13 19:20:51', '2026-04-13 19:20:51', NULL, 18, 0, NULL),
(23, NULL, '2026-00023', 'Cristian', 'Gonzalez', 'Zane', '2006-12-29', 'masculino', 'GOZC061229HPLNNRA', NULL, 'soltero', NULL, NULL, NULL, NULL, 'Puebla', 'Mexicana', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Ninguno', NULL, 0, NULL, NULL, '2026-04-13 19:20:51', '2026-04-13 19:20:51', NULL, 18, 0, NULL),
(24, NULL, '2026-00024', 'Cristian', 'Gonzalez', 'Zane', '2006-12-29', 'masculino', 'GOZC061229HPLNNRA', NULL, 'soltero', NULL, NULL, NULL, NULL, 'Puebla', 'Mexicana', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Ninguno', NULL, 0, NULL, NULL, '2026-04-13 19:20:51', '2026-04-13 19:20:51', NULL, 18, 0, NULL),
(25, NULL, '2026-00025', 'Cristian', 'Gonzalez', 'Zane', '2006-12-29', 'masculino', 'GOZC061229HPLNNRA', NULL, 'soltero', 'Técnico/Tecnológico', 'Estudiante', 'Catolica', NULL, 'Puebla', 'Mexicana', 'Duraznos', '6', NULL, 'San Mateo Mendizabal', 'Amozoc', 'Puebla', '72992', '2223989482', '2221316648', 'gonzalezzanecristian@gmail.com', 'Vicente Gonzalez Zane', 'Hermano', '2221315648', 'IMSS', '123456789', 0, NULL, NULL, '2026-04-13 19:23:14', '2026-04-13 19:23:14', NULL, 18, 0, NULL),
(26, NULL, '2026-00026', 'Cristian', 'gonzalez', 'Zane', '2006-12-29', 'masculino', 'GOZC061229HPLNNRA3', NULL, 'soltero', 'Técnico/Tecnológico', 'Trabajador', 'Ateo', NULL, 'Puebla', 'Mexicana', 'Duraznos', '6', NULL, 'San mateo mendizabal', 'Amozoc', 'Puebla', '72992', '2223989482', '2223989482', 'cgonzalezzane@gmail.com', 'Cristina Zane Vera', 'Madre', '2223325923', 'IMSS', '1234567891', 0, NULL, NULL, '2026-04-17 05:00:28', '2026-04-17 05:00:28', NULL, 4, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `receta_medica`
--

CREATE TABLE `receta_medica` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `numero_receta` varchar(50) DEFAULT NULL,
  `fecha_elaboracion` date NOT NULL,
  `diagnostico` text DEFAULT NULL,
  `medicamentos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `referencia_contrarreferencia`
--

CREATE TABLE `referencia_contrarreferencia` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `tipo` enum('referencia','contrarreferencia') NOT NULL,
  `fecha` date NOT NULL,
  `unidad_origen` varchar(200) DEFAULT NULL,
  `unidad_destino` varchar(200) DEFAULT NULL,
  `medico_origen` varchar(200) DEFAULT NULL,
  `medico_destino` varchar(200) DEFAULT NULL,
  `especialidad_destino` varchar(100) DEFAULT NULL,
  `motivo_referencia` text NOT NULL,
  `resumen_clinico` text DEFAULT NULL,
  `estudios_adjuntos` text DEFAULT NULL,
  `diagnostico_actual` text DEFAULT NULL,
  `tratamiento_actual` text DEFAULT NULL,
  `prioridad` enum('urgente','prioritario','electivo') DEFAULT 'electivo',
  `observaciones` text DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `cedula_medico` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resultados_estudio`
--

CREATE TABLE `resultados_estudio` (
  `id` int(10) UNSIGNED NOT NULL,
  `paciente_id` int(10) UNSIGNED NOT NULL,
  `medico_id` int(10) UNSIGNED NOT NULL,
  `tipo` varchar(60) NOT NULL,
  `nombre_estudio` varchar(200) NOT NULL,
  `fecha_estudio` date NOT NULL,
  `institucion` varchar(200) DEFAULT NULL,
  `resultados_json` text DEFAULT NULL COMMENT 'Valores numéricos del laboratorio en JSON',
  `resultados_texto` text DEFAULT NULL,
  `hallazgos` text DEFAULT NULL,
  `impresion_diagnostica` text DEFAULT NULL,
  `medico_interpreta` varchar(200) DEFAULT NULL,
  `interpretacion_medico` text DEFAULT NULL,
  `conducta` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `resultados_estudio`
--

INSERT INTO `resultados_estudio` (`id`, `paciente_id`, `medico_id`, `tipo`, `nombre_estudio`, `fecha_estudio`, `institucion`, `resultados_json`, `resultados_texto`, `hallazgos`, `impresion_diagnostica`, `medico_interpreta`, `interpretacion_medico`, `conducta`, `created_at`) VALUES
(1, 10, 36, 'biometria_hematica', 'Biometría Hemática Completa (BH)', '2026-03-16', 'Laboratorio Clínico Central', '{\"hemoglobina\":\"14.8\",\"hematocrito\":\"44%\",\"leucocitos\":\"7,200\",\"neutrofilos\":\"60%\",\"linfocitos\":\"30%\",\"plaquetas\":\"250,000\"}', 'No se observan alteraciones hematológicas. No hay datos de anemia, infección aguda ni trastornos plaquetarios.', '', '', '', 'Biometría hemática dentro de parámetros normales. No se identifican datos de anemia ni signos de infección sistémica. Los resultados son compatibles con un proceso gastrointestinal funcional o inflamatorio leve, como gastritis, sin repercusión hematológica.', 'Continuar tratamiento con inhibidores de bomba de protones (omeprazol).\r\n\r\nSolicitar prueba para detección de Helicobacter pylori (antígeno en heces o prueba de aliento).\r\n\r\nReforzar medidas higiénico-dietéticas.\r\n\r\nSeguimiento clínico en consulta externa en 4 semanas.\r\n\r\nEn caso de persistencia de síntomas, considerar endoscopia digestiva alta.', '2026-03-17 01:17:37'),
(2, 20, 1, 'electrocardiograma', 'Eelctrocardiograma', '2026-03-24', 'Imss', NULL, NULL, 'Descripcion del histtorial', '12345678765EW', 'Alendro Leonides', 'Tratamiento', 'No', '2026-03-24 14:56:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resultados_laboratorio`
--

CREATE TABLE `resultados_laboratorio` (
  `id` int(11) NOT NULL,
  `solicitud_id` int(11) DEFAULT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_muestra` date DEFAULT NULL,
  `resultados` text DEFAULT NULL,
  `interpretacion` text DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resumen_consulta`
--

CREATE TABLE `resumen_consulta` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `cita_id` int(11) DEFAULT NULL,
  `fecha` date NOT NULL,
  `resumen` text NOT NULL,
  `diagnostico` varchar(300) DEFAULT NULL,
  `indicaciones` text DEFAULT NULL,
  `proxima_cita` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_gabinete`
--

CREATE TABLE `solicitud_gabinete` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_solicitud` date NOT NULL,
  `tipo_estudio` enum('rayos_x','ultrasonido','tomografia','resonancia','densitometria','endoscopia','ecg','otro') NOT NULL,
  `region_anatomica` varchar(200) DEFAULT NULL,
  `diagnostico_presuntivo` text DEFAULT NULL,
  `urgente` tinyint(1) DEFAULT 0,
  `motivo_solicitud` text DEFAULT NULL,
  `informacion_clinica` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `resultado` text DEFAULT NULL,
  `fecha_resultado` date DEFAULT NULL,
  `medico_firma` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_laboratorio`
--

CREATE TABLE `solicitud_laboratorio` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_solicitud` date NOT NULL,
  `diagnostico_presuntivo` text DEFAULT NULL,
  `urgente` tinyint(1) DEFAULT 0,
  `estudios_solicitados` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `traspasos`
--

CREATE TABLE `traspasos` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_origen` int(11) NOT NULL,
  `medico_destino` int(11) NOT NULL,
  `motivo` text DEFAULT NULL,
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `traspasos`
--

INSERT INTO `traspasos` (`id`, `paciente_id`, `medico_origen`, `medico_destino`, `motivo`, `fecha`) VALUES
(1, 2, 0, 4, '', '2026-03-12 14:20:58'),
(2, 2, 4, 26, 'se diagnostico con irregularidades en el habla y comportamiento erratico', '2026-03-12 17:27:51'),
(3, 4, 0, 18, 'se requiere analisis general', '2026-03-12 17:36:16'),
(4, 10, 0, 36, '', '2026-03-17 00:59:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido_paterno` varchar(100) NOT NULL,
  `apellido_materno` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin_supremo','admin','medico','enfermera','recepcionista','laboratorista','paciente','secretaria') DEFAULT 'medico',
  `cedula_profesional` varchar(50) DEFAULT NULL,
  `medico_asignado_id` int(11) DEFAULT NULL COMMENT 'Para rol secretaria: FK al médico asignado',
  `especialidad` varchar(100) DEFAULT NULL,
  `universidad` varchar(150) DEFAULT NULL,
  `anio_titulacion` year(4) DEFAULT NULL,
  `numero_licencia` varchar(50) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `verificado` tinyint(1) DEFAULT 0,
  `aprobado_por` int(11) DEFAULT NULL COMMENT 'FK al usuario admin que aprobó la cuenta',
  `aprobado_en` datetime DEFAULT NULL COMMENT 'Fecha y hora exacta de aprobación',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `consultorio` varchar(50) DEFAULT NULL,
  `numero_consultorio` varchar(20) DEFAULT NULL,
  `nombre_clinica` varchar(200) DEFAULT NULL,
  `direccion_clinica` varchar(300) DEFAULT NULL,
  `archivado` tinyint(1) NOT NULL DEFAULT 0,
  `archivado_motivo` text DEFAULT NULL,
  `archivado_fecha` date DEFAULT NULL,
  `eliminado` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_eliminacion` datetime DEFAULT NULL,
  `motivo_archivado` text DEFAULT NULL,
  `fecha_archivado` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido_paterno`, `apellido_materno`, `email`, `telefono`, `password`, `rol`, `cedula_profesional`, `medico_asignado_id`, `especialidad`, `universidad`, `anio_titulacion`, `numero_licencia`, `activo`, `verificado`, `aprobado_por`, `aprobado_en`, `created_at`, `updated_at`, `consultorio`, `numero_consultorio`, `nombre_clinica`, `direccion_clinica`, `archivado`, `archivado_motivo`, `archivado_fecha`, `eliminado`, `fecha_eliminacion`, `motivo_archivado`, `fecha_archivado`) VALUES
(1, 'Admin', 'Sistema', NULL, 'admin@clinica.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-02-25 05:23:31', '2026-03-09 05:11:37', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(2, '', '', 'dddd', '123@gmail.com', '', '$2y$10$K4vcVYWtZwuTFkwfUAjYm.4fcuvV.q8M..Rru8joDZbk5I0e0KOF.', 'medico', 'ddddddddddd', NULL, 'Endocrinología', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-09 04:12:07', '2026-03-12 03:47:16', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(3, 'Admin', 'Supremo', NULL, 'supremo@clinica.com', NULL, '$2y$10$bu23d5Y7imES2iD.CEcU0urhB8xK89J.JHwldF4hlLa/qqyitMWi6', 'admin_supremo', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-09 05:11:37', '2026-03-17 01:50:10', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(4, 'Cristina', 'Zane', NULL, 'cristina@gmail.com', NULL, '$2y$10$sw4gcMdOolFAyziSo7b40eA8HeWaOJg5Jek4Ujx9LAabs1X3XnXYy', 'medico', '12345678', NULL, 'Psiquiatría', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 03:26:44', '2026-03-12 03:27:28', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(5, 'Jesus', 'Jesus', NULL, 'jesus@correo.com', NULL, '$2y$10$up0Jjvt7tmFMNyYMfyd65O0dmTVF8KnmTZ/.fPdCA7tLWjuo2Ymu.', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 03:31:24', '2026-03-12 03:34:26', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(6, 'Luis', 'Martinez', 'Gonzales', 'lm4346014@gmail.com', '2334455667', '$2y$10$YmJFHue6D3Kp.lEOE1z4euWdufww8nC76o9ukAaJkgLhPb9lMaLY.', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 03:41:08', '2026-03-12 03:47:13', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(7, 'DIEGO', 'Flores', NULL, 'd.floresf@upam.edu.mx', NULL, '$2y$10$/BzyUbANVZ79iYisyTzoyO7OHNKPKHJjhk3XMc9OyJwNkd0.lJL2m', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 03:51:01', '2026-03-12 03:53:59', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(8, 'Han', 'Solo', 'Verger', 'ederf5298@gmail.com', '12626262', '$2y$10$TaOU2atCZBrrC4c1JRC/AuKtN7xrw5d3.a6zqHv6t4pMWwrQmIk3u', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 03:53:16', '2026-03-12 03:53:57', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(9, 'Diego Daniel', 'Lerista', NULL, 'd.leristal@upam.edu.mx', NULL, '$2y$10$cHQZVQCHlrTNdrp.LAZu9eCvFZI2m2aUj4ba9Uzo0nprli2gDKScm', 'medico', '67891954', NULL, 'Psiquiatría', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 03:56:29', '2026-03-12 03:57:52', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(10, 'Alejandro', 'Leonides', NULL, 'leonidesalejandro841@gmail.com', NULL, '$2y$10$XA1dCI5s8FEdH/cpJ6rX6ugd4D636bY6QhHUzpfyUSFB4Ti8NvIza', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 03:58:58', '2026-03-12 04:02:43', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(11, 'jhovanni', 'Flores', NULL, 'jhovanni1607@gmail.com', NULL, '$2y$10$.fS7PpbwBGkWDm4NMszxx.n86Q9hfFD0ArjPUF0u6BIDWkq0fyrjq', 'medico', '22406054', NULL, 'Medicina General', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 03:59:40', '2026-03-12 04:02:41', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(12, 'Oscar Uriel', 'Martínez', 'Castañeda', 'oscarmarrinez456@gmail.com', '2211828382', '$2y$10$KYRY/m2V04Sn5ABmIcZHHu9dQCtl/Kzr7qcotOS6odiPS67J5NXM2', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 04:05:27', '2026-03-12 04:09:03', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(13, 'Marino', 'Ramos de la Rosa', NULL, 'admin@123.com', NULL, '$2y$10$EPOk43K4oQ44VeO3iQWBC.jOt2eb0aGanmGINWz/BR6gc41srVOZS', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 04:06:28', '2026-03-12 04:09:01', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(14, 'Karla', 'Najera', NULL, 'k.najeral@upam.edu.mx', NULL, '$2y$10$ScM4v6ogH81Es6z8TJ1BZuCfaG.T659lXFY82RztSoWL9j3P0hGCi', 'medico', '98765413', NULL, 'Dermatología', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 04:06:48', '2026-03-12 04:08:57', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(15, 'Ismael', 'Ortega', 'Mendez', 'ismaelortegamendez28@gmail.com', '2491219305', '$2y$10$Vig9dv./eKFZygutQMOA1./AC.bUUv4b9T5QXbacghSM6CXIJPq3a', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 04:07:31', '2026-03-12 04:08:53', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(16, 'Oscar Uriel', 'Martínez', 'Castañeda', 'o.martinezc@upam.edu.mx', '2211828382', '$2y$10$xsHeqVwBrrbuccB09ilD1eSrrjqKbkB/RvftJ0SBfAL3oU/tl1CoG', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 04:10:12', '2026-03-12 04:10:30', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(17, 'María Andrea', 'Garcia', 'Aguilar', 'perribi@icloud.com', '2214144267', '$2y$10$TRcwDDfo8xFFrGnnksr4qeZUgHmBmvLu6Uwq6qGiknCn2jabUxk9y', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 04:11:48', '2026-03-12 04:14:04', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(18, 'Angel Marino', 'Ramos', NULL, 'medico@otro.com', NULL, '$2y$10$zxlTVCzL0Y1l1jVz2yfv6OVkZb8UD3Wh.AFz/nz9LVK7KmdvZRLca', 'medico', 'Root$123', NULL, 'Otra', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 04:24:22', '2026-03-12 04:24:46', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(19, 'Vanessa', 'VALENCIA', 'HERNANDEZ', 'vanesa27hrz@gmail.com', '2225207725', '$2y$10$EYKS8EjSM11P8Gjas9hF..X6OR9MWJnNTjrD3FMuH3wiU1/3IttpW', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 04:25:50', '2026-03-12 04:38:38', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(20, 'JESUS ARMANDO', 'HERNANDEZ', 'LEZA', 'j.hernandezle@upam.edu.mx', '5647016396', '$2y$10$g2AHACM1XhDouKZR1j2sLOa8g3qc4UR4SV8Tw5tnSzDhtT974K.kK', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 13:38:59', '2026-03-12 14:24:07', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(21, 'Giovanni', 'Muñoz', 'Mendoza', 'gm0919850@gmail.com', '2212632168', '$2y$10$4e7TvYIU4i0auzHCFGyDte.2q0pNT6c7dD56RRFvO31scg/i8WHaa', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 16:12:40', '2026-03-12 16:15:07', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(22, 'Chávez', 'Báez', 'Selene', 'selenebaez263@gmail.com', '2212362510', '$2y$10$O6mptB2cOvgN6xSFGTfKtuNn4hzp82KMWCS/oRLobfaRKQl9/zVsi', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 16:12:45', '2026-03-12 16:15:01', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(23, 'Alan', 'Merchan', 'Mata', 'a.merchanm@upam.edu.mx', '2451076820', '$2y$10$hlSCX1ehySpxpr.LOKxyQe7qdiJYyO6P2D0whNHz64e6I3s.pkTpS', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 16:14:08', '2026-03-12 16:14:56', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(24, 'Alejandro', 'Leonides', NULL, 'a.leonidesga@upam.edu.mx', NULL, '$2y$10$4HFI8CdYWXEpR70GIolIiOKCXTvj7rARZ1BWKTIVx/KI5KnM3bcVa', 'medico', '55667788', NULL, 'Medicina General', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 16:15:29', '2026-03-12 16:15:52', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(25, 'Nertamid Galilea', 'Roque', 'Velasquez', 'n.roquev@gmail.com', '2213527590', '$2y$10$tfr5ulFZc6lCOqFi7qULvO/ftTcDMO38hgA/1zDwoQgzfR947/Gve', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 16:38:17', '2026-03-12 16:38:46', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(26, 'Nertamid Galilea', 'Roque', NULL, 'nertamid@gmail.com', NULL, '$2y$10$RTuB8Ps8ML.sGbWoFu3IWO50vO7hhtodEjDLMGY8299sl7ZllMqUG', 'medico', '25557690', NULL, 'Neurología', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 16:42:51', '2026-03-12 16:42:59', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(27, 'ever', 'ortega', NULL, 'edero4062@gmail.com', NULL, '$2y$10$I4NyIBO0py3aOFgEnuKkvOfUsUIaEvVdxJV2LAqVB5fZQ5b3V8kSy', 'medico', '23325665', NULL, 'Cardiología', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-12 19:47:49', '2026-03-16 21:57:09', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(28, 'GERALDINE LUCERO', 'NAVARRETE', 'PEREZ', 'g.navarretep@upam.edu.mx', '2212517678', '$2y$10$6pSoqQuiJKhnNBz6s6pjxejBm4OMymgrvtdZUGQH8351v9C4xk1TW', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-13 01:24:10', '2026-03-16 21:55:35', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(29, 'Ever', 'Ortega', 'Flores', 'e.ortegaf@upam.edu.mx', '2223816415', '$2y$10$HZaDgiKYYdKploT4ZCX1w.TL1mZZKS10xtcJHPOHllvSPISl2jXou', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-16 22:14:21', '2026-03-16 22:18:20', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(30, 'marino', 'ramos', 'de la rosa', 'angelmarinoram@gmail.com', '1234567890', '$2y$10$slqD5Xa2ONOjlvtG4FmGXeSNzZrQF1UutMGGSfH9.rJh6ae4C2tbW', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-16 22:25:07', '2026-03-16 22:25:20', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(31, 'Giovanni', 'Muñoz', NULL, 'g.munozm@upam.edu.mx', NULL, '$2y$10$1ldDIHCCKXCYHDG3p9S56.gr1RRNb8D4yjnanQnfqB1W3ECIzWZuS', 'medico', 'Si', NULL, 'Ginecología y Obstetricia', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-16 23:19:04', '2026-03-16 23:21:33', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(32, 'Giovani', 'Muñoz', NULL, 'gustavovifalmorales12kv@gmail.com', '2212632168', '$2y$10$AbGEaGDOpTGyaLOX2NYHyONrBu51lTp7Y2X7v193ooixH20mcxHk.', 'medico', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-16 23:23:40', '2026-03-16 23:24:18', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(33, 'Joaquin Alberto', 'Hernández', NULL, 'j.hernandezh@upam.edu.mx', NULL, '$2y$10$6V.vgRoV0Z8ejd1zzWv5J.ogfeodPH0FJiIB00d6E9LRUELvQz7BO', 'medico', '17934862', NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-16 23:37:45', '2026-03-16 23:38:05', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(34, 'JESUS ARMANDO', 'HERNANDEZ', 'LEZA', 'yisusleza@gmail.com', '5647016395', '$2y$10$KSdW1WoM9gHpHb4QdE.IAeYSpEpd.5VKR3ExcGsZRPzip9uYYtwRW', 'medico', '5566677765443456654', NULL, 'Psiquiatría', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-16 23:55:23', '2026-03-16 23:57:46', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(35, 'Andrea', 'Garcia', NULL, 'm.garciaag@upam.edu.mx', NULL, '$2y$10$xwZoulBiOglvKPUq0s1Sc.Lh1eI5lDBz7wYT7hTfYoi9g5o2UM/6C', 'medico', '23456678', NULL, 'Pediatría', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-17 00:02:58', '2026-03-17 00:07:00', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(36, 'Nertamid', 'Roque', NULL, 'nertamidroque@gmail.com', NULL, '$2y$10$PZWda57tRS5ZY.kcxMjnj.zBMp7xTHRpMx.61HKnIet30X9jAjhx2', 'medico', '2552768090', NULL, 'Gastroenterología', NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-17 00:05:50', '2026-03-17 00:06:58', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(37, 'Pedro Angel', 'Manuel', 'López', 'p.manuell@upam.edu.mx', '2222581034', '$2y$10$WF4a/2qZjDB/I0bCkoV/O.v/MYHTN5M/YceciiOC0HR9nx4eFk0vW', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-17 00:35:58', '2026-03-17 00:43:59', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(38, 'andrea', 'garcia', 'aguilar', 'perribi@xn--cloud-xfa.com', '2214144267', '$2y$10$ahsU3Yqk2ydeQrrCkePjEufzgEvOwrH5bx8x6DqzYzf5PcDVhyilC', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-17 00:44:35', '2026-03-17 00:52:04', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(39, 'MARIA', 'garcia', 'AGUILAR', 'aguil01961@gmail.com', '2214144267', '$2y$10$i3FmWmfM4m67o5g15L6ORuE4RwiIsE6l6/BWgDT3wTu9Y3ywRtmMq', 'paciente', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, '2026-03-17 00:53:10', '2026-03-17 00:55:55', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(40, 'Salvador', 'Garcia', NULL, 's.garciah@upam.edu.mx', NULL, '$2y$10$Cg0gyjFf7feSr2.rMm93Du9jpcUA6VwLUkcpQdFkBi4tKfr.kzPM6', 'medico', '24032038', NULL, 'Psiquiatría', NULL, NULL, NULL, 1, 1, 1, '2026-03-16 19:36:52', '2026-03-17 01:00:04', '2026-03-17 02:36:52', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(41, 'Lucero', 'Navarrete', NULL, 'lucsalas111@gmail.com', NULL, '$2y$10$pHCw8q9M3tJUbMex1oUWuOSWiaEIlrm86V9nscw7TH.uipt2srkjS', 'medico', '19942001', NULL, 'Psiquiatría', NULL, NULL, NULL, 1, 1, 1, '2026-03-16 19:36:49', '2026-03-17 01:05:58', '2026-03-17 02:36:49', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(42, 'Vanessa', 'VALENCIA', 'HERNANDEZ', 'v.valenciah@upam.edu.mx', '2225207725', '$2y$10$rW3Zvr411i0nQNtG.WklzuCFvzvzOKx1ejbnpeZko9L/XleYSynPe', 'medico', '23546798', NULL, 'Cirugía General', NULL, NULL, NULL, 1, 1, 1, '2026-03-16 19:36:46', '2026-03-17 01:55:11', '2026-03-17 02:36:46', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(43, 'Rojas López Eric David', 'Rojas López Eric David', 'Rojas López Eric David', 'davidrojaslp25@gmail.com', '2211437553', '$2y$10$T.tPnx4k4SStRtvgL9HITeUqrC5g0Z78wJJx0ClFquV.HX8dtCd1a', 'medico', '22114375', NULL, 'Radiología e Imagen', NULL, NULL, NULL, 1, 1, 13, '2026-03-17 08:18:51', '2026-03-17 15:17:15', '2026-03-17 15:18:51', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(44, 'DIEGO', 'FLORES', 'FLORES', 'floresfloresdiego64@gmail.com', NULL, '$2y$10$c125slQWonMjhQUIWS0zz.H2xzEaXf79S4LN0/5/0LMcYnij/SlhC', 'medico', NULL, NULL, 'Nutrición', NULL, NULL, NULL, 1, 1, 1, '2026-03-18 19:00:35', '2026-03-19 01:53:04', '2026-03-19 02:00:35', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL),
(45, 'Ismael', 'Ortega', 'Mendez', 'i.ortegam@upam.edu.mx', '2491219305', '$2y$10$iqZKYhmm.S8POBwWiG594u1yl9dfKIU.zYyHnqolvijnpRMZn3A7G', 'medico', '34567789', NULL, 'Medicina General', NULL, NULL, NULL, 1, 1, 1, '2026-03-18 19:00:32', '2026-03-19 01:58:31', '2026-03-19 02:00:32', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alergias`
--
ALTER TABLE `alergias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `registrado_por` (`registrado_por`);

--
-- Indices de la tabla `antecedentes_heredo_familiares`
--
ALTER TABLE `antecedentes_heredo_familiares`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Indices de la tabla `antecedentes_no_patologicos`
--
ALTER TABLE `antecedentes_no_patologicos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Indices de la tabla `certificado_medico`
--
ALTER TABLE `certificado_medico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `consentimiento_informado`
--
ALTER TABLE `consentimiento_informado`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `escala_dolor`
--
ALTER TABLE `escala_dolor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `evolucion_signos`
--
ALTER TABLE `evolucion_signos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `historia_clinica_general`
--
ALTER TABLE `historia_clinica_general`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `historia_clinica_ginecologia`
--
ALTER TABLE `historia_clinica_ginecologia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `historia_clinica_pediatrica`
--
ALTER TABLE `historia_clinica_pediatrica`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `historia_clinica_psiquiatrica`
--
ALTER TABLE `historia_clinica_psiquiatrica`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `hoja_enfermeria`
--
ALTER TABLE `hoja_enfermeria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `enfermera_id` (`enfermera_id`);

--
-- Indices de la tabla `logs_correo`
--
ALTER TABLE `logs_correo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_lc_paciente` (`paciente_id`),
  ADD KEY `idx_lc_usuario` (`usuario_id`);

--
-- Indices de la tabla `logs_historial`
--
ALTER TABLE `logs_historial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_medico` (`medico_id`),
  ADD KEY `idx_paciente` (`paciente_id`);

--
-- Indices de la tabla `nota_egreso`
--
ALTER TABLE `nota_egreso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `nota_evolucion`
--
ALTER TABLE `nota_evolucion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `nota_ingreso`
--
ALTER TABLE `nota_ingreso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `nota_postoperatoria`
--
ALTER TABLE `nota_postoperatoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `nota_preoperatoria`
--
ALTER TABLE `nota_preoperatoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_expediente` (`numero_expediente`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_pac_archivado` (`archivado`);

--
-- Indices de la tabla `referencia_contrarreferencia`
--
ALTER TABLE `referencia_contrarreferencia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `resultados_estudio`
--
ALTER TABLE `resultados_estudio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_re_paciente` (`paciente_id`),
  ADD KEY `idx_re_medico` (`medico_id`);

--
-- Indices de la tabla `resultados_laboratorio`
--
ALTER TABLE `resultados_laboratorio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `solicitud_id` (`solicitud_id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `resumen_consulta`
--
ALTER TABLE `resumen_consulta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`),
  ADD KEY `cita_id` (`cita_id`);

--
-- Indices de la tabla `solicitud_gabinete`
--
ALTER TABLE `solicitud_gabinete`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`);

--
-- Indices de la tabla `traspasos`
--
ALTER TABLE `traspasos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_origen` (`medico_origen`),
  ADD KEY `medico_destino` (`medico_destino`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_aprobado_por` (`aprobado_por`),
  ADD KEY `idx_medico_asignado` (`medico_asignado_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alergias`
--
ALTER TABLE `alergias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `antecedentes_heredo_familiares`
--
ALTER TABLE `antecedentes_heredo_familiares`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `antecedentes_no_patologicos`
--
ALTER TABLE `antecedentes_no_patologicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `certificado_medico`
--
ALTER TABLE `certificado_medico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `consentimiento_informado`
--
ALTER TABLE `consentimiento_informado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `escala_dolor`
--
ALTER TABLE `escala_dolor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `evolucion_signos`
--
ALTER TABLE `evolucion_signos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historia_clinica_general`
--
ALTER TABLE `historia_clinica_general`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `historia_clinica_ginecologia`
--
ALTER TABLE `historia_clinica_ginecologia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historia_clinica_nutricion`
--
ALTER TABLE `historia_clinica_nutricion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historia_clinica_odontologica`
--
ALTER TABLE `historia_clinica_odontologica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historia_clinica_pediatrica`
--
ALTER TABLE `historia_clinica_pediatrica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historia_clinica_psiquiatrica`
--
ALTER TABLE `historia_clinica_psiquiatrica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hoja_enfermeria`
--
ALTER TABLE `hoja_enfermeria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `logs_correo`
--
ALTER TABLE `logs_correo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `logs_historial`
--
ALTER TABLE `logs_historial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `nota_egreso`
--
ALTER TABLE `nota_egreso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `nota_evolucion`
--
ALTER TABLE `nota_evolucion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `nota_ingreso`
--
ALTER TABLE `nota_ingreso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `nota_postoperatoria`
--
ALTER TABLE `nota_postoperatoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `nota_preoperatoria`
--
ALTER TABLE `nota_preoperatoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `receta_medica`
--
ALTER TABLE `receta_medica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `referencia_contrarreferencia`
--
ALTER TABLE `referencia_contrarreferencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `resultados_estudio`
--
ALTER TABLE `resultados_estudio`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `resultados_laboratorio`
--
ALTER TABLE `resultados_laboratorio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `resumen_consulta`
--
ALTER TABLE `resumen_consulta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitud_gabinete`
--
ALTER TABLE `solicitud_gabinete`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitud_laboratorio`
--
ALTER TABLE `solicitud_laboratorio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `traspasos`
--
ALTER TABLE `traspasos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
ALTER TABLE `consentimiento_informado` ADD COLUMN `medico_firma` TEXT;
ALTER TABLE `historia_clinica_nutricion` ADD COLUMN `diagnostico_nutricional` TEXT;
ALTER TABLE `historia_clinica_nutricion` ADD COLUMN `requerimiento_calorico` TEXT;
ALTER TABLE `historia_clinica_nutricion` ADD COLUMN `requerimiento_proteico` TEXT;
ALTER TABLE `historia_clinica_nutricion` ADD COLUMN `plan_alimentacion` TEXT;
ALTER TABLE `historia_clinica_nutricion` ADD COLUMN `metas` TEXT;
ALTER TABLE `historia_clinica_nutricion` ADD COLUMN `seguimiento` TEXT;
ALTER TABLE `historia_clinica_nutricion` ADD COLUMN `nutriologo_firma` TEXT;
ALTER TABLE `historia_clinica_nutricion` ADD COLUMN `cedula_nutriologo` TEXT;
ALTER TABLE `receta_medica` ADD COLUMN `indicaciones_generales` TEXT;
ALTER TABLE `receta_medica` ADD COLUMN `dieta` TEXT;
ALTER TABLE `receta_medica` ADD COLUMN `reposo` TEXT;
ALTER TABLE `receta_medica` ADD COLUMN `proxima_cita` TEXT;
ALTER TABLE `receta_medica` ADD COLUMN `notas` TEXT;
ALTER TABLE `receta_medica` ADD COLUMN `especialidad` TEXT;
ALTER TABLE `solicitud_laboratorio` ADD COLUMN `instrucciones_preparacion` TEXT;
ALTER TABLE `solicitud_laboratorio` ADD COLUMN `observaciones` TEXT;
ALTER TABLE `solicitud_laboratorio` ADD COLUMN `medico_firma` TEXT;
