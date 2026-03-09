/*
Navicat MySQL Data Transfer

Source Server         : Dev Server
Source Server Version : 50530
Source Host           : 192.168.128.55:3306
Source Database       : tts_new_20_1_2015

Target Server Type    : MYSQL
Target Server Version : 50530
File Encoding         : 65001

Date: 2016-11-14 14:48:51
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for benchmark_users
-- ----------------------------
DROP TABLE IF EXISTS `benchmark_users`;
CREATE TABLE `benchmark_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` mediumint(9) NOT NULL,
  `active` tinyint(4) NOT NULL DEFAULT '1',
  `created_at` mediumint(8) DEFAULT NULL,
  `created_by` mediumint(8) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of benchmark_users
-- ----------------------------
INSERT INTO `benchmark_users` VALUES ('1', '15123', '1', null, null, null, null);
INSERT INTO `benchmark_users` VALUES ('2', '4853', '1', null, null, null, null);
INSERT INTO `benchmark_users` VALUES ('3', '5595', '1', null, null, null, null);

-- ----------------------------
-- Table structure for menus
-- ----------------------------
DROP TABLE IF EXISTS `menus`;
CREATE TABLE `menus` (
  `id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(70) DEFAULT NULL,
  `action` varchar(200) DEFAULT NULL,
  `type` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT '0 = ''TTS'', 1 = ''New''',
  `active` tinyint(1) unsigned DEFAULT '1',
  `created_at` int(11) unsigned DEFAULT NULL,
  `created_by` mediumint(8) unsigned DEFAULT NULL,
  `updated_at` int(11) unsigned DEFAULT NULL,
  `updated_by` mediumint(8) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_UNIQUE` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of menus
-- ----------------------------
INSERT INTO `menus` VALUES ('1', 'Quick Launch', 'index.php?controller=launch', '0', '1', null, null, null, null);
INSERT INTO `menus` VALUES ('2', 'Home', 'index.php?controller=app_oneorzerohelpdesk_main', '0', '1', null, null, null, null);
INSERT INTO `menus` VALUES ('3', 'Items', 'tickets/tickets_assigned', '1', '1', null, null, null, null);
INSERT INTO `menus` VALUES ('4', 'Search', 'index.php?controller=search_management_main', '0', '1', null, null, null, null);
INSERT INTO `menus` VALUES ('5', 'Administration', 'index.php?controller=administration_main', '0', '1', null, null, null, null);
INSERT INTO `menus` VALUES ('6', 'Reports', 'index.php?controller=reports', '0', '1', null, null, null, null);

-- ----------------------------
-- Table structure for modules
-- ----------------------------
DROP TABLE IF EXISTS `modules`;
CREATE TABLE `modules` (
  `id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `slug` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `type` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `menu` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `enabled` tinyint(1) unsigned NOT NULL,
  `created_at` mediumint(8) unsigned DEFAULT NULL,
  `updated_at` mediumint(8) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `enabled` (`enabled`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of modules
-- ----------------------------
INSERT INTO `modules` VALUES ('1', 'Users', 'users', null, 'Allows administrators to update settings like Site Name, messages and email address, etc.', 'users', '1', '8388607', null);
INSERT INTO `modules` VALUES ('2', 'Groups', 'groups', null, 'Users can be placed into groups to manage permissions.', 'users', '1', '0', null);
INSERT INTO `modules` VALUES ('3', 'Permissions', 'permissions', null, 'Control what type of users can see certain sections within the site.', 'users', '1', '8388607', null);
INSERT INTO `modules` VALUES ('4', 'Tickets', 'tickets', null, 'Control Tickets', 'tickets', '1', '0', null);
INSERT INTO `modules` VALUES ('5', 'Search', 'search', null, 'Search', 'Search', '1', '0', null);
INSERT INTO `modules` VALUES ('6', 'Reports', 'reports', null, 'Reports', 'Reports', '1', '0', null);
INSERT INTO `modules` VALUES ('7', 'Charts', 'charts', null, 'All charts on application', 'charts', '1', '0', null);
INSERT INTO `modules` VALUES ('8', 'custom fields', 'custom_fields', null, 'Manage all custom fields related with tickets', 'Custom fields', '1', null, null);

-- ----------------------------
-- Table structure for modules_rules
-- ----------------------------
DROP TABLE IF EXISTS `modules_rules`;
CREATE TABLE `modules_rules` (
  `id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `module_id` mediumint(8) unsigned NOT NULL,
  `rule_name` varchar(50) NOT NULL,
  `rule_slug` varchar(30) NOT NULL,
  `menu_id` smallint(20) DEFAULT NULL,
  `action_name` varchar(255) DEFAULT NULL,
  `template` varchar(200) DEFAULT NULL,
  `sort` smallint(5) DEFAULT NULL,
  `type` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `active` tinyint(1) unsigned NOT NULL,
  `created_at` int(11) unsigned DEFAULT NULL,
  `updated_at` int(11) unsigned DEFAULT NULL,
  `created_by` mediumint(8) unsigned DEFAULT NULL,
  `updated_by` mediumint(8) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=70 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of modules_rules
-- ----------------------------
INSERT INTO `modules_rules` VALUES ('1', '4', 'Help Desk', '', '1', 'controller=app_oneorzerohelpdesk_main', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('2', '4', 'Manage Items', '', '1', 'controller=item_management_main', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('3', '4', 'SLS auto asign', '', '5', 'auto_assign/sls_form', 'My Profile', '30', '1', '0', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('4', '4', 'SLA ', '', '5', 'index.php?controller=administration_main&subcontroller=administration_SLA', 'AIMS Options', '90', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('5', '4', 'Closing Reasons', '', '5', 'index.php?controller=administration_main&subcontroller=administration_ClosingReason', 'AIMS Options', '100', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('6', '4', 'Pops ', '', '5', 'index.php?controller=administration_main&subcontroller=administration_Pops', 'AIMS Options', '110', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('7', '4', 'FCC Tickets Failures', '', '5', 'index.php?controller=administration_main&subcontroller=administration_fcc_tickets_failures', 'AIMS Options', '120', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('8', '4', 'FCC Requests/Responses', '', '5', 'index.php?controller=administration_main&subcontroller=administration_FCC', 'AIMS Options', '130', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('9', '4', 'My Group Items', '', '3', 'tickets/tickets_assigned/index/group', 'Item Options', null, '1', '0', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('10', '4', 'My assign Items', '', '3', 'tickets/tickets_assigned', 'Item Options', null, '1', '0', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('11', '4', 'New Ticket', '', '3', 'index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item_types&default_item_type=', 'Item Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('12', '4', 'Launch Pad', '', '2', 'controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=show_quick_launch', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('13', '4', 'Information Portal', '', '2', 'controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('14', '4', 'Get Line Information', '', '2', 'controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=getLineInfo', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('15', '4', 'Create Ticket', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=createTicket', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('16', '4', 'Get Complain Stage', '', '2', 'controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=getComplainStage', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('17', '4', 'New Ticket', '', '2', 'controller=app_oneorzerohelpdesk_main&subcontroller=item_management_manage&option=show_item_types&default_item_type=', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('18', '4', 'My Ticket Searches', '', '2', 'controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_saved_searches', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('19', '4', 'Quick Ticket Search', '', '2', 'controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_quick_search', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('20', '4', 'Advanced Ticket Search', '', '2', 'controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_item_search&item_types=', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('21', '6', 'Maintenance Report', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=4', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('22', '6', 'Maintenance TE Report', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=4014', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('23', '6', 'SDM Exchanges', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=6214', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('24', '6', 'Pending FCC Report', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=14567', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('25', '6', 'Returned From FCC Report', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=145671', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('26', '6', 'Pending validation Report', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=5', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('27', '6', 'Pending Schedule Report', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=66', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('28', '6', 'SLS Bulk Update', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=6', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('29', '6', 'Pending Fixing TE-IU Bulk Update', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=680', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('30', '6', 'Bulk Update MCU Field Support', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=9', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('31', '6', 'Bulk Update MCU Call Center', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=10', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('32', '6', 'NOC Bulk Update', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=7', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('33', '6', 'Bulk Update CC Follow Up', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=19', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('34', '6', 'Bulk Update CC Business Technical Support', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('35', '6', 'Bulk Update CC Online Support', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=11', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('36', '6', 'BulkUpdate maintenance Operation', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=8', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('37', '6', 'SLA Report', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=29', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('38', '6', 'Bulk Tickets Create', '', '1', 'controller=item_management_main&subcontroller=item_management_manage&option=bulk_create_tickets&func=searchForCustomer', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('39', '6', 'NTRA Bulk Tickets Create', '', '1', 'controller=item_management_main&subcontroller=item_management_manage&option=ntra_bulk_create_tickets&func=searchForCustomer', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('40', '6', 'Number Of Transfered Tickets', '', '6', 'controller=reports&subcontroller=rpt_itemGroupTransfare', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('41', '6', 'Groups Tickets View', '', '6', 'controller=reports&subcontroller=rpt_CountTicketByStatus', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('42', '6', 'Closed Items By Closing Reasons', '', '6', 'controller=reports&subcontroller=rpt_closedItemGroup', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('43', '6', 'Automatic Transfer', '', '6', 'controller=reports&subcontroller=ticketsCount', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('44', '6', 'Need follow up tickets', '', '6', 'controller=reports&subcontroller=rpt_need_follow_up_tickets', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('45', '5', 'Item Search', '', '1', 'controller=search_management_main&subcontroller=search_management_manage&option=show_item_search', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('46', '5', 'Quick Search', '', '4', 'controller=search_management_main&subcontroller=search_management_manage&option=show_quick_search', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('47', '5', 'Advanced Search', '', '4', 'controller=search_management_main&subcontroller=search_management_manage&option=show_item_search', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('48', '5', 'Group Search', '', '4', 'controller=search_management_main&subcontroller=search_management_manage&option=show_quick_Group_search', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('49', '5', 'My Saved Searches', '', '4', 'controller=search_management_main&subcontroller=search_management_manage&option=show_saved_searches', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('50', '3', 'messages', '', '5', 'index.php?controller=administration_main&subcontroller=administration_AgentMessages', 'My Profile', '20', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('51', '3', 'Actions ', '', '5', 'index.php?controller=administration_main&subcontroller=administration_actions', 'AIMS Options', '80', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('52', '3', 'System Setting', '', '5', 'index.php?controller=administration_main&subcontroller=administration_settings', 'AIMS System Options', '140', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('53', '1', 'User manual', '', '1', 'http://oneorzero.com/documentation/user_and_administrator_manual/start_here.htm', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('54', '1', 'Manage Security', '', '1', 'controller=administration_main&subcontroller=administration_security', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('55', '1', 'My Profile', '', '5', 'index.php?controller=administration_main&subcontroller=administration_security&option=modify_user', 'My Profile', '10', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('56', '1', 'Security ', '', '5', 'index.php?controller=administration_main&subcontroller=administration_security', 'AIMS Options', '50', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('57', '8', 'Manage Item Types', '', '1', 'controller=administration_main&subcontroller=administration_item_settings', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('58', '8', 'Item Setting', '', '5', 'index.php?controller=administration_main&subcontroller=administration_item_settings', 'AIMS Options', '60', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('59', '6', 'SSP Bulk', '', '1', 'controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=412', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('63', '4', 'Auto Assign Reports', '', '5', 'auto_assign/auto_assign_reports', 'My Profile', '40', '1', '0', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('64', '4', 'template', '', '5', 'index.php?controller=administration_main&subcontroller=administration_item_settings&option=edit_templet', 'AIMS Options', '70', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('65', '4', 'Bulk Update Pops', ' ', '5', 'pops/pops_sla_bulk_update', 'AIMS Options', '111', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('66', '6', 'Pending Maintenance Visit Report', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=6', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('67', '4', 'Active Bulk Users', ' ', '5', 'users/active_deactivate_bulk_of_users', 'AIMS Options', '112', '1', '0', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('68', '4', 'Redirects', '', '5', 'redirects/index', 'AIMS Options', '80', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('69', '4', 'Add Bulk Users', '', '5', 'users/add_bulk_users_to_group', 'AIMS Options', '116', '1', '0', null, null, null, null);

-- ----------------------------
-- Table structure for permissions
-- ----------------------------
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `group_id` mediumint(8) unsigned DEFAULT NULL,
  `user_id` mediumint(8) DEFAULT NULL,
  `module_rule_id` mediumint(8) unsigned NOT NULL,
  `active` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `created_at` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`)
) ENGINE=MyISAM AUTO_INCREMENT=1604 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of permissions
-- ----------------------------
INSERT INTO `permissions` VALUES ('788', '2', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('789', '2', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('790', '2', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('791', '2', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('792', '2', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('793', '2', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('794', '2', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('795', '2', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('796', '2', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('797', '2', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('798', '2', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('799', '2', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('800', '2', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('801', '2', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('802', '2', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('803', '2', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('804', '2', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('805', '2', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('806', '3', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('807', '3', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('808', '3', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('809', '3', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('810', '3', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('811', '3', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('812', '3', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('813', '3', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('814', '3', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('815', '3', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('816', '3', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('817', '3', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('818', '3', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('819', '3', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('820', '3', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('821', '3', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('822', '3', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('823', '3', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('824', '3', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('826', '2', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('827', '4', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('828', '4', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('829', '4', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('830', '4', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('831', '4', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('832', '4', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('833', '4', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('834', '4', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('835', '4', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('836', '4', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('837', '4', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('838', '4', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('839', '4', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('840', '4', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('841', '4', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('842', '4', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('843', '4', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('844', '4', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('845', '4', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('846', '4', null, '32', '1', '0');
INSERT INTO `permissions` VALUES ('847', '410', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('848', '410', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('849', '410', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('850', '410', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('851', '410', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('852', '410', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('853', '410', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('854', '410', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('855', '410', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('856', '410', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('857', '410', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('858', '410', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('859', '410', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('860', '410', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('861', '410', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('862', '410', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('863', '410', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('864', '410', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('865', '410', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('866', '39', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('867', '39', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('868', '39', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('869', '39', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('870', '39', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('871', '39', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('872', '39', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('873', '39', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('874', '39', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('875', '39', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('876', '39', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('877', '39', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('878', '39', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('879', '39', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('880', '39', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('881', '39', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('882', '39', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('883', '39', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('884', '39', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('885', '39', null, '36', '1', '0');
INSERT INTO `permissions` VALUES ('886', '37', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('887', '37', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('888', '37', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('889', '37', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('890', '37', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('891', '37', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('892', '37', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('893', '37', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('894', '37', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('895', '37', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('896', '37', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('897', '37', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('898', '37', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('899', '37', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('900', '37', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('901', '37', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('902', '37', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('903', '37', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('904', '37', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('905', '409', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('906', '409', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('907', '409', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('908', '409', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('909', '409', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('910', '409', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('911', '409', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('912', '409', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('913', '409', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('914', '409', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('915', '409', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('916', '409', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('917', '409', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('918', '409', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('919', '409', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('920', '409', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('921', '409', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('922', '409', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('923', '409', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('924', '15', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('925', '15', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('926', '15', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('927', '15', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('928', '15', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('929', '15', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('930', '15', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('931', '15', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('932', '15', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('933', '15', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('934', '15', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('935', '15', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('936', '15', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('937', '15', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('938', '15', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('939', '15', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('940', '15', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('941', '15', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('942', '15', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('943', '34', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('944', '34', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('945', '34', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('946', '34', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('947', '34', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('948', '34', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('949', '34', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('950', '34', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('951', '34', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('952', '34', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('953', '34', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('954', '34', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('955', '34', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('956', '34', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('957', '34', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('958', '34', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('959', '34', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('960', '34', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('961', '34', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('962', '26', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('963', '26', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('964', '26', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('965', '26', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('966', '26', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('967', '26', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('968', '26', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('969', '26', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('970', '26', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('971', '26', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('972', '26', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('973', '26', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('974', '26', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('975', '26', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('976', '26', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('977', '26', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('978', '26', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('979', '26', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('980', '26', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('981', '18', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('982', '18', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('983', '18', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('984', '18', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('985', '18', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('986', '18', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('987', '18', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('988', '18', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('989', '18', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('990', '18', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('991', '18', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('992', '18', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('993', '18', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('994', '18', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('995', '18', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('996', '18', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('997', '18', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('998', '18', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('999', '18', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1000', '408', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1001', '408', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1002', '408', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1003', '408', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1004', '408', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1005', '408', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1006', '408', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1007', '408', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1008', '408', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1009', '408', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1010', '408', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1011', '408', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1012', '408', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1013', '408', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1014', '408', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1015', '408', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1016', '408', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1017', '408', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1018', '408', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1019', '20', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1020', '20', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1021', '20', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1022', '20', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1023', '20', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1024', '20', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1025', '20', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1026', '20', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1027', '20', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1028', '20', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1029', '20', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1030', '20', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1031', '20', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1032', '20', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1033', '20', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1034', '20', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1035', '20', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1036', '20', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1037', '20', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1038', '20', null, '21', '1', '0');
INSERT INTO `permissions` VALUES ('1039', '20', null, '22', '1', '0');
INSERT INTO `permissions` VALUES ('1040', '20', null, '23', '1', '0');
INSERT INTO `permissions` VALUES ('1041', '20', null, '24', '1', '0');
INSERT INTO `permissions` VALUES ('1042', '20', null, '25', '1', '0');
INSERT INTO `permissions` VALUES ('1043', '20', null, '15', '1', '0');
INSERT INTO `permissions` VALUES ('1044', '20', null, '16', '1', '0');
INSERT INTO `permissions` VALUES ('1045', '51', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1046', '51', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1047', '51', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1048', '51', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1049', '51', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1050', '51', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1051', '51', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1052', '51', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1053', '51', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1054', '51', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1055', '51', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1056', '51', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1057', '51', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1058', '51', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1059', '51', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1060', '51', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1061', '51', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1062', '51', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1063', '51', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1064', '42', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1065', '42', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1066', '42', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1067', '42', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1068', '42', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1069', '42', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1070', '42', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1071', '42', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1072', '42', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1073', '42', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1074', '42', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1075', '42', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1076', '42', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1077', '42', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1078', '42', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1079', '42', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1080', '42', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1081', '42', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1082', '42', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1083', '405', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1084', '405', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1085', '405', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1086', '405', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1087', '405', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1088', '405', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1089', '405', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1090', '405', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1091', '405', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1092', '405', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1093', '405', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1094', '405', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1095', '405', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1096', '405', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1097', '405', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1098', '405', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1099', '405', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1100', '405', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1101', '405', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1102', '49', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1103', '49', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1104', '49', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1105', '49', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1106', '49', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1107', '49', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1108', '49', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1109', '49', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1110', '49', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1111', '49', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1112', '49', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1113', '49', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1114', '49', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1115', '49', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1116', '49', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1117', '49', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1118', '49', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1119', '49', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1120', '49', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1121', '49', null, '33', '1', '0');
INSERT INTO `permissions` VALUES ('1122', '48', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1123', '48', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1124', '48', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1125', '48', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1126', '48', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1127', '48', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1128', '48', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1129', '48', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1130', '48', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1131', '48', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1132', '48', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1133', '48', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1134', '48', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1135', '48', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1136', '48', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1137', '48', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1138', '48', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1139', '48', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1140', '48', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1141', '29', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1142', '29', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1143', '29', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1144', '29', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1145', '29', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1146', '29', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1147', '29', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1148', '29', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1149', '29', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1150', '29', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1151', '29', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1152', '29', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1153', '29', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1154', '29', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1155', '29', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1156', '29', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1157', '29', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1158', '29', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1159', '29', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1160', '406', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1161', '406', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1162', '406', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1163', '406', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1164', '406', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1165', '406', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1166', '406', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1167', '406', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1168', '406', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1169', '406', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1170', '406', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1171', '406', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1172', '406', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1173', '406', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1174', '406', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1175', '406', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1176', '406', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1177', '406', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1178', '406', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1179', '31', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1180', '31', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1181', '31', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1182', '31', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1183', '31', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1184', '31', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1185', '31', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1186', '31', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1187', '31', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1188', '31', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1189', '31', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1190', '31', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1191', '31', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1192', '31', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1193', '31', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1194', '31', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1195', '31', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1196', '31', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1197', '31', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1198', '31', null, '28', '1', '0');
INSERT INTO `permissions` VALUES ('1199', '40', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1200', '40', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1201', '40', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1202', '40', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1203', '40', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1204', '40', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1205', '40', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1206', '40', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1207', '40', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1208', '40', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1209', '40', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1210', '40', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1211', '40', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1212', '40', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1213', '40', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1214', '40', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1215', '40', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1216', '40', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1217', '40', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1218', '40', null, '26', '1', '0');
INSERT INTO `permissions` VALUES ('1219', '40', null, '27', '1', '0');
INSERT INTO `permissions` VALUES ('1220', '23', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1221', '23', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1222', '23', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1223', '23', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1224', '23', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1225', '23', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1226', '23', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1227', '23', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1228', '23', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1229', '23', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1230', '23', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1231', '23', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1232', '23', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1233', '23', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1234', '23', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1235', '23', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1236', '23', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1237', '23', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1238', '23', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1239', '407', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1240', '407', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1241', '407', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1242', '407', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1243', '407', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1244', '407', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1245', '407', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1246', '407', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1247', '407', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1248', '407', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1249', '407', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1250', '407', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1251', '407', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1252', '407', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1253', '407', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1254', '407', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1255', '407', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1256', '407', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1257', '407', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1258', '407', null, '35', '1', '0');
INSERT INTO `permissions` VALUES ('1259', '33', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1260', '33', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1261', '33', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1262', '33', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1263', '33', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1264', '33', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1265', '33', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1266', '33', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1267', '33', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1268', '33', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1269', '33', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1270', '33', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1271', '33', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1272', '33', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1273', '33', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1274', '33', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1275', '33', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1276', '33', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1277', '33', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1278', '33', null, '34', '1', '0');
INSERT INTO `permissions` VALUES ('1279', '200', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1280', '200', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1281', '200', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1282', '200', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1283', '200', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1284', '200', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1285', '200', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1286', '200', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1287', '200', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1288', '200', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1289', '200', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1290', '200', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1291', '200', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1292', '200', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1293', '200', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1294', '200', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1295', '200', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1296', '200', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1297', '200', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1298', '300', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1299', '300', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1300', '300', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1301', '300', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1302', '300', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1303', '300', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1304', '300', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1305', '300', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1306', '300', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1307', '300', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1308', '300', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1309', '300', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1310', '300', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1311', '300', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1312', '300', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1313', '300', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1314', '300', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1315', '300', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1316', '300', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1317', '400', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1318', '400', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1319', '400', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1320', '400', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1321', '400', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1322', '400', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1323', '400', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1324', '400', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1325', '400', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1326', '400', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1327', '400', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1328', '400', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1329', '400', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1330', '400', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1331', '400', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1332', '400', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1333', '400', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1334', '400', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1335', '400', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1336', '401', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1337', '401', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1338', '401', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1339', '401', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1340', '401', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1341', '401', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1342', '401', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1343', '401', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1344', '401', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1345', '401', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1346', '401', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1347', '401', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1348', '401', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1349', '401', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1350', '401', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1351', '401', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1352', '401', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1353', '401', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1354', '401', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1355', '403', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1356', '403', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1357', '403', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1358', '403', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1359', '403', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1360', '403', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1361', '403', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1362', '403', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1363', '403', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1364', '403', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1365', '403', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1366', '403', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1367', '403', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1368', '403', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1369', '403', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1370', '403', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1371', '403', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1372', '403', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1373', '403', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1374', '404', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1375', '404', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1376', '404', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1377', '404', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1378', '404', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1379', '404', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1380', '404', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1381', '404', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1382', '404', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1383', '404', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1384', '404', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1385', '404', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1386', '404', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1387', '404', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1388', '404', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1389', '404', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1390', '404', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1391', '404', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1392', '404', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1393', '411', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1394', '411', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1395', '411', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1396', '411', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1397', '411', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1398', '411', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1399', '411', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1400', '411', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1401', '411', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1402', '411', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1403', '411', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1404', '411', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1405', '411', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1406', '411', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1407', '411', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1408', '411', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1409', '411', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1410', '411', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1411', '411', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1412', '412', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1413', '412', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1414', '412', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1415', '412', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1416', '412', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1417', '412', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1418', '412', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1419', '412', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1420', '412', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1421', '412', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1422', '412', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1423', '412', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1424', '412', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1425', '412', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1426', '412', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1427', '412', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1428', '412', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1429', '412', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1430', '412', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1431', '412', null, '59', '1', '0');
INSERT INTO `permissions` VALUES ('1432', '413', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1433', '413', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1434', '413', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1435', '413', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1436', '413', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1437', '413', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1438', '413', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1439', '413', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1440', '413', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1441', '413', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1442', '413', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1443', '413', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1444', '413', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1445', '413', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1446', '413', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1447', '413', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1448', '413', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1449', '413', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1450', '413', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1451', '414', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1452', '414', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1453', '414', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1454', '414', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1455', '414', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1456', '414', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1457', '414', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1458', '414', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1459', '414', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1460', '414', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1461', '414', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1462', '414', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1463', '414', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1464', '414', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1465', '414', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1466', '414', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1467', '414', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1468', '414', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1469', '414', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1470', '415', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1471', '415', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1472', '415', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1473', '415', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1474', '415', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1475', '415', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1476', '415', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1477', '415', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1478', '415', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1479', '415', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1480', '415', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1481', '415', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1482', '415', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1483', '415', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1484', '415', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1485', '415', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1486', '415', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1487', '415', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1488', '415', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1489', '416', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1490', '416', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1491', '416', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1492', '416', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1493', '416', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1494', '416', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1495', '416', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1496', '416', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1497', '416', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1498', '416', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1499', '416', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1500', '416', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1501', '416', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1502', '416', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1503', '416', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1504', '416', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1505', '416', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1506', '416', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1507', '416', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1508', '416', null, '29', '1', '0');
INSERT INTO `permissions` VALUES ('1509', '420', null, '1', '1', '0');
INSERT INTO `permissions` VALUES ('1510', '420', null, '53', '1', '0');
INSERT INTO `permissions` VALUES ('1511', '420', null, '45', '1', '0');
INSERT INTO `permissions` VALUES ('1512', '420', null, '37', '1', '0');
INSERT INTO `permissions` VALUES ('1513', '420', null, '12', '1', '0');
INSERT INTO `permissions` VALUES ('1514', '420', null, '13', '1', '0');
INSERT INTO `permissions` VALUES ('1515', '420', null, '14', '1', '0');
INSERT INTO `permissions` VALUES ('1516', '420', null, '17', '1', '0');
INSERT INTO `permissions` VALUES ('1517', '420', null, '18', '1', '0');
INSERT INTO `permissions` VALUES ('1518', '420', null, '19', '1', '0');
INSERT INTO `permissions` VALUES ('1519', '420', null, '20', '1', '0');
INSERT INTO `permissions` VALUES ('1520', '420', null, '9', '1', '0');
INSERT INTO `permissions` VALUES ('1521', '420', null, '10', '1', '0');
INSERT INTO `permissions` VALUES ('1522', '420', null, '11', '1', '0');
INSERT INTO `permissions` VALUES ('1523', '420', null, '46', '1', '0');
INSERT INTO `permissions` VALUES ('1524', '420', null, '47', '1', '0');
INSERT INTO `permissions` VALUES ('1525', '420', null, '48', '1', '0');
INSERT INTO `permissions` VALUES ('1526', '420', null, '49', '1', '0');
INSERT INTO `permissions` VALUES ('1527', '420', null, '55', '1', '0');
INSERT INTO `permissions` VALUES ('1528', '420', null, '30', '1', '0');
INSERT INTO `permissions` VALUES ('1529', '420', null, '31', '1', '0');
INSERT INTO `permissions` VALUES ('1530', null, '655', '38', '1', '0');
INSERT INTO `permissions` VALUES ('1531', null, '1512', '38', '1', '0');
INSERT INTO `permissions` VALUES ('1532', null, '2187', '38', '1', '0');
INSERT INTO `permissions` VALUES ('1533', null, '4672', '38', '1', '0');
INSERT INTO `permissions` VALUES ('1534', null, '281', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1535', null, '1141', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1536', null, '293', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1537', null, '3500', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1538', null, '1923', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1539', null, '2175', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1540', null, '1303', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1541', null, '1122', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1542', null, '957', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1543', null, '280', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1544', null, '3334', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1545', null, '484', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1546', null, '2054', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1547', null, '2547', '6', '1', '0');
INSERT INTO `permissions` VALUES ('1551', null, '383', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1552', null, '383', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1553', null, '612', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1554', null, '612', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1555', null, '767', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1556', null, '767', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1557', null, '442', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1558', null, '442', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1559', null, '3989', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1560', null, '3989', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1561', null, '2055', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1562', null, '2055', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1563', null, '1085', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1564', null, '1085', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1565', null, '543', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1566', null, '543', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1567', null, '11113', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1568', null, '11113', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1569', null, '9374', '3', '1', '0');
INSERT INTO `permissions` VALUES ('1570', null, '9374', '63', '1', '0');
INSERT INTO `permissions` VALUES ('1571', null, '15123', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1572', null, '5595', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1573', null, '3029', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1574', null, '280', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1575', null, '957', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1576', null, '3334', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1577', null, '484', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1578', null, '281', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1579', null, '1122', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1580', null, '2054', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1581', null, '114', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1582', null, '1303', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1583', null, '2547', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1584', null, '293', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1585', null, '2175', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1586', null, '4853', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1587', null, '3500', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1588', null, '1923', '65', '1', '0');
INSERT INTO `permissions` VALUES ('1589', null, '15123', '67', '1', '0');
INSERT INTO `permissions` VALUES ('1590', null, '4853', '67', '1', '0');
INSERT INTO `permissions` VALUES ('1591', null, '5595', '67', '1', '0');
INSERT INTO `permissions` VALUES ('1592', null, '2020', '67', '1', '0');
INSERT INTO `permissions` VALUES ('1593', null, '4134', '67', '1', '0');
INSERT INTO `permissions` VALUES ('1594', null, '1705', '67', '1', '0');
INSERT INTO `permissions` VALUES ('1595', null, '393', '67', '1', '0');
INSERT INTO `permissions` VALUES ('1596', null, '15123', '69', '1', '0');
INSERT INTO `permissions` VALUES ('1597', null, '4853', '69', '1', '0');
INSERT INTO `permissions` VALUES ('1598', null, '5595', '69', '1', '0');
INSERT INTO `permissions` VALUES ('1599', null, '2020', '69', '1', '0');
INSERT INTO `permissions` VALUES ('1600', null, '4134', '69', '1', '0');
INSERT INTO `permissions` VALUES ('1601', null, '1705', '69', '1', '0');
INSERT INTO `permissions` VALUES ('1602', null, '4853', '69', '1', '0');
INSERT INTO `permissions` VALUES ('1603', null, '393', '69', '1', '0');

-- ----------------------------
-- Table structure for redirects
-- ----------------------------
DROP TABLE IF EXISTS `redirects`;
CREATE TABLE `redirects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `from` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `to` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `type` int(3) NOT NULL DEFAULT '302',
  PRIMARY KEY (`id`),
  KEY `from` (`from`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of redirects
-- ----------------------------


/*adding new column to aims_files*/
ALTER TABLE `aims_files` 
ADD COLUMN `type` INT NULL COMMENT '\'1\' pops sla bulk update' AFTER `modified`;