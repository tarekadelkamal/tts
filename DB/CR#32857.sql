SELECT
	item_id AS "ticket number",
	custom_field_18 AS "problem type",
	custom_field_25 AS "service number",
	areacode,
	custom_field_3 AS "current status",
	custom_field_22 "line ID" 
FROM
	aims_items 
WHERE
	group_security = 49 
	AND custom_field_3 IN ( "In Progress", "RPA Retry" ) 
	AND close_code_id = ?