/*disable required ematrix fields in FTTH platform*/ 
update `custom_fields_platforms` set required = ""
where (custom_field_id = 8 OR custom_field_id = 31 OR custom_field_id = 37 OR custom_field_id = 38 OR custom_field_id = 39 OR custom_field_id = 40) and platform_id = 6;