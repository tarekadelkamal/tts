ALTER TABLE `transfer_ticket_date` 
ADD COLUMN `newArcFlag` enum('0','1') CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '0' AFTER `flag`;

UPDATE `transfer_ticket_date` SET `newArcFlag` = '1' ;
 
INSERT INTO `aims_services`(`id`, `name`, `app_name`) VALUES (14, 'fcc_134', 'FCC');