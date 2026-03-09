CREATE TABLE   `old_tickets` (
`item_id` BIGINT NULL
) ENGINE = INNODB ;

ALTER TABLE  `old_tickets` ADD INDEX (  `item_id` );

  