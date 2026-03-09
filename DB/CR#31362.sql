
/*
Navicat MySQL Data Transfer

Source Server         : TTS DEV
Source Server Version : 50530
Source Host           : 192.168.128.55:3306
Source Database       : TTS 30-4-2020

Target Server Type    : MYSQL
Target Server Version : 50530
File Encoding         : 65001

Date: 2022-10-20 10:26:39
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for permissions_logs
-- ----------------------------
DROP TABLE IF EXISTS `permissions_logs`;
CREATE TABLE `permissions_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_action` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `module_rule_ids` varchar(255) DEFAULT NULL,
  `action_type` varchar(255) DEFAULT NULL COMMENT 'add , delete',
  `created_at` int(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;



INSERT INTO `modules_rules` (`module_id`, `rule_name`, `rule_slug`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES ('4', 'Edit Permissions', NULL, '5', 'permissions/admin/add/add_remove_permission', 'AIMS Options', '156', '1', '1', NULL, NULL, NULL, NULL);
