CREATE TABLE `get_selt_logs` (
   `id` bigint(20) NOT NULL AUTO_INCREMENT,
   `item_id` varchar(30) DEFAULT NULL,
   `request` varchar(50) DEFAULT NULL,
   `response` varchar(50) DEFAULT NULL,
   `created_date` varchar(50) DEFAULT NULL,
   PRIMARY KEY (`id`)
 ) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8