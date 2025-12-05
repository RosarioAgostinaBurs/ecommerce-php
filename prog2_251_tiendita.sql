-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-06-2025 a las 09:02:56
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
-- Base de datos: `prog2_251_tiendita`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alimentos`
--

CREATE TABLE `alimentos` (
  `id` int(10) UNSIGNED NOT NULL,
  `mascota_id` int(10) UNSIGNED NOT NULL,
  `edad_id` int(10) UNSIGNED NOT NULL,
  `titulo` varchar(256) NOT NULL,
  `peso_bolsa` varchar(256) NOT NULL,
  `vencimiento` date NOT NULL,
  `tipo_comida` enum('humedo','seco') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(256) NOT NULL,
  `imagen_detalle` varchar(256) NOT NULL,
  `precio` decimal(11,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alimentos`
--

INSERT INTO `alimentos` (`id`, `mascota_id`, `edad_id`, `titulo`, `peso_bolsa`, `vencimiento`, `tipo_comida`, `descripcion`, `imagen`, `imagen_detalle`, `precio`) VALUES
(1, 1, 3, 'Dermacomfort seco', '10kg.', '2026-04-05', 'seco', 'Alimento especializado para perros con problemas o irritaciones en la piel. Con una fórmula única de Royal Canin, ayuda a mantener la salud dérmica y promueve una piel más saludable. Ideal para perros propensos a alergias o problemas cutáneos, contiene nutrientes que fortalecen la barrera cutánea y reducen las reacciones alérgicas.', 'dermacomfort.png', 'dermacomfort1.jpg', 42500.00),
(2, 1, 3, 'Dermacomfort húmedo', '85g.', '2026-05-06', 'humedo', 'Alimento especializado para perros con problemas o irritaciones en la piel. Con una fórmula única de Royal Canin, ayuda a mantener la salud dérmica y promueve una piel más saludable. Ideal para perros propensos a alergias o problemas cutáneos, contiene nutrientes que fortalecen la barrera cutánea y reducen las reacciones alérgicas.', 'dermacomfort2.png', 'dermacomfort2.jpg', 10500.00),
(3, 1, 1, 'Maxi Puppy', '140g.', '2026-09-05', 'humedo', 'Alimento húmedo para perros cachorros de talla grande (de 26 a 44 kg de peso adulto). Hasta los 15 meses de edad.', 'puppy.png', 'maxy-puppy.jpg', 12500.00),
(4, 1, 3, 'Calm Small dog', '3kg.', '2027-02-14', 'seco', 'Alimento para perros adultos hasta 15kg de peso, formulado para dar soporte nutricional en situaciones estresantes, y contribuir a la reducción de comportamientos asociados.', 'calm.png', 'calm-small.jpg', 18700.00),
(5, 2, 3, 'Hair & Skin', '3kg.', '2026-08-22', 'seco', 'Alimento especializado para gatos con piel sensible o propensos a irritaciones cutáneas. Con una fórmula exclusiva de Royal Canin, ayuda a mantener la barrera cutánea y promueve una piel saludable. Su mezcla de ácidos grasos esenciales y nutrientes clave mejora la calidad del pelaje y reduce las reacciones alérgicas, ideal para gatos con piel propensa a problemas o sequedad.', 'skin.png', 'skin.jpg', 14200.00),
(6, 2, 3, 'Beauty', '85g.', '2026-08-22', 'humedo', 'Alimento especializado para gatos con piel sensible o propensos a irritaciones cutáneas. Con una fórmula exclusiva de Royal Canin, ayuda a mantener la barrera cutánea y promueve una piel saludable. Su mezcla de ácidos grasos esenciales y nutrientes clave mejora la calidad del pelaje y reduce las reacciones alérgicas, ideal para gatos con piel propensa a problemas o sequedad.', 'beauty.png', 'beauty.jpg', 9500.00),
(7, 2, 2, 'Kitten', '7.5kg.', '2025-12-22', 'seco', 'Especial para gatitos en su segunda etapa de crecimiento. Royal Canin Kitten brinda una tolerancia digestiva reforzada, ayuda a reforzar el sistema inmunológico del gatito y contribuye a un crecimiento saludable.', 'kitten.png', 'kitten.jpg', 20500.00),
(8, 2, 3, 'Digest Sensitive', '85g.', '2025-12-22', 'humedo', 'Alimento húmedo para gatos adultos con sensibilidad digestiva. Ayuda a mantener el peso ideal y a la salud del sistema urinario.', 'digest.png', 'digest.jpg', 9500.00),
(9, 2, 4, 'Ageing 12+', '10kg.', '2025-10-04', 'seco', 'Alimento balanceado para gatos maduros. A partir de los 12 años de edad. Este alimento contribuye a la estimulación del apetito de los gatos de edad avanzada, a dar soporte al organismo frente a los signos del envejecimiento, y a preservar la función renal.', 'mas12.png', 'mas12.jpg', 17500.00),
(10, 2, 3, 'Hairball Care', '7,5kg.', '2027-07-15', 'seco', 'Alimento para gatos adultos recomendado para ayudar a reducir la formación de bolas de pelo. Ayuda a reducir la formación de bolas de pelo y a estimular el tránsito intestinal de manera natural.', 'hairball.png', 'hairball.jpg', 14500.00),
(11, 1, 1, 'Golden Retriever Puppy', '3kg.', '2027-01-27', 'seco', 'Alimento para perros cachorros de raza Golden Retriever. De 2 a 15 meses de edad.', 'golden.png', 'golden.jpg', 7500.00),
(12, 1, 3, 'Golden Retriever Adult', '7,5kg.', '2027-01-27', 'seco', 'Royal Canin Golden Retriever Adult ayuda a mantener una función cardíaca saludable, a promover una piel y pelaje saludable, y a conservar el peso óptimo.', 'golden-adult.png', 'golden-adult.jpg', 14500.00),
(13, 2, 3, 'Siamese Adult', '7,5kg.', '2026-11-29', 'seco', 'Royal Canin Siamese Adult facilita la prensión y masticación, promueve una buena salud digestiva, contribuye a mantener una piel saludable y pelaje brillante, y ayuda a preservar la silueta esbelta y musculosa del gato Siamés.', 'siamese.png', 'siamese.jpg', 18500.00),
(14, 2, 4, 'Ageing 12+ húmedo', '85g.', '2026-08-21', 'humedo', 'Alimento húmedo formulado para gatos maduros, a partir de los 12 años de edad. Debemos proporcionarles una alimentación húmeda adaptada a su edad, y que sea fácil de comer. Ayuda a mantener la salud articular gracias al alto nivel de ácidos grasos.', '12-humedo.png', '12-humedo.jpg', 7500.00),
(15, 1, 3, 'Yorkshire Terrier', '85g.', '2027-05-26', 'humedo', 'Alimento húmedo para perros. Especial para el Yorkshire Terrier adulto. A partir de los 10 meses de edad. Contribuye a mantener la salud de la piel y el pelaje largo del Yorkshire Terrier gracias a una exclusiva mezcla de nutrientes.', 'yorkshire.png', 'yorkshire.jpg', 9500.00),
(16, 3, 3, 'Balanceado para conejos', '750g.', '2025-12-29', 'seco', 'Provee una optima nutrición con todas las vitaminas y nutrientes, manteniendo a su conejo vital y feliz. Especialmente formulado para diferentes variedades de conejos.', 'balanceado-conejo.png', 'balanceado-conejo.jpg', 12000.00),
(17, 3, 3, 'Alfalfa para conejos', '500g.', '2028-12-29', 'seco', 'Alfalfa secada al sol, este alimento es una fuente natural de fibra esencial para mantener un sistema digestivo saludable.', 'alfalfa-conejo.png', 'alfalfa-conejo.jpg', 6000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `total` decimal(11,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `id_usuario`, `fecha`, `total`) VALUES
(1, 3, '2025-06-28', 29500.00),
(2, 3, '2025-06-28', 76000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `edades`
--

CREATE TABLE `edades` (
  `id` int(10) UNSIGNED NOT NULL,
  `edad` varchar(256) NOT NULL,
  `rango` varchar(256) NOT NULL,
  `descripcion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `edades`
--

INSERT INTO `edades` (`id`, `edad`, `rango`, `descripcion`) VALUES
(1, 'Cachorro', 'De 1 a 12 meses (perritos)', 'Etapa de crecimiento intensivo. Requiere un alto contenido energético, proteínas de calidad y DHA para el desarrollo cerebral y visual. Alimentación enfocada en fortalecer el sistema inmune.'),
(2, 'Pequeño', 'De 2 a 12 meses (gatitos)', 'Segunda fase del crecimiento, especialmente para gatos. Necesitan nutrientes clave para el desarrollo de huesos, músculos y sistema digestivo.'),
(3, 'Adulto', 'De 1 año a 7 años', 'Requiere una dieta balanceada para mantener peso ideal, salud digestiva, piel y pelaje. Pueden presentarse sensibilidades específicas.'),
(4, 'Anciano', 'Más de 7 años', 'Fase de envejecimiento. Necesita alimentos que favorezcan la movilidad articular, la función renal y el sistema inmune.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `etiquetas`
--

CREATE TABLE `etiquetas` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(256) NOT NULL,
  `composicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `etiquetas`
--

INSERT INTO `etiquetas` (`id`, `nombre`, `composicion`) VALUES
(1, 'Hipoalergénico', 'Formulado con proteínas hidrolizadas o ingredientes seleccionados para minimizar reacciones alérgicas en mascotas sensibles. Ideal para animales con intolerancias alimentarias o dermatitis.'),
(2, 'Digestivo', 'Incluye ingredientes de alta digestibilidad como arroz, prebióticos y fibras seleccionadas para favorecer una flora intestinal equilibrada y mejorar la salud digestiva.'),
(3, 'Razas específicas', 'Diseñado para cubrir necesidades nutricionales particulares de determinadas razas. La fórmula considera factores como tamaño, forma de mandíbula, tipo de pelaje y predisposiciones de salud.'),
(4, 'Premium', 'Elaborado con ingredientes de alta calidad, aporte nutricional superior y beneficios específicos para la salud. Suelen contener mayor concentración de nutrientes esenciales y menos rellenos.'),
(5, 'Natural', 'Contiene ingredientes naturales sin aditivos químicos, colorantes ni saborizantes artificiales. Prioriza fuentes puras de proteínas, vegetales y fibras.'),
(6, 'Sin Gluten', 'Libre de cereales con gluten como trigo, cebada o centeno. Apto para mascotas con sensibilidad o intolerancia al gluten, ayudando a prevenir problemas digestivos y de piel.'),
(7, 'Proteico', 'Rico en proteínas de alta calidad, esenciales para el desarrollo y mantenimiento muscular. Ideal para mascotas activas, en crecimiento o con necesidades energéticas elevadas.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `etiquetas_x_alimento`
--

CREATE TABLE `etiquetas_x_alimento` (
  `id` int(10) UNSIGNED NOT NULL,
  `alimento_id` int(10) UNSIGNED NOT NULL,
  `etiqueta_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `etiquetas_x_alimento`
--

INSERT INTO `etiquetas_x_alimento` (`id`, `alimento_id`, `etiqueta_id`) VALUES
(1, 1, 1),
(3, 2, 1),
(5, 3, 2),
(6, 3, 7),
(8, 4, 2),
(9, 4, 4),
(10, 11, 3),
(11, 11, 4),
(12, 11, 7),
(13, 12, 3),
(14, 12, 4),
(15, 12, 7),
(16, 15, 3),
(17, 15, 4),
(18, 5, 1),
(19, 5, 4),
(20, 6, 1),
(21, 6, 4),
(25, 8, 2),
(26, 8, 4),
(32, 13, 3),
(33, 14, 4),
(34, 14, 2),
(35, 16, 5),
(36, 16, 6),
(37, 16, 4),
(38, 17, 5),
(39, 17, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `item_x_compra`
--

CREATE TABLE `item_x_compra` (
  `id` int(10) UNSIGNED NOT NULL,
  `compra_id` int(10) UNSIGNED NOT NULL,
  `item_id` int(10) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `item_x_compra`
--

INSERT INTO `item_x_compra` (`id`, `compra_id`, `item_id`, `cantidad`) VALUES
(1, 1, 2, 1),
(2, 1, 8, 2),
(3, 2, 7, 1),
(4, 2, 13, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id` int(10) UNSIGNED NOT NULL,
  `mascota` varchar(256) NOT NULL,
  `alimentacion_recomendada` text NOT NULL,
  `imagen` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id`, `mascota`, `alimentacion_recomendada`, `imagen`) VALUES
(1, 'Perro', 'La alimentación de los perros debe incluir proteínas de alta calidad, grasas saludables y carbohidratos digestibles. Es fundamental un buen equilibrio entre nutrientes para mantener la salud muscular, cutánea y digestiva. Algunos perros pueden requerir dietas especiales según su raza, tamaño, edad o condición médica.', 'perro.jpg'),
(2, 'Gato', 'Los gatos son carnívoros estrictos y requieren una dieta rica en proteínas animales. Necesitan nutrientes específicos como la taurina, ácido araquidónico y vitamina A preformada. La hidratación también es clave, por lo que se recomienda alternar entre alimentos secos y húmedos.', 'gato.jpg'),
(3, 'Conejo', 'Los conejos necesitan una dieta rica en fibra, principalmente basada en heno fresco. También deben consumir vegetales frescos y una cantidad controlada de pellets balanceados. La fibra es esencial para su digestión y el desgaste natural de sus dientes, que crecen constantemente.', 'conejo.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(256) NOT NULL,
  `nombre_usuario` varchar(256) NOT NULL,
  `nombre_completo` varchar(256) NOT NULL,
  `contrasena` varchar(256) NOT NULL,
  `rol` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `email`, `nombre_usuario`, `nombre_completo`, `contrasena`, `rol`) VALUES
(1, 'usuario1@gmail.com', 'usuario1', 'Usuario 1', '$2y$10$aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', 'superadmin'),
(2, 'usuario2@gmail.com', 'usuario2', 'Usuario 2', '$2y$10$bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb', 'admin'),
(3, 'usuario3@gmail.com', 'usuario3', 'Usuario 3', '$2y$10$cccccccccccccccccccccccccccccccccccccccccccccccccc', 'usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vistas`
--

CREATE TABLE `vistas` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(256) NOT NULL,
  `titulo` varchar(256) NOT NULL,
  `activa` tinyint(4) NOT NULL,
  `restringida` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vistas`
--

INSERT INTO `vistas` (`id`, `nombre`, `titulo`, `activa`, `restringida`) VALUES
(1, 'home', 'Home', 1, 0),
(2, 'contacto', 'Contacto', 1, 0),
(3, 'catalogo_completo', 'Catalogo completo', 1, 0),
(4, 'catalogo_individual', 'Productos para cada mascota', 1, 0),
(5, 'producto', 'Producto', 1, 0),
(6, 'datos_alumna', 'Datos de la alumna', 1, 0),
(7, 'datos_formulario', 'Datos del formulario', 1, 0),
(9, 'dashboard', 'Dashboard', 1, 2),
(10, 'admin_mascotas', 'Administrador mascotas', 1, 2),
(11, 'add_mascota', 'Agregar mascota', 1, 2),
(12, 'edit_mascota', 'Editar mascota', 1, 2),
(13, 'delete_mascota', 'Eliminar mascota', 1, 2),
(14, 'admin_edades', 'Administrador edades', 1, 2),
(15, 'add_edad', 'Agregar edad', 1, 2),
(16, 'edit_edad', 'Editar edad', 1, 2),
(17, 'delete_edad', 'Eliminar edad', 1, 2),
(18, 'admin_alimentos', 'Administrador alimentos', 1, 2),
(19, 'add_alimento', 'Agregar alimento', 1, 2),
(20, 'admin_etiquetas', 'Administrador etiquetas', 1, 2),
(21, 'add_etiqueta', 'Agregar etiqueta', 1, 2),
(22, 'edit_etiqueta', 'Editar etiqueta', 1, 2),
(23, 'delete_etiqueta', 'Eliminar etiqueta', 1, 2),
(24, 'edit_alimento', 'Editar alimento', 1, 2),
(25, 'delete_alimento', 'Eliminar alimento', 1, 2),
(26, 'login', 'Inicio de sesión', 1, 0),
(27, 'carrito', 'Carrito de compra', 1, 0),
(28, 'finalizar_compra', 'Finalizar compra', 1, 1),
(29, 'panel_usuario', 'Panel de usuario', 1, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alimentos`
--
ALTER TABLE `alimentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mascota_id` (`mascota_id`),
  ADD KEY `edad_id` (`edad_id`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `edades`
--
ALTER TABLE `edades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `etiquetas`
--
ALTER TABLE `etiquetas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `etiquetas_x_alimento`
--
ALTER TABLE `etiquetas_x_alimento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alimento_id` (`alimento_id`),
  ADD KEY `etiqueta_id` (`etiqueta_id`);

--
-- Indices de la tabla `item_x_compra`
--
ALTER TABLE `item_x_compra`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compra_id` (`compra_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `vistas`
--
ALTER TABLE `vistas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alimentos`
--
ALTER TABLE `alimentos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `edades`
--
ALTER TABLE `edades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `etiquetas`
--
ALTER TABLE `etiquetas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `etiquetas_x_alimento`
--
ALTER TABLE `etiquetas_x_alimento`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT de la tabla `item_x_compra`
--
ALTER TABLE `item_x_compra`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `vistas`
--
ALTER TABLE `vistas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alimentos`
--
ALTER TABLE `alimentos`
  ADD CONSTRAINT `alimentos_ibfk_1` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `alimentos_ibfk_2` FOREIGN KEY (`edad_id`) REFERENCES `edades` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `etiquetas_x_alimento`
--
ALTER TABLE `etiquetas_x_alimento`
  ADD CONSTRAINT `etiquetas_x_alimento_ibfk_1` FOREIGN KEY (`etiqueta_id`) REFERENCES `etiquetas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `etiquetas_x_alimento_ibfk_2` FOREIGN KEY (`alimento_id`) REFERENCES `alimentos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `item_x_compra`
--
ALTER TABLE `item_x_compra`
  ADD CONSTRAINT `item_x_compra_ibfk_1` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `item_x_compra_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `alimentos` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
