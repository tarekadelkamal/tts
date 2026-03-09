 INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `type`, `active`) VALUES ('5', 'Quick Search', '4', 'static_pages/Search_tickets', '1', '1');
 UPDATE `modules_rules` SET `active` = '0' WHERE (`id` = '46');
 
 
UPDATE `tts_new30092019`.`modules_rules` SET `active` = '0' WHERE (`id` = '47');
INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `type`, `active`) VALUES ('5', 'Advanced Search', '4', 'index.php?controller=search_management_main&subcontroller=search_management_manage&option=show_item_search', '0', '1');

INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `type`, `active`) VALUES ('5', 'My Saved Searches', '4', 'index.php?controller=search_management_main&subcontroller=search_management_manage&option=show_saved_searches', '0', '1');
UPDATE `modules_rules` SET `active` = '0' WHERE (`id` = '49');

INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `type`, `active`) VALUES ('5', 'Group Search', '4', 'index.php?controller=search_management_main&subcontroller=search_management_manage&option=show_quick_Group_search', '0', '1');
UPDATE `modules_rules` SET `active` = '0' WHERE (`id` = '48');
