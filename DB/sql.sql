CREATE TABLE `transfer_ticket_date` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `fcc_id` bigint(20) unsigned NOT NULL,
  `service_id` smallint(1) unsigned NOT NULL,
  `flag` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` int(50) unsigned NOT NULL,
  `updated_at` int(50) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`,`item_id`,`fcc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1