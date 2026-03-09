 ALTER TABLE `aims_files` CHANGE `type` `type` INT( 11 ) NULL DEFAULT NULL COMMENT '''1'' pops sla bulk update;''2'' users bulk active update;''3'' add bulk users and update group,''4'' bulk groups to users,''5'' add bulk tickets,''6'' remove user from groups' ;

 INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) VALUES ('4', 'Remove User From Groups', '5', 'users/bulk_remove_user_from_groups', 'AIMS Options', '133', '1', '1');
 