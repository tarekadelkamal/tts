CREATE TABLE `search_groups_logs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_name` VARCHAR(255) NULL,
  `tickets_count` INT(15) NULL,
  `search_criteria` TEXT NULL,
  `created_at` INT(15) NULL,
  PRIMARY KEY (`id`));
