-- from 1-9-2015 to 1-1-2016 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1441058400' AND '1451599200'
-- from 1-6-2015 to 1-9-2016 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1433109600' AND '1441058400'
-- from 1-3-2015 to 1-6-2016 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1425160800' AND '1433109600'
-- from 1-1-2015 to 1-3-2016 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1420063200' AND '1425160800'
