CREATE TABLE `report_actions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `query_log_id` int(11) unsigned DEFAULT NULL,
  `user_action` int(11) unsigned DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `action` text,
  `created_at` bigint(255) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `query_log_id` (`query_log_id`),
  KEY `creaed_at` (`created_at`),
  KEY `user_action` (`user_action`),
  KEY `url` (`url`)
) ENGINE=InnoDB AUTO_INCREMENT=136 DEFAULT CHARSET=latin1
;


CREATE TABLE `query_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_action` int(11) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `query_string` text,
  `created_at` int(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `url` (`url`),
  KEY `user_action` (`user_action`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=283 DEFAULT CHARSET=latin1