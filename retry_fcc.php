<?php  
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

//call library 
define('OOZ_SET_THEME', 'oneorzero');
define('OOZ_SET_ITEMS_PAGE', '100'); 
define('OOZ_SET_INSTALL_PATH', '/var/www/html/TTS/');
define('OOZ_SET_FRAMEWORK_PATH', OOZ_SET_INSTALL_PATH . 'oozfw');

$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value) {
		define($key, $value);
}
//require_once('oozfw/lib/ooz_render.class.php');
//require_once('oozfw/abstract/ooz_mysql_wrap.class.php');
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);

$_GET['option'] = 'bulk_create_tickets';
require_once('controllers/item_management_manage.php');
// Select all tickets not created on FCC because the service is down and error codes in ('2', '3150', '3151', '3701').
$sel_services_error_logs = array ('DISTINCT item_id, attempt');
$condition_services_error_logs = "WHERE service_id = 3 AND attempt < 3 and status = 0 ";
$sql_services_error_logs = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'services_error_logs', $sel_services_error_logs, $condition_services_error_logs);
$res_services_error_logs = DB::query($sql_services_error_logs, DSN, OOZ_SET_SHOW_SQL);

if (DB::numRows($res_services_error_logs) > 0) {
	echo "The following tickets have been re-try it : </br>";
	while ($row_services_error_logs = DB::fetchArray($res_services_error_logs)) {
		$row_item = get_item_data($row_services_error_logs['item_id']);
		$problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
		$problem_types_fcc_inprogress = array('BLQ', 'Physical Instability', 'Wrong Card and Port');
		$ftth_problem_types_fcc = array('Data and Voice Down', 'High Attenuation', 'Customer Cable Cut', 'Wrong Card and Port');
		if ($row_item['group_security'] == '20'  AND $row_item['custom_field_19'] == 'ADSL' AND (($row_item['custom_field_3'] == 'Open' AND in_array($row_item['custom_field_18'], $problem_types_fcc_open)) OR ($row_item['custom_field_3'] == 'In Progress' AND in_array($row_item['custom_field_18'], $problem_types_fcc_inprogress)))) {
			// Update services_error_logs table
			$condition = "WHERE item_id = '".$row_services_error_logs['item_id']."' AND service_id = 3 AND attempt < 3 and status = 0 AND services_status_code_id IN ('2', '3150', '3151', '3701')";
			$columnArray['attempt'] = $row_services_error_logs['attempt'] + 1;
			$columnArray['modified'] = time();
			$columnArray['status'] = 1;
			$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'services_error_logs', $columnArray, $condition);
			$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			unset($columnArray);	
			$attempt = $row_services_error_logs['attempt'] + 1;
			// Call function create FCC ticket to create ticket on FCC
			Render::create_fcc_ticket($row_item['areacode'], $row_item['custom_field_25'], $row_services_error_logs['item_id'], $row_item['custom_field_42'], $row_item['custom_field_18'], $row_item['custom_field_37'], $row_item['POPId'], $row_item['custom_field_31'], $attempt);		
			echo "Ticket id : ".$row_services_error_logs['item_id']." Attempts : ".$attempt;
			echo "</br>";
		}
		elseif ($row_item['group_security'] == '433' AND $row_item['custom_field_19'] == 'FTTH' && in_array($row_item['custom_field_18'], $ftth_problem_types_fcc) && $row_item['custom_field_3'] == 'Open')
		{
			// Update services_error_logs table
			$condition = "WHERE item_id = '".$row_services_error_logs['item_id']."' AND service_id = 3 AND attempt < 3 and status = 0 AND services_status_code_id IN ('2', '3150', '3151', '3701')";
			$columnArray['attempt'] = $row_services_error_logs['attempt'] + 1;
			$columnArray['modified'] = time();
			$columnArray['status'] = 1;
			$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'services_error_logs', $columnArray, $condition);
			$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			unset($columnArray);	
			$attempt = $row_services_error_logs['attempt'] + 1;
			// Call function create FCC ticket to create ticket on FCC
			Render::create_fcc_ticket($row_item['areacode'], $row_item['custom_field_25'], $row_services_error_logs['item_id'], $row_item['custom_field_42'], $row_item['custom_field_18'], $row_item['custom_field_37'], $row_item['POPId'], $row_item['custom_field_31'], $attempt);		
			echo "Ticket id : ".$row_services_error_logs['item_id']." Attempts : ".$attempt;
			echo "</br>";
		}
	}
} else {
	echo  'No tickets exist in error log table, all tickets already have been re-tried ';
	exit();
}

function get_item_data($item_id) 
{
	// Select item data
	$columnArray_item = array ('areacode, custom_field_25, item_id, custom_field_42, custom_field_18, custom_field_37, custom_field_31, custom_field_50, custom_field_3, group_security, custom_field_19, custom_field_18');
	$condition_item = " WHERE item_id = '".$item_id."'";
	$sql_item = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray_item, $condition_item);
	$result_item = DB::query($sql_item, DSN, OOZ_SET_SHOW_SQL);
	$row_item = DB::fetchArray($result_item);
	$sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '".$row_item['custom_field_31']."'";
	$pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
	$row_pop_id = DB::fetchArray($pop_id_res);
	$row_item['POPId'] = $row_pop_id['POPId'];
	return $row_item;
}

/*
function lastID($tableName, $columnName, $condition = '')
{
	$sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}*/

?>