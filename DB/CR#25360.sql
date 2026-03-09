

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
INSERT INTO `services_status_code` VALUES ('13', '2', '26', 'TE Technical Inspection', UNIX_TIMESTAMP(CURRENT_TIMESTAMP), null);
