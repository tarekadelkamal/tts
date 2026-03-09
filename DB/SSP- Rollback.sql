ALTER TABLE aims_item_attachments DROP `type`;
DROP TABLE `aims_item_comments`;
DELETE FROM `aims_closing_reason` WHERE `status`='Waiting for customer';
ALTER TABLE `aims_closing_reason` DROP `status`;