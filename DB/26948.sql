
ALTER TABLE `custom_fields_groups`
ADD COLUMN `field_type`  varchar(30) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL AFTER `active`;

CREATE TABLE `field_types` (
`id`  int NOT NULL AUTO_INCREMENT ,
`type`  varchar(30) NOT NULL ,
PRIMARY KEY (`id`)
)
;


INSERT INTO `field_types` (`type`) VALUES ('input');
INSERT INTO `field_types` (`type`) VALUES ('dropdown');
INSERT INTO `field_types` (`type`) VALUES ('textarea');
INSERT INTO `field_types` (`type`) VALUES ('hidden');
INSERT INTO `field_types` (`type`) VALUES ('checkbox');
INSERT INTO `field_types` (`type`) VALUES ('multiselect');
