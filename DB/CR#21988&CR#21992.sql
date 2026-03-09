/*Adding new active column*/
ALTER TABLE `aims_users` 
ADD COLUMN `active` TINYINT NOT NULL DEFAULT 1 AFTER `modified`;

ALTER TABLE `aims_users` CHANGE `user_id` `user_id` INT( 15 ) NOT NULL AUTO_INCREMENT;

/*update type colmun comment with 2 for bulk user active update */
ALTER TABLE `aims_files` 
CHANGE COLUMN `type` `type` INT(11) NULL DEFAULT NULL COMMENT '\'1\' pops sla bulk update;\'2\' users bulk active update;\'3\' add bulk users and update group' ;

UPDATE `modules_rules` SET `active`='1' WHERE `id`='67' OR `id`='69';
