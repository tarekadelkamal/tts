
DELETE FROM permissions WHERE user_id=16333 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=30825 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=14792 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=33257 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=19040 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=1284 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=22088 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=767 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=24221 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=17632 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=5599 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=29322 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=3989 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=35206 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=22935 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=30556 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=1332 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=2055 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=1780 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=17633 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=27239 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=3343 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=21357 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=36249 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=18001 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=50861 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=41773 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=50862 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=41770 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=41771 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=45359 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=53981 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=41772 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=53980 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=54100 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=35243 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=43004 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=15088 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=32590 AND module_rule_id = 137;
DELETE FROM permissions WHERE user_id=1085 AND module_rule_id = 137;



update report_parameters set active=0 where id =1 limit 1;
delete from modules_rules where id =137 limit 1;
