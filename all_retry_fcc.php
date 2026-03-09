<?php
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
//call library   
define('OOZ_SET_THEME', 'oneorzero');
define('OOZ_SET_ITEMS_PAGE', '100'); 
//define('OOZ_SET_INSTALL_PATH', '/var/www/html/LTTS2/');
define('OOZ_SET_INSTALL_PATH', '/var/www/html/TTS/');
define('OOZ_SET_FRAMEWORK_PATH', OOZ_SET_INSTALL_PATH . 'oozfw');
$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value) {
		define($key, $value);
}

require_once('oozfw/lib/ooz_render.class.php');
require_once('oozfw/abstract/ooz_mysql_wrap.class.php');
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);
$_GET['option'] = 'bulk_create_tickets';
require_once('controllers/item_management_manage.php');
$migrate_pops = get_fcc_pop();

if ($migrate_pops !== false) {
        echo "There are exchanges to working on it : </br>";
	// Select all tickets not created on FCC related all FCC exchanges.
	$columnArray_item = array ('areacode, custom_field_25, item_id, custom_field_42, custom_field_18, custom_field_37, custom_field_31, custom_field_50, custom_field_3, group_security, custom_field_19, custom_field_18');
	$problem_types_fcc = array('Data Down', 'Data and Voice Down', 'Voice Down', 'BLQ','Physical Instability', 'Wrong Card and Port', 'Voice Overlapping', 'Change Frame');
	$condition_item = " WHERE group_security = '20' AND custom_field_19 = 'ADSL' AND custom_field_3 = 'Open' AND custom_field_18 IN('".implode("','",$problem_types_fcc)."') AND custom_field_31 IN('".implode("','",$migrate_pops)."')";
	$sql_item = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray_item, $condition_item);
        $result_item = DB::query($sql_item, DSN, OOZ_SET_SHOW_SQL);
	
	if (DB::numRows($result_item) > 0) {
		echo "The script has been retried to Re-create on FCC on the following tickets : </br>";
		while ($row_items = DB::fetchArray($result_item)) {
                        echo "-";
			$sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '".$row_items['custom_field_31']."'";
			$pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
			$row_pop_id = DB::fetchArray($pop_id_res);
			$row_items['POPId'] = $row_pop_id['POPId'];
                        // Call function create FCC ticket to create ticket on FCC
			Render::create_fcc_ticket($row_items['areacode'], $row_items['custom_field_25'], $row_items['item_id'], $row_items['custom_field_42'], $row_items['custom_field_18'], $row_items['custom_field_37'], $row_items['POPId'], $row_items['custom_field_31']);		
			echo "Ticket id : ".$row_items['item_id']." Exchange Name : ".$row_items['custom_field_31'];
			echo "</br>";
		}
	} else {
		echo  "No tickets still need re-create in these exchanges ('".implode("','",$migrate_pops)."'), all tickets already have been created on FCC ";
	}
	exit();
} else {
	echo  'No exchanges still need re-create tickets, all tickets already have been re-created on FCC ';
	exit();
}
// Get all FCC exchanges need to be re-create on FCC. 
function get_fcc_pop()
{
	$condition = " WHERE FCC = '1' "; 
	$sql = "SELECT POPName FROM ".OOZ_SET_TABLE_PREFIX."Pops_Zone " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) > 0) {
	    while ($rows = DB::fetchArray($result)) {
	    $migrate_pops[] = $rows['POPName'];
		}
    	return $migrate_pops;
    } else {
    	return false;
    }
}

/*function lastID($tableName, $columnName, $condition = '')
{
	$sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}*/

?>
