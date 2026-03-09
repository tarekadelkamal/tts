SELECT item_id FROM `aims_items` WHERE `custom_field_3` != 'Closed' AND `areacode` = '15';

UPDATE aims_items SET custom_field_25 = CONCAT('4', custom_field_25) , areacode = '55' where areacode = '15' AND custom_field_3 != 'Closed';