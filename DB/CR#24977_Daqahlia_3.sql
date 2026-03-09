UPDATE aims_items SET custom_field_25 = CASE 
WHEN (LEFT(custom_field_25,1) = '6') 
THEN CONCAT('4',SUBSTRING(custom_field_25,2))
WHEN (LEFT(custom_field_25,1) = '7') 
THEN CONCAT('3',SUBSTRING(custom_field_25,2))
ELSE
custom_field_25
END
WHERE 
areacode = '50'
AND
custom_field_3 != 'Closed';