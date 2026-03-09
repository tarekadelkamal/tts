


/** 2005->2010*/
DELETE from aims_core_log where create_date > '1083398652'and create_date <'1272701052';
/** 2010 ->2015*/
DELETE from aims_core_log where create_date > '1272701052'and create_date <'1430467452';
/*2015->2019*/
DELETE from aims_core_log where item_id <54871288 
