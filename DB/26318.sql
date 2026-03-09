INSERT INTO `aims_custom_field_menu_values` (`custom_field_id`, `menu_value`) VALUES ('20', 'Customer 360');

ALTER TABLE  `custom_fields_platforms` ADD  `validation_type_id` VARCHAR( 11 ) NULL AFTER  `active` ,
ADD  `defualt_value` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL AFTER  `validation_type_id` ;



ALTER TABLE  `custom_fields_platforms` ADD  `enabled` INT( 11 ) NULL AFTER  `defualt_value` ;
