UPDATE aims_saved_searches 
SET saved_search_sql = 'SELECT item_id, item_title,custom_field_3,custom_field_22,custom_field_18,create_date,user_security,creator_security,custom_field_36,item_type_id 
FROM aims_items 
WHERE group_security = "18"  AND custom_field_3 != "Closed"  AND (custom_field_18="Technical visit" OR custom_field_18="Installation Visit")'
WHERE
search_id = '30';


-- ----------------------------
-- Table structure for services_status_code
-- ----------------------------
DROP TABLE IF EXISTS `services_status_code`;
CREATE TABLE `services_status_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fcc_fun` varchar(20) CHARACTER SET utf8 NOT NULL COMMENT '1:FCC Create,2:FCC Close',
  `status_code` int(11) NOT NULL,
  `message` varchar(100) CHARACTER SET utf8 NOT NULL,
  `created_at` int(11) NOT NULL,
  `modified_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of services_status_code
-- ----------------------------
INSERT INTO `services_status_code` VALUES ('1', '1', '-1', 'Not In Service', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('2', '1', '-4', 'Complain Already Closed', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('3', '1', '-5', 'City Code Not Matched with Telephone Number', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('4', '1', '6', 'Telephone Number Not Exist', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('5', '1', '-7', 'Complain Number Not Exist', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('6', '1', '-8', 'Complain Dispatched', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('7', '1', '-9', 'Close Code Not Exist', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('8', '1', '-10', 'Complain is Not Closed', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('9', '2', '-4', 'Complain already Closed', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('10', '2', '0', 'complain Closed Successfully', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('11', '2', '-7', 'Complain Number Not Exist  ', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('12', '2', '-9', 'Close Code Not Exist ', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
INSERT INTO `services_status_code` VALUES ('13', '2', '26', 'تفتيش هندسى', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);


SET FOREIGN_KEY_CHECKS=0;
-- ----------------------------
-- Table structure for TE_tickets
-- ----------------------------
DROP TABLE IF EXISTS `TE_tickets`;
CREATE TABLE `TE_tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `area_code` int(11) NOT NULL,
  `dsl_phone` int(11) NOT NULL,
  `complain_no` int(11) NOT NULL,
  `created_at` int(10) NOT NULL,
  `created_by` varchar(8) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;


insert into modules_rules(module_id, rule_name, menu_id, action_name, template, sort, type, active)
value('4', 'Search Ticket TE', '2', 'searches/search_ticket_te', 'Portal View', '50', '1', '1'); 

/*module_rule_id should be the new id for above insertion in modules_rules tale*/
INSERT INTO `permissions` (`group_id`, `module_rule_id`, `created_at`) VALUES ('20', '75', '0');
