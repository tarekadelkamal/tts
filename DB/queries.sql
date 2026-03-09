UPDATE `custom_fields` SET `name` = 'custom_field_7' WHERE `label` = 'Transfare Date';
UPDATE `custom_field_group_results` SET `related_table` = 'aims_items', `name` = 'custom_field_7' WHERE `custom_field_id` = 71 and active = 1 ;
UPDATE `custom_field_group_results` SET `related_table` = 'aims_item_group_transfare', `name` = 'toGroupId' WHERE custom_field_id = 74;
