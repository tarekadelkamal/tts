-- from 1-9-2017 to 31-12-2017 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1504216800' AND '1514757600'
-- from 1-6-2017 to 1-9-2017 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1496268000' AND '1504216800'
-- from 1-3-2017 to 1-6-2017 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1488319200' AND '1496268000'

-- from 1-1-2017 to 1-3-2017 
DELETE `tickets`
      FROM `aims_items` as `tickets`
     WHERE `tickets`.`create_date`    between   '1483221600' AND '1488319200'
