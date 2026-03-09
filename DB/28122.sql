ALTER TABLE  `bes_mapping_sr_type` ADD  `platform` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL AFTER  `id` ;
alter table bes_mapping_sr_type drop primary key;
 
ALTER TABLE bes_mapping_sr_type ADD UNIQUE gsc (id, platform);
