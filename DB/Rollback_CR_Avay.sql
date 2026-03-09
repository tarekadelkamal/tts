select * from  modules_rules  order by id desc limit 1;
SET @last_id_in_table1 = LAST_INSERT_ID();

delete from  permissions where module_rule_id =@last_id_in_table1;
