
ALTER TABLE `aims_reports_schedule` 
CHANGE COLUMN `last_update` `last_update` VARCHAR(255) NULL ;

/*modify id column to start after max id in aims_reports_schedule table if required */
insert into `aims_reports_schedule`(id,report_id,zone_id,report_name) values
(28,6,1,'Visit-Alex-Pending'),
(29,6,2,'Visit-Cairo-Pending'),
(30,6,3,'Visit-Daqahlia-Pending'),
(31,6,4,'Visit-Upper-Egypt-Pending'),
(32,6,5,'Visit-Governorates-Pending'); 