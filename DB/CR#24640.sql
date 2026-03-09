ALTER TABLE `aims_files` 
CHANGE COLUMN `type` `type` INT(11) NULL DEFAULT NULL COMMENT '\'1\' pops sla bulk update;\'2\' users bulk active update;\'3\' add bulk users and update group,\'4\' bulk groups to users,\'5\' add bulk tickets,\'6\' remove user from groups,\'7\' close bulk tickets' ;

insert into modules_rules(module_id, rule_name, menu_id, action_name, template, sort, type, active)
value('4', 'Close Bulk Tickets', '5', 'tickets/Bulk_update/close_bulk_tickets', 'AIMS Options', '134', '1', '1'); 

/*adding user permissions adding module_rule_id for id of previous query after nesert*/
INSERT INTO `permissions`
(`user_id`,`module_rule_id`,`active`,`created_at`)
VALUES
('7066','74','1','0'),
('393','74','1','0'),
('5054','74','1','0'),
('1705','74','1','0'),
('2020','74','1','0');

