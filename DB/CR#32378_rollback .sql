DROP TABLE `aims_quick_search_logs`;
Delete from `modules_rules` where `rule_name` = "Quick Search Logs";
 UPDATE  `permissions` SET `active` = 1 WHERE `group_id` = 412 AND `module_rule_id` = 48;