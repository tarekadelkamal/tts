DELETE FROM `aims_item_group_transfare` WHERE YEAR(FROM_UNIXTIME(transfareDate)) <= '2015' ;
DELETE FROM `aims_item_group_transfare` WHERE YEAR(FROM_UNIXTIME(transfareDate)) <= '2016';
DELETE FROM `aims_item_group_transfare` WHERE YEAR(FROM_UNIXTIME(transfareDate)) <= '2017';
DELETE FROM `aims_item_group_transfare` WHERE YEAR(FROM_UNIXTIME(transfareDate)) <= '2018';

DELETE FROM `transfer_ticket_date` WHERE YEAR(FROM_UNIXTIME(created_at)) <= '2015';
DELETE FROM `transfer_ticket_date` WHERE YEAR(FROM_UNIXTIME(created_at)) <= '2016';
DELETE FROM `transfer_ticket_date` WHERE YEAR(FROM_UNIXTIME(created_at)) <= '2017';
DELETE FROM `transfer_ticket_date` WHERE YEAR(FROM_UNIXTIME(created_at)) <= '2018';

DELETE FROM `aims_item_attachments` WHERE YEAR(FROM_UNIXTIME(create_date)) <= '2016';
DELETE FROM `aims_item_attachments` WHERE YEAR(FROM_UNIXTIME(create_date)) <= '2017';
DELETE FROM `aims_item_attachments` WHERE YEAR(FROM_UNIXTIME(create_date)) <= '2015';
DELETE FROM `aims_item_attachments` WHERE YEAR(FROM_UNIXTIME(create_date)) <= '2018';


