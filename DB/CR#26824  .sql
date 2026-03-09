-- phpMyAdmin SQL Dump
-- version 2.11.10
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Sep 19, 2018 at 11:07 AM
-- Server version: 5.5.30
-- PHP Version: 5.3.3

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

--
-- Database: `tts_new_20_1_2015`
--

-- --------------------------------------------------------

--
-- Table structure for table `report_parameters`
--

DROP TABLE IF EXISTS `report_parameters`;
CREATE TABLE IF NOT EXISTS `report_parameters` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `url` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `type` int(1) DEFAULT '0',
  `report_id` int(10) unsigned DEFAULT NULL,
  `group_id` int(10) unsigned NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `SDM` tinyint(4) DEFAULT NULL,
  `FCC` tinyint(4) DEFAULT NULL,
  `template_id` varchar(150) DEFAULT NULL,
  `active` tinyint(4) DEFAULT '1',
  `created_at` int(11) DEFAULT NULL,
  `created_by` mediumint(9) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `updated_by` mediumint(9) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=40 ;

--
-- Dumping data for table `report_parameters`
--

INSERT INTO `report_parameters` (`id`, `name`, `url`, `type`, `report_id`, `group_id`, `status`, `SDM`, `FCC`, `template_id`, `active`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(1, 'Maintenance Report', 'reports/get_report_search_form/1', 1, 21, 20, '{"0": "Open","1": "In Progress"}', 0, NULL, '{"0": "1"}', 1, NULL, NULL, NULL, NULL),
(2, 'Maintenance TE Report', 'reports/get_report_search_form/2', 1, 22, 20, '{"0":"Pending Fixing TE problem"}', NULL, NULL, '{"0":"5"}', 1, NULL, NULL, NULL, NULL),
(3, 'SDM Exchanges', 'reports/get_report_search_form/3', 1, 23, 20, '{"0":"Open","1":"In Progress"}', 1, NULL, '{"0": "1"}', 1, NULL, NULL, NULL, NULL),
(4, 'Pending FCC Report', 'reports/get_report_search_form/4', 1, 24, 20, '{"0":"Pending FCC","1":"Pending FCC Duplicated"}', NULL, 1, '{"0": "3"}', 1, NULL, NULL, NULL, NULL),
(5, 'Returned FCC Report', 'reports/get_report_search_form/5', 1, 25, 20, '{"0":"Returned From FCC"}', NULL, 1, '{"0": "4"}', 1, NULL, NULL, NULL, NULL),
(6, 'Pending validation Report', 'reports/get_report_search_form/6', 1, 26, 40, '{"0":"Open","1":"In Progress"}', NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(7, 'Pending Schedule Report', 'reports/get_report_search_form/7', 1, 27, 40, '{"0":"Re-Open","1":"Pending Schedule"}', NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(8, 'Pending Maintenance Visit Report', 'reports/get_report_search_form/8', 1, 66, 40, '{"0":"Pending Maintenance Visit"}', NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(9, 'Pro-Active Project', 'reports/get_report_search_form/9', 1, 67, 426, '{"0":"Open","1":"In Progress","2":"Waiting For customer confirmation","3":"Visit Schedule","4":"unsuccessful visit"}', NULL, NULL, '{"0": "7"}', 1, NULL, NULL, NULL, NULL),
(10, 'CC Business Technical Support FTTH', 'reports/get_report_search_form/10', 1, 68, 33, '{"0":"Waiting for response","1":"FTTH-Returned From FCC"}', NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(11, 'CC online Support FTTH', 'reports/get_report_search_form/11', 1, 69, 407, '{"0":"Waiting for response","1":"FTTH-Returned From FCC"}', NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(12, 'FTTH Field Support', 'reports/get_report_search_form/12', 1, 70, 434, '{"0":"Open","1":"FTTH-Returned From FCC"}', NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(13, 'FO-Fiber FTTH', 'reports/get_report_search_form/13', 1, 71, 433, '{"0":"Open","1":"FTTH-FCC Created"}', NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(14, 'Second Level Advanced BulkUpdate', 'searches/index/14', 1, NULL, 428, NULL, NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(15, 'Pilot-Follow Up BulkUpdate', 'searches/index/15', 1, NULL, 431, NULL, NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(16, 'Pilot-SLS BulkUpdate', 'searches/index/16', 1, NULL, 430, NULL, NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(17, 'NOC BulkUpdate', 'searches/index/17', 1, NULL, 4, '', NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(18, 'BulkUpdate CC Follow UP', 'searches/index/18', 1, NULL, 49, NULL, NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(19, 'SLS BulkUpdate', 'searches/index/19', 1, NULL, 31, NULL, NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(21, 'Pending Fixing TE-IU BulkUpdate', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=680', 0, 1, 416, '', NULL, NULL, '{"0":"4"}', 1, NULL, NULL, NULL, NULL),
(22, 'Bulk update MCU Field support', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=9', 0, 1, 420, '', NULL, NULL, '{"0":"5"}', 1, NULL, NULL, NULL, NULL),
(26, 'BulkUpdate CC Business Technical Support', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', 0, 1, 33, '', NULL, NULL, '{"0":"0"}', 1, NULL, NULL, NULL, NULL),
(27, 'BulkUpdate CC online Support', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=11', 0, 1, 407, '', NULL, NULL, '{"0":"0"}', 1, NULL, NULL, NULL, NULL),
(29, 'BulkUpdate maintenance Operation', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=8', 0, 1, 39, '', NULL, NULL, '{"0":"0"}', 1, NULL, NULL, NULL, NULL),
(30, 'SSP Bulk', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=412', 0, 1, 412, '', NULL, NULL, '{"0":"0"}', 1, NULL, NULL, NULL, NULL),
(31, 'SLA Report', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=29', 0, 1, 2, '', NULL, NULL, '{"0":"0"}', 1, NULL, NULL, NULL, NULL),
(32, 'Bulk update MCU Call Center', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=10', 0, NULL, 420, NULL, NULL, NULL, '{"0": "2"}', 1, NULL, NULL, NULL, NULL),
(33, 'Bulk update Email support', 'searches/index/33', 1, NULL, 437, '{}', 0, 0, '{"0":"1"}', 1, NULL, NULL, 1537346706, 15137);
