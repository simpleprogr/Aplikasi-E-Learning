-- phpMyAdmin SQL Dump
-- version 2.10.3
-- http://www.phpmyadmin.net
-- 
-- Host: localhost
-- Generation Time: Aug 05, 2023 at 01:16 PM
-- Server version: 5.0.51
-- PHP Version: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- Database: `mtssmiftahulfalahdiski`
-- 

-- --------------------------------------------------------

-- 
-- Table structure for table `guru`
-- 

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `nip` varchar(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `no_hp` varchar(50) NOT NULL,
  `jenis_kelamin` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Dumping data for table `guru`
-- 


-- --------------------------------------------------------

-- 
-- Table structure for table `kelas`
-- 

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `tingkat` varchar(20) NOT NULL,
  `parallel` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Dumping data for table `kelas`
-- 

INSERT INTO `kelas` VALUES (2, 'VII', '2');
INSERT INTO `kelas` VALUES (1, 'VII', '1');
INSERT INTO `kelas` VALUES (3, 'VII', '3');
INSERT INTO `kelas` VALUES (4, 'VIII', '1');
INSERT INTO `kelas` VALUES (5, 'VIII', '2');
INSERT INTO `kelas` VALUES (6, 'VIII', '3');
INSERT INTO `kelas` VALUES (7, 'IX', '1');
INSERT INTO `kelas` VALUES (8, 'IX', '2');
INSERT INTO `kelas` VALUES (9, 'IX', '3');

-- --------------------------------------------------------

-- 
-- Table structure for table `login`
-- 

CREATE TABLE `login` (
  `id_login` int(11) NOT NULL,
  `sandi` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Dumping data for table `login`
-- 

INSERT INTO `login` VALUES (12345, 'admin');

-- --------------------------------------------------------

-- 
-- Table structure for table `mata_pelajaran`
-- 

CREATE TABLE `mata_pelajaran` (
  `id_mapel` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_kelas` varchar(20) NOT NULL,
  `mata_pelajaran` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Dumping data for table `mata_pelajaran`
-- 


-- --------------------------------------------------------

-- 
-- Table structure for table `materi`
-- 

CREATE TABLE `materi` (
  `id_materi` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `tanggal` varchar(50) NOT NULL,
  `materi` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Dumping data for table `materi`
-- 


-- --------------------------------------------------------

-- 
-- Table structure for table `peserta_didik`
-- 

CREATE TABLE `peserta_didik` (
  `nisn` int(11) NOT NULL,
  `nis` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `tanggal` varchar(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `nilai` text NOT NULL,
  `konfirmasi` varchar(10) NOT NULL,
  `sandi` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Dumping data for table `peserta_didik`
-- 


-- --------------------------------------------------------

-- 
-- Table structure for table `soal_latihan`
-- 

CREATE TABLE `soal_latihan` (
  `id_soal_latihan` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `no_soal_latihan` int(11) NOT NULL,
  `isi_soal_latihan` text NOT NULL,
  `a` varchar(20) NOT NULL,
  `b` varchar(20) NOT NULL,
  `c` varchar(20) NOT NULL,
  `d` varchar(20) NOT NULL,
  `e` varchar(20) NOT NULL,
  `jawaban` varchar(5) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Dumping data for table `soal_latihan`
-- 

