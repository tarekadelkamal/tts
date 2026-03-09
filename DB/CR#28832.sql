
INSERT INTO `modules_rules` (`module_id`,`rule_name`,`rule_slug`,`menu_id`,`action_name`,`template`,`sort`,`type`,`active`,`global`,`created_at`,`updated_at`,`created_by`,`updated_by`) VALUES (4,'Show Items','',3,'tickets/show_items','Item Options',NULL,1,1,NULL,NULL,NULL,NULL,NULL);
go
update menus set action="tickets/show_items" where id=3;