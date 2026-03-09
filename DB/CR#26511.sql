UPDATE `report_parameters` SET `url`='searches/index/27' WHERE (`id`='27') LIMIT 1;

INSERT INTO `custom_fields_groups` (`active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `selected_value`, `enabled`, `sort`) VALUES (1, 2, 4, 27, 407, NULL, NULL, NULL, 1, 4),
(1, 2, 12, 27, 407, NULL, NULL, NULL, 1, 8),
(1, 2, 17, 27, 407, NULL, NULL, NULL, 1, 24),
(1, 2, 25, 27, 407, NULL, NULL, NULL, 1, 20),
(1, 2, 26, 27, 407, NULL, NULL, NULL, 1, 12),
(1, 2, 38, 27, 407, NULL, NULL, NULL, 1, 16);

INSERT INTO `custom_field_group_results` (`active`, `report_parameter_id`, `group_security`, `custom_field_id`, `related_table`, `type`, `name`, `label`, `sort`) VALUES (1, 27, 407, 29, 'aims_items', NULL, 'custom_field_22', 'Account Number', 4),
(1, 27, 407, 3, 'aims_items', NULL, 'creator_security', 'Creator Security', 8),
(1, 27, 407, 4, 'aims_items', NULL, 'user_security', 'Ticket Manager', 12),
(1, 27, 407, 6, 'aims_items', NULL, 'item_title', 'Ticket Title', 16),
(1, 27, 407, 71, 'aims_item_group_transfare', NULL, 'transfareDate', 'Transfare Date', 20),
(1, 27, 407, 7, 'aims_items', NULL, 'areacode', 'areacode', 24),
(1, 27, 407, 32, 'aims_items', NULL, 'custom_field_25', 'Product Phone', 28),
(1, 27, 407, 38, 'aims_items', NULL, 'custom_field_31', 'DSL Exchange', 32),
(1, 27, 407, 12, 'aims_items', NULL, 'custom_field_3', 'Status', 36),
(1, 27, 407, 26, 'aims_items', NULL, 'custom_field_19', 'Platform', 40),
(1, 27, 407, 44, 'aims_items', NULL, 'custom_field_37', 'Frame', 44),
(1, 27, 407, 45, 'aims_items', NULL, 'custom_field_38', 'DSLAM', 48),
(1, 27, 407, 46, 'aims_items', NULL, 'custom_field_39', 'Card', 52),
(1, 27, 407, 47, 'aims_items', NULL, 'custom_field_40', 'Port', 56),
(1, 27, 407, 25, 'aims_items', NULL, 'custom_field_18', 'Problem', 60),
(1, 27, 407, 1, 'aims_items', NULL, 'item_id', 'Ticket Number', 64),
(1, 27, 407, 11, 'aims_items', NULL, 'custom_field_2', 'Priority', 68),
(1, 27, 407, 72, 'aims_item_group_transfare', 'aggregate_function', 'Count(aims_item_group_transfare.item_id)', 'Group Count', 72),
(1, 27, 407, 66, 'aims_items', NULL, 'custom_field_64', 'Scheduled Date', 76),
(1, 27, 407, 73, 'aims_items', NULL, 'core_log_updated', 'Last Update', 80),
(1, 19, 31, 66, 'aims_items', NULL, 'custom_field_64', 'Scheduled Date', 90),
(1, 18, 49, 66, 'aims_items', NULL, 'custom_field_64', 'Scheduled Date', 90);


INSERT INTO `modules_rules` (`id`, `module_id`, `rule_name`, `rule_slug`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES (94, 6, 'BulkUpdate CC online Support', NULL, 1, 'searches/index/27', 'Report Options', NULL, 1, 1, NULL, NULL, NULL, NULL);

INSERT INTO `permissions` (`group_id`, `module_rule_id`) VALUES ('407', '94');
