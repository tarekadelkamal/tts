SELECT
	ai.item_id AS ticket_number, acl.log_text AS text
FROM
	`aims_items` ai
JOIN aims_core_log acl ON acl.item_id = ai.item_id
WHERE
	ai.group_security = '416'
AND (ai.item_title LIKE '%Change frame%' OR ai.item_title LIKE '%Please select%')
AND ai.custom_field_3 != 'Closed'
AND acl.log_text LIKE '%Title has changed from%'
AND (acl.log_text LIKE '%Change frame%' OR acl.log_text LIKE '%Please select%')
GROUP BY acl.item_id
