TRUNCATE TABLE SimbaADSL;

SELECT * FROM `aims_items` WHERE `custom_field_3` != 'Closed' AND `areacode` = '3';

SELECT COUNT(item_id) FROM `aims_items` WHERE `custom_field_3` != 'Closed' AND `areacode` = '3';

UPDATE aims_items SET custom_field_25 = CONCAT('2', custom_field_25) where areacode = '3' AND custom_field_3 != 'Closed';