ALTER TABLE  `report_parameters` ADD  `name` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL AFTER  `id` ,
ADD  `url` VARCHAR( 500 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL AFTER  `name` ,
ADD  `type` INT NULL AFTER  `url` ;