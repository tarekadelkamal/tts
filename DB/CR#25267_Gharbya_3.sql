UPDATE aims_items SET custom_field_25 = CASE 
WHEN (LEFT(custom_field_25,1) = '5') 
THEN CONCAT('4',SUBSTRING(custom_field_25,2))
ELSE
custom_field_25
END
WHERE 
areacode = '40'
AND
custom_field_3 != 'Closed';