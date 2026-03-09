SELECT count(item_id) as Count 
FROM aims_items 
where areacode = '82' 
AND custom_field_3 != 'Closed' 
AND (LEFT(custom_field_25,1) = 5 OR LEFT(custom_field_25,1) = 7);