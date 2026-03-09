CREATE TABLE `integration_source_user_action` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `integration_source` VARCHAR(50) NOT NULL,
  `user_action` INT NOT NULL,
  PRIMARY KEY (`id`)
  
  );
INSERT INTO `integration_source_user_action`
(`id`,
`integration_source`,
`user_action`)
VALUES
(1,'IVR','20660'),(2,'Customer360 - IU','17201'),(3,'all','20660');
