CREATE TABLE `aims_services_request_response` (
`id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY ,
`services_logs_id` INT NOT NULL ,
`service_request` TEXT NULL ,
`service_response` TEXT NULL ,
`log_type` TINYINT NOT NULL ,
`created` INT NOT NULL
) ENGINE = INNODB CHARACTER SET utf8 COLLATE utf8_general_ci COMMENT =  'Table to save XML request and XML response for FCC web services'