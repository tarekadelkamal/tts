INSERT INTO `modules_rules` (`id`,`module_id`, `rule_name`, `rule_slug`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) VALUES ('106', '4', 'IVR Configuration', '', '5', 'ivr/admin/ivr/index', 'AIMS Options', '160', '1', '1');


INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('5595', '106', '1');

INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('4853', '106', '1');

INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('25623', '106', '1');


CREATE TABLE `ivr_configurations` (
  `id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `platform` varchar(30) DEFAULT NULL,
  `group_id` int(10) unsigned DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `active` tinyint(4) unsigned DEFAULT '1',
  `created_at` int(11) unsigned DEFAULT NULL,
  `created_by` mediumint(9) unsigned DEFAULT NULL,
  `updated_at` int(11) unsigned DEFAULT NULL,
  `updated_by` mediumint(9) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;

