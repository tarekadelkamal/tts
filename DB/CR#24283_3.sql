UPDATE aims_items SET custom_field_25 = CASE 
WHEN (LEFT(custom_field_25,1) = 7 OR LEFT(custom_field_25,1) = 6) 
THEN CONCAT('2',SUBSTRING(custom_field_25,2))
ELSE
custom_field_25
END
WHERE 
(areacode = '92' OR areacode = '84') 
AND
custom_field_3 != 'Closed';