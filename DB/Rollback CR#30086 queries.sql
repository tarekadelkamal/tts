DELETE FROM `custom_fields` WHERE `id` = 76;

DELETE FROM `custom_field_group_results` WHERE `custom_field_id` = 76;

ALTER TABLE `aims_items` DROP COLUMN `ClosedByTeamLead`;

DELETE FROM `aims_custom_fields` WHERE `custom_field_id` = 85;

DELETE FROM `custom_fields_platforms` WHERE `custom_field_id` = 85;