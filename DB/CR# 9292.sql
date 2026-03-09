INSERT into aims_saved_searches (user, search_name, search_description, saved_search_sql, application)
values('All', ' Alex Technical Visits', 'Alex Technical visit',
'SELECT item_id, item_title,custom_field_3,custom_field_22,custom_field_18,create_date,user_security,creator_security,custom_field_36,item_type_id 
FROM aims_items 
WHERE group_security = "18"  AND custom_field_3 != "Closed"  AND custom_field_18="Technical visit"' , 'app_oneorzerohelpdesk_main');