-- phpMyAdmin SQL Dump
-- version 4.1.12
-- http://www.phpmyadmin.net
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-09-2014 a las 04:31:31
-- Versión del servidor: 5.6.16
-- Versión de PHP: 5.5.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `mimb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE IF NOT EXISTS `categoria` (
  `id_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(25) NOT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nombre_categoria`) VALUES
(1, 'Artesania'),
(2, 'Cuadro'),
(3, 'Instrumento');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dificultad`
--

CREATE TABLE IF NOT EXISTS `dificultad` (
  `id_dificultad` int(11) NOT NULL AUTO_INCREMENT,
  `nivel_dificultad` varchar(15) NOT NULL,
  PRIMARY KEY (`id_dificultad`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Volcado de datos para la tabla `dificultad`
--

INSERT INTO `dificultad` (`id_dificultad`, `nivel_dificultad`) VALUES
(1, 'Basico'),
(2, 'Medio'),
(3, 'Avanzado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluacion`
--

CREATE TABLE IF NOT EXISTS `evaluacion` (
  `id_evaluacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `id_dificultad` int(11) NOT NULL,
  `cant_correctas` int(11) NOT NULL,
  `cant_incorrectas` int(11) NOT NULL,
  `puntaje` int(11) NOT NULL,
  `estado_evalu` varchar(15) NOT NULL,
  PRIMARY KEY (`id_evaluacion`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `item`
--

CREATE TABLE IF NOT EXISTS `item` (
  `id_item` int(11) NOT NULL AUTO_INCREMENT,
  `id_sala` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `id_vitrina` int(11) NOT NULL,
  `nombre_item` varchar(50) NOT NULL,
  `descrip_item` varchar(700) NOT NULL,
  `numero_votos` int(11) NOT NULL,
  `score_total` int(11) NOT NULL,
  `media` decimal(10,0) NOT NULL,
  `url_imagen` varchar(100) DEFAULT NULL,
  `url_sonido` varchar(100) DEFAULT NULL,
  `url_swf` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_item`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=18 ;

--
-- Volcado de datos para la tabla `item`
--

INSERT INTO `item` (`id_item`, `id_sala`, `id_categoria`, `id_vitrina`, `nombre_item`, `descrip_item`, `numero_votos`, `score_total`, `media`, `url_imagen`, `url_sonido`, `url_swf`) VALUES
(1, 0, 3, 1, 'Guitarra', 'Guitarra Instrumento Musical de 6 cuerdas de sonidos agudos y graves', 0, 45, '0', '../imagenes/Items/Ejemploguitarra.jpg', '../Musica/Guitarra.mp3', '../Flash/afinador.swf'),
(2, 0, 3, 1, 'Charango', 'Instrumento de cuerdas de 5 cuerdas dobles usado en el arte andino sudamenricano asdhajshdsdhskjhdjshdjahksjhdjashdjahskjdhakjshdjahsdjhasdhakjshdkjahskjdhaksjhdjashdjkhaskjdhajkshdkjashdjkshjdh\n\n', 0, 50, '0', '../imagenes/Items/Ejemplocharango.jpg', '../Musica/Charango.mp3', '../Flash/charango.swf'),
(3, 1, 1, 1, 'Sicu', 'Instrumento formado por hileras de flautillas, ordenadas de mayores a menores.', 0, 0, '0', '../imagenes/Items/Sicu.jpg', NULL, NULL),
(4, 1, 1, 1, 'Cantaro', 'Cántaro es un recipiente o vasija hecho de barro o de algún metal u otro material impermeable, que sirve para guardar, conservar y transportar líquidos.', 0, 20, '0', '../imagenes/Items/Cantaros.jpg', NULL, NULL),
(5, 1, 1, 1, 'Ocarina', 'La ocarina, es un pequeño instrumento de viento sin llaves, descendiente de primitivos silbatos hechos de barro o de hueso.', 0, 0, '0', '../imagenes/Items/Ocarinas.jpg', NULL, NULL),
(6, 1, 1, 1, 'Tubos de Quena', 'La Quena es un instrumento de viento de bisel, usado de modo tradicional por los habitantes de los Andes centrales. La quena es tradicionalmente de caña o madera y tiene un total de siete agujeros, seis al frente y uno atrás, para el pulgar.', 0, 0, '0', '../imagenes/Items/TubosdeQuena.jpg', NULL, NULL),
(7, 1, 1, 1, 'Flautillas', 'Instrumento similar a la llamada quena.  Posee de tres a seis agujeros. Los más antiguos sólo disponían de tres. Se usa para simple recreación, para atraer al sexo femenino o - menos común - para bailar. ', 0, 10, '0', '../imagenes/Items/Flautillas.jpg', NULL, NULL),
(8, 1, 1, 2, 'Nasere - Aguaramimbi', 'Aerófono esferiodal, en forma de silbato que aún se utiliza. Se construye en madera dura (quebracho, palo santo o palo mataco), a la que se practican cuatro orificios en su borde.', 0, 0, '0', '../imagenes/Items/Nasere.jpg', NULL, NULL),
(9, 1, 1, 2, 'Arte Plumario', 'Arte plumario o arte plumaria es el arte cuya materia son las plumas.Desde la prehistoria se desarrolla la actividad humana de elaborar arreglos personales con plumas de aves; de acuerdo a las especies y tradiciones que se encuentran en cada región.', 0, 0, '0', '../imagenes/Items/ArtePlumario.jpg', NULL, NULL),
(10, 1, 3, 2, 'Serene - Silbato Guerrero', 'Pequeño silbato usado por los guerreros indigenas para animar a los compañeros antes y  durante la batalla.', 0, 0, '0', '../imagenes/Items/Serene.jpg', NULL, NULL),
(11, 1, 3, 3, 'Silbatana de Hueso', 'Se trata de un tubo de aprox. 30 cm de longitud con un solo orificio en la parte superior que hace de boquilla, es tocado con un efecto de encantamiento para ahuyentar a los malignos.', 0, 5, '0', '../imagenes/Items/SilbatanaHueso.jpg', NULL, NULL),
(12, 1, 1, 3, 'Figura Litica', 'Un pequeño tallado hecho de roca volcanica negra, parece estar tocando un tambor.', 0, 0, '0', '../imagenes/Items/FiguraLitica.jpg', NULL, NULL),
(13, 1, 1, 3, 'Sicus de Huso', 'Pequeños sicus de diversos tamaños fabricados con huesos de aves con extremidades largas.', 0, 0, '0', '../imagenes/Items/SicusHueso.jpg', NULL, NULL),
(14, 1, 1, 3, 'Plumas de Loro', 'Un mediano baston forrado en su totalidad con plumas de loro de los valles.', 0, 0, '0', '../imagenes/Items/PlumasLoro.jpg', NULL, NULL),
(15, 1, 1, 3, 'Vasija Silbadora', 'Las vasijas silbadoras son utilizadas desde tiempos ancestrales en sesiones de curación\r\ntrabajando con el poder de sus sonidos y la unión de los 4 elementos de la naturaleza en vibraciones sagradas.', 0, 0, '0', '../imagenes/Items/VasijaSilbadora.jpg', NULL, NULL),
(16, 1, 1, 4, 'Arco y Flecha 1', 'Un arco es un arma impulsora que se usa para disparar flechas sobre un blanco distante.', 0, 0, '0', '../imagenes/Items/Arco1.jpg', NULL, NULL),
(17, 1, 1, 4, 'Arco y Flecha 2', 'Un arco es un arma impulsora que se usa para disparar flechas sobre un blanco distante.', 0, 0, '0', '../imagenes/Items/Arco2.jpg', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pregunta`
--

CREATE TABLE IF NOT EXISTS `pregunta` (
  `id_pregunta` int(11) NOT NULL AUTO_INCREMENT,
  `id_dificultad` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `descripcion` varchar(150) NOT NULL,
  `resp_1` varchar(50) NOT NULL,
  `resp_2` varchar(50) NOT NULL,
  `resp_3` varchar(50) NOT NULL,
  `resp_4` varchar(50) NOT NULL,
  `resp_correcta` varchar(50) NOT NULL,
  `tipo` varchar(15) NOT NULL,
  `url_multimedia` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pregunta`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Volcado de datos para la tabla `pregunta`
--

INSERT INTO `pregunta` (`id_pregunta`, `id_dificultad`, `id_categoria`, `descripcion`, `resp_1`, `resp_2`, `resp_3`, `resp_4`, `resp_correcta`, `tipo`, `url_multimedia`) VALUES
(1, 2, 2, 'Â¿Que es?', 'a', 'b', 'r3', 'r4', 'b', 'Teorico', NULL),
(2, 2, 2, 'Â¿Cual es?', 'g', 'h', 'j', 'k', 'k', 'Teorico', NULL),
(3, 1, 2, 'Â¿Que paso?', 'asd', 'qwe', 'r3', 'g', 'asd', 'Teorico', NULL),
(4, 2, 2, 'Â¿Como es?', 'z', 'x', 'c', 'g', 'c', 'Teorico', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sala`
--

CREATE TABLE IF NOT EXISTS `sala` (
  `id_sala` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_sala` varchar(25) NOT NULL,
  `descripcion_sala` varchar(200) NOT NULL,
  `cant_item` int(11) NOT NULL,
  `url_sala` varchar(100) NOT NULL,
  PRIMARY KEY (`id_sala`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Volcado de datos para la tabla `sala`
--

INSERT INTO `sala` (`id_sala`, `nombre_sala`, `descripcion_sala`, `cant_item`, `url_sala`) VALUES
(0, 'Sala de Prueba', 'Sala creada para realizar pruebas en el sistema, no contiene datos relevantes', 0, 'flash/Mapa.swf'),
(1, 'Mapa', 'Mapa InstruMusicoGrafico de Bolivia', 10, 'flash/Mapa.swf'),
(2, 'Instrumentos Prehispanico', 'Descripcion', 20, 'flash/Sala2.swf'),
(3, 'a', 'v', 30, 'flash/Mapa.swf');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE IF NOT EXISTS `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `pass` varchar(150) NOT NULL,
  `email` varchar(50) NOT NULL,
  `estado` varchar(50) NOT NULL,
  `nivel` varchar(50) NOT NULL,
  `nivel_eva` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `nombre`, `apellidos`, `usuario`, `pass`, `email`, `estado`, `nivel`, `nivel_eva`) VALUES
(1, 'aaa', 'bbb', 'Usu1', '202cb962ac59075b964b07152d234b70', 'ccc', 'Habilitado', 'Usuario', 'Basico'),
(2, 'Edson', 'Ibanez Villacorta', 'CC', 'e0323a9039add2978bf5b49550572c7c', 'prueba@gmail.com', 'Habilitado', 'Administrador', 'Basico'),
(3, 'Juan', 'Perez', 'Deshabilitado', '202cb962ac59075b964b07152d234b70', 'prueba@hotmail.com', 'Deshabilitado', 'Usuario', 'Basico'),
(4, 'CC', 'Paz Hurtado', 'Adm1', '7815696ecbf1c96e6894b779456d330e', 'admin@123.com', 'Habilitado', 'Administrador', 'Basico'),
(5, 'Luis', 'Paz Hurtado', 'Adm2', '962012d09b8170d912f0669f6d7d9d07', 'admin@123.com', 'Habilitado', 'Administrador', 'Basico');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vitrina`
--

CREATE TABLE IF NOT EXISTS `vitrina` (
  `id_vitrina` int(11) NOT NULL AUTO_INCREMENT,
  `id_sala` int(11) NOT NULL,
  `numero_en_sala` int(11) NOT NULL,
  `url_imagen` varchar(50) NOT NULL,
  PRIMARY KEY (`id_vitrina`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Volcado de datos para la tabla `vitrina`
--

INSERT INTO `vitrina` (`id_vitrina`, `id_sala`, `numero_en_sala`, `url_imagen`) VALUES
(1, 1, 1, '../imagenes/Vitrinas/Sala1_1.jpg'),
(2, 1, 2, '../imagenes/Vitrinas/Sala1_2.jpg'),
(3, 1, 3, '../imagenes/Vitrinas/Sala1_3.jpg'),
(4, 1, 4, '../imagenes/Vitrinas/Sala1_4.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `votaciones`
--

CREATE TABLE IF NOT EXISTS `votaciones` (
  `id_votacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_item` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `score` int(11) NOT NULL,
  PRIMARY KEY (`id_votacion`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
