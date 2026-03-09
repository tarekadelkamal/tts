ALTER TABLE  `aims_users` ADD  `online` TINYINT( 2 ) NOT NULL DEFAULT  '0',
ADD  `assignCounter` INT( 255 ) NOT NULL DEFAULT  '0',
ADD  `TeamLeader` TINYINT( 2 ) NOT NULL DEFAULT  '0';

update aims_users set `assignCounter`=(select count(item_id) from  aims_items where aims_items.user_security=aims_users.`user_id` and custom_field_3!='Closed' and custom_field_3!='Unassigned' and custom_field_3!='undefined' );

ALTER TABLE  `aims_groups` ADD  `automaticAssign` TINYINT( 2 ) NOT NULL DEFAULT  '0';
