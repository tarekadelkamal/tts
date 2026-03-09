ALTER TABLE `group_statuses`
ADD COLUMN `restricted_groups`  text NULL AFTER `active`;

UPDATE `group_statuses` 
SET 
    `restricted_groups` = '{"0":"20","1":"40","2":"416","3":"426","4":"433"}'
WHERE
    `group_id` IN (20 , 40, 416, 426, 433)
        AND `platform` = 'ADSL'
        AND `platform` = 'VDSL';
        
UPDATE `group_statuses` 
SET 
    `restricted_groups` = '{"0":"31","1":"49","2":"428","3":"430","4":"431"}'
WHERE
    `group_id` IN ( 31, 49, 428, 430, 431)
        AND `platform` = 'ADSL' AND `platform` = 'VDSL';
