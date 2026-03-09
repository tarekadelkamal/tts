-- from 1-9-2018 to 1-1-2019
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1535752800' AND '1546293600'
-- from 1-6-2018 to 1-9-2018
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1527804000' AND '1535752800'
-- from 1-3-2018 to 1-6-2018 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1519855200' AND '1527804000'
-- from 1-1-2018 to 1-3-2018 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1514757600' AND '1519855200'
        