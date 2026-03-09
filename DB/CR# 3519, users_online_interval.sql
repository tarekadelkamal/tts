CREATE TABLE  `users_online_intervals`(
`userID` INT( 11 ) NOT NULL ,
`online` VARCHAR( 50 ) NOT NULL ,
`offline` VARCHAR( 50 ) NOT NULL
) ENGINE = INNODB;

ALTER TABLE  `users_online_intervals` ADD  `groupID` INT( 11 ) NOT NULL ;