/*adding new link for ticket logs*/
INSERT INTO `modules_rules` (`module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `type`, `active`) 
VALUES ('4', 'Ticket Logs', '3', 'logs/core_log/get_all_ticket_logs', 'Item Options', '1', '0');

UPDATE `modules_rules` SET `action_name`='tickets/create_ticket', `type`='1' WHERE `id`='11';
UPDATE `modules_rules` SET `action_name`='', `type`='1' WHERE `id`='17';

update `custom_fields_platforms` set required = 'required' 
where platform_id = '6' and custom_field_id in ('31','38','39','40','37');

