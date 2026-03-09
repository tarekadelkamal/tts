DROP TABLE IF EXISTS `custom_field_group_results`;
DROP TABLE IF EXISTS `custom_fields`;
DROP TABLE IF EXISTS `custom_fields_groups`;

DELETE FROM `modules_rules` WHERE (`rule_name`='Second Level Advanced BulkUpdate');
DELETE FROM `modules_rules` WHERE (`rule_name`='Pilot-Follow Up BulkUpdate');
DELETE FROM `modules_rules` WHERE (`rule_name`='Pilot-SLS BulkUpdate');

DELETE FROM `permissions` WHERE (`module_rule_id`='87');
DELETE FROM `permissions` WHERE (`module_rule_id`='88');
DELETE FROM `permissions` WHERE (`module_rule_id`='89');

DELETE FROM `report_parameters` WHERE (`id`='14');
DELETE FROM `report_parameters` WHERE (`id`='15');
DELETE FROM `report_parameters` WHERE (`id`='16');

