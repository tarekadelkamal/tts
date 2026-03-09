ALTER TABLE `aims_services_request_response` 
ADD COLUMN `ticket_id` INT(11) UNSIGNED NULL AFTER `id`,
DROP PRIMARY KEY,
ADD PRIMARY KEY (`id`, `ticket_id`, `services_logs_id`);ALTER TABLE `aims_services_request_response` 
ADD COLUMN `ticket_id` INT(11) UNSIGNED NULL AFTER `id`,
DROP PRIMARY KEY,
ADD PRIMARY KEY (`id`, `ticket_id`, `services_logs_id`);
