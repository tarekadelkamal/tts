ALTER TABLE `custom_field_group_results`
ADD COLUMN `user_id` VARCHAR(200) NULL DEFAULT NULL AFTER `report_parameter_id`;

