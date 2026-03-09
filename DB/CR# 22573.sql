
UPDATE `modules_rules` SET `active` = '1' WHERE `modules_rules`.`id` =9 LIMIT 1 ;

UPDATE `modules_rules` SET `active` = '1' WHERE `modules_rules`.`id` =10 LIMIT 1 ;

ALTER TABLE `itemSLA` ADD `active` TINYINT NULL DEFAULT '1' COMMENT '1 = Not loged, 0 = ''Loged''';