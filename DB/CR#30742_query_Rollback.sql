SELECT
	@module_rule_id := `id`
FROM
	modules_rules
WHERE
	action_name = "assign_user/assign_tickets_statues";
Delete 
FROM
	permissions
WHERE
	module_rule_id = @module_rule_id;
DELETE FROM modules_rules where action_name = "assign_user/assign_tickets_statues";

SELECT
	@module_rule_id := `id`
FROM
	modules_rules
WHERE
	action_name = "assign_user/auto_assign_ticket_ids";

Delete 
FROM
	permissions
WHERE
	module_rule_id = @module_rule_id;
DELETE FROM modules_rules where action_name = "assign_user/auto_assign_ticket_ids";
