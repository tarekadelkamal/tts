ALTER TABLE `aims_files`  
CHANGE COLUMN `type` `type` INT(11) NULL DEFAULT NULL COMMENT '\'1\' pops sla bulk update;\'2\' users bulk active update;\'3\' add bulk users and update group,\'4\' bulk groups to users,\'5\' add bulk tickets,\'6\' remove user from groups,\'7\' close bulk tickets,\'8\' TTS attach,\'9\' show status bulk tickets' ;

INSERT INTO `modules_rules` (`id`,`module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) 
VALUES ('84' ,'4', 'Show Bulk Tickets Status', '5', 'tickets/bulk_update/show_status_bulk_tickets', 'AIMS Options', '137', '1', '1');

/*replace module_rule_id in below queries by the id generated from above query if needed*/
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('14', '84', '1');
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('296', '84', '1');
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`) VALUES ('694', '84', '1');
 

