SELECT item_id, custom_field_25 
FROM aims_items 
where areacode = '50' 
AND custom_field_3 != 'Closed' 
AND (LEFT(custom_field_25,1) = '6' OR LEFT(custom_field_25,1) = '7');