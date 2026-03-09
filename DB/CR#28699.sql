ALTER TABLE `aims_services_request_response` 
ADD COLUMN `item_id` INT(11) NULL DEFAULT '0' AFTER `id`,
ADD COLUMN `service_id` INT(3) NULL DEFAULT '0' AFTER `item_id`,
ADD INDEX `item_id` (`item_id` ASC),
ADD INDEX `created` (`created` ASC);
