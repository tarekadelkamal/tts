
-- ----------------------------
-- Table structure for custom_field_group_results
-- ----------------------------
DROP TABLE IF EXISTS `custom_field_group_results`;
CREATE TABLE `custom_field_group_results` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` mediumint(8) unsigned DEFAULT NULL,
  `created_at` bigint(20) unsigned DEFAULT NULL,
  `updated_by` mediumint(8) unsigned DEFAULT NULL,
  `updated_at` bigint(20) unsigned DEFAULT NULL,
  `active` tinyint(3) unsigned DEFAULT '1',
  `report_parameter_id` int(10) unsigned DEFAULT NULL,
  `group_security` int(10) unsigned DEFAULT NULL,
  `custom_field_id` int(10) unsigned DEFAULT '1',
  `related_table` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `sort` tinyint(4) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of custom_field_group_results
-- ----------------------------
INSERT INTO `custom_field_group_results` VALUES ('1', null, null, null, null, '1', '14', '428', '29', 'aims_items', 'custom_field_22', 'Account Number', '4');
INSERT INTO `custom_field_group_results` VALUES ('2', null, null, null, null, '1', '14', '428', '70', 'aims_items', 'creator_security', 'Creator', '8');
INSERT INTO `custom_field_group_results` VALUES ('3', null, null, null, null, '1', '14', '428', '4', 'aims_items', 'user_security', 'Ticket Manager', '12');
INSERT INTO `custom_field_group_results` VALUES ('4', null, null, null, null, '1', '14', '428', '6', 'aims_items', 'item_title', 'Ticket Title', '16');
INSERT INTO `custom_field_group_results` VALUES ('5', null, null, null, null, '1', '14', '428', '17', 'aims_items', 'custom_field_10', 'on Call', '20');
INSERT INTO `custom_field_group_results` VALUES ('6', null, null, null, null, '1', '14', '428', '71', 'aims_item_group_transfare', 'transfareDate', 'Transfare Date', '24');
INSERT INTO `custom_field_group_results` VALUES ('7', null, null, null, null, '1', '14', '428', '42', 'aims_items', 'custom_field_35', 'Need follow up', '28');
INSERT INTO `custom_field_group_results` VALUES ('8', null, null, null, null, '1', '14', '428', '32', 'aims_items', 'custom_field_25', 'Product Phone', '32');
INSERT INTO `custom_field_group_results` VALUES ('9', null, null, null, null, '1', '14', '428', '38', 'aims_items', 'custom_field_31', 'DSL Exchange', '36');
INSERT INTO `custom_field_group_results` VALUES ('10', null, null, null, null, '1', '14', '428', '12', 'aims_items', 'custom_field_3', 'Status', '40');
INSERT INTO `custom_field_group_results` VALUES ('11', null, null, null, null, '1', '14', '428', '26', 'aims_items', 'custom_field_19', 'Platform', '44');
INSERT INTO `custom_field_group_results` VALUES ('12', null, null, null, null, '1', '14', '428', '44', 'aims_items', 'custom_field_37', 'Frame', '48');
INSERT INTO `custom_field_group_results` VALUES ('13', null, null, null, null, '1', '14', '428', '45', 'aims_items', 'custom_field_38', 'DSLAM', '52');
INSERT INTO `custom_field_group_results` VALUES ('14', null, null, null, null, '1', '14', '428', '46', 'aims_items', 'custom_field_39', 'Card', '56');
INSERT INTO `custom_field_group_results` VALUES ('15', null, null, null, null, '1', '14', '428', '47', 'aims_items', 'custom_field_40', 'Port', '60');
INSERT INTO `custom_field_group_results` VALUES ('16', null, null, null, null, '1', '14', '428', '25', 'aims_items', 'custom_field_18', 'Problem', '64');
INSERT INTO `custom_field_group_results` VALUES ('17', null, null, null, null, '1', '14', '428', '1', 'aims_items', 'item_id', 'Ticket Number', '68');
INSERT INTO `custom_field_group_results` VALUES ('18', null, null, null, null, '1', '14', '428', '11', 'aims_items', 'custom_field_2', 'Priority', '72');
INSERT INTO `custom_field_group_results` VALUES ('19', null, null, null, null, '1', '14', '428', '2', 'aims_items', 'create_date', 'Create Date', '76');
INSERT INTO `custom_field_group_results` VALUES ('21', null, null, null, null, '1', '14', '428', '74', 'aims_core_log', 'log_supporter_sequence', 'Group Count', '80');
INSERT INTO `custom_field_group_results` VALUES ('23', null, null, null, null, '1', '14', '428', '73', 'aims_items', 'core_log_updated', 'Last Update', '84');
INSERT INTO `custom_field_group_results` VALUES ('24', null, null, null, null, '1', '15', '431', '29', 'aims_items', 'custom_field_22', 'Account Number', '4');
INSERT INTO `custom_field_group_results` VALUES ('25', null, null, null, null, '1', '15', '431', '70', 'aims_items', 'creator_security', 'Creator', '8');
INSERT INTO `custom_field_group_results` VALUES ('26', null, null, null, null, '1', '15', '431', '4', 'aims_items', 'user_security', 'Ticket Manager', '12');
INSERT INTO `custom_field_group_results` VALUES ('27', null, null, null, null, '1', '15', '431', '6', 'aims_items', 'item_title', 'Ticket Title', '16');
INSERT INTO `custom_field_group_results` VALUES ('28', null, null, null, null, '1', '15', '431', '17', 'aims_items', 'custom_field_10', 'on Call', '20');
INSERT INTO `custom_field_group_results` VALUES ('29', null, null, null, null, '1', '15', '431', '71', 'aims_item_group_transfare', 'transfareDate', 'Transfare Date', '24');
INSERT INTO `custom_field_group_results` VALUES ('30', null, null, null, null, '1', '15', '431', '42', 'aims_items', 'custom_field_35', 'Need follow up', '28');
INSERT INTO `custom_field_group_results` VALUES ('31', null, null, null, null, '1', '15', '431', '32', 'aims_items', 'custom_field_25', 'Product Phone', '32');
INSERT INTO `custom_field_group_results` VALUES ('32', null, null, null, null, '1', '15', '431', '38', 'aims_items', 'custom_field_31', 'DSL Exchange', '36');
INSERT INTO `custom_field_group_results` VALUES ('33', null, null, null, null, '1', '15', '431', '12', 'aims_items', 'custom_field_3', 'Status', '40');
INSERT INTO `custom_field_group_results` VALUES ('34', null, null, null, null, '1', '15', '431', '26', 'aims_items', 'custom_field_19', 'Platform', '44');
INSERT INTO `custom_field_group_results` VALUES ('35', null, null, null, null, '1', '15', '431', '44', 'aims_items', 'custom_field_37', 'Frame', '48');
INSERT INTO `custom_field_group_results` VALUES ('36', null, null, null, null, '1', '15', '431', '45', 'aims_items', 'custom_field_38', 'DSLAM', '52');
INSERT INTO `custom_field_group_results` VALUES ('37', null, null, null, null, '1', '15', '431', '46', 'aims_items', 'custom_field_39', 'Card', '56');
INSERT INTO `custom_field_group_results` VALUES ('38', null, null, null, null, '1', '15', '431', '47', 'aims_items', 'custom_field_40', 'Port', '60');
INSERT INTO `custom_field_group_results` VALUES ('39', null, null, null, null, '1', '15', '431', '25', 'aims_items', 'custom_field_18', 'Problem', '64');
INSERT INTO `custom_field_group_results` VALUES ('40', null, null, null, null, '1', '15', '431', '1', 'aims_items', 'item_id', 'Ticket Number', '68');
INSERT INTO `custom_field_group_results` VALUES ('41', null, null, null, null, '1', '15', '431', '11', 'aims_items', 'custom_field_2', 'Priority', '72');
INSERT INTO `custom_field_group_results` VALUES ('42', null, null, null, null, '1', '15', '431', '2', 'aims_items', 'create_date', 'Create Date', '76');
INSERT INTO `custom_field_group_results` VALUES ('43', null, null, null, null, '1', '15', '431', '74', 'aims_core_log', 'log_supporter_sequence', 'Group Count', '80');
INSERT INTO `custom_field_group_results` VALUES ('44', null, null, null, null, '1', '15', '431', '73', 'aims_items', 'core_log_updated', 'Last Update', '84');
INSERT INTO `custom_field_group_results` VALUES ('45', null, null, null, null, '1', '16', '430', '29', 'aims_items', 'custom_field_22', 'Account Number', '4');
INSERT INTO `custom_field_group_results` VALUES ('46', null, null, null, null, '1', '16', '430', '70', 'aims_items', 'creator_security', 'Creator', '8');
INSERT INTO `custom_field_group_results` VALUES ('47', null, null, null, null, '1', '16', '430', '4', 'aims_items', 'user_security', 'Ticket Manager', '12');
INSERT INTO `custom_field_group_results` VALUES ('48', null, null, null, null, '1', '16', '430', '6', 'aims_items', 'item_title', 'Ticket Title', '16');
INSERT INTO `custom_field_group_results` VALUES ('49', null, null, null, null, '1', '16', '430', '17', 'aims_items', 'custom_field_10', 'on Call', '20');
INSERT INTO `custom_field_group_results` VALUES ('50', null, null, null, null, '1', '16', '430', '71', 'aims_item_group_transfare', 'transfareDate', 'Transfare Date', '24');
INSERT INTO `custom_field_group_results` VALUES ('51', null, null, null, null, '1', '16', '430', '42', 'aims_items', 'custom_field_35', 'Need follow up', '28');
INSERT INTO `custom_field_group_results` VALUES ('52', null, null, null, null, '1', '16', '430', '32', 'aims_items', 'custom_field_25', 'Product Phone', '32');
INSERT INTO `custom_field_group_results` VALUES ('53', null, null, null, null, '1', '16', '430', '38', 'aims_items', 'custom_field_31', 'DSL Exchange', '36');
INSERT INTO `custom_field_group_results` VALUES ('54', null, null, null, null, '1', '16', '430', '12', 'aims_items', 'custom_field_3', 'Status', '40');
INSERT INTO `custom_field_group_results` VALUES ('55', null, null, null, null, '1', '16', '430', '26', 'aims_items', 'custom_field_19', 'Platform', '44');
INSERT INTO `custom_field_group_results` VALUES ('56', null, null, null, null, '1', '16', '430', '44', 'aims_items', 'custom_field_37', 'Frame', '48');
INSERT INTO `custom_field_group_results` VALUES ('57', null, null, null, null, '1', '16', '430', '45', 'aims_items', 'custom_field_38', 'DSLAM', '52');
INSERT INTO `custom_field_group_results` VALUES ('58', null, null, null, null, '1', '16', '430', '46', 'aims_items', 'custom_field_39', 'Card', '56');
INSERT INTO `custom_field_group_results` VALUES ('59', null, null, null, null, '1', '16', '430', '47', 'aims_items', 'custom_field_40', 'Port', '60');
INSERT INTO `custom_field_group_results` VALUES ('60', null, null, null, null, '1', '16', '430', '25', 'aims_items', 'custom_field_18', 'Problem', '64');
INSERT INTO `custom_field_group_results` VALUES ('61', null, null, null, null, '1', '16', '430', '1', 'aims_items', 'item_id', 'Ticket Number', '68');
INSERT INTO `custom_field_group_results` VALUES ('62', null, null, null, null, '1', '16', '430', '11', 'aims_items', 'custom_field_2', 'Priority', '72');
INSERT INTO `custom_field_group_results` VALUES ('63', null, null, null, null, '1', '16', '430', '2', 'aims_items', 'create_date', 'Create Date', '76');
INSERT INTO `custom_field_group_results` VALUES ('64', null, null, null, null, '1', '16', '430', '74', 'aims_core_log', 'log_supporter_sequence', 'Group Count', '80');
INSERT INTO `custom_field_group_results` VALUES ('65', null, null, null, null, '1', '16', '430', '73', 'aims_items', 'core_log_updated', 'Last Update', '84');

-- ----------------------------
-- Table structure for custom_fields
-- ----------------------------
DROP TABLE IF EXISTS `custom_fields`;
CREATE TABLE `custom_fields` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` mediumint(9) unsigned DEFAULT NULL,
  `created_at` bigint(20) unsigned DEFAULT NULL,
  `updated_by` mediumint(9) unsigned DEFAULT NULL,
  `updated_at` bigint(20) unsigned DEFAULT NULL,
  `active` tinyint(2) unsigned DEFAULT '1',
  `related_table` tinyint(2) unsigned DEFAULT NULL,
  `type` varchar(30) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `value` varchar(100) DEFAULT NULL,
  `class` varchar(30) DEFAULT NULL,
  `form_id` varchar(50) DEFAULT NULL,
  `parent_id` tinyint(4) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of custom_fields
