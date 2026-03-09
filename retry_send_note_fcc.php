<?php
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value) {
		define($key, $value);
}
require_once('oozfw/lib/ooz_render.class.php');
require_once('oozfw/abstract/ooz_mysql_wrap.class.php');
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);

// Select all tickets not send FCC note because the service is down and error codes in ('2').
//$sel_services_error_logs = array ('DISTINCT ael.item_id, ael.attempt, ael.service_id, ael.id ');
//$condition_services_error_logs = "WHERE service_id IN ('2') AND attempt < 3 and status = 0 AND services_status_code_id IN ('2')";
$sql_services_error_logs = "SELECT DISTINCT ael.item_id, ael.attempt, ael.service_id, ael.id 
							FROM aims_services_error_logs AS ael
							JOIN aims_services_text_logs AS stl ON stl.services_logs_id = ael.id
							WHERE service_id IN ('2') AND attempt < 3 and `status` = 0 AND services_status_code_id IN ('2')";

$res_services_error_logs = DB::query($sql_services_error_logs, DSN, OOZ_SET_SHOW_SQL);

if (DB::numRows($res_services_error_logs) > 0) {
		echo "The following tickets have been re-try it : </br>";
		while ($row_services_error_logs = DB::fetchArray($res_services_error_logs)) {
			// Update services_error_logs table
			$condition = "WHERE item_id = '".$row_services_error_logs['item_id']."' AND service_id IN ('2') AND attempt < 3 and status = 0 AND services_status_code_id IN ('2')";
			$columnArray['attempt'] = $row_services_error_logs['attempt'] + 1;
			$columnArray['modified'] = time();
			$columnArray['status'] = 1;
			$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'services_error_logs', $columnArray, $condition);
			$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL); 
			unset($columnArray);	
			$attempt = $row_services_error_logs['attempt'] + 1; 
			$message = get_error_text($row_services_error_logs['id']);
			// Call function send FCC note
			Render::send_FCC_note($row_services_error_logs['item_id'],$message, $attempt);		
			echo "Ticket id : ".$row_services_error_logs['item_id']." Attempts : ".$attempt;
			echo "</br>";
		}
} else {
	echo  'No tickets exist in error log table, all tickets already have been re-tried ';
	exit();
}

function get_error_text($services_logs_id) 
{
	// Select item data
	$columnArray_logs = array ('text');
	$condition_logs = " WHERE services_logs_id = '".$services_logs_id."'";
	$sql_logs = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'services_text_logs', $columnArray_logs, $condition_logs);
	$result_logs = DB::query($sql_logs, DSN, OOZ_SET_SHOW_SQL);
	$row_logs = DB::fetchArray($result_logs);
	return $row_logs['text'];
}

function lastID($tableName, $columnName, $condition = '')
{
	$sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}

?>