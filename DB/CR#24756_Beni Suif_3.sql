UPDATE aims_items SET custom_field_25 = CASE 
WHEN (LEFT(custom_field_25,3) = 572) 
THEN CONCAT('344',SUBSTRING(custom_field_25,4))
WHEN (LEFT(custom_field_25,3) = 771) 
THEN CONCAT('331',SUBSTRING(custom_field_25,4))
WHEN (LEFT(custom_field_25,1) = 5 OR LEFT(custom_field_25,1) = 7) 
THEN CONCAT('3',SUBSTRING(custom_field_25,2))
ELSE
custom_field_25
END
WHERE 
areacode = '82'
AND
custom_field_3 != 'Closed';