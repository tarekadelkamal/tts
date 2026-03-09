
-- ----------------------------
-- Table structure for TE_tickets
-- ----------------------------
DROP TABLE IF EXISTS `TE_tickets`;
CREATE TABLE `TE_tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `area_code` int(11) NOT NULL,
  `dsl_phone` int(11) NOT NULL,
  `complain_no` int(11) NOT NULL,
  `created_at` int(10) NOT NULL,
  `created_by` varchar(8) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

INSERT INTO `permissions` (`group_id`, `module_rule_id`, `created_at`) VALUES ('20', '76', '0');

-- ----------------------------
-- Table structure for modules_rules
-- ----------------------------
DROP TABLE IF EXISTS `modules_rules`;
CREATE TABLE `modules_rules` (
  `id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `module_id` mediumint(8) unsigned NOT NULL,
  `rule_name` varchar(50) NOT NULL,
  `rule_slug` varchar(30) DEFAULT NULL,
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
) ENGINE=MyISAM AUTO_INCREMENT=75 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of modules_rules
-- ----------------------------
INSERT INTO `modules_rules` VALUES ('1', '4', 'Help Desk', '', '1', 'index.php?controller=app_oneorzerohelpdesk_main', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('2', '4', 'Manage Items', '', '1', 'index.php?controller=item_management_main', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('3', '4', 'SLS auto asign', '', '5', 'auto_assign/sls_form', 'My Profile', '30', '1', '0', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('4', '4', 'SLA ', '', '5', 'index.php?controller=administration_main&subcontroller=administration_SLA', 'AIMS Options', '90', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('5', '4', 'Closing Reasons', '', '5', 'index.php?controller=administration_main&subcontroller=administration_ClosingReason', 'AIMS Options', '100', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('6', '4', 'Pops ', '', '5', 'index.php?controller=administration_main&subcontroller=administration_Pops', 'AIMS Options', '110', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('7', '4', 'FCC Tickets Failures', '', '5', 'index.php?controller=administration_main&subcontroller=administration_fcc_tickets_failures', 'AIMS Options', '120', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('8', '4', 'FCC Requests/Responses', '', '5', 'index.php?controller=administration_main&subcontroller=administration_FCC', 'AIMS Options', '130', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('9', '4', 'My Group Items', '', '3', 'tickets/tickets_assigned/index/group', 'Item Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('10', '4', 'My assign Items', '', '3', 'tickets/tickets_assigned', 'Item Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('11', '4', 'New Ticket', '', '3', 'index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item_types&default_item_type=', 'Item Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('12', '4', 'Launch Pad', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=show_quick_launch', 'Portal View', '10', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('13', '4', 'Information Portal', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal', 'Portal View', '20', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('14', '4', 'Get Line Information', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=getLineInfo', 'Portal View', '30', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('15', '4', 'Create Ticket', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=createTicket', 'Portal View', '40', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('16', '4', 'Get Complain Stage', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage&option=getComplainStage', 'Portal View', '60', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('17', '4', 'New Ticket', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=item_management_manage&option=show_item_types&default_item_type=', 'Ticket', '70', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('18', '4', 'My Ticket Searches', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_saved_searches', 'Ticket', '80', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('19', '4', 'Quick Ticket Search', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_quick_search', 'Ticket', '90', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('20', '4', 'Advanced Ticket Search', '', '2', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_item_search&item_types=', 'Ticket', '100', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('50', '3', 'messages', '', '5', 'index.php?controller=administration_main&subcontroller=administration_AgentMessages', 'My Profile', '20', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('51', '3', 'Actions ', '', '5', 'index.php?controller=administration_main&subcontroller=administration_actions', 'AIMS Options', '80', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('52', '3', 'System Setting', '', '5', 'index.php?controller=administration_main&subcontroller=administration_settings', 'AIMS System Options', '140', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('53', '1', 'User manual', '', '1', 'index.php?http://oneorzero.com/documentation/user_and_administrator_manual/start_here.htm', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('54', '1', 'Manage Security', '', '1', 'index.php?controller=administration_main&subcontroller=administration_security', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('55', '1', 'My Profile', '', '5', 'index.php?controller=administration_main&subcontroller=administration_security&option=modify_user', 'My Profile', '10', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('56', '1', 'Security ', '', '5', 'index.php?controller=administration_main&subcontroller=administration_security', 'AIMS Options', '50', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('57', '8', 'Manage Item Types', '', '1', 'index.php?controller=administration_main&subcontroller=administration_item_settings', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('58', '8', 'Item Setting', '', '5', 'index.php?controller=administration_main&subcontroller=administration_item_settings', 'AIMS Options', '60', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('59', '6', 'SSP Bulk', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=412', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('63', '4', 'Auto Assign Reports', '', '5', 'auto_assign/auto_assign_reports', 'My Profile', '40', '1', '0', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('64', '4', 'template', '', '5', 'index.php?controller=administration_main&subcontroller=administration_item_settings&option=edit_templet', 'AIMS Options', '70', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('65', '4', 'Bulk Update Pops', ' ', '5', 'pops/pops_sla_bulk_update', 'AIMS Options', '111', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('66', '6', 'Pending Maintenance Visit Report', '', '1', 'reports/get_report_search_form/8', 'Report Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('67', '4', 'Active Bulk Users', ' ', '5', 'users/active_deactivate_bulk_of_users', 'AIMS Options', '112', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('68', '4', 'Redirects', '', '5', 'redirects/index', 'AIMS Options', '80', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('69', '4', 'Add Bulk Users', '', '5', 'users/add_bulk_users_to_group', 'AIMS Options', '116', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('21', '6', 'Maintenance Report', '', '1', 'reports/get_report_search_form/1', 'Report Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('22', '6', 'Maintenance TE Report', '', '1', 'reports/get_report_search_form/2', 'Report Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('23', '6', 'SDM Exchanges', '', '1', 'reports/get_report_search_form/3', 'Report Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('24', '6', 'Pending FCC Report', '', '1', 'reports/get_report_search_form/4', 'Report Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('25', '6', 'Returned From FCC Report', '', '1', 'reports/get_report_search_form/5', 'Report Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('26', '6', 'Pending validation Report', '', '1', 'reports/get_report_search_form/6', 'Report Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('27', '6', 'Pending Schedule Report', '', '1', 'reports/get_report_search_form/7', 'Report Options', null, '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('28', '6', 'SLS Bulk Update', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=6', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('29', '6', 'Pending Fixing TE-IU Bulk Update', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=680', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('30', '6', 'Bulk Update MCU Field Support', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=9', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('31', '6', 'Bulk Update MCU Call Center', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=10', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('32', '6', 'NOC Bulk Update', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=7', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('33', '6', 'Bulk Update CC Follow Up', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=19', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('34', '6', 'Bulk Update CC Business Technical Support', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('35', '6', 'Bulk Update CC Online Support', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=11', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('36', '6', 'BulkUpdate maintenance Operation', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=8', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('37', '6', 'SLA Report', '', '1', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=29', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('38', '6', 'Bulk Tickets Create', '', '1', 'index.php?controller=item_management_main&subcontroller=item_management_manage&option=bulk_create_tickets&func=searchForCustomer', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('39', '6', 'NTRA Bulk Tickets Create', '', '1', 'index.php?controller=item_management_main&subcontroller=item_management_manage&option=ntra_bulk_create_tickets&func=searchForCustomer', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('40', '6', 'Number Of Transfered Tickets', '', '6', 'reports/reports_info/no_of_transferred_tickets', 'My Profile', '10', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('41', '6', 'Groups Tickets View', '', '6', 'index.php?index.php?index.php?index.php?index.php?controller=reports&subcontroller=rpt_CountTicketByStatus', 'My Profile', '20', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('42', '6', 'Closed Items By Closing Reasons', '', '6', 'index.php?index.php?index.php?controller=reports&subcontroller=rpt_closedItemGroup', 'My Profile', '30', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('43', '6', 'Automatic Transfer', '', '6', 'index.php?index.php?index.php?index.php?controller=reports&subcontroller=ticketsCount', 'My Profile', '40', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('44', '6', 'Need follow up tickets', '', '6', 'index.php?controller=reports&subcontroller=rpt_need_follow_up_tickets', 'My Profile', '50', '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('45', '5', 'Item Search', '', '1', 'index.php?controller=search_management_main&subcontroller=search_management_manage&option=show_item_search', 'Report Options', null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('46', '5', 'Quick Search', '', '4', 'controller=search_management_main&subcontroller=search_management_manage&option=show_quick_search', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('47', '5', 'Advanced Search', '', '4', 'controller=search_management_main&subcontroller=search_management_manage&option=show_item_search', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('48', '5', 'Group Search', '', '4', 'controller=search_management_main&subcontroller=search_management_manage&option=show_quick_Group_search', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('49', '5', 'My Saved Searches', '', '4', 'controller=search_management_main&subcontroller=search_management_manage&option=show_saved_searches', null, null, '0', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('70', '4', 'Bulk Groups To Users', '', '5', 'users/bulk_add_groups_to_users', 'AIMS Options', '120', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('71', '4', 'Create Bulk Tickets', '', '5', 'tickets/bulk_create/add_bulk_tickets', 'AIMS Options', '131', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('72', '4', 'Remove User From Groups', null, '5', 'users/bulk_remove_user_from_groups', 'AIMS Options', '133', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('73', '4', 'Close FCC Ticket', null, '5', 'tickets/close_fcc_ticket', 'AIMS Options', '132', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('74', '4', 'Close Bulk Tickets', null, '5', 'tickets/Bulk_update/close_bulk_tickets', 'AIMS Options', '134', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('75', '4', 'Show User Status', null, '5', 'users/show_user_status', 'AIMS Options', '135', '1', '1', null, null, null, null);
INSERT INTO `modules_rules` VALUES ('76', '4', 'Search Ticket TE', '', '2', 'searches/search_ticket_te', 'Portal View', '50', '1', '1', null, null, null, null);

--
 ALTER TABLE `TE_tickets` CHANGE `complain_no` `complain_no` VARCHAR( 255 );