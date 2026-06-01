-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Sep 07, 2018 at 03:58 AM
-- Server version: 5.6.17
-- PHP Version: 5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `assurance`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE IF NOT EXISTS `articles` (
  `idarticle` int(11) NOT NULL AUTO_INCREMENT,
  `reference` varchar(45) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `prixachat` varchar(30) NOT NULL,
  `idfours` int(11) NOT NULL,
  `code` int(11) NOT NULL,
  `editeur_entree` varchar(11) NOT NULL,
  `valeur` varchar(11) NOT NULL,
  PRIMARY KEY (`idarticle`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=29 ;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`idarticle`, `reference`, `designation`, `prixachat`, `idfours`, `code`, `editeur_entree`, `valeur`) VALUES
(9, '', 'SANTE', '18000', 0, 0, 'SUNU', ''),
(10, '', 'ACCIDENT', '25000', 0, 0, 'SUNU', ''),
(11, '', 'ASSISTANCE FUNERAILLE', '15000', 0, 0, 'NSIA VIE', ''),
(12, '', 'ETUDES', '15000', 0, 0, 'NSIA VIE', ''),
(13, '', 'PENSION', '15000', 0, 0, 'NSIA VIE', ''),
(14, '', 'CAPITAL PLUS', '12000', 0, 0, 'NSIA VIE', ''),
(27, '', 'AXA-ACCIDENT', '15000', 0, 0, 'AXA', ''),
(28, '', 'AXA-SANTE', '14000', 0, 0, 'AXA', '');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
  `idcateg` int(11) NOT NULL AUTO_INCREMENT,
  `libel_categ` varchar(100) NOT NULL,
  `autre_info` varchar(100) NOT NULL,
  `mtf` int(16) NOT NULL,
  `numerof` varchar(15) NOT NULL,
  `desc` varchar(200) NOT NULL,
  PRIMARY KEY (`idcateg`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`idcateg`, `libel_categ`, `autre_info`, `mtf`, `numerof`, `desc`) VALUES
(1, 'OUTILLAGE', 'llm', 0, '', ''),
(2, 'OUTILLAGE5', '', 0, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `compteur_bc`
--

CREATE TABLE IF NOT EXISTS `compteur_bc` (
  `cpt_bc` int(25) NOT NULL,
  `annee` year(4) NOT NULL,
  PRIMARY KEY (`cpt_bc`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `compteur_bc`
--

INSERT INTO `compteur_bc` (`cpt_bc`, `annee`) VALUES
(1, 2016);

-- --------------------------------------------------------

--
-- Table structure for table `compteur_devisc`
--

CREATE TABLE IF NOT EXISTS `compteur_devisc` (
  `idcompteur_devc` int(25) NOT NULL,
  `annee` year(4) NOT NULL,
  PRIMARY KEY (`idcompteur_devc`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `compteur_devisc`
--

INSERT INTO `compteur_devisc` (`idcompteur_devc`, `annee`) VALUES
(6, 2016);

-- --------------------------------------------------------

--
-- Table structure for table `compteur_devisf`
--

CREATE TABLE IF NOT EXISTS `compteur_devisf` (
  `idcompteur_devf` int(25) NOT NULL,
  `annee` year(4) NOT NULL,
  PRIMARY KEY (`idcompteur_devf`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `compteur_devisf`
--

INSERT INTO `compteur_devisf` (`idcompteur_devf`, `annee`) VALUES
(2, 2016);

-- --------------------------------------------------------

--
-- Table structure for table `conditionnement`
--

CREATE TABLE IF NOT EXISTS `conditionnement` (
  `code` int(11) NOT NULL AUTO_INCREMENT,
  `designation` varchar(100) NOT NULL,
  `autre_info` varchar(100) NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `conditionnement`
--

INSERT INTO `conditionnement` (`code`, `designation`, `autre_info`) VALUES
(1, 'CARTON', 'CARTON DE 50 KG'),
(2, 'BLOC', 'BLOC');

-- --------------------------------------------------------

--
-- Table structure for table `connexion`
--

CREATE TABLE IF NOT EXISTS `connexion` (
  `idconnexion` int(11) NOT NULL,
  `code_connexion` varchar(100) NOT NULL,
  `valeur` varchar(3) NOT NULL,
  `login` varchar(100) NOT NULL,
  `pwd` varchar(100) NOT NULL,
  PRIMARY KEY (`idconnexion`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `connexion`
--

INSERT INTO `connexion` (`idconnexion`, `code_connexion`, `valeur`, `login`, `pwd`) VALUES
(2, 'b6c91a78b906b1c9dea0f50fd7ab0507', '1', 'kof12', '123'),
(8, 'a444633d8cf456eeca3138c78f4ae12e', '1', 'sib', 'sib'),
(14, '6f8f57715090da2632453988d9a1501b', '1', 'm', 'm');

-- --------------------------------------------------------

--
-- Table structure for table `c_clients`
--

CREATE TABLE IF NOT EXISTS `c_clients` (
  `c_id` int(11) NOT NULL AUTO_INCREMENT,
  `c_libelle` varchar(100) NOT NULL,
  `adresse` varchar(45) NOT NULL,
  `telephone` varchar(60) NOT NULL,
  `email` varchar(70) NOT NULL,
  `ayd0` varchar(60) NOT NULL,
  `ayd1` varchar(60) NOT NULL,
  `ayd2` varchar(60) NOT NULL,
  `ayd3` varchar(60) NOT NULL,
  `ayd4` varchar(60) NOT NULL,
  `editeur_entree` varchar(30) NOT NULL,
  `assistance` varchar(11) NOT NULL,
  `etude` varchar(11) NOT NULL,
  `pension` varchar(11) NOT NULL,
  `capital` varchar(11) NOT NULL,
  `valeur` varchar(11) NOT NULL,
  `numpolice` varchar(20) NOT NULL,
  `sante` varchar(20) NOT NULL,
  `accident` varchar(20) NOT NULL,
  PRIMARY KEY (`c_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=29 ;

--
-- Dumping data for table `c_clients`
--

INSERT INTO `c_clients` (`c_id`, `c_libelle`, `adresse`, `telephone`, `email`, `ayd0`, `ayd1`, `ayd2`, `ayd3`, `ayd4`, `editeur_entree`, `assistance`, `etude`, `pension`, `capital`, `valeur`, `numpolice`, `sante`, `accident`) VALUES
(1, 'TEOPHILE', 'ABIDJAN', '57822231', 'saihteki1989@yahoo.fr', '', '', '', '', '', 'SUNU', '', '', '', '', '', 'DJKKKK0114', '', ''),
(11, 'saih teki', 'cocody', '57822231', 'saih@yahoo.fr', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(12, 'FREA', 'ABIDJAN', '42888036', 'saih@gmail.fr', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(13, 'BOLI JEAN', 'COCODY', '57822231', 'saih@gmail.fr', 'MICHEE', 'NAOMI', 'RUTH', 'EMILIENNE', 'JONAS', 'SUNU', '1', '2', '3', '4', '', '', '', ''),
(14, 'SANGROH', 'ABOBO', '42888036', 't@yahoo.fr', 'MICHEE', 'NAOMI', 'RUTH', 'EMILIENNE', 'JONAS', 'SUNU', 'assistance', 'etude', 'PENSION', 'CAPITAL', '', '', '', ''),
(15, 'BIOANKOU', 'ABOIOSSO', '42888036', 'd@yahoo.fr', 'MICHEE', 'NAOMI', 'RUTH', 'EMILIENNE', 'JONAS', 'SUNU', 'assistance', '1', '1', '1', '', '', '', ''),
(16, 'VROH', 'PRISCA', '4587219', 'h@yahoo.fr', 'de', 'de1', 'de2', 'de3', 'de3', 'NSIA', '1', '1', '1', '1', '', '', '', ''),
(17, 'BILE', 'KORHOGO', '2154872', 'saih@gmail.fr', 'MICHEE', 'NAOMI', 'RUTH', 'EMILIENNE', 'JONAS', 'NSIA', '1', '1', '1', '1', '', '', '', ''),
(18, 'NOGBOU', 'BONOUA', '59265841', 'saih@gmail.fr', 'MICHEE', '', '', '', 'JONAS', 'SUNU', '', '1', '', '1', '', '', '', ''),
(19, 'KOFFI ERIC', 'BONOUA', '59265841', 'f@yahoo.fr', 'MICHEE', 'NAOMI', '', '', '', 'SUNU', '1', '', '1', '1', '', '', '', ''),
(20, 'XAVIER', 'ABOBO', '4587219', 'f@yahoo.fr', 'MICHEE', 'NAOMI', '', '', '', 'SUNU', '1', '', '1', '1', '', '', '', ''),
(21, 'FREAV', '', '', '', '', '', 'RUTH', '', '', 'NSIA VIE', '1', '', '', '1', '', '', '', ''),
(22, 'VG', '', '', '', '', '', '', '', '', 'SUNU', '', '1', '1', '', '', '', '', ''),
(23, 'FREDS', '', '', '', '', 'aya', '', '', '', 'NSIA VIE', '1', '', '', '1', '', '', '', ''),
(24, 'KOUA  ELIE', 'BOCANDA', '21258741', '', '', '', 'BIENVENU', '', '', 'SUNU', '1', '', '', '1', '', '', '', ''),
(25, 'KOUAO ELYSE', 'MAN', '23589621', '', '', '', '', 'HERVE', '', 'NSIA VIE', '1', '', '', '1', '', '', '', '1'),
(26, 'KOUAHO ELYSE', 'BOUAKE', '2111111', '', '', '', '', 'FREDERIC', '', 'AXA ASSURANCES', '1', '', '', '1', '', '', '', '1'),
(27, 'SEDJI AYA', 'TIASSALE', '', '', '', 'SEKON', '', '', '', 'AXA', '1', '', '', '1', '', '', '', '1'),
(28, 'JEANNE', '', '', '', '', '', '', '', '', 'NSIA ASSURANCES', '1', '1', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `data_graph`
--

CREATE TABLE IF NOT EXISTS `data_graph` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mois` varchar(50) NOT NULL,
  `montant` bigint(11) NOT NULL,
  `numpolice` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `data_graph`
--

INSERT INTO `data_graph` (`id`, `mois`, `montant`, `numpolice`) VALUES
(1, 'Fev2016', 0, 'DJKKKK0114'),
(2, 'Mars2016', 0, 'DJKKKK0114'),
(3, 'Av2016', 0, 'DJKKKK0114'),
(4, 'Mai2016', 40000, 'DJKKKK0114'),
(5, 'Juin2016', 0, 'DJKKKK0114'),
(6, 'Juil2016', 0, 'DJKKKK0114'),
(7, 'Aout2016', 0, 'DJKKKK0114'),
(8, 'Sept2016', 0, 'DJKKKK0114'),
(9, 'Oct2016', 0, 'DJKKKK0114'),
(10, 'Nov2016', 0, 'DJKKKK0114'),
(11, 'Dec2016', 30000, 'DJKKKK0114');

-- --------------------------------------------------------

--
-- Table structure for table `detail_devisc`
--

CREATE TABLE IF NOT EXISTS `detail_devisc` (
  `iddetail_dvc` int(11) NOT NULL AUTO_INCREMENT,
  `reference_dvc` varchar(100) NOT NULL,
  `article` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prixunitaire` int(11) NOT NULL,
  `montanttotal` varchar(20) NOT NULL,
  PRIMARY KEY (`iddetail_dvc`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Dumping data for table `detail_devisc`
--

INSERT INTO `detail_devisc` (`iddetail_dvc`, `reference_dvc`, `article`, `quantite`, `prixunitaire`, `montanttotal`) VALUES
(1, 'REFPDC-0001', 1, 23, 170000, '3910000'),
(2, 'REFDPC-0002', 2, 16, 24000, '384000'),
(3, 'REFDPC-0002', 3, 26, 17000, '442000'),
(4, 'REFDPC-0003', 2, 25, 19000, '475000'),
(5, 'REFDPC-0004', 1, 85, 7400000, '629000000'),
(6, 'REFDPC-0004', 2, 65, 3200000, '208000000'),
(7, 'REFDPC-0004', 3, 45, 180000, '8100000'),
(8, 'REFDPC-0005', 3, 25, 82, '2050'),
(9, 'REFDPC-0006', 2, 15, 15000, '225000');

-- --------------------------------------------------------

--
-- Table structure for table `detail_devisf`
--

CREATE TABLE IF NOT EXISTS `detail_devisf` (
  `iddetail_dvf` int(11) NOT NULL AUTO_INCREMENT,
  `reference_dvf` varchar(100) NOT NULL,
  `idarticle` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prixunitaire` int(11) NOT NULL,
  `montanttotal` varchar(20) NOT NULL,
  PRIMARY KEY (`iddetail_dvf`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `detail_devisf`
--

INSERT INTO `detail_devisf` (`iddetail_dvf`, `reference_dvf`, `idarticle`, `quantite`, `prixunitaire`, `montanttotal`) VALUES
(1, 'REFPDF-0001', 1, 74, 2500000, '185000000'),
(2, 'REFDPF-0002', 2, 45, 1600000, '72000000'),
(3, 'REFDPF-0002', 3, 96, 320000, '30720000');

-- --------------------------------------------------------

--
-- Table structure for table `detail_sortie_stk`
--

CREATE TABLE IF NOT EXISTS `detail_sortie_stk` (
  `iddetail_s` int(11) NOT NULL AUTO_INCREMENT,
  `reference_s` varchar(100) NOT NULL,
  `idarticle` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prixunitaire` int(11) NOT NULL,
  `montanttotal` varchar(25) NOT NULL,
  PRIMARY KEY (`iddetail_s`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `detail_sortie_stk`
--

INSERT INTO `detail_sortie_stk` (`iddetail_s`, `reference_s`, `idarticle`, `quantite`, `prixunitaire`, `montanttotal`) VALUES
(1, 'SFTGYUHJ-44122', 2, 254, 230000, '58420000');

-- --------------------------------------------------------

--
-- Table structure for table `devis_clients`
--

CREATE TABLE IF NOT EXISTS `devis_clients` (
  `iddevisc` int(11) NOT NULL AUTO_INCREMENT,
  `reference_dvc` varchar(100) NOT NULL,
  `numbc` varchar(100) NOT NULL,
  `datebc` date NOT NULL,
  `fournisseur` varchar(100) NOT NULL,
  `idclt` int(11) NOT NULL,
  `modalite_reg` varchar(100) NOT NULL,
  `datedevis` date NOT NULL,
  `idusers` int(11) NOT NULL,
  `delai_livraison` int(11) NOT NULL,
  `sens_app` varchar(15) NOT NULL,
  PRIMARY KEY (`iddevisc`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `devis_clients`
--

INSERT INTO `devis_clients` (`iddevisc`, `reference_dvc`, `numbc`, `datebc`, `fournisseur`, `idclt`, `modalite_reg`, `datedevis`, `idusers`, `delai_livraison`, `sens_app`) VALUES
(1, 'REFDPC-0001', '', '0000-00-00', 'LA MAISON PLUS', 2, '520000', '2016-04-03', 1, 10, ''),
(2, 'REFDPC-0002', 'REFBC-0001', '2016-04-03', 'LA MAISON PLUS', 2, '520000', '2016-04-03', 1, 10, ''),
(3, 'REFDPC-0003', '', '2016-12-23', 'LA MAISON PLUS', 1, '250000', '2016-04-03', 2, 10, ''),
(4, 'REFDPC-0004', '', '0000-00-00', 'LA MAISON PLUS', 2, '7800000', '2016-04-03', 1, 10, ''),
(5, 'REFDPC-0005', '', '0000-00-00', 'COLINA', 1, '10', '2016-12-30', 7, 10, ''),
(6, 'REFDPC-0006', '', '0000-00-00', 'COLINA', 1, '5828546', '2016-12-30', 7, 10, '');

-- --------------------------------------------------------

--
-- Table structure for table `devis_fournisseurs`
--

CREATE TABLE IF NOT EXISTS `devis_fournisseurs` (
  `iddevisf` int(11) NOT NULL AUTO_INCREMENT,
  `reference_dvf` varchar(100) NOT NULL,
  `numbc` varchar(100) NOT NULL,
  `datebc` date NOT NULL,
  `idfours` int(11) NOT NULL,
  `client` varchar(100) NOT NULL,
  `modalite_reg` int(11) NOT NULL,
  `datedevis` date NOT NULL,
  `idusers` int(11) NOT NULL,
  `delai_livraison` int(11) NOT NULL,
  `sens_app` varchar(5) NOT NULL,
  PRIMARY KEY (`iddevisf`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `devis_fournisseurs`
--

INSERT INTO `devis_fournisseurs` (`iddevisf`, `reference_dvf`, `numbc`, `datebc`, `idfours`, `client`, `modalite_reg`, `datedevis`, `idusers`, `delai_livraison`, `sens_app`) VALUES
(1, 'REFDPF-0001', '', '0000-00-00', 4, 'LA MAISON PLUS', 485000000, '2016-04-03', 2, 10, ''),
(2, 'REFDPF-0002', '', '0000-00-00', 5, 'LA MAISON PLUS', 850000, '2016-04-03', 2, 10, '');

-- --------------------------------------------------------

--
-- Table structure for table `entree_stk`
--

CREATE TABLE IF NOT EXISTS `entree_stk` (
  `reference_e` varchar(100) NOT NULL,
  `dateentree` date NOT NULL,
  `qtstock_e1` varchar(30) NOT NULL,
  `idarticle` varchar(100) NOT NULL,
  `idfours` int(11) NOT NULL,
  `reference_dvc` varchar(18) NOT NULL,
  `qtstock_e2` varchar(30) NOT NULL,
  `qtstock_e3` varchar(30) NOT NULL,
  `qtstock_e4` varchar(30) NOT NULL,
  `qtstock_e5` varchar(30) NOT NULL,
  `editeur_entree` varchar(30) NOT NULL,
  PRIMARY KEY (`reference_dvc`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `entree_stk`
--

INSERT INTO `entree_stk` (`reference_e`, `dateentree`, `qtstock_e1`, `idarticle`, `idfours`, `reference_dvc`, `qtstock_e2`, `qtstock_e3`, `qtstock_e4`, `qtstock_e5`, `editeur_entree`) VALUES
('15000', '2017-01-04', 'PAPOU', '1', 4, 'REF001', 'JONAS', 'MICHEE', 'RUTH', 'NAOMI', 'SAIH TEKI MICHEE'),
('14000', '2017-01-04', 'FABRICE', '1', 4, 'REF002', 'HENRY', '', '', '', 'SAIH TEKI MICHEE');

-- --------------------------------------------------------

--
-- Table structure for table `fournisseurs`
--

CREATE TABLE IF NOT EXISTS `fournisseurs` (
  `idfours` int(11) NOT NULL AUTO_INCREMENT,
  `raisonsoc` varchar(100) NOT NULL,
  `adresse` varchar(100) NOT NULL,
  `telephone` varchar(40) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`idfours`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `fournisseurs`
--

INSERT INTO `fournisseurs` (`idfours`, `raisonsoc`, `adresse`, `telephone`, `email`) VALUES
(1, 'NSIA VIE', '15 BP 254 ABIDJAN 15', '22521568975', 'solibra@gmail.com'),
(4, 'SUNU', '145 BP 258 ABIDJAN 145', '22521568975', 'xconcept@gmail.com'),
(5, 'NSIA ASSURANCES', '1456 BP 24574 ABDJ 1456', '22508963541', 'sotaci_el@gmail');

-- --------------------------------------------------------

--
-- Table structure for table `lieuderangement`
--

CREATE TABLE IF NOT EXISTS `lieuderangement` (
  `idrang` int(11) NOT NULL AUTO_INCREMENT,
  `designation` varchar(100) NOT NULL,
  `autre_info` varchar(100) NOT NULL,
  PRIMARY KEY (`idrang`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `lieuderangement`
--

INSERT INTO `lieuderangement` (`idrang`, `designation`, `autre_info`) VALUES
(1, 'ETAGERE', 'E');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE IF NOT EXISTS `menu` (
  `habilitation` varchar(20) NOT NULL,
  `utilisateurs` varchar(20) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `assureur` varchar(20) NOT NULL,
  `graphe` varchar(20) NOT NULL,
  `ldp` varchar(20) NOT NULL,
  `ldi` varchar(20) NOT NULL,
  `convention` varchar(20) NOT NULL,
  `code_connexion` varchar(20) NOT NULL,
  `editeur_entree` varchar(20) NOT NULL,
  PRIMARY KEY (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`habilitation`, `utilisateurs`, `nom`, `assureur`, `graphe`, `ldp`, `ldi`, `convention`, `code_connexion`, `editeur_entree`) VALUES
('TRUE', 'TRUE', 'NSIA ASSURANCE', 'TRUE', '', '', '', 'true', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE IF NOT EXISTS `options` (
  `utilisateurs` varchar(20) NOT NULL,
  `habilitation` varchar(20) NOT NULL,
  `assureur` varchar(20) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `convention` varchar(20) NOT NULL,
  `graphe` varchar(20) NOT NULL,
  `ldp` varchar(20) NOT NULL,
  `ldi` varchar(20) NOT NULL,
  PRIMARY KEY (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`utilisateurs`, `habilitation`, `assureur`, `nom`, `convention`, `graphe`, `ldp`, `ldi`) VALUES
('true', '', '', 'NSIA ASSURANCE', 'true', '', '', ''),
('', 'TRUE', '', 'SUNU', 'true', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `site1`
--

CREATE TABLE IF NOT EXISTS `site1` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(30) NOT NULL,
  `photo` varchar(100) NOT NULL,
  `commentaire` varchar(200) NOT NULL,
  `valeur` varchar(11) NOT NULL,
  `editeur_entree` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `site1`
--

INSERT INTO `site1` (`id`, `titre`, `photo`, `commentaire`, `valeur`, `editeur_entree`) VALUES
(1, 'CONTRAT DE TRAVAIL', 'FACTURE PROFORMA I2M.jpg', '         CONTRAT DE TRAVAIL DE YEO\r\n', '', 'AXA'),
(2, 'CONTRAT DE TRAVAIL', 'img001.jpg', '         \r\ncontrat de boris', '', 'SUNU'),
(3, 'CONTRAT DE BOLI', 'carte grise MICHEE.jpg', '         \r\nCONTRAT DE TRAVAIL', '', 'SUNU'),
(4, 'CONTRAT DE TRAVAIL', 'images.jpg', '         \r\nCONTRAT DE TRAVAIL', '', 'NSIA VIE');

-- --------------------------------------------------------

--
-- Table structure for table `sortie_stk`
--

CREATE TABLE IF NOT EXISTS `sortie_stk` (
  `idsortie` int(11) NOT NULL AUTO_INCREMENT,
  `reference_s` varchar(100) NOT NULL,
  `fournisseur` varchar(100) NOT NULL,
  `datesortie` date NOT NULL,
  `idusers` int(11) NOT NULL,
  `idclt` int(11) NOT NULL,
  `numbc` varchar(100) NOT NULL,
  PRIMARY KEY (`idsortie`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `sortie_stk`
--

INSERT INTO `sortie_stk` (`idsortie`, `reference_s`, `fournisseur`, `datesortie`, `idusers`, `idclt`, `numbc`) VALUES
(1, 'SFTGYUHJ-44122', 'LA MAISON PLUS', '2016-04-02', 1, 2, ''),
(2, 'BHNGVCFF-8745', 'LA MAISON PLUS', '2016-04-02', 1, 1, 'BBCVGDFTR-4857');

-- --------------------------------------------------------

--
-- Table structure for table `typesoin`
--

CREATE TABLE IF NOT EXISTS `typesoin` (
  `ids` int(11) NOT NULL AUTO_INCREMENT,
  `libelle` varchar(50) NOT NULL,
  PRIMARY KEY (`ids`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `typesoin`
--

INSERT INTO `typesoin` (`ids`, `libelle`) VALUES
(1, 'churigical'),
(2, 'maternel'),
(3, 'PALUDISME');

-- --------------------------------------------------------

--
-- Table structure for table `t_data`
--

CREATE TABLE IF NOT EXISTS `t_data` (
  `numass` varchar(50) NOT NULL,
  `telephone` varchar(11) NOT NULL,
  `periode` date NOT NULL,
  `montant` int(11) NOT NULL,
  `numfact` varchar(50) NOT NULL,
  `numpolice` varchar(20) NOT NULL,
  `description` varchar(100) NOT NULL,
  `statut` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `t_data`
--

INSERT INTO `t_data` (`numass`, `telephone`, `periode`, `montant`, `numfact`, `numpolice`, `description`, `statut`) VALUES
('DJKKKK0114', '22507155226', '2016-05-20', 40000, 'F0005', 'DJKKKK0114', 'Facture de Theo', '1'),
('GVFPOOOO', '22504152563', '2010-08-05', 9000, 'F0003', 'GVFPOOOO', 'Facture de Jeanne', '0'),
('DJKKKK0114', '22502479655', '2016-12-30', 30000, 'F0004', 'DJKKKK0114', 'Facture de Theo', '0'),
('GVFPOOOO', '22504152563', '2010-09-06', 9000, 'F0010', 'GVFPOOOO', 'Facture de Jeanne', '1');

-- --------------------------------------------------------

--
-- Table structure for table `unites`
--

CREATE TABLE IF NOT EXISTS `unites` (
  `idunite` int(11) NOT NULL AUTO_INCREMENT,
  `abbreviation` varchar(100) NOT NULL,
  `libel_unite` varchar(40) NOT NULL,
  `autre_info` varchar(100) NOT NULL,
  PRIMARY KEY (`idunite`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `unites`
--

INSERT INTO `unites` (`idunite`, `abbreviation`, `libel_unite`, `autre_info`) VALUES
(1, 'KG', 'KILOGRAMME', ''),
(2, 'ROULEAU', 'ROULEAU', 'OK');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `idusers` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(100) NOT NULL,
  `pwd` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `datenaiss` date NOT NULL,
  `lieunaiss` varchar(100) NOT NULL,
  `photo` varchar(20) NOT NULL,
  `niveau` varchar(20) NOT NULL,
  PRIMARY KEY (`idusers`),
  UNIQUE KEY `login` (`login`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=15 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`idusers`, `login`, `pwd`, `nom`, `prenom`, `datenaiss`, `lieunaiss`, `photo`, `niveau`) VALUES
(7, 'x', 'x', 'SUNU', 'SAIH TEKI MICHEE', '2016-12-21', 'PLATEAU', 'sunu.png', '1'),
(8, 'sib', 'sib', 'NSIA VIE', 'KOFFI', '0000-00-00', 'PLATEAU', 'nsiavie.jpg', ''),
(10, 'c', 'c', 'AXA', 'SAIH TEKI MICHEE', '0000-00-00', 'PLATEAU', 'axa.png', ''),
(11, 'a', 'a', 'NSIA ASSURANCES', 'SAIH TEKI MICHEE', '0000-00-00', 'BONOUA', 'NSIA.png', ''),
(12, 's', 's', 'SIDAM ', 'KOUAKOU', '0000-00-00', 'BASSAM', 'A.jpg', ''),
(14, 'm', 'm', 'MQASH', 'SAIH TEKI MICHEE', '0000-00-00', 'COCODY', 'M.png', '');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
