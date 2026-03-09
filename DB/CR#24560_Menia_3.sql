UPDATE aims_items SET custom_field_25 = CASE 
WHEN (LEFT(custom_field_25,1) = 7) 
THEN CONCAT('3',SUBSTRING(custom_field_25,2))
ELSE
custom_field_25
END
WHERE 
areacode = '86'
AND
custom_field_3 != 'Closed';