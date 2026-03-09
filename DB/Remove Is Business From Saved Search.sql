DELETE FROM aims_saved_searches WHERE search_id=2;
DELETE FROM aims_saved_searches WHERE search_id=3;

INSERT INTO `aims_saved_searches` (`search_id`, `user`, `search_name`, `search_description`, `saved_search_sql`, `application`) VALUES (NULL, 'All', 'Bus_Waiting For Response', 'Technical Calls_ Open', 'SELECT item_id, item_title,custom_field_3,custom_field_22,custom_field_30,custom_field_18,create_date,user_security,creator_security,custom_field_36,item_type_id,custom_field_31 FROM aims_items WHERE group_security = ''33'' AND custom_field_3 = ''Waiting for response''  order by custom_field_36 ASC', 'app_oneorzerohelpdesk_main');



INSERT INTO `aims_saved_searches` (`search_id`, `user`, `search_name`, `search_description`, `saved_search_sql`, `application`) VALUES (NULL, 'All', 'Bus_In Progress', 'Technical Calls_ Open', 'SELECT item_id, item_title,custom_field_3,custom_field_22,custom_field_30,custom_field_18,create_date,user_security,creator_security,custom_field_36,item_type_id,custom_field_31 FROM aims_items WHERE group_security = ''33'' AND custom_field_3 = ''In Progress'' order by custom_field_36 ASC', 'app_oneorzerohelpdesk_main');

