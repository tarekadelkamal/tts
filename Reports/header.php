<?PHP
set_time_limit(300);
ob_clean(); 
$settings = parse_ini_file('../configuration/server_settings.php');
foreach($settings as $key => $value)
{
 define($key, $value);
}
$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
mysql_select_db(OOZ_SET_DATABASE_NAME);
(empty($joins)) ? $joins = '' : '';
(empty($group)) ? $group = '' : '';
(empty($columns)) ? $columns = '' : '';
$sql="SELECT items.item_id".$columns.",items.custom_field_54 as SecondaryMobile, custom_field_2 AS priority,
custom_field_3 AS STATUS , custom_field_22 AS accNumber,
custom_field_41 as ActivationDate,aims_IUgroup_update_count,aims_MVgroup_update_count, custom_field_25 AS dslphone,
custom_field_31 AS dslexchng, custom_field_37 AS frame,
custom_field_38 AS dslam, custom_field_39 AS card,areacode,
custom_field_40 AS port, custom_field_18 AS category,
LastTextLog.log_text AS logText
FROM aims_items AS items
Left join aims_core_log as LastTextLog on items.lastLogId=LastTextLog.id 
LEFT JOIN aims_Pops_Zone ON POPId=custom_field_8 
".$joins."
".$where."
".$group."
ORDER BY items.item_id DESC";
//REPLACE(LastTextLog.log_text,',','-') AS logText
?>