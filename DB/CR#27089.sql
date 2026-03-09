UPDATE `menus` SET `action`='static_pages/adminstration', `type`='1' WHERE (`id`='5') LIMIT 1;

CREATE TABLE `create_post_parameters` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `account_number` INT UNSIGNED NOT NULL,
  `post_parameter` TEXT NULL,
  `created_at` INT UNSIGNED NULL,
  PRIMARY KEY (`id`),
  INDEX `account_number` (`account_number` ASC))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`, `created_at`) VALUES ('3932', '69', '1', '0');
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`, `created_at`) VALUES ('3932', '67', '1', '0');
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`, `created_at`) VALUES ('3932', '70', '1', '0');
INSERT INTO `permissions` (`user_id`, `module_rule_id`, `active`, `created_at`) VALUES ('3932', '72', '1', '0');


--Start queries V2
INSERT INTO `modules` (`id`, `name`, `slug`, `description`, `menu`, `enabled`) VALUES ('9', 'adminstration', 'adminstration', 'adminstration', 'adminstration', '1');

INSERT INTO `modules_rules` (`module_id`, `rule_name`, `rule_slug`, `menu_id`, `action_name`, `template`, `sort`, `type`, `active`) VALUES ('9', 'adminstration', '', '5', 'static_pages/adminstration', '', '100', '1', '0');

UPDATE `menus` SET `action`='static_pages/adminstration', `type`='1' WHERE `id`='5';
UPDATE `menus` SET `action`='quick_launch', `type`='1' WHERE `id`='1';

--End queries V2



