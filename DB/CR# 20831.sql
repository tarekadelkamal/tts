/*CR# 20831 adding log for ticket# 9271699*/
INSERT INTO aims_core_log (id, item_id, create_date, item_identifier, log_item_sequence, role_id, log_text, log_status_sequence, status_text, log_supporter_sequence, log_priority_sequence, log_supportgroup_sequence) 
VALUES('', '9271699', UNIX_TIMESTAMP(now()), '1', '', '0', 'Closed by Admin', '', 'Closed', '', '', '');
 
 /*Close ticket*/ 
 UPDATE `aims_items` SET `core_log_updated` = UNIX_TIMESTAMP(now()),`custom_field_3` = 'Closed', `custom_field_48` = 'Closed By Admin' WHERE `item_id` = '9271699' ;