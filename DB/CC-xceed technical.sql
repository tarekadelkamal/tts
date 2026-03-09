INSERT INTO  `tts_new`.`aims_saved_searches` (
`search_id` ,
`user` ,
`search_name` ,
`search_description` ,
`saved_search_sql` ,
`application`
)
VALUES (
NULL ,  'All',  'CC-xceed technical',  'CC-xceed technical- waiting for response', 'SELECT item_id, item_title, create_date, item_type_id, creator_security, user_security, custom_field_3 FROM aims_items WHERE group_security = ''405'' AND custom_field_3 = ''waiting for response'' order by item_id', 'app_oneorzerohelpdesk_main'
);
