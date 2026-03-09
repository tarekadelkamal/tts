INSERT INTO `custom_field_group_results` (`active`, `report_parameter_id`, `group_security`, `custom_field_id`, `related_table`, `name`, `label`, `sort`) 
VALUES (1, 14, 428, 35, 'aims_items', 'custom_field_28', 'primary_mobile', 88),
(1, 14, 428, 60, 'aims_items', 'custom_field_54', 'secandary_mobile', 92),
(1, 15, 431, 35, 'aims_items', 'custom_field_28', 'primary_mobile', 88),
(1, 15, 431, 60, 'aims_items', 'custom_field_54', 'secandary_mobile', 92),
(1, 16, 430, 35, 'aims_items', 'custom_field_28', 'primary_mobile', 88),
(1, 16, 430, 60, 'aims_items', 'custom_field_54', 'secandary_mobile', 92);


UPDATE `custom_fields_groups` SET `active`='0' WHERE (`id`='9');
UPDATE `custom_fields_groups` SET `active`='0' WHERE (`id`='18');
UPDATE `custom_fields_groups` SET `active`='0' WHERE (`id`='27');

