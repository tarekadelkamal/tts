-- phpMyAdmin SQL Dump
-- version 2.11.10
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 23, 2015 at 04:00 PM
-- Server version: 5.5.30
-- PHP Version: 5.3.3

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

--
-- Database: `tts_new_20_1_2015`
--

-- --------------------------------------------------------

--
-- Table structure for table `aims_services_error_logs`
--

CREATE TABLE IF NOT EXISTS `aims_services_error_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(11) NOT NULL,
  `service_request_id` int(11) DEFAULT NULL,
  `item_id` int(11) NOT NULL,
  `return_id` varchar(30) NOT NULL,
  `services_status_code_id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '0 = error not fixed, 1 = error fixed',
  `attempt` int(3) NOT NULL DEFAULT '0',
  `created` int(11) NOT NULL,
  `modified` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=0 ;

-- --------------------------------------------------------

--
-- Table structure for table `aims_services_items`
--

CREATE TABLE IF NOT EXISTS `aims_services_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(3) NOT NULL,
  `service_request_id` int(11) DEFAULT NULL,
  `item_id` int(11) NOT NULL,
  `return_id` varchar(30) CHARACTER SET utf8 NOT NULL,
  `services_status_code_id` int(3) DEFAULT NULL COMMENT 'Result code',
  `created` int(11) NOT NULL,
  `modified` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=0 ;

-- --------------------------------------------------------

--
-- Table structure for table `aims_services_status_code`
--

CREATE TABLE IF NOT EXISTS `aims_services_status_code` (
  `id` int(11) NOT NULL,
  `platform` varchar(20) CHARACTER SET utf8 NOT NULL,
  `status_code` int(11) NOT NULL,
  `message` varchar(100) CHARACTER SET utf8 NOT NULL,
  `created` int(11) NOT NULL,
  `modified` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


CREATE TABLE IF NOT EXISTS `aims_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=0 ;

--
-- Dumping data for table `aims_services`
--

INSERT INTO `aims_services` (`id`, `name`) VALUES
(1, 'getSELTTestResultAsync'),
(2, 'updateFCCTicketNote'),
(3, 'createFCCTicket'),
(4, 'closeFCCTicket'),
(5, 'interruptFCCTicket'),
(6, 'reopenFCCTicket');