-- MySQL dump 10.13  Distrib 8.0.36, for Win64 (x86_64)
--
-- Host: localhost    Database: demosuit
-- ------------------------------------------------------
-- Server version	8.0.36

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cash`
--

DROP TABLE IF EXISTS `cash`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cash` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `opening_amount` decimal(10,2) NOT NULL,
  `lodging_amount` decimal(10,2) NOT NULL,
  `sales_amount` decimal(10,2) NOT NULL,
  `closing_amount` decimal(10,2) NOT NULL,
  `opening_date` date NOT NULL,
  `opening_time` time NOT NULL,
  `closing_date` date DEFAULT NULL,
  `closing_time` time DEFAULT NULL,
  `typeMoney` varchar(45) DEFAULT NULL,
  `cash_user` int DEFAULT NULL,
  `state` enum('closed','open') NOT NULL,
  `status` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cash`
--

LOCK TABLES `cash` WRITE;
/*!40000 ALTER TABLE `cash` DISABLE KEYS */;
/*!40000 ALTER TABLE `cash` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `amount` decimal(10,2)  NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `photo` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
-- Insertar categorías de habitaciones
INSERT INTO categories (name, description, amount, status, photo)
VALUES 
  ('Simple', 'Habitación individual con comodidades básicas', 50.00, 1, ''),
  ('Doble Estándar', 'Habitación con cama doble y servicios adicionales', 80.00, 1, ''),
  ('Suite Junior', 'Suite más pequeña con área de estar', 100.00, 1, ''),
  ('Suite Ejecutiva', 'Suite con sala de estar y servicios ejecutivos', 120.00, 1, ''),
  ('Familiar', 'Habitación espaciosa para familias', 150.00, 1, ''),
  ('Suite Presidencial', 'La mejor suite con todas las comodidades', 200.00, 1, ''),
  ('Vista al Mar', 'Habitación con vista panorámica al mar', 180.00, 1, ''),
  ('Temática', 'Habitación con diseño temático único', 90.00, 1, ''),
  ('VIP', 'Habitación exclusiva con servicios personalizados', 250.00, 1, ''),
  ('Habitación de Lujo', 'Habitación lujosa con detalles exclusivos', 300.00, 1, ''),
  ('Suite Panorámica', 'Suite con ventanales panorámicos', 180.00, 1, ''),
  ('Económica', 'Habitación asequible con servicios esenciales', 40.00, 1, ''),
  ('Habitación con Jacuzzi', 'Habitación con jacuzzi privado', 160.00, 1, ''),
  ('Habitación de Diseño', 'Habitación con diseño moderno y elegante', 120.00, 1, ''),
  ('Suite Romántica', 'Suite decorada para escapadas románticas', 180.00, 1, '');


/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `code` varchar(50) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `origin` varchar(255) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `description` text,
  `email` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  `photo` text,
  `address` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO clients (name, last_name, dni, code, phone, origin, reason, description, email, status, address)
VALUES 
  ('Juan', 'Pérez', '123456789', 'ABC123', '123-456-7890', 'Local', 'Vacaciones', 'Cliente regular', 'juan@example.com', 1, 'Calle Principal, Ciudad'),
  ('María', 'Gómez', '987654321', 'DEF456', '456-789-0123', 'Extranjero', 'Negocios', 'Nuevo cliente', 'maria@example.com', 1, 'Avenida Principal, Otra Ciudad'),
  ('Carlos', 'Rodríguez', '456789012', 'GHI789', '789-012-3456', 'Local', 'Evento', 'Cliente frecuente', 'carlos@example.com', 1, 'Calle Secundaria, Ciudad'),
  ('Ana', 'Martínez', '654321098', 'JKL987', '012-345-6789', 'Extranjero', 'Turismo', 'Cliente leal', 'ana@example.com', 1, 'Avenida Secundaria, Otra Ciudad'),
  ('Pedro', 'López', '789012345', 'MNO123', '234-567-8901', 'Local', 'Negocios', 'Nuevo cliente corporativo', 'pedro@example.com', 1, 'Calle Principal, Ciudad'),
  ('Laura', 'Hernández', '210987654', 'PQR456', '567-890-1234', 'Extranjero', 'Turismo', 'Cliente ocasional', 'laura@example.com', 1, 'Avenida Principal, Otra Ciudad'),
  ('Manuel', 'Díaz', '543210987', 'STU789', '890-123-4567', 'Local', 'Evento', 'Cliente VIP', 'manuel@example.com', 1, 'Calle Secundaria, Ciudad'),
  ('Sofía', 'Ramírez', '678901234', 'VWX123', '012-345-6789', 'Extranjero', 'Vacaciones', 'Cliente habitual', 'sofia@example.com', 1, 'Avenida Secundaria, Otra Ciudad'),
  ('Javier', 'García', '123098765', 'YZA789', '234-567-8901', 'Local', 'Negocios', 'Cliente satisfecho', 'javier@example.com', 1, 'Calle Principal, Ciudad'),
  ('Isabel', 'Fernández', '567890123', 'BCD123', '345-678-9012', 'Extranjero', 'Turismo', 'Cliente comprometido', 'isabel@example.com', 1, 'Avenida Principal, Otra Ciudad');

/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company`
--
DROP TABLE IF EXISTS `company`;
CREATE TABLE `company` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
 `currencyId` INTEGER NULL DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `logo` text,
  `banner` text,
  `front` text,
  `document_typeId` int DEFAULT '6',
  `ruc` varchar(20) DEFAULT NULL,
  `legal_name` text,
  `currencySymbol` varchar(5) DEFAULT NULL,
  `businessName` varchar(20) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `country` varchar(45) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `ubigeocode` varchar(9) DEFAULT NULL,
  `printer` text,
  `digital_Certificate` text,
  `certificate_key` text,
  `sol_user` varchar(45) DEFAULT NULL,
  
  `sol_password` varchar(45) DEFAULT NULL,
  `schema_name` varchar(100) DEFAULT NULL,
  `domain` text,
  `password` varchar(50) DEFAULT NULL,
  `port` varchar(7) DEFAULT NULL,
  `security` varchar(20) DEFAULT NULL,
  `user_schema` varchar(20) DEFAULT NULL,
  `tenant` varchar(20) DEFAULT NULL,
  `isSelva` tinyint DEFAULT NULL,
  `isServices` tinyint DEFAULT NULL,
  `isProd` tinyint DEFAULT NULL,
  `igvFactor` decimal(4,2) DEFAULT '1.18',
  `igvRate` decimal(4,2) DEFAULT '0.18',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
);

