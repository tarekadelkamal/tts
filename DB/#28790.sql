CREATE TABLE `sms_logs` (
   `id` bigint(20) NOT NULL AUTO_INCREMENT,
   `item_id` varchar(30) DEFAULT NULL,
   `phone_number` varchar(30) DEFAULT NULL,
   `sms_content` text CHARACTER SET utf8,
   `user_id` varchar(50) DEFAULT NULL,
   `ip_address` varchar(50) DEFAULT NULL,
   `request` varchar(50) DEFAULT NULL,
   `response` varchar(50) DEFAULT NULL,
   `created_date` varchar(50) DEFAULT NULL,
   PRIMARY KEY (`id`)
 ) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1