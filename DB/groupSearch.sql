ALTER TABLE `aims_items`
	CHANGE COLUMN `custom_field_5` `custom_field_5` CHAR(5) NULL DEFAULT NULL AFTER `custom_field_4`,
	CHANGE COLUMN `custom_field_23` `custom_field_23` CHAR(5) NULL DEFAULT NULL AFTER `custom_field_22`,
	ADD INDEX `custom_field_5` (`custom_field_5`),
	ADD INDEX `custom_field_23` (`custom_field_23`);
