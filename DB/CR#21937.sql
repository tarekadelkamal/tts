/*adding new active column*/
ALTER TABLE `aims_groups` 
ADD COLUMN `active` MEDIUMINT NULL DEFAULT 1 AFTER `maxTickets`;

/*deactivate group number (29) Mansoura MCU Field Support*/
UPDATE aims_groups set active='0' WHERE group_id='29'; 