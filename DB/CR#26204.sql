/*adding new link for manual fcc retry*/
INSERT INTO `modules_rules` (`id`, `module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `sort`,`type`, `active`) 
VALUES ('85', '4', 'Manual Retry FCC Create', '5', 'tickets/manual_fcc_retry_report', 'AIMS Options', '138', '1', '1');

/*replace module_rule_id in below queries by the id generated from above query if needed*/
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('1798', '85', '1');
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('3334', '85', '1');
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('281', '85', '1');