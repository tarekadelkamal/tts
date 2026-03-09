ALTER TABLE `aims_services` ADD `type` INT( 3 ) NOT NULL DEFAULT '1' COMMENT '1 = "external", 2 = "internal"' AFTER `name` ;
INSERT INTO `aims_services` (`name`, `type`) VALUES ('updateTicketInfo', '2');


