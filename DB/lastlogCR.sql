ALTER TABLE  `aims_items` ADD  `lastLogId` VARCHAR( 20 ) NOT NULL DEFAULT  '0';

update aims_items set lastLogId=(select max(id) from aims_core_log where aims_core_log.item_id=aims_items.item_id and log_text!='') where custom_field_3!='closed';