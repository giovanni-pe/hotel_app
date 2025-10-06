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
-- Dumping data for table `branch`

/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cash`
--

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
  `amount` decimal(10,2) DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `photo` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--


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
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--
--
-- Table structure for table `company`
--

DROP TABLE IF EXISTS `company`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `currencyId` int DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `logo` text,
  `banner` text,
  `front` text,
  `document_typeId` int DEFAULT '6',
  `ruc` varchar(20) DEFAULT NULL,
  `legal_name` text,
  `currencySymbol` varchar(5) DEFAULT NULL,
  `businessName` varchar(225) DEFAULT NULL,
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company`
--

--
-- Table structure for table `branch`
--

DROP TABLE IF EXISTS `branch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `telephone` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `description` text,
  `country` char(2) DEFAULT 'PE',
  `department_id` varchar(100) DEFAULT NULL,
  `province_id` varchar(100) DEFAULT NULL,
  `district_id` varchar(100) DEFAULT NULL,
  `code_ubigeo` varchar(100) NOT NULL,
  `postal_code` char(6) DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  `company_id` int DEFAULT NULL,
  `facebook` text,
  `whatsapp` text,
  `youtube` text,
  `photo` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `company_ibfk_1` (`company_id`),
  CONSTRAINT `company_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company` (`id`)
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
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `concepts`
--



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
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `levels`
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
INSERT INTO `roles` VALUES (1,'SUPER','2023-10-28 22:57:47','2023-10-28 22:57:47',1),(2,'TRK','2024-10-07 21:18:39','2024-10-07 21:18:39',1),(3,'SOLIZ','2024-10-07 21:18:50','2024-10-07 21:18:50',1);
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `status` tinyint(1) DEFAULT '1',
  `startDate` datetime DEFAULT NULL,
  `endDate` datetime DEFAULT NULL,
  `roleId` int DEFAULT NULL,
  `photo` text,
  `title` varchar(255) NOT NULL,
  `description` text,
  `isShow` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_roleId` (`roleId`),
  CONSTRAINT `fk_roleId` FOREIGN KEY (`roleId`) REFERENCES `roles` (`idroles`) ON DELETE SET NULL ON UPDATE CASCADE
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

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
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--




--
-- Dumping data for table `recepcions`
--



--
-- Table structure for table `roles`
--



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
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--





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
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--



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
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sidebaracces`
--

LOCK TABLES `sidebaracces` WRITE;
/*!40000 ALTER TABLE `sidebaracces` DISABLE KEYS */;
INSERT INTO `sidebaracces` VALUES (1,1,1),(2,1,2),(3,1,3),(4,1,4),(5,1,5),(6,1,6),(7,1,7),(8,1,8),(9,1,9),(10,1,10),(11,1,11),(12,1,12),(13,1,13),(14,3,2),(15,3,3),(16,3,4),(17,3,5),(18,3,6),(19,3,7),(20,3,8),(21,3,9),(22,3,10),(23,3,11),(24,3,12),(25,3,13);
/*!40000 ALTER TABLE `sidebaracces` ENABLE KEYS */;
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
INSERT INTO `siderbar` VALUES (1,'Dashboard',1),(2,'Renta',2),(3,'Recepcion',3),(4,'Vender',4),(5,'Nivel',5),(6,'Categoria',6),(7,'Usuarios',7),(8,'Caja',8),(9,'Habitaciones',9),(10,'Clientes',10),(11,'Productos',11),(12,'Servicios',12),(13,'Configuración',13);
/*!40000 ALTER TABLE `siderbar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `iduser` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `role_id` int DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  `phone` varchar(255) DEFAULT NULL,
  `isShow` tinyint(1) DEFAULT '1',
  `tenant_id` int DEFAULT NULL,
  `tenant_ref` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`iduser`),
  KEY `role_user_idx` (`role_id`),
  KEY `fk_user_company` (`tenant_id`),
  KEY `fk_user_branche_idx` (`tenant_ref`),
  CONSTRAINT `fk_user_branch` FOREIGN KEY (`tenant_ref`) REFERENCES `branch` (`id`),
  CONSTRAINT `fk_user_company` FOREIGN KEY (`tenant_id`) REFERENCES `company` (`id`),
  CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`idroles`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (3,'SASHA','Cavez TORRIEL','Daniel',1,'../../images/user/DANIEL_20241007194514.png',NULL,NULL,'$argon2i$v=19$m=65536,t=4,p=1$cWxjL1IvbVpzSTJPOGpyYQ$1go3uo+QIyOZUyjycCIgR3aoORX3hW1kb67sVVaHTIk',1,NULL,0,1,1,'2024-10-22 03:34:49','2024-10-22 03:58:43'),(4,'jkj4','jjj5','JKJ6',2,'',NULL,NULL,'$argon2i$v=19$m=65536,t=4,p=1$U2dUWmtNU2k2OTR2ejdWWA$iBN7Q3FpAPYaIpdHppyoORA03B3c1f8RNV4zWon5ZEU',1,'',1,1,5,'2024-10-22 04:35:23','2024-10-22 06:05:11'),(5,'John','Doe','admin',1,NULL,'johndoe@example.com',NULL,'securepasswordhash',1,'123-456-7890',NULL,NULL,NULL,'2024-11-01 01:17:10','2024-11-01 01:17:10');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;


