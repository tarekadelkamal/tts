ALTER TABLE `aims_services` 
ADD COLUMN `app_name` VARCHAR(45) NULL AFTER `type`,
ADD COLUMN `wsdl_url` VARCHAR(200) NULL AFTER `app_name`;

UPDATE `aims_services` SET `app_name`='FCC' WHERE `id`='2';
UPDATE `aims_services` SET `app_name`='FCC' WHERE `id`='3';
UPDATE `aims_services` SET `app_name`='FCC' WHERE `id`='1';
UPDATE `aims_services` SET `app_name`='FCC' WHERE `id`='4';
UPDATE `aims_services` SET `app_name`='FCC' WHERE `id`='5';
UPDATE `aims_services` SET `app_name`='FCC' WHERE `id`='6';
UPDATE `aims_services` SET `app_name`='FCC' WHERE `id`='7';
UPDATE `aims_services` SET `app_name`='IVR' WHERE `id`='8';
INSERT INTO `aims_services` (`id`, `name`, `type`, `app_name`, `wsdl_url`) VALUES ('10', 'getCustomerPortByPhone', '1', 'Matrix', 'matrix_server_ws_wsdl');
INSERT INTO `aims_services` (`id`, `name`, `type`, `app_name`, `wsdl_url`) VALUES ('11', 'getCustomerPort', '1', 'Matrix', 'matrix_server_ws_wsdl');
INSERT INTO `aims_services` (`id`, `name`, `type`, `app_name`, `wsdl_url`) VALUES ('12', 'getExchange', '1', 'Matrix', 'matrix_interface_ws_wsdl');
INSERT INTO `aims_services` (`id`, `name`, `type`, `app_name`, `wsdl_url`) VALUES ('13', 'getconfigurespeed', '1', 'Matrix', 'matrix_server_ws_wsdl');

CREATE TABLE `tts_new_20_1_2015`.`general_services_request_response` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `key_number` INT UNSIGNED NOT NULL COMMENT 'matrix app=>account_number OR phone_number,',
  `service_id` INT UNSIGNED NOT NULL COMMENT 'from aims_services',
  `service_request` TEXT NULL,
  `service_response` TEXT NULL DEFAULT NULL,
  `created_at` INT(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `key_number` (`key_number` ASC),
  INDEX `service_id` (`service_id` ASC))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

