
CREATE TABLE IF NOT EXISTS `aims_agent_messages` (
  `id` int(11) NOT NULL auto_increment,
  `title` varchar(255) NOT NULL,
  `groups` text NOT NULL,
  `managers` text NOT NULL,
  `platforms` varchar(255) NOT NULL,
  `problems` text NOT NULL,
  `customerNumbers` text NOT NULL,
  `popNames` text NOT NULL,
  `massage` text NOT NULL,
  `messageStatus` enum('yes','no') NOT NULL default 'yes',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;