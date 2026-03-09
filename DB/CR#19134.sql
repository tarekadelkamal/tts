ALTER TABLE `aims_Pops_Zone` ADD `pop_type` TINYINT NULL COMMENT '1=''ADSL'', 2=''FTTH''' AFTER `POPName` ;

UPDATE aims_Pops_Zone SET `pop_type`= 1

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '1', 'tagamoa khames', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '2', 'Pyramids Hills', '2', '', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '3', 'Diar Elnargess', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '4', 'Kattameya', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '5', 'Meadows', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '1', '6', 'Auto Alex', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '8', 'El Baroon', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '9', 'RAYHANA', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '10', 'Kattamia dunes', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '11', 'Moqattam', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '12', 'MADENTY', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '13', 'Orabi3', '2', '0', '0', '0', '1',  NULL , NULL );

INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId` ,`POPName` ,`pop_type` ,`SDM` ,`FCC` ,`fcc_migrate` ,`status` ,`created` ,`modified` )
VALUES (NULL , '2', '14', 'MAADI2', '2', '0', '0', '0', '1',  NULL , NULL );
 