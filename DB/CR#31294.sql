CREATE TABLE `display_mobile_logs` (
  `id`  INT(11) NOT NULL AUTO_INCREMENT,
  `user_name` VARCHAR(45) NULL,
  `item_id` INT(15) NULL,
  `account_number` INT(15) NULL,
  `created_at` INT(15) NULL,
  PRIMARY KEY (`id`)
  );


INSERT INTO `modules_rules` (`module_id`,`rule_name`,`rule_slug`,`menu_id`,`action_name`,`template`,`sort`,`type`,`active`) VALUES
 (5,'Display Moblie Logs',NULL,5,'logs/ExtractLog/mobile_logs','AIMS Options',261,1,1);
