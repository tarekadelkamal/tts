 CREATE TABLE `aims_tickets_followup` (
`id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY ,
`ticket_id` INT( 11 ) NOT NULL ,
`group_id` INT( 5 ) NOT NULL ,
`planned_date` INT( 11 ) NOT NULL ,
`actual_date` INT( 11 ) NULL ,
`age_date` INT( 11 ) NULL ,
`exceed_sla` TINYINT( 1 ) NULL,
`active` TINYINT( 1 ) NOT NULL DEFAULT '1',
`created_by` INT( 5 ) NOT NULL ,
`updated_by` INT( 5 ) NULL ,
`created_at` INT( 11 ) NOT NULL ,
`updated_at` INT( 11 ) NULL ,
INDEX ( `ticket_id` )
) ENGINE = MYISAM ;




UPDATE aims_items SET custom_field_12 = '0' WHERE custom_field_12 = 'No';
UPDATE aims_items SET custom_field_12 = '1' WHERE custom_field_12 = 'Yes';

UPDATE aims_items SET custom_field_14 = '0' WHERE custom_field_14 = 'No';
UPDATE aims_items SET custom_field_14 = '1' WHERE custom_field_14 = 'Yes';
UPDATE aims_items SET custom_field_14 = '2' WHERE custom_field_14 = 'No answer';
