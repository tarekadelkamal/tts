INSERT INTO `report_parameters` (`id`, `group_id`, `template_id`) VALUES ('17', '4', '{\"0\": \"2\"}');
 
INSERT INTO `report_parameters` (`id`, `group_id`, `template_id`) VALUES ('18', '49', '{\"0\": \"2\"}');

INSERT INTO `report_parameters` (`id`, `group_id`, `template_id`) VALUES ('19', '31', '{\"0\": \"2\"}');

ALTER TABLE  `custom_field_group_results` ADD  `type` VARCHAR( 50 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL AFTER  `related_table` ;
     
UPDATE `custom_field_group_results` SET `related_table`='aims_item_group_transfare', `type`='aggregate_function', `name`='Count(aims_item_group_transfare.item_id)' WHERE (`custom_field_id`='74');

INSERT INTO `custom_field_group_results` (`active`, `report_parameter_id`, `group_security`, `custom_field_id`, `related_table`, `type`, `name`, `label`, `sort`) VALUES (1, 17, 4, 29, 'aims_items', NULL, 'custom_field_22', 'Account Number', 4),
(1, 17, 4, 70, 'aims_items', NULL, 'creator_security', 'Creator', 8),
(1, 17, 4, 4, 'aims_items', NULL, 'user_security', 'Ticket Manager', 12),
(1, 17, 4, 6, 'aims_items', NULL, 'item_title', 'Ticket Title', 16),
(1, 17, 4, 71, 'aims_item_group_transfare', NULL, 'transfareDate', 'Transfare Date', 24),
(1, 17, 4, 7, 'aims_items', NULL, 'areacode', 'Area Code', 28),
(1, 17, 4, 32, 'aims_items', NULL, 'custom_field_25', 'Product Phone', 32),
(1, 17, 4, 38, 'aims_items', NULL, 'custom_field_31', 'DSL Exchange', 36),
(1, 17, 4, 12, 'aims_items', NULL, 'custom_field_3', 'Status', 40),
(1, 17, 4, 26, 'aims_items', NULL, 'custom_field_19', 'Platform', 44),
(1, 17, 4, 44, 'aims_items', NULL, 'custom_field_37', 'Frame', 48),
(1, 17, 4, 45, 'aims_items', NULL, 'custom_field_38', 'DSLAM', 52),
(1, 17, 4, 46, 'aims_items', NULL, 'custom_field_39', 'Card', 56),
(1, 17, 4, 47, 'aims_items', NULL, 'custom_field_40', 'Port', 60),
(1, 17, 4, 25, 'aims_items', NULL, 'custom_field_18', 'Problem', 64),
(1, 17, 4, 1, 'aims_items', NULL, 'item_id', 'Ticket Number', 68),
(1, 17, 4, 11, 'aims_items', NULL, 'custom_field_2', 'Priority', 72),
(1, 17, 4, 2, 'aims_items', NULL, 'create_date', 'Create Date', 76),
(1, 17, 4, 74, 'aims_item_group_transfare', 'aggregate_function', 'Count(aims_item_group_transfare.item_id)', 'Group Count', 80),
(1, 17, 4, 73, 'aims_items', NULL, 'core_log_updated', 'Last Update', 84),
(1, 17, 4, 35, 'aims_items', NULL, 'custom_field_28', 'primary_mobile', 88),
(1, 17, 4, 60, 'aims_items', NULL, 'custom_field_54', 'secandary_mobile', 92),
(1, 18, 49, 29, 'aims_items', NULL, 'custom_field_22', 'Account Number', 4),
(1, 18, 49, 4, 'aims_items', NULL, 'user_security', 'Ticket Manager', 12),
(1, 18, 49, 6, 'aims_items', NULL, 'item_title', 'Ticket Title', 16),
(1, 18, 49, 17, 'aims_items', NULL, 'custom_field_10', 'on Call', 20),
(1, 18, 49, 71, 'aims_item_group_transfare', NULL, 'transfareDate', 'Transfare Date', 24),
(1, 18, 49, 42, 'aims_items', NULL, 'custom_field_35', 'Need follow up', 28),
(1, 18, 49, 32, 'aims_items', NULL, 'custom_field_25', 'Product Phone', 32),
(1, 18, 49, 38, 'aims_items', NULL, 'custom_field_31', 'DSL Exchange', 36),
(1, 18, 49, 12, 'aims_items', NULL, 'custom_field_3', 'Status', 40),
(1, 18, 49, 26, 'aims_items', NULL, 'custom_field_19', 'Platform', 44),
(1, 18, 49, 44, 'aims_items', NULL, 'custom_field_37', 'Frame', 48),
(1, 18, 49, 45, 'aims_items', NULL, 'custom_field_38', 'DSLAM', 52),
(1, 18, 49, 46, 'aims_items', NULL, 'custom_field_39', 'Card', 56),
(1, 18, 49, 47, 'aims_items', NULL, 'custom_field_40', 'Port', 60),
(1, 18, 49, 25, 'aims_items', NULL, 'custom_field_18', 'Problem', 64),
(1, 18, 49, 1, 'aims_items', NULL, 'item_id', 'Ticket Number', 68),
(1, 18, 49, 11, 'aims_items', NULL, 'custom_field_2', 'Priority', 72),
(1, 18, 49, 2, 'aims_items', NULL, 'create_date', 'Create Date', 76),
(1, 18, 49, 74, 'aims_item_group_transfare', 'aggregate_function', 'Count(aims_item_group_transfare.item_id)', 'Group Count', 80),
(1, 18, 49, 73, 'aims_items', NULL, 'core_log_updated', 'Last Update', 84),
(1, 18, 49, 35, 'aims_items', NULL, 'custom_field_28', 'primary_mobile', 88),
(1, 18, 49, 60, 'aims_items', NULL, 'custom_field_54', 'secandary_mobile', 92),
(1, 19, 31, 29, 'aims_items', NULL, 'custom_field_22', 'Account Number', 4),
(1, 19, 31, 4, 'aims_items', NULL, 'user_security', 'Ticket Manager', 12),
(1, 19, 31, 6, 'aims_items', NULL, 'item_title', 'Ticket Title', 16),
(1, 19, 31, 17, 'aims_items', NULL, 'custom_field_10', 'on Call', 20),
(1, 19, 31, 71, 'aims_item_group_transfare', NULL, 'transfareDate', 'Transfare Date', 24),
(1, 19, 31, 42, 'aims_items', NULL, 'custom_field_35', 'Need follow up', 28),
(1, 19, 31, 32, 'aims_items', NULL, 'custom_field_25', 'Product Phone', 32),
(1, 19, 31, 38, 'aims_items', NULL, 'custom_field_31', 'DSL Exchange', 36),
(1, 19, 31, 12, 'aims_items', NULL, 'custom_field_3', 'Status', 40),
(1, 19, 31, 26, 'aims_items', NULL, 'custom_field_19', 'Platform', 44),
(1, 19, 31, 44, 'aims_items', NULL, 'custom_field_37', 'Frame', 48),
(1, 19, 31, 45, 'aims_items', NULL, 'custom_field_38', 'DSLAM', 52),
(1, 19, 31, 46, 'aims_items', NULL, 'custom_field_39', 'Card', 56),
(1, 19, 31, 47, 'aims_items', NULL, 'custom_field_40', 'Port', 60),
(1, 19, 31, 25, 'aims_items', NULL, 'custom_field_18', 'Problem', 64),
(1, 19, 31, 1, 'aims_items', NULL, 'item_id', 'Ticket Number', 68),
(1, 19, 31, 11, 'aims_items', NULL, 'custom_field_2', 'Priority', 72),
(1, 19, 31, 2, 'aims_items', NULL, 'create_date', 'Create Date', 76),
(1, 19, 31, 74, 'aims_item_group_transfare', 'aggregate_function', 'Count(aims_item_group_transfare.item_id)', 'Group Count', 80),
(1, 19, 31, 73, 'aims_items', NULL, 'core_log_updated', 'Last Update', 84),
(1, 19, 31, 35, 'aims_items', NULL, 'custom_field_28', 'primary_mobile', 88),
(1, 19, 31, 60, 'aims_items', NULL, 'custom_field_54', 'secandary_mobile', 92);

INSERT INTO `custom_fields_groups` (`active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `selected_value`, `enabled`, `sort`) VALUES (1, 2, 4, 17, 4, NULL, NULL, '', 1, 4),
(1, 2, 12, 17, 4, NULL, NULL, '', 1, 8),
(1, 2, 38, 17, 4, NULL, NULL, '', 1, 18),
(1, 2, 26, 17, 4, NULL, NULL, '', 1, 12),
(1, 2, 25, 17, 4, NULL, NULL, '', 1, 20),
(1, 2, 17, 17, 4, NULL, NULL, '', 1, 24),
(1, 2, 67, 17, 4, NULL, NULL, '', 1, 28),
(1, 2, 4, 18, 49, NULL, NULL, '', 1, 4),
(1, 2, 12, 18, 49, NULL, NULL, '', 1, 8),
(1, 2, 38, 18, 49, NULL, NULL, '', 1, 18),
(1, 2, 26, 18, 49, NULL, NULL, '', 1, 12),
(1, 2, 25, 18, 49, NULL, NULL, '', 1, 20),
(1, 2, 17, 18, 49, NULL, NULL, '', 1, 24),
(1, 2, 7, 18, 49, NULL, NULL, '', 1, 28),
(1, 2, 11, 18, 49, NULL, NULL, '', 1, 32),
(1, 2, 4, 19, 31, NULL, NULL, '', 1, 4),
(1, 2, 12, 19, 31, NULL, NULL, '', 1, 8),
(1, 2, 38, 19, 31, NULL, NULL, '', 1, 18),
(1, 2, 26, 19, 31, NULL, NULL, '', 1, 12),
(1, 2, 25, 19, 31, NULL, NULL, '', 1, 20),
(1, 2, 17, 19, 31, NULL, NULL, '', 1, 24),
(1, 2, 7, 19, 31, NULL, NULL, '', 1, 28),
(1, 2, 11, 19, 31, NULL, NULL, '', 1, 32);

INSERT INTO `modules_rules` (`id`, `module_id`, `rule_name`, `rule_slug`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) VALUES ('89', '6', 'SLS BulkUpdate', NULL, '1', 'searches/index/19', 'Report Options', NULL, '1', '1');

INSERT INTO `modules_rules` (`id`, `module_id`, `rule_name`, `rule_slug`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) VALUES ('90', '6', 'NOC BulkUpdate', NULL, '1', 'searches/index/17', 'Report Options', NULL, '1', '1');

INSERT INTO `modules_rules` (`id`, `module_id`, `rule_name`, `rule_slug`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) VALUES ('91', '6', 'BulkUpdate CC Follow UP', NULL, '1', 'searches/index/18', 'Report Options', NULL, '1', '1');

INSERT INTO `permissions` (`group_id`, `module_rule_id`) VALUES ('4', '90');

INSERT INTO `permissions` (`group_id`, `module_rule_id`) VALUES ('49', '91');

INSERT INTO `permissions` (`group_id`, `module_rule_id`) VALUES ('31', '89');