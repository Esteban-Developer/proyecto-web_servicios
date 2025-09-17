-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para proyecto
CREATE DATABASE IF NOT EXISTS `proyecto` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `proyecto`;

-- Volcando estructura para tabla proyecto.tb_categoria
CREATE TABLE IF NOT EXISTS `tb_categoria` (
  `categoria_id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  PRIMARY KEY (`categoria_id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla proyecto.tb_categoria: ~3 rows (aproximadamente)
DELETE FROM `tb_categoria`;
INSERT INTO `tb_categoria` (`categoria_id`, `nombre`, `estado`) VALUES
	(1, 'Alimentos', 'Activo'),
	(2, 'Electrodomésticos', 'Activo'),
	(3, 'Licor', 'Activo');

-- Volcando estructura para tabla proyecto.tb_producto
CREATE TABLE IF NOT EXISTS `tb_producto` (
  `producto_id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) NOT NULL,
  `marca` varchar(100) NOT NULL,
  `categoria_id` int NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int NOT NULL DEFAULT '0',
  `descripcion` text,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `created_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`producto_id`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `tb_producto_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `tb_categoria` (`categoria_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla proyecto.tb_producto: ~6 rows (aproximadamente)
DELETE FROM `tb_producto`;
INSERT INTO `tb_producto` (`producto_id`, `nombre`, `marca`, `categoria_id`, `precio`, `cantidad`, `descripcion`, `deleted`, `created_date`) VALUES
	(1, 'Arroz Premium', 'Diana', 1, 4500.00, 50, 'Arroz blanco de grano largo, excelente calidad', 0, '2025-09-07 14:57:47'),
	(2, 'Licuadora MaxPower', 'Oster', 2, 220000.00, 15, 'Licuadora de alta potencia con vaso de vidrio', 0, '2025-09-07 14:57:47'),
	(3, 'Ron Viejo de Caldas', 'Caldas', 3, 65000.00, 25, 'Ron añejo colombiano de excelente sabor', 0, '2025-09-07 14:57:47'),
	(4, 'Laptop Pro 15', 'Lenovo', 2, 3800000.00, 10, 'Laptop profesional de 15 pulgadas con 16GB RAM y SSD', 1, '2025-09-07 15:15:12'),
	(5, 'Smartwatch', 'Apple', 2, 3900000.00, 2, 'smartwatch bueno bonito y barato', 0, '2025-09-07 16:59:23'),
	(6, 'tablet', 'android', 2, 800000.00, 11, 'tablet para dibujar', 0, '2025-09-07 20:48:57');

-- Volcando estructura para tabla proyecto.users
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `user_name` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `doc_type_id` int DEFAULT NULL,
  `usu_correo` varchar(50) DEFAULT NULL,
  `num_doc` varchar(50) DEFAULT NULL,
  `address` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla proyecto.users: ~2 rows (aproximadamente)
DELETE FROM `users`;
INSERT INTO `users` (`user_id`, `user_name`, `lastname`, `doc_type_id`, `usu_correo`, `num_doc`, `address`, `phone`, `created_date`) VALUES
	(3, 'Esteban', 'Murillo', 1, 'esteban@setcode.dev', '1114149079', 'Calle falsa 123', '3042265265', '2025-08-26 21:20:21'),
	(4, 'roger', 'alfonso', 1, 'esteban@gmail', '1114149079', 'nuevoemail@gmail.com', '3000000000', '2025-09-07 15:49:42');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
