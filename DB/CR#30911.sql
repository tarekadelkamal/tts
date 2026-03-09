UPDATE `report_parameters` SET `active` = 0 WHERE `id`IN ('2','3','4','5','6','7','8','9','13','21');

DELETE FROM `modules_rules` WHERE `id` IN ('21','22','23','24','25','26','27','29','66','83');

DELETE FROM `permissions` WHERE `module_rule_id` IN ('21','22','23','24','25','26','27','29','66','83'); 