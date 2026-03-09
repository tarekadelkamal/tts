insert into modules_rules(module_id, rule_name, menu_id, action_name, template, sort, type, active)
value('4', 'Show User Status', '5', 'users/show_user_status', 'AIMS Options', '135', '1', '1'); 

/*adding user permissions adding module_rule_id for id of previous query after nesert*/
INSERT INTO `permissions`
(`user_id`,`module_rule_id`,`active`,`created_at`)
VALUES
('4134','75','1','0'),
('2020','75','1','0'),
('1705','75','1','0'),
('5054','75','1','0'),
('393','75','1','0');