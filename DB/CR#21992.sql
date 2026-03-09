/*Adding new active column*/
ALTER TABLE `aims_users` 
ADD COLUMN `active` TINYINT NOT NULL DEFAULT 1 AFTER `modified`;

/*update type colmun comment with 2 for bulk user active update */
ALTER TABLE `aims_files` 
CHANGE COLUMN `type` `type` INT(11) NULL DEFAULT NULL COMMENT '\'1\' pops sla bulk update;\'2\' users bulk active update' ;


/*adding new rule*/
INSERT INTO `modules_rules`
(`module_id`,`rule_name`,`rule_slug`,`menu_id`,`action_name`,`template`,`sort`,`type`,`active`)
VALUES
('4','Active Bulk Users',' ','5','users/active_deactivate_bulk_of_users','AIMS Options','112','1','1');

/*adding user permissions adding module_rule_id for id of previous query after nesert*/
INSERT INTO `permissions`
(`user_id`,`module_rule_id`,`active`,`created_at`)
VALUES
('15123','67','1','0'),
('4853','67','1','0'),
('5595','67','1','0'),
('2020','67','1','0'),
('4134','67','1','0'),
('1705','67','1','0'),
('393','67','1','0');
