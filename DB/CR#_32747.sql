alter TABLE fcc_error_close_codes add column rpa_closure tinyint(1) not null default 0 ;
 
 
  

INSERT INTO  `modules_rules`(`module_id`, `rule_name`, `menu_id`, `action_name`, `template`, `type`, `active`) VALUES (9, 'Configure RPA', 5, 'tickets/RPA_closure_code/', 'AIMS Options', '1', '1');