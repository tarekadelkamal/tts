

ALTER TABLE `aims_items` 
ADD COLUMN `ftth_sub_status` varchar(255) NULL;

/*
Navicat MySQL Data Transfer

Source Server         : TTS Dev
Source Server Version : 50556
Source Host           : 192.168.128.55:3306
Source Database       : tts_new30092019

Target Server Type    : MYSQL
Target Server Version : 50556
File Encoding         : 65001

Date: 2024-07-21 13:03:24
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for aims_ftth_sub_status
-- ----------------------------
DROP TABLE IF EXISTS `aims_ftth_sub_status`;
CREATE TABLE `aims_ftth_sub_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform` varchar(255) NOT NULL,
  `problem` varchar(255) NOT NULL,
  `sub_status` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of aims_ftth_sub_status
-- ----------------------------
INSERT INTO `aims_ftth_sub_status` VALUES ('1', 'FTTH', 'FTTH Voice Problem', 'IMS missing configuration (resolved after return from IMS)', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('2', 'FTTH', 'FTTH Voice Problem', 'IP conflict found', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('3', 'FTTH', 'FTTH Voice Problem', 'Missing OLT configuration', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('4', 'FTTH', 'FTTH Voice Problem', 'ONT missing voice configuration', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('5', 'FTTH', 'FTTH Voice Problem', 'The number is in-service and working normally', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('6', 'FTTH', 'FTTH Voice Problem', 'Wrong SIP username or password (ONT or IMS side)', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('7', 'FTTH', 'FTTH Voice Problem', 'ONT relocation (Wrong location)', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('8', 'FTTH', 'FTTH Voice Problem', 'Missing Gateway configuration (ZTE)', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('9', 'FTTH', 'FTTH Voice Problem', 'IP-Core missing configuration (resolved after return from IP-Core)', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('10', 'FTTH', 'FTTH Voice Problem', 'ONT Reset required', 'Resolved');
INSERT INTO `aims_ftth_sub_status` VALUES ('11', 'FTTH', 'FTTH Voice Problem', 'Copper Line Physical Problem (Broken Lines)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('12', 'FTTH', 'FTTH Voice Problem', 'Copper Line Physical Problem (Connected to ground)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('13', 'FTTH', 'FTTH Voice Problem', 'Copper Line Physical Problem (Insulation Not Good)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('14', 'FTTH', 'FTTH Voice Problem', 'Copper Line Physical Problem (Line Leaking)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('15', 'FTTH', 'FTTH Voice Problem', 'Copper Line Physical Problem (Line Mixing)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('16', 'FTTH', 'FTTH Voice Problem', 'Copper Line Physical Problem (Off-hook)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('17', 'FTTH', 'FTTH Voice Problem', 'Fiber Line Problem (High Line Attenuation)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('18', 'FTTH', 'FTTH Voice Problem', 'Number is owed', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('19', 'FTTH', 'FTTH Voice Problem', 'ONT Physical Problem (ONT Faulty Problem)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('20', 'FTTH', 'FTTH Voice Problem', 'ONT Physical Problem (ONT POTS Port Problem)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('21', 'FTTH', 'FTTH Voice Problem', 'ONT state is off', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('22', 'FTTH', 'FTTH Voice Problem', 'ONT state is offline (due to fiber issue)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('23', 'FTTH', 'FTTH Voice Problem', 'ONT state is offline (due to power failure)', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('24', 'FTTH', 'FTTH Voice Problem', 'Out of our scope', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('25', 'FTTH', 'FTTH Voice Problem', 'POTS Port On ONT Physical Problem', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('26', 'FTTH', 'FTTH Voice Problem', 'Reply to CS and waiting feedback', 'Rejected');
INSERT INTO `aims_ftth_sub_status` VALUES ('27', 'FTTH', 'FTTH Voice Problem', 'Wrong Data', 'Rejected');




Select @last_id_in_table1 := (MAX(group_id)) From aims_groups;
INSERT INTO `aims_groups` (
	`group_id`,
	`group_name`,
	`description`,
	`role`,
	`sendSMS`,
	`automaticAssign`,
	`maxTickets`,
	`active`
)
VALUES
	(
		@last_id_in_table1+1,
		'Access O&M',
		'',
		'3',
		'',
		'0',
		'14',
		'1'
	);
	
	INSERT INTO `aims_groups` (
	`group_id`,
	`group_name`,
	`description`,
	`role`,
	`sendSMS`,
	`automaticAssign`,
	`maxTickets`,
	`active`
)
VALUES
	(
		@last_id_in_table1+2,
		'Access MCC',
		'',
		'3',
		'',
		'0',
		'14',
		'1'
	);
	
	INSERT INTO `aims_groups` (
	`group_id`,
	`group_name`,
	`description`,
	`role`,
	`sendSMS`,
	`automaticAssign`,
	`maxTickets`,
	`active`
)
VALUES
	(
		@last_id_in_table1+3,
		'IMS Huawei',
		'',
		'3',
		'',
		'0',
		'14',
		'1'
	);
	
	INSERT INTO `aims_groups` (
	`group_id`,
	`group_name`,
	`description`,
	`role`,
	`sendSMS`,
	`automaticAssign`,
	`maxTickets`,
	`active`
)
VALUES
	(
		@last_id_in_table1+4,
		'IMS Ericsson',
		'',
		'3',
		'',
		'0',
		'14',
		'1'
	);


Select @last_id_in_table1_status := (MAX(menu_value_id)) From aims_custom_field_menu_values;

INSERT INTO `aims_custom_field_menu_values` (`menu_value_id`, `custom_field_id`, `menu_value`, `sub_menu_values`, `custom_field_areacode`, `pop_id`) VALUES (@last_id_in_table1_status+1, '3', 'Assign', NULL, NULL, NULL);

INSERT INTO `aims_custom_field_menu_values` (`menu_value_id`, `custom_field_id`, `menu_value`, `sub_menu_values`, `custom_field_areacode`, `pop_id`) VALUES (@last_id_in_table1_status+2, '3', 'Reassign', NULL, NULL, NULL);

INSERT INTO `aims_custom_field_menu_values` (`menu_value_id`, `custom_field_id`, `menu_value`, `sub_menu_values`, `custom_field_areacode`, `pop_id`) VALUES (@last_id_in_table1_status+3, '3', 'Resolved', NULL, NULL, NULL);

INSERT INTO `aims_custom_field_menu_values` (`menu_value_id`, `custom_field_id`, `menu_value`, `sub_menu_values`, `custom_field_areacode`, `pop_id`) VALUES (@last_id_in_table1_status+4, '3', 'Rejected', NULL, NULL, NULL);


