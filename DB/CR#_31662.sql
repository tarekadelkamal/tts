SELECT 
    user_name AS 'Account Name',
    CONCAT(first_name, " " ,last_name) AS 'Display Name',
   if(`active` = 1, "Active", "InActive") AS 'status',
    FROM_UNIXTIME(created) AS 'Creation Date'
FROM
    aims_users;