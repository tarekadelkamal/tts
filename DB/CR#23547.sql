insert into modules_rules(module_id, rule_name, menu_id, action_name, template, sort, type, active)
value('4', 'Close FCC Ticket', '5', 'tickets/close_fcc_ticket', 'AIMS Options', '132', '1', '1');

/*get last id inserted for above query and change (module_rule_id) column with it */
insert into permissions(user_id, module_rule_id, active, created_at)
values('3500','72','1', '0'),
('7507','72','1', '0'),
('2437','72','1', '0'),
('280','72','1', '0'),
('957','72','1', '0'),
('4265','72','1', '0'),
('484','72','1', '0'),
('2547','72','1', '0'),
('1122','72','1', '0'),
('2175','72','1', '0'),
('2454','72','1', '0'),
('1923','72','1', '0'),
('1060','72','1', '0'),
('3334','72','1', '0'),
('281','72','1', '0'),
('3501','72','1', '0');
