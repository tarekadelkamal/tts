INSERT INTO  `tts_new_20_1_2015`.`services_status_code` (
`id` ,
`fcc_fun` ,
`status_code` ,
`message` ,
`created_at` ,
`modified_at`
)
VALUES (
NULL ,  '1',  '-2',  'Duplicate from outside TEData',  NOW(), NULL
), (
NULL ,  '1',  '-3',  ' Major Fault Exist',  NOW(), NULL
), (
NULL ,  '1',  '-10',  'duplicated from TEData side',  NOW(), NULL
), (
NULL ,  '2',  '-3',  ' Major Fault Exist',  NOW(), NULL
), (
NULL ,  '2',  '-7',  'FCC_Ticket_Number Not Exist',  NOW(), NULL
), (
NULL ,  '2',  '-9',  'Close Code Not Exist',  NOW(), NULL
), (
NULL ,  '2',  '-11',  'No Value In FCC_Ticket_Number',  NOW(), NULL
), (
NULL ,  '2',  '-12',  'NO Value In Close_Code',  NOW(), NULL
);


INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 2, 'Line already stable');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 8, 'Internal wire problem solved');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 9, 'External wire problem solved');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 17, 'the customer not available ');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 23, 'Customer not Pay landline bill');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 24, 'Line out of service');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 28, 'Customer refused the visit');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 29, 'Customer side problem solved (customer phone set or wall outlet)');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 59, 'Res-plittied on new port (new port#....)');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 66, 'Global problem in voice ports');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 67, 'Global problem in data ports');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 68, 'Global problem in data & voice ports');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 74, 'Customer side problem solved (Splitter problem solved)');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 75, 'Customer side problem  (router problem)');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 81, 'Visit Performed, Line came up with Good attainable speed after we change Far3at from cabin');
INSERT INTO `services_status_code` (`fcc_fun`, `status_code`, `message`) VALUES ('3', 82, 'Visit Performed, Line came up with Good attainable speed after we change Far3at from  box');
