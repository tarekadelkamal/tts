ALTER TABLE `aims_closing_reason` ADD `closing_reason_type` VARCHAR( 2 ) NOT NULL DEFAULT '1' COMMENT '1=specific ,2=general' AFTER `closingReason` ;

INSERT INTO `aims_closing_reason` (
`id` ,
`platform` ,
`problem` ,
`closingReason` ,
`closing_reason_type` ,
`status` 
)
VALUES (
'633', 'ADSL', '', 'Closed due to customer unreachability', '2', 'Closed'
), (
'634', 'ADSL', '', 'Solved and closed due to customer unreachability', '2', 'Closed'
);
