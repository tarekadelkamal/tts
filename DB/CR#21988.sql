ALTER TABLE `aims_users` CHANGE `user_id` `user_id` INT( 15 ) NOT NULL AUTO_INCREMENT;

/*update type colmun comment with 2 for bulk user active update */
ALTER TABLE `aims_files` 
CHANGE COLUMN `type` `type` INT(11) NULL DEFAULT NULL COMMENT '\'1\' pops sla bulk update;\'2\' users bulk active update;\'3\' add bulk users and update group' ;

/*adding new rule*/
INSERT INTO `modules_rules` (`id` ,`module_id` ,`rule_name` ,`rule_slug` ,`menu_id` ,`action_name` ,`template` ,`sort` ,`type` ,`active` ,`created_at` ,`updated_at` ,`created_by` ,`updated_by`)
VALUES (
NULL , '4', 'Add Bulk Users', '', '5', 'users/add_bulk_users_to_group', 'AIMS Options', '116', '1', '1', NULL , NULL , NULL , NULL
);

/*adding user permissions adding module_rule_id for id of previous query after nesert*/
INSERT INTO `permissions`
(`user_id`,`module_rule_id`,`active`,`created_at`)
VALUES
('15123','69','1','0'),
('4853','69','1','0'),
('5595','69','1','0'),
('2020','69','1','0'),
('4134','69','1','0'),
('1705','69','1','0'),
('4853','69','1','0'),
('393','69','1','0');