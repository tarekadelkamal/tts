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

$migrate_pops = get_fcc_pop_migrate();
if ($migrate_pops !== false) {
	// Select all tickets not created on FCC related some exchanges.
	$columnArray_item = array ('areacode, custom_field_25, item_id, custom_field_42, custom_field_18, custom_field_37, custom_field_31, custom_field_50, custom_field_3, group_security, custom_field_19, custom_field_18');
	$problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
	$problem_types_fcc_inprogress = array('BLQ', 'Physical Instability', 'Wrong Card and Port');
	$ftth_problem_types_fcc = array('Data and Voice Down', 'High Attenuation', 'Customer Cable Cut', 'Wrong Card and Port');
	$condition_item = " WHERE (group_security = '20' AND (custom_field_19 = 'ADSL' OR custom_field_19 = 'Wi-Fi') AND ( ((custom_field_3 = 'Open' AND custom_field_18 IN('".implode("','",$problem_types_fcc_open)."')) OR (custom_field_3 = 'In Progress' AND custom_field_18 IN('".implode("','",$problem_types_fcc_inprogress)."'))) AND custom_field_31 IN('".implode("','",$migrate_pops)."') OR (group_security = '433' AND custom_field_19 = 'FTTH' AND custom_field_18 IN('".implode("','",$ftth_problem_types_fcc)."'))) AND custom_field_3 = 'Open'))";
	$sql_item = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray_item, $condition_item);
	$result_item = DB::query($sql_item, DSN, OOZ_SET_SHOW_SQL);
	
	if (DB::numRows($result_item) > 0) {
		echo "The following tickets have been migrated : </br>";
		while ($row_items = DB::fetchArray($result_item)) {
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
		echo  "No tickets still need migrate in these exchanges ('".implode("','",$migrate_pops)."'), all tickets already have been created on FCC ";
	}
	// update these exchanges to be not migrate agian after migrate all tickets.
	update_fcc_pop_migrate($migrate_pops);
	exit();
} else {
	echo  'No exchanges still need migrate tickets, all tickets already have been created on FCC ';
	exit();
}
// Get all FCC exchanges need to be migrated tickets. 
function get_fcc_pop_migrate()
{
	$condition = " WHERE FCC = '1' AND fcc_migrate = '1'"; 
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

function update_fcc_pop_migrate($migrate_pops)
{
	$condition = " WHERE FCC = '1' AND POPName IN ('".implode("','",$migrate_pops)."')"; 
	$sql = "UPDATE ".OOZ_SET_TABLE_PREFIX."Pops_Zone SET fcc_migrate = '0' ". $condition;
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
}


function lastID($tableName, $columnName, $condition = '')
{
	$sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}

?>
