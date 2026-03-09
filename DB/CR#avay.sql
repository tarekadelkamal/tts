

/*
-- Query: SELECT * FROM `TTS 30-4-2020`.modules_rules where id =96
-- Date: 2022-07-24 16:42
*/
INSERT INTO  modules_rules (`module_id`,`rule_name`,`rule_slug`,`menu_id`,`action_name`,`template`,`sort`,`type`,`active`,`created_at`,`updated_at`,`created_by`,`updated_by`) VALUES (3,'Avaya Bulk Updates','tickets/get_avaya_bulk_status',5,'tickets/get_avaya_bulk_status','AIMS Options',136,1,1,NULL,NULL,NULL,NULL);
SET @last_id_in_table1 = LAST_INSERT_ID();

INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	30825	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	14792	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	33257	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	19040	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	22088	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	767	    , @last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	29291	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	24221	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	612	,    @last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	17632	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	42202	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	5599	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	1213	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	3989	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	35206	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	53216	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	22935	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	30556	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	1332	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	30557	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	2055	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	1780	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	17633	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	27239	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	21357	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	28980	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	36249	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	8442	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	832	    ,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	1085	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	50861	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	41773	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	32590	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	50862	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	41770	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	41771	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	45360	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	45359	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	53981	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	41772	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	53980	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	35243	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	43004	,@last_id_in_table1,1);
INSERT INTO `permissions` (`user_id`,module_rule_id,`active`) VALUES (	15088	,@last_id_in_table1,1);
		




CREATE TABLE `avaya_bulkupdate_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` varchar(45) DEFAULT NULL,
  `group_name` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT NULL,
  `created_at` int(10) DEFAULT NULL,
  `updated_at` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4;


/*
-- Query: select *  FROM `TTS 30-4-2020`.avaya_bulkupdate_data
-- Date: 2022-07-24 16:38
*/
/*
-- Query: SELECT * FROM avaya_bulkupdate_data
-- Date: 2022-09-15 17:16
*/
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (1,'428','Second Level Advanced','Open',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (3,'49','CC-Follow up','Waiting for response',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (4,'31','CC Second Level Support','In Progress',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (5,'439','SLS-IVR Automation','Waiting for customer',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (6,'422','customer 360','No answer - SMS sent',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (7,'442','SLS-Archive','Visit performed - tech problem',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (8,'444','SLS-FTTH','Visit schedule',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (9,'430','Pilot-SLS','call back',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (10,NULL,NULL,'waiting for reseller response',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (11,NULL,NULL,'Not connected',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (12,NULL,NULL,'Returned From FCC',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (13,NULL,NULL,'Pending FCC',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (14,NULL,NULL,'Major fault',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (15,NULL,NULL,'Global problem',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (16,NULL,NULL,'Re-open',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (17,NULL,NULL,'Recall 30',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (18,NULL,NULL,'Recall 2 hours',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (19,NULL,NULL,'Recall 4 hours',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (20,NULL,NULL,'Recall Tomorrow',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (21,NULL,NULL,'waiting TE replayed on mails',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (22,NULL,NULL,'Pending Schedule',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (23,NULL,NULL,'Pending Maintenance Visit',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (24,NULL,NULL,'Pending FCC Created',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (25,NULL,NULL,'Dual Visit',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (26,NULL,NULL,'Pending FCC Duplicated',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (27,NULL,NULL,'Check Frame',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (28,NULL,NULL,'Waiting for Research',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (29,NULL,NULL,'Waiting For customer confirmation',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (30,NULL,NULL,'unsuccessful visit',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (31,NULL,NULL,'Pending FCC Not Created',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (32,NULL,NULL,'Major Fault',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (33,NULL,NULL,'Waiting for IT',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (34,NULL,NULL,'FTTH-FCC Created',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (35,NULL,NULL,'FTTH-Returned From FCC',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (36,NULL,NULL,'Internal Wiring Vendor Visit',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (37,NULL,NULL,'Internal Wiring cat refused',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (38,NULL,NULL,'Internal Wiring Private',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (39,NULL,NULL,'Automation in progress',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (40,NULL,NULL,'Automation Stopped',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (41,NULL,NULL,'Automation Completed',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (42,NULL,NULL,'Transferred by SA-IVR Automation',NULL,NULL);
INSERT INTO `avaya_bulkupdate_data` (`id`,`group_id`,`group_name`,`status`,`created_at`,`updated_at`) VALUES (43,NULL,NULL,'Pending TE',NULL,NULL);