--
-- Table structure for table `concepts`
--

DROP TABLE IF EXISTS `concepts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `concepts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `description` text,
  `photo` text,
  `status` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `concepts`
--

LOCK TABLES `concepts` WRITE;
/*!40000 ALTER TABLE `concepts` DISABLE KEYS */;
INSERT INTO concepts (name, type, description, photo, status)
VALUES 
  ('Bebidas', 'Producto', 'Variedad de bebidas refrescantes', '', 1),
  ('Dulces', 'Producto', 'Deliciosos postres y golosinas', '', 1),
  ('Limpieza', 'Servicio', 'Artículos de limpieza y mantenimiento', '', 1),
  ('Electrodomésticos', 'Producto', 'Productos electrónicos para el hogar', '', 1),
  ('Ropa de Cama', 'Producto', 'Sábanas y mantas para mayor comodidad', '', 1);

/*!40000 ALTER TABLE `concepts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `levels`
--

DROP TABLE IF EXISTS `levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `levels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `levels`
--

LOCK TABLES `levels` WRITE;
/*!40000 ALTER TABLE `levels` DISABLE KEYS */;
INSERT INTO levels (name, status)
VALUES 
  ('Primer Nivel', 1),
  ('Segundo Nivel', 1),
  ('Tercer Nivel', 1),
  ('Cuarto Nivel', 1),
  ('Quinto Nivel', 1),
  ('Sexto Nivel', 1),
  ('Séptimo Nivel', 1);

