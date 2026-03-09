ALTER TABLE  `aims_sms_templet` CHANGE  `sms_id`  `sms_id` INT( 15 ) NOT NULL AUTO_INCREMENT;


UPDATE `modules_rules` SET `action_name` = 'templates/add', `type` = 1 WHERE `id` = 64