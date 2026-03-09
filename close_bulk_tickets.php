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

/** Include path **/
set_include_path(get_include_path() . PATH_SEPARATOR . 'PHPExcelClasses/');
	
/** PHPExcel_IOFactory */
include 'PHPExcel/IOFactory.php';
$inputFileName = './writeable/itemAttachments/newattach/CloseTickets.xls';
// using IOFactory to identify the format; 
$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
$sheetData = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
if ( count($sheetData) <= 15 && is_numeric($sheetData[2]['A']))
{
	for ($i=2; $i <= count($sheetData); $i++)
	{
		
		$item_id = $sheetData[$i]['A'];
		// Check if this ADSL have any Non closed ticket then update it with the following criteria 
		$ticket_data = check_ticket_exist($item_id);
		if ($ticket_data === FALSE)
		{
			echo "</br> Ticket No : ".$item_id. " Not exist or already closed or not Pending Fixing TE problem";
		}
		else
		{	
			$condition = "WHERE item_id='$itemID'";
			$SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
			$log_item_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
			$log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
			$log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
			$log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
			$columnArray['id'] =NULL ;
		    $columnArray['item_id'] = $item_id;
		    $columnArray['create_date'] = time();
		    $columnArray['item_identifier'] = '1';
			$columnArray['log_item_sequence'] = $log_item_seq +1;
		    $columnArray['role_id'] = '0';
			$columnArray['log_text'] ='Closed by Admin';
			$columnArray['log_status_sequence'] = $log_status_seq +1;
			$columnArray['status_text'] = 'Closed';
			$columnArray['log_supporter_sequence'] = $log_supporter_seq;
			$columnArray['log_priority_sequence'] = $log_priority_seq;
			$columnArray['log_supportgroup_sequence'] = $SequenceID;
		    $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray, $condition);
		    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		
			$sqlBusinessUpdate = "UPDATE `aims_items` SET `core_log_updated` = '".time()."',`custom_field_3` = 'Closed', `custom_field_48` = '' WHERE `item_id` ='".$item_id."'";
			DB::query($sqlBusinessUpdate, DSN, OOZ_SET_SHOW_SQL);
			echo "</br> Ticket No : ".$item_id. "  successfully closed";
		}
		
	 }
 }
		


function lastID($tableName, $columnName, $condition = '')
{
	$sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}

function check_ticket_exist($item_id)
{
	$query = 'SELECT item_id FROM '.OOZ_SET_TABLE_PREFIX. "items WHERE custom_field_3 != 'Closed' AND item_id = $item_id LIMIT 1";//die($query);
	$result=mysql_query($query);
	if (mysql_num_rows($result) > 0) 
	{
		return TRUE;
	}
	else
	{
		return FALSE;
	}  
}

?>
