INSERT INTO `aims_groups` (
`group_id` ,
`group_name` ,
`description` ,
`role` ,
`sendSMS` ,
`automaticAssign` ,
`maxTickets` ,
`active`
)
VALUES (
'445', 'CC Resolution Team', 'CC Resolution Team', '3', 'no', '0', '', '1'
); 


INSERT INTO `report_parameters` (
	`id`,
	`name`,
	`url`,
	`type`,
	`report_id`,
	`group_id`,
	`status`,
	`SDM`,
	`FCC`,
	`template_id`,
	`privilege_all`,
	`active`,
	`created_at`,
	`created_by`,
	`updated_at`,
	`updated_by`
)
VALUES
	(
		'49',
		'BulkUpdate CC Resolution Team',
		'searches/index/49',
		'1',
		NULL,
		'49',
		NULL,
		NULL,
		NULL,
		'{\"0\": \"2\"}',
		NULL,
		'0',
		NULL,
		NULL,
		NULL,
		NULL
	);



INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '4', '49', '445', NULL, '0', '1', '4');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '7', '49', '445', NULL, '0', '1', '28');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '11', '49', '445', NULL, '0', '1', '32');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '12', '49', '445', NULL, '0', '1', '8');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '17', '49', '445', NULL, '0', '1', '24');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '25', '49', '445', NULL, '0', '1', '20');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '26', '49', '445', NULL, '1', '1', '12');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '38', '49', '445', NULL, '0', '1', '49');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641988629', '1', '2', '75', '49', '445', NULL, '0', '1', '33');
INSERT INTO custom_fields_groups (`created_by`, `created_at`, `active`, `form_type`, `custom_field_id`, `report_parameter_id`, `group_id`, `platform`, `validation_type_id`, `enabled`, `sort`) VALUES ('5595', '1641990356', '1', '2', '71', '49', '445', NULL, '0', '1', '7');
