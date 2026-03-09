ALTER TABLE  `aims_Pops_Zone` ADD  `fcc_migrate` VARCHAR( 1 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT  '0' AFTER  `FCC` ,
ADD  `status` VARCHAR( 1 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT  '1' AFTER  `fcc_migrate` ,
ADD  `created` INT NULL AFTER  `status` ,
ADD  `modified` INT NULL AFTER  `created` ;