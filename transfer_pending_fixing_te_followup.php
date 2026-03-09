<?php
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value) {
		define($key, $value);
}
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);

require_once('oozfw/lib/ooz_render.class.php');
require_once('oozfw/abstract/ooz_mysql_wrap.class.php');

$sql_close_tickets = "SELECT item_id AS 'TicketNo', custom_field_25 AS 'ADSLNo', FROM_UNIXTIME(create_date) AS 'Date'
FROM aims_items WHERE custom_field_3 =  'Pending Fixing TE problem'
AND (custom_field_18 =  'Voice Down'OR custom_field_18 =  'Data and Voice Down') AND FROM_UNIXTIME(create_date) < '2015-06-01 00:00:00' LIMIT 500";
$res_close_tickets = DB::query($sql_close_tickets, DSN, OOZ_SET_SHOW_SQL);

if (DB::numRows($res_close_tickets) > 0) {
	echo "The following tickets have been update it : </br>";
	while ($row_close_ticket = DB::fetchArray($res_close_tickets)) {
		$ticket_id = $row_close_ticket['TicketNo'];
		checkStatus($ticket_id);		
		echo "Ticket id : ".$ticket_id." Updated successfully ";
		echo "</br>";
	}
} else {
	echo  'No tickets exist with status "Pending fixing TE" before 1-6-2016, all tickets already have been updated ';
	exit();
}

function checkStatus($itemID){
		$condition = "WHERE item_id = '" . addslashes($itemID) . "'";
	    $SequenceoflosedReas = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
	    //$columnArray['id'] = $LogID+1; 
		$columnArray['id'] = NULL;
	    $columnArray['item_id'] = $itemID;
	    $columnArray['create_date'] = time();
	    $columnArray['item_identifier'] = 1; //1 Reserved for item status update
	    $columnArray['security_id'] = $_SESSION['access_user_id'];
	    $columnArray['support_group'] = 'CC-Follow up';
	    $columnArray['role_id'] = '0';
	    $columnArray['log_item_sequence'] = $SequenceoflosedRea;
	    $columnArray['log_text'] = "Solved by IU script";
		$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
	    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	
		// Update entry in item table
		$itemColumnArray['core_log_updated'] = time();
		$itemColumnArray['custom_field_3'] = "In Progress" ;
		$itemColumnArray['group_security'] = "49" ;
		
		$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
}
