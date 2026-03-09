ALTER TABLE  `aims_Pops_Zone` ADD  `SDM` ENUM(  '0',  '1' ) NOT NULL ;
ALTER TABLE  `aims_Pops_Zone` ADD INDEX (  `POPId` );
UPDATE `aims_Pops_Zone` SET SDM='1' WHERE (`Zone`='13' AND Zone='14');

TRUNCATE  aims_Zones;

INSERT INTO `aims_Zones` (`Id`, `zone`) VALUES
(1, 'Alex'),
(2, 'Cairo'),
(3, 'Daqahlia'),
(4, 'Upper Egypt'),
(5, 'Governorates');


CREATE TABLE IF NOT EXISTS `aims_reports_schedule` (
  `id` int(11) NOT NULL,
  `report_id` int(11) NOT NULL,
  `zone_id` int(11) NOT NULL,
  `report_name` varchar(50) NOT NULL,
  `last_update` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;



INSERT INTO `aims_reports_schedule` (`id`, `report_id`, `zone_id`, `report_name`, `last_update`) VALUES
(1, 4, 1, 'IU-Alex', ''),
(2, 4, 2, 'IU-Cairo', ''),
(3, 4, 3, 'IU-Daqahlia', ''),
(4, 4, 4, 'IU-Upper Egypt', ''),
(5, 4, 5, 'IU-Governorates', ''),
(6, 4014, 1, 'TE-Alex', ''),
(7, 4014, 2, 'TE-Cairo', ''),
(8, 4014, 3, 'TE-Daqahlia', ''),
(9, 4014, 4, 'TE-Upper Egypt', ''),
(10, 4014, 5, 'TE-Governorates', ''),
(11, 6214, 1, 'SDM-Alex', ''),
(12, 6214, 2, 'SDM-Cairo', ''),
(13, 5, 1, 'Visit-Alex', ''),
(14, 5, 2, 'Visit-Cairo', ''),
(15, 5, 3, 'Visit-Daqahlia', ''),
(16, 5, 4, 'Visit-Upper Egypt', ''),
(17, 5, 5, 'Visit-Governorates', '');