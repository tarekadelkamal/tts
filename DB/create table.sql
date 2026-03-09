

CREATE TABLE `old_tickets` (
  `item_id` bigint(20) DEFAULT NULL,
  `date` varchar(50) DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  KEY `item_id` (`item_id`),
  KEY `active` (`active`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1