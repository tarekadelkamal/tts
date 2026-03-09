SELECT
	@module_rule_id := `id`
FROM
	modules_rules
WHERE
	action_name = "assign_user/get_and_count_user_tickets";


Delete 
FROM
	permissions
WHERE
	module_rule_id = @module_rule_id;