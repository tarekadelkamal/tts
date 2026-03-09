CREATE TABLE IF NOT EXISTS `SimbaADSL` (
  `customerid` varchar(20) default NULL,
  `name` varchar(150) default NULL,
  `description` varchar(255) default NULL,
  `address` varchar(255) default NULL,
  `homephone` varchar(20) default NULL,
  `workphone` varchar(20) default NULL,
  `mobile1` varchar(20) default NULL,
  `mobile2` varchar(20) default NULL,
  `fax` varchar(20) default NULL,
  `dslphone` varchar(20) default NULL,
  `areacode` varchar(2) default NULL,
  `phonenumber` varchar(20) default NULL,
  `lineowner` varchar(50) default NULL,
  `adslexchangeid` varchar(20) default NULL,
  `emailusername` varchar(50) default NULL,
  `model` varchar(50) default NULL,
  `hostingpackage` varchar(50) default NULL,
  `limited` varchar(50) default NULL,
  `khadamaty` varchar(50) default NULL,
  `speedname` varchar(50) default NULL,
  `segmentation_category` varchar(50) default NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

CREATE TABLE `simbaFTTH` (
	`customerid` VARCHAR(20) NULL DEFAULT NULL,
	`name` VARCHAR(50) NULL DEFAULT NULL,
	`description` VARCHAR(255) NULL DEFAULT NULL,
	`address` VARCHAR(50) NULL DEFAULT NULL,
	`homephone` VARCHAR(20) NULL DEFAULT NULL,
	`workphone` VARCHAR(20) NULL DEFAULT NULL,
	`mobile1` VARCHAR(20) NULL DEFAULT NULL,
	`mobile2` VARCHAR(20) NULL DEFAULT NULL,
	`fax` VARCHAR(20) NULL DEFAULT NULL,
	`ftthphone` VARCHAR(20) NULL DEFAULT NULL,
	`areacode` VARCHAR(3) NULL DEFAULT NULL,
	`phonenumber` VARCHAR(20) NULL DEFAULT NULL,
	`lineowner` VARCHAR(50) NULL DEFAULT NULL,
	`ftthexchangeid` VARCHAR(5) NULL DEFAULT NULL,
	`ftthexchange` VARCHAR(20) NULL DEFAULT NULL,
	`speed` VARCHAR(20) NULL DEFAULT NULL,
	`ftthinstallationbuildingnumber` VARCHAR(20) NULL DEFAULT NULL,
	`ftthcompoundid` VARCHAR(20) NULL DEFAULT NULL,
	`compoundname` VARCHAR(50) NULL DEFAULT NULL
)
COLLATE='latin1_swedish_ci'
ENGINE=MyISAM;