-- ----------------------------
INSERT INTO `custom_fields` VALUES ('1', null, null, null, null, '1', null, 'input', 'item_id', 'Ticket Number', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('2', null, null, null, null, '1', null, 'input', 'create_date', 'Create Date', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('3', null, null, null, null, '1', null, 'input', 'creator_security', 'Creator Security', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('4', null, null, null, null, '1', null, 'dropdown', 'user_security', 'Ticket Manager', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('5', null, null, null, null, '1', null, 'dropdown', 'group_security', 'Supporter Group', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('6', null, null, null, null, '1', null, 'input', 'item_title', 'Ticket Title', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('7', null, null, null, null, '1', null, 'dropdown', 'areacode', 'areacode', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('8', null, null, null, null, '1', null, 'dropdown', 'custom_field_6', 'Ticket Category', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('9', null, null, null, null, '1', null, 'dropdown', 'custom_field_7', 'Ticket Group', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('10', null, null, null, null, '1', null, 'textarea', 'custom_field_1', 'Description', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('11', null, null, null, null, '1', null, 'dropdown', 'custom_field_2', 'Priority', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('12', null, null, null, null, '1', null, 'dropdown', 'custom_field_3', 'Status', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('14', null, null, null, null, '1', null, 'dropdown', 'custom_field_5', 'Is business ?', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('15', null, null, null, null, '1', null, 'hidden', 'custom_field_8', 'popID', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('16', null, null, null, null, '1', null, 'input', 'custom_field_9', 'Domain Name', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('17', null, null, null, null, '1', null, 'dropdown', 'custom_field_10', 'on Call', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('18', null, null, null, null, '1', null, 'dropdown', 'custom_field_11', 'SLS-Number Of Calling Customer', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('19', null, null, null, null, '1', null, 'dropdown', 'custom_field_12', 'SLS-SMS sent', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('20', null, null, null, null, '1', null, 'dropdown', 'custom_field_13', 'CPE', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('21', null, null, null, null, '1', null, 'dropdown', 'custom_field_14', 'Called Customer', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('22', null, null, null, null, '1', null, 'input', 'custom_field_15', 'Compound name', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('23', null, null, null, null, '1', null, 'input', 'custom_field_16', 'Venue Location', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('24', null, null, null, null, '1', null, 'input', 'custom_field_17', 'Venue ADSL number', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('25', null, null, null, null, '1', null, 'dropdown', 'custom_field_18', 'Problem', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('26', null, null, null, null, '1', null, 'dropdown', 'custom_field_19', 'Platform', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('27', null, null, null, null, '1', null, 'dropdown', 'custom_field_20', 'Ticket Source', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('28', null, null, null, null, '1', null, 'input', 'custom_field_21', 'NTRA Complaint No', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('29', null, null, null, null, '1', null, 'input', 'custom_field_22', 'Account Number', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('30', null, null, null, null, '1', null, 'input', 'custom_field_23', 'Is Platinum?', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('31', null, null, null, null, '1', null, 'input', 'custom_field_24', 'Subscription Reference Number', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('32', null, null, null, null, '1', null, 'input', 'custom_field_25', 'Product Phone', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('33', null, null, null, null, '1', null, 'input', 'custom_field_26', 'Email User Name', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('34', null, null, null, null, '1', null, 'input', 'custom_field_27', 'Contact Name', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('35', null, null, null, null, '1', null, 'input', 'custom_field_28', 'Mobile', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('36', null, null, null, null, '1', null, 'input', 'custom_field_29', 'Contact Phone No', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('37', null, null, null, null, '1', null, 'input', 'custom_field_30', 'CPE Version', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('38', null, null, null, null, '1', null, 'dropdown', 'custom_field_31', 'DSL Exchange', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('39', null, null, null, null, '1', null, 'input', 'custom_field_32', 'Line Owner', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('40', null, null, null, null, '1', null, 'input', 'custom_field_33', 'Speed', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('41', null, null, null, null, '1', null, 'dropdown', 'custom_field_34', 'Customer Type', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('42', null, null, null, null, '1', null, 'input', 'custom_field_35', 'Need follow up', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('43', null, null, null, null, '1', null, 'input', 'custom_field_36', 'Reseller Name', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('44', null, null, null, null, '1', null, 'input', 'custom_field_37', 'Frame', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('45', null, null, null, null, '1', null, 'input', 'custom_field_38', 'DSLAM', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('46', null, null, null, null, '1', null, 'input', 'custom_field_39', 'Card', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('47', null, null, null, null, '1', null, 'input', 'custom_field_40', 'Port', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('48', null, null, null, null, '1', null, 'input', 'custom_field_41', 'ADSL Activation Date', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('49', null, null, null, null, '1', null, 'textarea', 'custom_field_42', 'Short Description', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('50', null, null, null, null, '1', null, 'input', 'custom_field_43', 'Last Mile', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('51', null, null, null, null, '1', null, 'dropdown', 'custom_field_44', 'Validation', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('52', null, null, null, null, '1', null, 'input', 'custom_field_45', 'User Name', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('53', null, null, null, null, '1', null, 'dropdown', 'custom_field_46', 'Technicians', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('54', null, null, null, null, '1', null, 'dropdown', 'custom_field_47', 'DSAT', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('55', null, null, null, null, '1', null, 'dropdown', 'custom_field_48', 'Closing reason', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('56', null, null, null, null, '1', null, 'input', 'custom_field_49', 'ONT  S.N.', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('57', null, null, null, null, '1', null, 'input', 'custom_field_50', 'DSLAM Type Name', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('58', null, null, null, null, '1', null, 'input', 'custom_field_51', 'Villa NO.', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('59', null, null, null, null, '1', null, 'dropdown', 'custom_field_52', 'SDM', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('60', null, null, null, null, '1', null, 'input', 'custom_field_54', 'Secondary Mobile Number', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('61', null, null, null, null, '1', null, 'checkbox', 'custom_field_55', 'VDSL', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('62', null, null, null, null, '1', null, 'input', 'custom_field_56', 'EMS order ID', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('63', null, null, null, null, '1', null, 'input', 'custom_field_53', 'STB Mac address', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('64', null, null, null, null, '1', null, 'input', 'custom_field_62', 'SLA', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('65', null, null, null, null, '1', null, 'input', 'custom_field_63', 'Sub Closing Reason', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('66', null, null, null, null, '1', null, 'input', 'custom_field_64', 'Scheduled Date', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('67', null, null, null, null, '1', null, 'dropdown', 'custom_field_66', 'NOC Category', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('68', null, null, null, null, '1', null, 'input', 'custom_field_67', 'FCC ID', '', 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('69', null, null, null, null, '1', null, 'dropdown', 'zones', 'Zones', null, 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('70', null, null, null, null, '1', null, 'input', 'creator_security', 'Creator', null, 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('71', null, null, null, null, '1', null, 'input', 'transfareDate', 'Transfare Date', null, 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('72', null, null, null, null, '1', null, 'input', 'aims_IUgroup_update_count', 'Group Count', null, 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('73', null, null, null, null, '1', null, 'input', 'core_log_updated', 'Last Update', null, 'formField', null, null);
INSERT INTO `custom_fields` VALUES ('74', null, null, null, null, '1', null, 'input', 'log_supporter_sequence', 'Group Count', null, 'formField', null, null);

-- ----------------------------
-- Table structure for custom_fields_groups
-- ----------------------------
DROP TABLE IF EXISTS `custom_fields_groups`;
CREATE TABLE `custom_fields_groups` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` mediumint(9) unsigned DEFAULT NULL,
  `created_at` bigint(20) unsigned DEFAULT NULL,
  `updated_by` mediumint(9) unsigned DEFAULT NULL,
  `updated_at` bigint(20) unsigned DEFAULT NULL,
  `active` tinyint(2) unsigned DEFAULT '1',
  `form_type` tinyint(2) unsigned DEFAULT NULL,
  `custom_field_id` int(11) unsigned DEFAULT NULL,
  `report_parameter_id` int(11) unsigned DEFAULT NULL COMMENT 'report id',
  `group_id` int(10) unsigned DEFAULT NULL,
  `platform` tinyint(3) unsigned DEFAULT NULL,
  `validation_type_id` tinyint(3) unsigned DEFAULT NULL,
  `selected_value` varchar(255) DEFAULT NULL,
  `enabled` tinyint(2) unsigned DEFAULT '1',
  `sort` smallint(5) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of custom_fields_groups
-- ----------------------------
INSERT INTO `custom_fields_groups` VALUES ('1', null, null, null, null, '1', '2', '4', '14', '428', null, null, null, '1', '4');
INSERT INTO `custom_fields_groups` VALUES ('2', null, null, null, null, '1', '2', '12', '14', '428', null, null, null, '1', '8');
INSERT INTO `custom_fields_groups` VALUES ('3', null, null, null, null, '1', '2', '38', '14', '428', null, null, null, '1', '18');
INSERT INTO `custom_fields_groups` VALUES ('4', null, null, null, null, '1', '2', '26', '14', '428', null, null, null, '1', '12');
INSERT INTO `custom_fields_groups` VALUES ('5', null, null, null, null, '1', '2', '25', '14', '428', null, null, null, '1', '20');
INSERT INTO `custom_fields_groups` VALUES ('6', null, null, null, null, '1', '2', '17', '14', '428', null, null, null, '1', '24');
INSERT INTO `custom_fields_groups` VALUES ('7', null, null, null, null, '1', '2', '7', '14', '428', null, null, null, '1', '28');
INSERT INTO `custom_fields_groups` VALUES ('8', null, null, null, null, '1', '2', '11', '14', '428', null, null, null, '1', '32');
INSERT INTO `custom_fields_groups` VALUES ('9', null, null, null, null, '1', '2', '69', '14', '428', null, null, null, '1', '16');
INSERT INTO `custom_fields_groups` VALUES ('10', null, null, null, null, '1', '2', '4', '15', '431', null, null, '', '1', '4');
INSERT INTO `custom_fields_groups` VALUES ('11', null, null, null, null, '1', '2', '12', '15', '431', null, null, '', '1', '8');
INSERT INTO `custom_fields_groups` VALUES ('12', null, null, null, null, '1', '2', '38', '15', '431', null, null, '', '1', '18');
INSERT INTO `custom_fields_groups` VALUES ('13', null, null, null, null, '1', '2', '26', '15', '431', null, null, '', '1', '12');
INSERT INTO `custom_fields_groups` VALUES ('14', null, null, null, null, '1', '2', '25', '15', '431', null, null, '', '1', '20');
INSERT INTO `custom_fields_groups` VALUES ('15', null, null, null, null, '1', '2', '17', '15', '431', null, null, '', '1', '24');
INSERT INTO `custom_fields_groups` VALUES ('16', null, null, null, null, '1', '2', '7', '15', '431', null, null, '', '1', '28');
INSERT INTO `custom_fields_groups` VALUES ('17', null, null, null, null, '1', '2', '11', '15', '431', null, null, '', '1', '32');
INSERT INTO `custom_fields_groups` VALUES ('18', null, null, null, null, '1', '2', '69', '15', '431', null, null, '', '1', '16');
INSERT INTO `custom_fields_groups` VALUES ('19', null, null, null, null, '1', '2', '4', '16', '430', null, null, '', '1', '4');
INSERT INTO `custom_fields_groups` VALUES ('20', null, null, null, null, '1', '2', '12', '16', '430', null, null, '', '1', '8');
INSERT INTO `custom_fields_groups` VALUES ('21', null, null, null, null, '1', '2', '38', '16', '430', null, null, '', '1', '18');
INSERT INTO `custom_fields_groups` VALUES ('22', null, null, null, null, '1', '2', '26', '16', '430', null, null, '', '1', '12');
INSERT INTO `custom_fields_groups` VALUES ('23', null, null, null, null, '1', '2', '25', '16', '430', null, null, '', '1', '20');
INSERT INTO `custom_fields_groups` VALUES ('24', null, null, null, null, '1', '2', '17', '16', '430', null, null, '', '1', '24');
INSERT INTO `custom_fields_groups` VALUES ('25', null, null, null, null, '1', '2', '7', '16', '430', null, null, '', '1', '28');
INSERT INTO `custom_fields_groups` VALUES ('26', null, null, null, null, '1', '2', '11', '16', '430', null, null, '', '1', '32');
INSERT INTO `custom_fields_groups` VALUES ('27', null, null, null, null, '1', '2', '69', '16', '430', null, null, '', '1', '16');


INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `type`, `active`) VALUES ('6', 'Second Level Advanced BulkUpdate', '1', 'searches/index/14', 'Report Options', '1', '1');
INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `type`, `active`) VALUES ('6', 'Pilot-Follow Up BulkUpdate', '1', 'searches/index/15', 'Report Options', '1', '1');
INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `type`, `active`) VALUES ('6', 'Pilot-SLS BulkUpdate', '1', 'searches/index/16', 'Report Options', '1', '1');

INSERT INTO `permissions` (`group_id`, `module_rule_id`) VALUES ('428', '87');
INSERT INTO `permissions` (`group_id`, `module_rule_id`) VALUES ('431', '88');
INSERT INTO `permissions` (`group_id`, `module_rule_id`) VALUES ('430', '89');

INSERT INTO `report_parameters` (`id`, `group_id`, `template_id`) VALUES ('14', '428', '{\"0\": \"2\"}');
INSERT INTO `report_parameters` (`id`, `group_id`, `template_id`) VALUES ('15', '431', '{\"0\": \"2\"}');
INSERT INTO `report_parameters` (`id`, `group_id`, `template_id`) VALUES ('16', '430', '{\"0\": \"2\"}');