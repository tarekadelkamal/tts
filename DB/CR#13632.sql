ALTER TABLE `aims_users` ADD `created_by` INT NULL AFTER `assignedGroup` ,
ADD `modified_by` INT NULL AFTER `created_by` ,
ADD `created` INT NULL AFTER `modified_by` ,
ADD `modified` INT NULL AFTER `created` ;