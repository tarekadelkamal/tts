<?php 
$settings = parse_ini_file('configuration/server_settings.php'); 
foreach($settings as $key => $value) {
		define($key, $value);
}
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);

// Select all pops name.
$sel_pop_name = 'SELECT POPName FROM aims_Pops_Zone';
$res_pop_name = mysql_query($sel_pop_name);

if (mysql_num_rows($res_pop_name) > 0 ) {
	while ($row_pop_name = mysql_fetch_array($res_pop_name)) {
		$pop_average_sla = get_pop_average_sla($row_pop_name['POPName']);
		$update_sla_average = "UPDATE aims_Pops_Zone SET average_sla = ".$pop_average_sla." WHERE POPName = '".$row_pop_name['POPName']."'";
		echo $update_sla_average; 
		$res_sla_average = mysql_query($update_sla_average);
		echo "Exchange Name : ".$row_pop_name['POPName']." / Average SLA : ".$pop_average_sla. " Days";
		echo "</br>";
	}
} else {
	echo  'No Pops exist in pop table';
	exit();
}

function get_pop_average_sla($pop_name) 
{
	// Select pop average sla
	$sel_pop_average_sla = 'SELECT AVG(time.def_time) AS deff_time 
		FROM (
		SELECT ai.item_id, TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(MAX(aigt.transfareDate)), FROM_UNIXTIME(MAX(aigt2.transfareDate))) AS def_time 
		FROM aims_items AS ai 
		JOIN aims_item_group_transfare AS aigt ON aigt.item_id = ai.item_id 
		JOIN aims_item_group_transfare AS aigt2 ON aigt2.item_id = aigt.item_id AND aigt2.transfareDate > aigt.transfareDate 
		WHERE FROM_UNIXTIME(ai.create_date) > "2014-01-01 00:00:00" AND ai.custom_field_31 = "'.$pop_name.'" AND aigt.toGroupId = "20" 
		AND aigt2.fromGroupId = "20" AND aigt.`status` != "Pending Fixing TE problem" 
		GROUP BY ai.item_id 
		ORDER BY ai.item_id 
		DESC LIMIT 100) time
		';
	//echo $sel_pop_average_sla; die;
	$res_pop_average_sla = mysql_query($sel_pop_average_sla);
	
	$row_pop_average_sla = mysql_fetch_row($res_pop_average_sla);
	//print_r($row_pop_average_sla) ;die;
	$average_value = $row_pop_average_sla[0];
	
	$average_value = $average_value / 60 / 60 / 24;  
	
	return  $average_value;
}
