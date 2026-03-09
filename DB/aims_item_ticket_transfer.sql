/*
Navicat MySQL Data Transfer

Source Server         : localost
Source Server Version : 50505
Source Host           : localhost:3306
Source Database       : tts 30-4-2020

Target Server Type    : MYSQL
Target Server Version : 50505
File Encoding         : 65001

Date: 2021-04-11 10:47:33
*/
SET FOREIGN_KEY_CHECKS=0;
-- ----------------------------
-- Table structure for aims_item_ticket_transfer
-- ----------------------------
DROP TABLE IF EXISTS `aims_item_ticket_transfer`;
CREATE TABLE `aims_item_ticket_transfer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(15) NOT NULL,
  `current_group` int(3) NOT NULL,
  `previous_group` int(3) NOT NULL COMMENT 'Escalator Group',
  `previous_previous_group` int(3) DEFAULT NULL COMMENT 'prevoius of Escalator Group',
  `status` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `transfareDate` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `groups_transfer` longtext COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'json object for tickets group transfer journey',
  `status_transfer` longtext COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'json object for tickets status transfer journey',
  `problem` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transfareDate` (`transfareDate`),
  KEY `item_id_ix` (`item_id`),
  KEY `tofromgroup` (`previous_group`,`current_group`),
  KEY `current_group` (`current_group`) USING BTREE,
  KEY `previous_group` (`previous_group`) USING BTREE,
  KEY `previous_previous_group` (`previous_previous_group`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
