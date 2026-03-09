ALTER TABLE `access_users_data` 
ADD COLUMN `active` tinyint(1) UNSIGNED NULL DEFAULT 1 AFTER `access_user_type_id`,
ADD COLUMN `created_at` int(11) NULL AFTER `active`,
ADD COLUMN `created_by` mediumint(8) UNSIGNED NULL AFTER `created_at`,
ADD COLUMN `updated_at` int(11) UNSIGNED NULL AFTER `created_by`,
ADD COLUMN `updated_by` mediumint(8) UNSIGNED NULL AFTER `updated_at`;

INSERT INTO `modules_rules`(`module_id`, `rule_name`, `rule_slug`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) VALUES ( 4, 'change priority permission - detractor', NULL, 5, 'permissions/admin/Change_priority_users/add_remove_users_to_change_priority', 'AIMS Options', 300, 1, 1);

 
ALTER TABLE `aims_files` 
MODIFY COLUMN `type` int(11) NULL DEFAULT NULL COMMENT '\'1\' pops sla bulk update;\'2\' users bulk active update;\'3\' add bulk users and update group,\'4\' bulk groups to users,\'5\' add bulk tickets,\'6\' remove user from groups,\'7\' close bulk tickets,\'8\' TTS attach,\'9\' show status bulk tickets, \'10\' show bulk last comment,\'11\'priority change user detractor' AFTER `modified`;