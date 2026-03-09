-- ----------------------------
-- Table structure for auto_assign_logs
-- ----------------------------
DROP TABLE IF EXISTS `auto_assign_logs`;
CREATE TABLE `auto_assign_logs`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `user_action` int(11) NOT NULL,
  `old_no_tickets` int(11) NULL DEFAULT NULL,
  `tickets_no` int(11) NULL DEFAULT NULL,
  `assigned_tickets` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `create_at` int(50) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id`(`id`, `userid`, `create_at`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 66 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

SET FOREIGN_KEY_CHECKS = 1;

DELETE FROM modules_rules where action_name = "assign_user/index";
Insert into modules_rules (module_id, rule_name, rule_slug, menu_id, action_name, template, sort, type, active, created_at, updated_at, created_by, updated_by)
 Values ('5', 'Auto Assign Tickets', NULL, '1', 'assign_user/index', 'Report Options', NULL, '1', '1', NULL, NULL, NULL, NULL);

SET @last_id_in_table1 = LAST_INSERT_ID();

INSERT INTO permissions (user_id,module_rule_id,active) VALUES(30825,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(14792,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(19040,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1284,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(22088,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(767,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(29291,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(43186,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(24221,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(612,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(17632,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(5599,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1213,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(3989,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(35206,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(53216,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(22935,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(30556,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1332,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(30557,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1909,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(2055,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1780,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(17633,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(27239,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(3343,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(21357,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(28980,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(888,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(14650,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(8442,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(14253,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(832,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1085,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(2653,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(32287,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(50861,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(41773,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(32590,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(50862,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(41770,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(41771,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(45360,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(45359,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(53981,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(41772,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(53980,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(35243,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(43004,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(15088,@last_id_in_table1,1);

DELETE FROM modules_rules where action_name = "assign_user/auto_assign_ticket_ids";

Insert into modules_rules (module_id, rule_name, rule_slug, menu_id, action_name, template, sort, type, active, created_at, updated_at, created_by, updated_by)
 Values ('5', 'Assign Tickets By IDS', NULL, '1', 'assign_user/auto_assign_ticket_ids', 'Report Options', NULL, '1', '1', NULL, NULL, NULL, NULL);
SET @last_id_in_table1 = LAST_INSERT_ID();

INSERT INTO permissions (user_id,module_rule_id,active) VALUES(30825,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(14792,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(19040,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1284,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(22088,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(767,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(29291,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(43186,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(24221,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(612,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(17632,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(5599,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1213,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(3989,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(35206,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(53216,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(22935,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(30556,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1332,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(30557,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1909,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(2055,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1780,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(17633,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(27239,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(3343,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(21357,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(28980,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(888,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(14650,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(8442,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(14253,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(832,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(1085,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(2653,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(32287,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(50861,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(41773,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(32590,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(50862,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(41770,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(41771,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(45360,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(45359,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(53981,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(41772,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(53980,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(35243,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(43004,@last_id_in_table1,1);
INSERT INTO permissions (user_id,module_rule_id,active) VALUES(15088,@last_id_in_table1,1);
