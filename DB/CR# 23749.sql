INSERT INTO `report_parameters` (
`id`,
`report_id` ,
`group_id` ,
`status` ,
`SDM` ,
`FCC` ,
`active` ,
`created_at` ,
`created_by` ,
`updated_at` ,
`updated_by`
)
VALUES (
'9', '67', '426', '', NULL , NULL , '1', NULL , NULL , NULL , NULL
);

INSERT INTO `tts_new_20_1_2015`.`aims_groups` (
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
'426', 'Pro-Active Project', 'Pro-Active Project', '3', 'no', '0', '', '1'
); 