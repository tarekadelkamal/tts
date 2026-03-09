/*
Navicat MySQL Data Transfer

Source Server         : TTS DEV
Source Server Version : 50530
Source Host           : 192.168.128.55:3306
Source Database       : TTS 30-4-2020

Target Server Type    : MYSQL
Target Server Version : 50530
File Encoding         : 65001

Date: 2022-05-29 10:46:57
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for followup_transfer_tickets
-- ----------------------------
DROP TABLE IF EXISTS `followup_transfer_tickets`;
CREATE TABLE `followup_transfer_tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(15) DEFAULT NULL,
  `active` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=latin1;
