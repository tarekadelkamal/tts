CREATE TABLE IF NOT EXISTS `aims_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `aims_services`
--

INSERT INTO `aims_services` (`id`, `name`) VALUES
(1, 'getSELTTestResultAsync'),
(2, 'updateFCCTicketNote'),
(3, 'createFCCTicket'),
(4, 'closeFCCTicket');

---
CREATE TABLE IF NOT EXISTS `aims_services_error_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(11) NOT NULL,
  `service_request_id` int(11) DEFAULT NULL,
  `item_id` int(11) NOT NULL,
  `return_id` varchar(30) NOT NULL,
  `services_status_code_id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '0 = error not fixed, 1 = error fixed',
  `attempt` int(3) NOT NULL DEFAULT '0',
  `created` int(11) NOT NULL,
  `modified` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--

CREATE TABLE IF NOT EXISTS `aims_services_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(3) NOT NULL,
  `service_request_id` int(11) DEFAULT NULL,
  `item_id` int(11) NOT NULL,
  `return_id` varchar(30) CHARACTER SET utf8 NOT NULL,
  `services_status_code_id` int(3) DEFAULT NULL COMMENT 'Result code',
  `created` int(11) NOT NULL,
  `modified` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;
----

