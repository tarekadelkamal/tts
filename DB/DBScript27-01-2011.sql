
CREATE TABLE `aims_item_group_transfare` (
  `id` int(11) NOT NULL auto_increment,
  `item_id` int(15) NOT NULL,
  `user_id` int(5) NOT NULL,
  `fromGroupId` int(3) NOT NULL,
  `toGroupId` int(3) NOT NULL,
  `transfareDate` varchar(255) collate utf8_unicode_ci NOT NULL,
  `status` varchar(255) collate utf8_unicode_ci NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `fromGroupId` (`fromGroupId`),
  KEY `toGroupId` (`toGroupId`),
  KEY `transfareDate` (`transfareDate`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


CREATE TABLE `aims_closing_reason` (
  `id` int(11) NOT NULL auto_increment,
  `platform` varchar(255) NOT NULL,
  `problem` varchar(255) NOT NULL,
  `closingReason` varchar(255) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;