--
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
  PRIMARY KEY (`id`),
  KEY `cash_user` (`cash_user`),
  CONSTRAINT `user_ibfk_1` FOREIGN KEY (`cash_user`) REFERENCES `users` (`iduser`)
) ;
--
-- Table structure for table `recepcions`
--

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

  `id_serie` int DEFAULT NULL, /* ID de la serie */
  `id_currency` int NOT NULL, /* ID de la moneda */
  `id_payment_method` int NOT NULL, /* ID del método de pago */
  `id_operation_type` int NOT NULL, /* ID del tipo de operación */
  `id_typeReceipt` int NOT NULL, /* ID del tipo de documento */

  `series` VARCHAR(20) DEFAULT NULL, /* Serie */
  `correlative` int DEFAULT NULL, /* Número correlativo */ 
  `series_correlative` VARCHAR(50) DEFAULT NULL, /* Serie y correlativo */
  `emission_date` date DEFAULT NULL, /* Fecha de emisión */
  `emission_time` time DEFAULT NULL, /* Hora de emisión */
  `expiration_date` date DEFAULT NULL, /* Fecha de vencimiento */

  `subtotal` decimal(12,2) DEFAULT NULL, /* Subtotal */
  `total_igv` decimal(10,2) DEFAULT NULL, /* Total de IGV */
  `totalTaxedOperations` decimal(10,2) DEFAULT NULL, /* Total de operaciones gravadas */
  `totalExemptOperations` decimal(10,2) DEFAULT NULL, /* Total de operaciones exoneradas */
  `totalUnaffectedOperations` decimal(10,2) DEFAULT NULL, /* Total de operaciones inafectas */
  `free_operations` decimal(12,2) DEFAULT NULL, /* Operaciones gratuitas */
  `discount_factor` decimal(10,2) DEFAULT NULL, /* Factor de descuento */
  `discount` decimal(12,2) DEFAULT NULL, /* Descuento */
  `exchange_rate` decimal(10,2) DEFAULT NULL, /* Tipo de cambio */
  `icbper` decimal(12,2) DEFAULT NULL, /* ICBPER */

  `sunatStatus` VARCHAR(50) DEFAULT NULL, /* Estado de SUNAT */
  `sunatCode` VARCHAR(50), /* Código de SUNAT */
  `sunatMessage` TEXT, /* Mensaje de SUNAT */
  `xml_name` VARCHAR(100), /* Nombre del XML */
  `xml_base64` TEXT, /* XML codificado en base64 */
  `cdr_base64` TEXT, /* CDR codificado en base64 */
  `voucher_status` varchar(50) DEFAULT NULL, /* Estado del comprobante */
  `selva_goods` tinyint(1) DEFAULT '1', /* Bienes de la selva */
  `selva_services` tinyint(1) DEFAULT '1', /* Servicios de la selva */
  `isSubmit` tinyint(1) DEFAULT '1', /* enviado el comprovante */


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
) ;


CREATE TABLE reservations (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    room_id INT NOT NULL,
    adult_quantity INT DEFAULT NULL,
    children_quantity INT DEFAULT NULL,
    advance_amount DECIMAL(10, 2) DEFAULT NULL,
    id_services text DEFAULT NULL,
    payment_method_id INT DEFAULT NULL,
    type INT DEFAULT NULL,
    status TINYINT(1) DEFAULT '1',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `client_id` (`client_id`),
  KEY `room_id` (`room_id`),
   FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;
ALTER TABLE recepcions
ADD CONSTRAINT fk_id_reservation
FOREIGN KEY (id_reservation)
REFERENCES reservations(id);


CREATE TABLE `sale_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) DEFAULT NULL,
  `item` int(11) DEFAULT NULL,
  `product_code` varchar(20) DEFAULT NULL, 
  `id_product` int(11) DEFAULT NULL,
  `id_services` int(11) DEFAULT NULL,
  `id_reception` int(11) DEFAULT NULL,
  `id_room` int(11) DEFAULT NULL,
  `description` varchar(150) DEFAULT NULL,
  `igv_rate` decimal DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `unit_cost` decimal DEFAULT NULL,
  `unit_value` decimal DEFAULT NULL,
  `unit_price` decimal DEFAULT NULL,
  `total_value` decimal DEFAULT NULL,
  `igv` decimal DEFAULT NULL,
  `total_amount` decimal DEFAULT NULL,
  `status` TINYINT(1) DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

CREATE TABLE `expenses` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `issue_date` DATE NOT NULL,
  `description` TEXT NULL,  -- Permitir que la descripción sea NULL
  `amount` DECIMAL(10,2) NOT NULL,
  `expense_type_id` INT NOT NULL,
  `time` TIME NOT NULL,
  `user_id` INT DEFAULT NULL,
  `status` TINYINT(1) DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

CREATE TABLE `expense_types` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `amount` DECIMAL(10,2) DEFAULT NULL,
  `status` TINYINT(1) DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

--
-- Dumping data for table `sales`
--

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-11-23 21:52:18
