
-- ----------------------------
-- Table structure for bes_mapping_sr_type
-- ----------------------------
DROP TABLE IF EXISTS `bes_mapping_sr_type`;
CREATE TABLE `bes_mapping_sr_type` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `creator_group` varchar(45) DEFAULT NULL,
  `supporter_group` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT NULL,
  `problem` varchar(45) DEFAULT NULL,
  `active` tinyint(4) DEFAULT NULL,
  `created_at` int(11) unsigned DEFAULT NULL,
  `created_by` mediumint(9) unsigned DEFAULT NULL,
  `updated_at` int(11) unsigned DEFAULT NULL,
  `updated_by` mediumint(9) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;
