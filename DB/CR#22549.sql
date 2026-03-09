INSERT INTO `aims_custom_fields`(`custom_field_id` ,`custom_field_name` ,`field_type` ,`enabled` ,`field_reference` ,`required`)
VALUES (
'62', 'SLA', 'textBox', 'Yes', '62', 'No'
);

ALTER TABLE `aims_items` ADD `custom_field_62` BIGINT UNSIGNED NULL;