/*!40000 ALTER TABLE `levels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text,
  `stock` int NOT NULL,
  `status` tinyint(1) DEFAULT '1',
  `id_concept` int DEFAULT NULL,
  `photo` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_concept` (`id_concept`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`id_concept`) REFERENCES `concepts` (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
-- Insertar productos
INSERT INTO products (name, code, barcode, price, description, stock, status, id_concept, photo)
VALUES 
  ('Coca-Cola', 'CC001', '1234567890123', 2.50, 'Refresco de cola', 100, 1, 1, ''),
  ('Kit-Kat', 'KK001', '2345678901234', 1.50, 'Barrita de chocolate', 50, 1, 2, ''),
  ('Detergente Ariel', 'DA001', '3456789012345', 5.99, 'Detergente líquido para ropa', 30, 1, 3, ''),
  ('Gillet', 'TV001', '4567890123456', 499.99, '', 10, 1, 4, ''),
  ('Almohada de Plumas', 'AP001', '5678901234567', 19.99, 'Almohada suave de plumas', 20, 1, 5, ''),
  ('Botella de Vino Tinto', 'VT001', '6789012345678', 12.99, 'Vino tinto de calidad', 25, 1, 2, ''),
  ('Galletas', 'CD001', '7890123456789', 199.99, 'Cámara digital de alta resolución', 15, 1, 4, ''),
  ('Jabón de Glicerina', 'JG001', '8901234567890', 1.99, 'Jabón suave de glicerina', 40, 1, 3, ''),
  ('Pantalones Cortos', 'PC001', '9012345678901', 29.99, '', 30, 1, 5, ''),
  ('Shampoo Pantene', 'SP001', '0123456789012', 3.99, 'Shampoo para cabello suave y brillante', 50, 1, 3, ''),
  ('Cafetera ', 'CE001', '1234567890123', 49.99, '', 10, 1, 4, ''),
  ('Despertador', 'RD001', '2345678901234', 12.99, 'Despertador con alarma', 20, 1, 4, ''),
  ('Máquina de Afeitar', 'MA001', '3456789012345', 34.99, 'Máquina de afeitar recargable', 15, 1, 2, ''),
  ('Inca Kola 1L', 'MP001', '4567890123456', 39.99, 'Inka kola', 10, 1, 4, ''),
  ('Agua Mineral 1L', 'AM001', '5678901234567', 1.00, 'Botella de agua mineral', 100, 1, 1, '');

/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recepcions`
--
--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `idroles` int NOT NULL AUTO_INCREMENT,
  `namerole` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`idroles`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'SUPER','2023-10-28 22:57:47','2023-10-28 22:57:47',1);
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rooms` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `number` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `detail` text,
  `state` tinyint(1) DEFAULT '1',
  `photo` text,
  `floor` int DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  `id_level` int DEFAULT NULL,
  `id_category` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_level` (`id_level`),
  KEY `id_category` (`id_category`),
  CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`id_level`) REFERENCES `levels` (`id`),
  CONSTRAINT `rooms_ibfk_2` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
-- Insertar habitaciones

INSERT INTO rooms (name, number, price, detail, state, photo, floor, status, id_level, id_category, created_at, updated_at)
 VALUES
('A-001', 001, 120.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-002', 002, 150.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-003', 003, 130.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-004', 004, 110.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-005', 005, 140.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-006', 006, 160.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-007', 007, 170.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-008', 008, 180.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-009', 009, 190.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-010', 010, 200.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-011', 011, 210.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-012', 012, 220.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-013', 013, 230.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-014', 014, 240.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-015', 015, 250.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-016', 016, 260.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-017', 017, 270.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-018', 018, 280.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-019', 019, 290.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-020', 020, 300.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-021', 021, 310.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-022', 022, 320.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-023', 023, 330.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-024', 024, 340.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-025', 025, 350.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-026', 026, 360.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-027', 027, 370.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-028', 028, 380.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-029', 029, 390.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-030', 030, 400.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-031', 031, 410.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-032', 032, 420.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-033', 033, 430.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-034', 034, 440.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-035', 035, 450.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-036', 036, 460.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-037', 037, 470.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-038', 038, 480.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-039', 039, 490.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-040', 040, 500.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-041', 041, 510.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-042', 042, 520.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-043', 043, 530.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-044', 044, 540.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-045', 045, 550.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-046', 046, 560.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-047', 047, 570.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-048', 048, 580.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-049', 049, 590.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-050', 050, 600.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-051', 051, 620.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-052', 052, 640.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-053', 053, 660.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-054', 054, 680.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-055', 055, 700.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-056', 056, 720.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-057', 057, 740.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-058', 058, 760.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-059', 059, 780.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-060', 060, 800.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-061', 061, 820.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-062', 062, 840.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-063', 063, 860.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-064', 064, 880.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-065', 065, 900.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-066', 066, 920.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-067', 067, 940.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-068', 068, 960.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-069', 069, 980.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-070', 070, 1000.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-071', 071, 1020.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-072', 072, 1040.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-073', 073, 1060.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-074', 074, 1080.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-075', 075, 1100.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-076', 076, 1120.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-077', 077, 1140.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-078', 078, 1160.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-079', 079, 1180.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-080', 080, 1200.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-081', 081, 1220.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-082', 082, 1240.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-083', 083, 1260.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-084', 084, 1280.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-085', 085, 1300.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-086', 086, 1320.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-087', 087, 1360.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-088', 088, 1400.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-089', 089, 1440.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-090', 090, 1480.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-091', 091, 1520.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-092', 092, 1560.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-093', 093, 1600.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-094', 094, 1640.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-095', 095, 1680.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW()),
('A-096', 096, 1720.00, 'Baño privado', 1, '', 2, 1, 2, 2, NOW(), NOW()),
('A-097', 097, 1760.00, 'Vista al mar', 1, '', 3, 1, 3, 3, NOW(), NOW()),
('A-098', 098, 1800.00, 'Suite con balcón', 1, '', 4, 1, 4, 4, NOW(), NOW()),
('A-099', 099, 1840.00, 'Habitación familiar', 1, '', 5, 1, 5, 5, NOW(), NOW()),
('A-100', 100, 1880.00, 'Doble cama y TV', 1, '', 1, 1, 1, 1, NOW(), NOW());



/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;



--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `status` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO services (name, description, price, status)
VALUES 
  ('Cocheras', 'Estacionamiento seguro para vehículos', 10.00, 1),
  ('Desayuno Buffet', 'Variedad de opciones para el desayuno', 15.00, 1),
  ('Servicio a la Habitación', 'Entrega de alimentos y bebidas en la habitación', 5.00, 1),
  ('Combo de Vino', 'Selección especial de vinos', 20.00, 1),
  ('Recargas Móviles', 'Servicio de recarga para teléfonos móviles', 2.00, 1),
  ('Alquiler de Bicicletas', 'Bicicletas disponibles para explorar la ciudad', 8.00, 1),
  ('Wi-Fi Premium', 'Conexión a Internet de alta velocidad', 5.00, 1),
  ('Servicio de Lavandería', 'Lavado y planchado de ropa', 12.00, 1),
  ('Spa Relajante', 'Masajes y tratamientos relajantes', 30.00, 1),
  ('Paseo Turístico', 'Guía turística por los lugares destacados', 25.00, 1);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `siderbar`
--

DROP TABLE IF EXISTS `siderbar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `siderbar` (
  `idsiderbar` int NOT NULL AUTO_INCREMENT,
  `menu` varchar(255) NOT NULL,
  `type` int DEFAULT NULL,
  PRIMARY KEY (`idsiderbar`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siderbar`
--

LOCK TABLES `siderbar` WRITE;
/*!40000 ALTER TABLE `siderbar` DISABLE KEYS */;
INSERT INTO `siderbar` VALUES
(1,'Dashboard',1),
(2,'Renta',2),
(3,'Recepcion',3),
(4,'Vender',4),
(5,'Nivel',5),
(6,'Categoria',6),
(7,'Usuarios',7),
(8,'Caja',8),
(9,'Habitaciones',9),
(10,'Clientes',10),
(11,'Productos',11),
(12,'Servicios',12),
(13,'Configuración',13);


