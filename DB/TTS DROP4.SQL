ALTER TABLE `aims_core_log` CHANGE `id` `id` INT( 15 ) NOT NULL AUTO_INCREMENT ;
CREATE TABLE IF NOT EXISTS `aims_tickets_count` (
  `id` int(11) NOT NULL,
  `ticket_count` int(11) NOT NULL,
  `creation_date` timestamp NOT NULL default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
