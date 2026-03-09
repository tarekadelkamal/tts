ALTER TABLE `aims_Pops_Zone` ADD `average_sla` DOUBLE NULL AFTER `status` ,
ADD `sla` DOUBLE NULL AFTER `average_sla` ,
ADD `sla_type` TINYINT NOT NULL DEFAULT '1' AFTER `sla` ;

ALTER TABLE `aims_items` ADD INDEX ( `custom_field_31` );