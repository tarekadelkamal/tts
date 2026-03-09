SELECT item_id Ticket, customer_Id CustomerID, customer_name CustomerName, 
market_segment MarketSegment, custom_field_140 TicketStatus,
acfmv.menu_value GroupName,
CASE ait.item_main_type
   when '1' then 'Technical'
	 when '0' then 'Non Technical'
	 when '3' then 'Loyalty and retention'
END as TicketType ,
ait.item_type_name TicketReason, 
au.user_name CreatorName,
FROM_UNIXTIME(create_date) CreationDate
FROM aims_cones_items AS aci
LEFT JOIN aims_item_types AS ait ON ait.item_type_id = aci.item_type_id
LEFT JOIN aims_users AS au ON au.user_id = aci.creator_security
LEFT JOIN aims_custom_field_menu_values AS acfmv ON acfmv.menu_value_id = aci.custom_field_139
WHERE custom_field_139 IN ('574', '547');