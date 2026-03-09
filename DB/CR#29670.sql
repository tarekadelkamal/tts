insert into  custom_fields_platforms
 (custom_field_id,platform_id,custom_fields_platforms.order,required ,readonly ,display,
custom_fields_platforms.active ,group_id)
  (SELECT custom_field_id,platform_id,custom_fields_platforms.order,required ,readonly ,display,
custom_fields_platforms.active,443  FROM custom_fields_platforms where group_id=31);


insert into group_statuses (platform,group_id,group_statuses.status,problem) 
(select platform,443,group_statuses.status,problem 
  FROM  group_statuses where group_id=31);
  
  
  
  SET SQL_SAFE_UPDATES = 0;
update aims_group_members  set groups=concat(groups,'443}-{') 
 where groups like '%31%'
  
  
  
  



