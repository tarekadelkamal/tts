CREATE TABLE `bes_service_error_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` INT UNSIGNED NOT NULL COMMENT 'Called Service',
  `service_request_id` VARCHAR(45) NULL,
  `service_function_id` INT UNSIGNED NULL,
  `item_id` INT UNSIGNED NOT NULL,
  `return_id` VARCHAR(45) NOT NULL,
  `services_status_code_id` SMALLINT(5) NOT NULL,
  `message` VARCHAR(45) NULL,
  `status` SMALLINT(2) NOT NULL,
  `attempt` SMALLINT(2) UNSIGNED NULL,
  `active` SMALLINT(2) UNSIGNED NULL,
  `created_at` INT(11) UNSIGNED NULL,
  `updated_at` INT(11) UNSIGNED NULL,
  PRIMARY KEY (`id`),
  INDEX `item_id` (`item_id` ASC),
  INDEX `return_id` (`return_id` ASC))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE `bes_service_success_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` INT UNSIGNED NOT NULL COMMENT 'Called Service',
  `service_request_id` VARCHAR(45) NULL,
  `service_function_id` INT UNSIGNED NULL,
  `item_id` INT UNSIGNED NOT NULL,
  `return_id` VARCHAR(45) NOT NULL,
  `services_status_code_id` SMALLINT(5) NOT NULL,
  `message` VARCHAR(45) NULL,
  `status` SMALLINT(2) NOT NULL,
  `created_at` INT(11) UNSIGNED NULL,
  `updated_at` INT(11) UNSIGNED NULL,
  PRIMARY KEY (`id`),
  INDEX `item_id` (`item_id` ASC),
  INDEX `return_id` (`return_id` ASC))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE `bes_service_request_response` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `log_type` TINYINT(4) UNSIGNED NOT NULL COMMENT 'success or failure',
  `services_logs_id` INT(11) UNSIGNED NOT NULL,
  `item_id` INT(11) UNSIGNED NULL,
  `service_request` TEXT NULL,
  `service_response` TEXT NULL,
  `created_at` INT(11) UNSIGNED NULL,
  PRIMARY KEY (`id`),
  INDEX `services_logs_id` (`services_logs_id` ASC),
  INDEX `item_id` (`item_id` ASC))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

ALTER TABLE `bes_service_error_logs` 
CHANGE COLUMN `services_status_code_id` `services_status_code_id` SMALLINT(5) NULL ;