/*!40000 ALTER TABLE `siderbar` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `sidebaracces`
--

DROP TABLE IF EXISTS `sidebaracces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sidebaracces` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_role` int DEFAULT NULL,
  `id_sidebar` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `side_acc_idx` (`id_sidebar`),
  KEY `fk_sider_role_idx` (`id_role`),
  CONSTRAINT `fk_sider_access` FOREIGN KEY (`id_sidebar`) REFERENCES `siderbar` (`idsiderbar`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sider_role` FOREIGN KEY (`id_role`) REFERENCES `roles` (`idroles`) ON DELETE CASCADE ON UPDATE CASCADE
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sidebaracces`
--
LOCK TABLES `sidebaracces` WRITE;
/*!40000 ALTER TABLE `sidebaracces` DISABLE KEYS */;
INSERT INTO `sidebaracces` VALUES
 (1,1,1),
 (2,1,2),
 (3,1,3),
 (4,1,4),
 (5,1,5),
 (6,1,6),
 (7,1,7),
 (8,1,8),
 (9,1,9),
 (10,1,10),
 (11,1,11),
 (12,1,12),
 (13,1,13);
/*!40000 ALTER TABLE `sidebaracces` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `iduser` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) DEFAULT NULL,
  `lastname` VARCHAR(255) DEFAULT NULL,
  `username` VARCHAR(255) DEFAULT NULL,
  `role_id` INT DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) DEFAULT NULL,  
   `status` tinyint(1) DEFAULT '1',
  `phone` VARCHAR(255) DEFAULT NULL,
  `isShow` tinyint(1) DEFAULT '1',-- alert
  `tenant_id` INT DEFAULT NULL,  -- ID of company
   `tenant_ref` INT DEFAULT NULL,  -- ID of branch
   `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`iduser`),
  KEY `role_user_idx` (`role_id`),
  CONSTRAINT `fk_user_company` FOREIGN KEY (`tenant_id`) REFERENCES `company` (`id`),
  CONSTRAINT `fk_user_branch` FOREIGN KEY (`tenant_ref`) REFERENCES `branch` (`id`),
  CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`idroles`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;


DROP TABLE IF EXISTS `recepcions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recepcions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_client` int DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `id_room` int DEFAULT NULL,
  `id_service` int DEFAULT NULL,
  `id_company` int DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `description` text,
  `status` tinyint(1) DEFAULT '1',
  `amountRoom` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_client` (`id_client`),
  KEY `id_user` (`id_user`),
  KEY `id_room` (`id_room`),
  KEY `id_service` (`id_service`),
  KEY `reception_ibfk_5_idx` (`id_company`),
  CONSTRAINT `recepcions_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`),
  CONSTRAINT `recepcions_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`iduser`),
  CONSTRAINT `recepcions_ibfk_3` FOREIGN KEY (`id_room`) REFERENCES `rooms` (`id`),
  CONSTRAINT `recepcions_ibfk_4` FOREIGN KEY (`id_service`) REFERENCES `services` (`id`),
  CONSTRAINT `reception_ibfk_5` FOREIGN KEY (`id_company`) REFERENCES `company` (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recepcions`
--

LOCK TABLES `recepcions` WRITE;
/*!40000 ALTER TABLE `recepcions` DISABLE KEYS */;
/*!40000 ALTER TABLE `recepcions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_client` int DEFAULT NULL,
  `id_room` int DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `id_product` int DEFAULT NULL,
  `id_reception` int DEFAULT NULL,
  `id_service` int DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `description` text,
  `pendingP` tinyint(1) DEFAULT '1',
  `time` time DEFAULT NULL,
  `photo` text,
  `isPaid` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_client` (`id_client`),
  KEY `id_room` (`id_room`),
  KEY `id_user` (`id_user`),
  KEY `id_product` (`id_product`),
  KEY `id_reception` (`id_reception`),
  KEY `id_service` (`id_service`),
  CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`),
  CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`id_room`) REFERENCES `rooms` (`id`),
  CONSTRAINT `sales_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `users` (`iduser`),
  CONSTRAINT `sales_ibfk_4` FOREIGN KEY (`id_product`) REFERENCES `products` (`id`),
  CONSTRAINT `sales_ibfk_5` FOREIGN KEY (`id_reception`) REFERENCES `recepcions` (`id`),
  CONSTRAINT `sales_ibfk_6` FOREIGN KEY (`id_service`) REFERENCES `services` (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

CREATE TABLE `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `status` tinyint(1) DEFAULT '1',
  `startDate` date DEFAULT NULL,
  `endDate` date DEFAULT NULL,
  `roleId` int DEFAULT NULL,
  `photo` text,
  `title` varchar(255) NOT NULL,
  `description` text,
   `isShow` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_roleId` FOREIGN KEY (`roleId`) REFERENCES `roles`(`idroles`) ON DELETE SET NULL ON UPDATE CASCADE
);

DROP TABLE IF EXISTS `branch`;

CREATE TABLE `branch` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `telephone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `country` CHAR(2) DEFAULT 'PE',
  `department_id` VARCHAR(100) DEFAULT NULL,
  `province_id` VARCHAR(100) DEFAULT NULL,
  `district_id` VARCHAR(100) DEFAULT NULL,
  `code_ubigeo` VARCHAR(100) NOT NULL,
  `postal_code` CHAR(6) DEFAULT NULL,
  `status` TINYINT(1) DEFAULT '1',
  `company_id` INT DEFAULT NULL,
  `facebook` TEXT,
  `whatsapp` TEXT,
  `youtube` TEXT,
  `photo` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `company_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company` (`id`)
);

DROP TABLE IF EXISTS `courtesy_rooms`;
CREATE TABLE `courtesy_rooms` (
`id` int NOT NULL AUTO_INCREMENT,
`client_id` int DEFAULT NULL,
`room_id` int NOT NULL,
`product_id` int NOT NULL,
`reception_id` int DEFAULT NULL,
`quantity` int NOT NULL DEFAULT '1',
`status` tinyint NOT NULL DEFAULT '1',
`delivery_date` datetime DEFAULT CURRENT_TIMESTAMP,
`notes` text,
`created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
`updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
PRIMARY KEY (`id`),
FOREIGN KEY (client_id) REFERENCES clients(id),
FOREIGN KEY (room_id) REFERENCES rooms(id),
FOREIGN KEY (product_id) REFERENCES products(id),
FOREIGN KEY (reception_id) REFERENCES recepcions(id)
);

DROP TABLE IF EXISTS `product_category_room`;
CREATE TABLE `product_category_room` (
`id` int NOT NULL AUTO_INCREMENT,
`category_id` int NOT NULL,
`product_id` int NOT NULL,
`quantity_default` int DEFAULT '1',
`created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
`updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
PRIMARY KEY (`id`),
FOREIGN KEY (category_id) REFERENCES categories(id),
FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO `product_category_room` VALUES 
(1,1,37,1,'2025-05-10 21:34:59','2025-05-10 21:34:59'),
(2,1,40,1,'2025-05-10 21:34:59','2025-05-10 21:34:59'),
(3,1,31,1,'2025-05-10 21:34:59','2025-05-10 21:34:59'),
(4,2,37,2,'2025-05-10 21:36:54','2025-05-10 21:36:54'),
(5,3,37,3,'2025-05-10 21:36:54','2025-05-10 21:36:54'),
(6,4,37,2,'2025-05-10 21:36:54','2025-05-10 21:36:54'),
(7,5,37,2,'2025-05-10 21:36:54','2025-05-10 21:36:54'),
(8,2,40,2,'2025-05-10 21:39:08','2025-05-10 21:39:08'),
(9,3,40,3,'2025-05-10 21:39:08','2025-05-10 21:39:08'),
(10,4,40,2,'2025-05-10 21:39:08','2025-05-10 21:39:08'),
(11,5,40,2,'2025-05-10 21:39:08','2025-05-10 21:39:08'),
(12,3,31,3,'2025-05-10 21:42:59','2025-05-10 21:42:59'),
(13,4,40,2,'2025-05-10 21:42:59','2025-05-10 21:42:59'),
(14,4,38,2,'2025-05-10 21:42:59','2025-05-10 21:42:59'),
(15,4,37,2,'2025-05-10 21:42:59','2025-05-10 21:42:59'),
(16,4,31,3,'2025-05-10 21:45:25','2025-05-10 21:45:25'),
(17,4,47,2,'2025-05-10 21:45:25','2025-05-10 21:45:25'),
(18,4,39,2,'2025-05-10 21:45:25','2025-05-10 21:45:25'),
(19,4,67,2,'2025-05-10 21:45:25','2025-05-10 21:45:25'),
(46,5,37,2,'2025-05-10 21:53:31','2025-05-10 21:53:31'),
(47,5,40,2,'2025-05-10 21:56:09','2025-05-10 21:56:09'),
(48,5,38,2,'2025-05-10 21:56:09','2025-05-10 21:56:09'),
(49,5,41,2,'2025-05-10 21:56:09','2025-05-10 21:56:09'),
(50,5,47,2,'2025-05-10 21:57:16','2025-05-10 21:57:16'),
(51,5,67,2,'2025-05-10 21:57:16','2025-05-10 21:57:16'),
(52,2,31,1,'2025-05-10 21:59:59','2025-05-10 21:59:59');

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-02-29 20:22:46
