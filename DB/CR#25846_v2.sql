ALTER TABLE  `aims_files` CHANGE  `modified`  `modified` int NULL

UPDATE aims_files 
SET modified = UNIX_TIMESTAMP(created) 

ALTER TABLE  `aims_files` CHANGE  `created`  `created` DATETIME NULL

UPDATE aims_files SET created = NULL

ALTER TABLE  `aims_files` CHANGE  `created`  `created` int(11)

UPDATE aims_files 
SET created = modified

UPDATE aims_files SET created = NULL

ALTER TABLE  `aims_files` CHANGE  `created`  `created` int NOT NULL