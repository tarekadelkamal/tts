-- from 1-9-2016 to 1-1-2017 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1472680800' AND '1483221600'
-- from 1-6-2016 to 1-9-2016 

DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1464732000' AND '1472680800'
-- from 1-3-2016 to 1-6-2016 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1456783200' AND '1464732000'
-- from 1-1-2016 to 1-3-2016 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1451599200' AND '1456783200'
