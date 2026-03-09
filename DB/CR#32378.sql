
INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) VALUES ('9', 'Quick Search Logs', '5', 'static_pages/Search_tickets/Search_action_user', 'AIMS Options', '251', '1', '1');

UPDATE  `permissions` SET `active` = 0 WHERE `group_id` = 412 AND `module_rule_id` = 48;

CREATE TABLE `aims_quick_search_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(60) DEFAULT NULL,
  `search_type` varchar(20) DEFAULT NULL,
  `ticket_number` int(50) DEFAULT NULL,
  `dsl_phone` int(30) DEFAULT NULL,
  `account_number` int(40) DEFAULT NULL,
  `fcc_id` int(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ticket_number` (`ticket_number`),
  KEY `idx_account_number` (`account_number`),
  KEY `idx_dsl_phone` (`dsl_phone`),
  KEY `idx_fcc_id` (`fcc_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;