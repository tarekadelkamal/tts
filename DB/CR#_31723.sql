SELECT 
    *
FROM
    custom_field_group_results
WHERE
    `name` = 'custom_field_54'
        AND `name` = 'custom_field_28'
        AND active = '1'
        group by report_parameter_id
        ;