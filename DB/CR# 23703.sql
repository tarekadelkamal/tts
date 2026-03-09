UPDATE aims_saved_searches
SET saved_search_sql="SELECT item_id, item_title,custom_field_3,custom_field_22,custom_field_18,create_date,user_security,creator_security,custom_field_36,item_type_id 
FROM aims_items WHERE group_security = '3'  AND custom_field_3 != 'Closed'  AND (custom_field_18='Technical visit' OR custom_field_18='VIP Technical Visit' OR custom_field_18='Installation Visit')"
WHERE search_id='9';