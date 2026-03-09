UPDATE `report_parameters` SET `active` = 0 WHERE `id`IN ('14','15','16','18','19','31','32','43','46','47');

DELETE FROM `modules_rules` WHERE `id` IN ('31','37','86','87','88','89','91','95','119','121','18');

DELETE FROM `permissions` WHERE `module_rule_id` IN ('31','37','86','87','88','89','91','95','119','121','18');

