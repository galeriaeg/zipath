-- MySQL dump 10.13  Distrib 8.0.33, for Win64 (x86_64)
--
-- Host: localhost    Database: zipath
-- ------------------------------------------------------
-- Server version	8.0.26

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
-- Table structure for table `tz_url_criada`
--

DROP TABLE IF EXISTS `tz_url_criada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tz_url_criada` (
  `id` int NOT NULL AUTO_INCREMENT,
  `data_criacao` varchar(20) NOT NULL,
  `diretorio_nome` varchar(50) NOT NULL,
  `url_original` text NOT NULL,
  `url_nova` varchar(100) NOT NULL,
  `status` int NOT NULL,
  `qtde_acessos` int NOT NULL,
  `idUsuario` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1274 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tz_url_criada`
--

LOCK TABLES `tz_url_criada` WRITE;
/*!40000 ALTER TABLE `tz_url_criada` DISABLE KEYS */;
INSERT INTO `tz_url_criada` VALUES (1266,'13/05/2024 01:15','gerador','https://www.4devs.com.br/gerador_de_cpf','https://www.zipath.net/gerador',2,0,13),(1267,'13/05/2024 01:18','mauro','https://www.msn.com/pt-br/entretenimento/noticias/lucio-mauro-filho-n%C3%A3o-consegue-segurar-as-l%C3%A1grimas-ao-relembrar-morte-no-caldeir%C3%A3o/ar-BB1mfNdQ','https://www.zipath.net/mauro',2,0,13);
/*!40000 ALTER TABLE `tz_url_criada` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-05-16  8:13:33
