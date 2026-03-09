
DELETE `tickets`, `logs`
      FROM `aims_items` as `tickets`
      JOIN `aims_core_log` as `logs` ON `logs`.`item_id` = `tickets`.`item_id`
     WHERE `tickets`.`create_date` <  '1546293600'
       AND `tickets`.`custom_field_3` = 'Closed'