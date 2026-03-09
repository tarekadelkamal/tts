
ALTER TABLE  `aims_items` ADD  `bes_creator` VARCHAR( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL AFTER  `creator_security` ;

ALTER TABLE  `aims_items` ADD  `SRType` VARCHAR( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL;

ALTER TABLE `aims_items` ADD COLUMN `SRTypeID` INT(11) UNSIGNED NULL DEFAULT NULL;
