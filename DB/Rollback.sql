ALTER TABLE fcc_error_close_codes
DROP COLUMN rpa_closure;
    
DELETE FROM  `modules_rules` WHERE `rule_name` = 'Configure RPA';