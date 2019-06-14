-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: 12-Jun-2019 às 23:05
-- Versão do servidor: 5.7.19
-- PHP Version: 7.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sys_rapida_etec`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `classroom`
--

DROP TABLE IF EXISTS `classroom`;
CREATE TABLE IF NOT EXISTS `classroom` (
  `id_cla` int(11) NOT NULL AUTO_INCREMENT,
  `start_semester` int(1) NOT NULL,
  `start_year` year(4) NOT NULL,
  `id_cou` int(11) NOT NULL,
  `status_cla` int(1) NOT NULL,
  `start_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_semesters` int(11) NOT NULL,
  PRIMARY KEY (`id_cla`),
  KEY `fk_cla_cou` (`id_cou`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `coordinators`
--

DROP TABLE IF EXISTS `coordinators`;
CREATE TABLE IF NOT EXISTS `coordinators` (
  `id_coo` int(11) NOT NULL AUTO_INCREMENT,
  `id_cur` int(11) NOT NULL,
  `id_use` int(11) NOT NULL,
  PRIMARY KEY (`id_coo`),
  KEY `fk_coo_tea` (`id_use`),
  KEY `fk_coo_cur` (`id_cur`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `courses`
--

DROP TABLE IF EXISTS `courses`;
CREATE TABLE IF NOT EXISTS `courses` (
  `id_cou` int(11) NOT NULL AUTO_INCREMENT,
  `name_cou` varchar(50) NOT NULL,
  `status_cou` int(1) NOT NULL DEFAULT '1',
  `type_cou` int(1) NOT NULL DEFAULT '1',
  `period` varchar(1) NOT NULL,
  PRIMARY KEY (`id_cou`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `directors`
--

DROP TABLE IF EXISTS `directors`;
CREATE TABLE IF NOT EXISTS `directors` (
  `id_dir` int(11) NOT NULL AUTO_INCREMENT,
  `area_dir` varchar(25) NOT NULL,
  `id_use` int(11) NOT NULL,
  PRIMARY KEY (`id_dir`),
  KEY `fk_dir_use` (`id_use`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `disciplines`
--

DROP TABLE IF EXISTS `disciplines`;
CREATE TABLE IF NOT EXISTS `disciplines` (
  `id_dis` int(11) NOT NULL AUTO_INCREMENT,
  `name_dis` varchar(50) NOT NULL,
  `id_cou` int(11) NOT NULL,
  `id_tea` int(11) NOT NULL,
  `classroom` varchar(25) NOT NULL,
  `time_start` time NOT NULL,
  `time_end` time NOT NULL,
  `status_dis` int(1) NOT NULL,
  PRIMARY KEY (`id_dis`),
  KEY `fk_dis_cou` (`id_cou`),
  KEY `fk_dis_tea` (`id_tea`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `id_emp` int(11) NOT NULL AUTO_INCREMENT,
  `area_emp` varchar(25) NOT NULL,
  `id_use` int(11) NOT NULL,
  `status_emp` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_emp`),
  KEY `fk_emp_use` (`id_use`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `historic`
--

DROP TABLE IF EXISTS `historic`;
CREATE TABLE IF NOT EXISTS `historic` (
  `id_his` int(11) NOT NULL AUTO_INCREMENT,
  `id_stu` int(11) NOT NULL,
  `id_dis` int(11) NOT NULL,
  `n1` double NOT NULL,
  `n2` double NOT NULL,
  `mp` double NOT NULL,
  `fi` int(11) NOT NULL,
  `fa` int(11) NOT NULL,
  `f` int(11) NOT NULL,
  `calc` varchar(50) NOT NULL,
  `mf` double NOT NULL,
  `status_his` int(11) NOT NULL,
  PRIMARY KEY (`id_his`),
  KEY `fk_his_stu` (`id_stu`),
  KEY `fk_his_dis` (`id_dis`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `notifies`
--

DROP TABLE IF EXISTS `notifies`;
CREATE TABLE IF NOT EXISTS `notifies` (
  `id_not` int(11) NOT NULL AUTO_INCREMENT,
  `name_not` varchar(200) NOT NULL,
  `type_not` int(1) NOT NULL,
  `id_use` int(11) NOT NULL,
  `date_not` datetime DEFAULT NULL,
  `status_not` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_not`),
  KEY `fk_not_use` (`id_use`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `notifies`
--

INSERT INTO `notifies` (`id_not`, `name_not`, `type_not`, `id_use`, `date_not`, `status_not`) VALUES
(1, 'Cartão BOM e Bilhete Único', 1, 1, '2019-06-11 23:02:21', 1),
(2, 'Ajuste de Matrícula para Aluna', 3, 1, '2019-06-11 23:03:18', 1),
(3, 'Solicitação de Histórico para Aluno', 6, 1, '2019-06-11 23:04:10', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `parents`
--

DROP TABLE IF EXISTS `parents`;
CREATE TABLE IF NOT EXISTS `parents` (
  `id_par` int(11) NOT NULL AUTO_INCREMENT,
  `id_stu` int(11) NOT NULL,
  `name_par` varchar(200) NOT NULL,
  `cpf_par` varchar(14) NOT NULL,
  `rg_par` varchar(12) NOT NULL,
  `phone_par` varchar(10) NOT NULL,
  PRIMARY KEY (`id_par`),
  KEY `fk_par_stu` (`id_stu`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `reserve`
--

DROP TABLE IF EXISTS `reserve`;
CREATE TABLE IF NOT EXISTS `reserve` (
  `id_res` int(11) NOT NULL AUTO_INCREMENT,
  `classroom` varchar(255) NOT NULL,
  `day_class` int(11) NOT NULL,
  `time_start` time NOT NULL DEFAULT '13:00:00',
  `time_end` time NOT NULL DEFAULT '18:00:00',
  PRIMARY KEY (`id_res`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `reserve`
--

INSERT INTO `reserve` (`id_res`, `classroom`, `day_class`, `time_start`, `time_end`) VALUES
(1, 'Laboratório 1', 5, '13:00:00', '18:00:00'),
(2, 'Laboratório 2', 5, '13:00:00', '18:00:00'),
(3, 'Biblioteca', 2, '13:00:00', '18:00:00'),
(4, 'Auditório', 2, '13:00:00', '18:00:00'),
(5, 'Laboratório Segurança do Trabalho', 3, '13:00:00', '18:00:00'),
(6, 'Laboratório Multiuso 1', 4, '13:00:00', '18:00:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id_stu` int(11) NOT NULL AUTO_INCREMENT,
  `id_use` int(11) NOT NULL,
  `id_cla` int(11) NOT NULL,
  PRIMARY KEY (`id_stu`),
  KEY `fk_stu_use` (`id_use`),
  KEY `fk_stu_cla` (`id_cla`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `teachers`
--

DROP TABLE IF EXISTS `teachers`;
CREATE TABLE IF NOT EXISTS `teachers` (
  `id_tea` int(11) NOT NULL AUTO_INCREMENT,
  `id_use` int(11) NOT NULL,
  `area_tea` varchar(25) NOT NULL,
  `status_tea` int(1) NOT NULL,
  PRIMARY KEY (`id_tea`),
  KEY `fk_tea_use` (`id_use`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_use` int(11) NOT NULL AUTO_INCREMENT,
  `type_use` int(1) NOT NULL DEFAULT '1',
  `status_use` int(1) NOT NULL DEFAULT '1',
  `signup_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_use` varchar(50) NOT NULL,
  `login` varchar(25) NOT NULL,
  `password` varchar(40) NOT NULL,
  `email` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `cep` varchar(9) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `number` int(11) DEFAULT NULL,
  `neighborhood` varchar(200) DEFAULT NULL,
  `city` varchar(300) DEFAULT NULL,
  `state` varchar(2) DEFAULT NULL,
  `rg` varchar(12) DEFAULT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `phone` varchar(10) DEFAULT NULL,
  `birthday_date` date DEFAULT NULL,
  PRIMARY KEY (`id_use`),
  UNIQUE KEY `login` (`login`),
  KEY `nivel` (`type_use`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `users`
--

INSERT INTO `users` (`id_use`, `type_use`, `status_use`, `signup_date`, `name_use`, `login`, `password`, `email`, `photo`, `cep`, `address`, `number`, `neighborhood`, `city`, `state`, `rg`, `cpf`, `phone`, `birthday_date`) VALUES
(1, 3, 1, '2019-06-11 00:00:00', 'Camila', 'camila_01', 'a69681bcf334ae130217fea4505fd3c994f5683f', 'camila.leite.oliveira@gmail.com', 'https://www.gravatar.com/avatar/e15849db97f066881fbb4a22f28f0d30?s=240&d=mp&r=g', '06384000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1994-03-26'),
(2, 3, 1, '2019-06-11 00:00:00', 'TI', 'ti_02', 'a69681bcf334ae130217fea4505fd3c994f5683f', 'e245ti@cps.sp.gov.br', 'https://www.gravatar.com/avatar/39f2e54807fc8fa4e93ba001dd96bce5?s=240&d=mp&r=g', '03562050', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1987-02-21');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
