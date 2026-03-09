SELECT 
    custom_field_22 'Account Number',
    from_unixtime(custom_field_7) 'transfer_date',
    `custom_field_25` `DSL`,
    areacode 'Area Code',
    `custom_field_31` `Exchange`,
     `custom_field_3` `Status`,
    `custom_field_37` `Frame`,
    `custom_field_38` `Dslam`,
    `custom_field_39` `Card`,
    `custom_field_40` `Port`,
    `custom_field_18` `Category`,
    `items`.`item_id` `Ticket`,
    `items`.`aims_IUgroup_update_count`'IU Count',
    custom_field_41 'Activation Date',
    custom_field_19 'platform',
    `custom_field_2` `Priority`,
    `custom_field_43` `Last Mile`,
    `aims_Pops_Zone`.`FCC`,
    `aims_Pops_Zone`.`universal`,
    max(`services`.`return_id`) `FCC ID`
FROM
    `aims_items` `items`
     
        LEFT JOIN
    `aims_Pops_Zone` ON `POPId` = `custom_field_8`
       LEFT  JOIN
    `aims_services_items` `services` ON `items`.`item_id` = `services`.`item_id`
        AND `services`.`service_id` = 3
     
WHERE
    `items`.`group_security` = '20'
        AND `items`.`custom_field_3` != 'Closed'
GROUP BY `items`.`item_id`  ;
 
