<?php
session_start();
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value)
{
 define($key, $value);
}

$advancedSettings = parse_ini_file('writeable/configuration/advanced_settings.php');
foreach($advancedSettings as $key => $value)
{
 define($key, $value);
}
	
define('OOZ_SET_FRAMEWORK_PATH', OOZ_SET_INSTALL_PATH . 'oozfw'); //OneOrZero Framework Installation Path
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);

$columnArray=array('item_id');
$condition ="WHERE custom_field_3='Waiting for response' AND FROM_UNIXTIME(create_date) < '2016-01-01 00:00:00' AND group_security = '33' AND custom_field_5 = 'Yes'";
$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);

$userResult =DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
//die;
//echo $userResult;
echo '<b>List of Closed Tickets:</b><br/>';
while($TRow =DB::fetchArray($userResult))
{
	 echo 'Ticket Number: '.$TRow['item_id'];

     $columnArrayUpdate['custom_field_3'] = 'Closed';
	 $columnArrayUpdate['custom_field_48'] = 'Closed by Admin';
	 $columnArrayUpdate['core_log_updated'] = time();
     $conditionUpdate = "WHERE item_id = '".$TRow['item_id']."'";
	 $sqlUpdate = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArrayUpdate, $conditionUpdate);
	 $resultUpdate = DB::query($sqlUpdate, DSN, OOZ_SET_SHOW_SQL);
	 
	 $cor_sql = "INSERT INTO aims_core_log 
	 	(id, item_id, create_date, item_identifier, log_item_sequence, role_id, log_text, log_status_sequence, 
	 	status_text, log_supporter_sequence, log_priority_sequence, log_supportgroup_sequence) 
		VALUES('', '9271699', UNIX_TIMESTAMP(now()), '1', '', '0', 
		'Closed by Admin', '', 'Closed', '', '', '')";
	$sqlADD = mysql_query($cor_sql);

}

echo 'Done';
?>