<?php 

/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';
/**
 * Controller specific constants
 */
define('OOZ_EVE_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_fcc_tickets_failures');
/**
 * Shows secured action options
 */
function showSettingsOptions (){
	$sql = "SELECT id, item_id, services_status_code_id, attempt
			FROM aims_services_error_logs 
			WHERE service_id = 3 AND attempt < 3 AND status = 0 AND services_status_code_id IN ('2', '3150', '3151', '3701')
			GROUP BY item_id;
			";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$tableRows .= Render::tableData('', '', '', 'tdcHeading' , '',array('Ticket ID', 'Error Message', 'Manegement'), 'row');
	while ($menuRow = DB::fetchArray($result)) {
		$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
		// Build menu and sub menu item array
		$manage='<a href="'.OOZ_EVE_BASE_URL .'&option=recreate_ticket&id='.$menuRow['id'].'&item_id='.$menuRow['item_id'].'&attempt='.$menuRow['attempt'].'" class="edit"><img src="'.OOZ_SET_IMAGE_PATH.'/icons/Write.png" border=0 width=16 hieght=16 alt="Edit" title="Edit" /></a>';
		$cellData[] = $menuRow['item_id'];
		$cellData[] = $menuRow['services_status_code_id'];
		$cellData[] = $manage.' Re-create ticket on FCC';
		$tableRows .= Render::tableData('', '', '', $class , '', $cellData, 'row');
		unset($cellData);
	}
	
	$html = '<div class="padding-all">'.Render::table('100%', '0', '2', '2', 'tcBorder', $tableRows).'</div>';
	$html .= '<div><a href="retry_fcc.php" >Re-Create all tickets failures</a></div>';
	// Show page
	define('OOZ_HEADING',"FCC Tickets Failures");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function recreate_ticket()
{
	$row_item = get_item_data($_GET['item_id']);
	$problem_types_fcc = array('Data Down', 'Data and Voice Down', 'Voice Down', 'BLQ','Physical Instability', 'Wrong Card and Port', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
	if ($row_item['group_security'] == '20' AND ($row_item['custom_field_19'] == 'ADSL' || $row_item['custom_field_19'] == 'Wi-Fi' || $row_item['custom_field_19'] == 'VDSL') AND ($row_item['custom_field_3'] == 'In Progress' OR $row_item['custom_field_3'] == 'Open') AND in_array($row_item['custom_field_18'], $problem_types_fcc)) {
		// Update services_error_logs table
		$condition = "WHERE id = '".$_GET['id']."' ";
		$columnArray['attempt'] = $_GET['attempt'] + 1;
		$columnArray['modified'] = time();
		$columnArray['status'] = 1;
		$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'services_error_logs', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		unset($columnArray);	
		$attempt = $_GET['attempt'] + 1;
		// Call function create FCC ticket to create ticket on FCC
		Render::create_fcc_ticket($row_item['areacode'], $row_item['custom_field_25'], $_GET['item_id'], $row_item['custom_field_42'], $row_item['custom_field_18'], $row_item['custom_field_37'], $row_item['POPId'], $row_item['custom_field_31'], $attempt);		
		echo "Ticket id : ".$_GET['item_id']." Attempts : ".$attempt;
		echo "</br>";
	}
	else
	{
		echo "Ticket id : ".$_GET['item_id']." It does not apply to conditions";
		echo "</br>";
	}
}

function get_item_data($item_id) 
{
	// Select item data
	$columnArray_item = array ('areacode, custom_field_25, item_id, custom_field_42, custom_field_18, custom_field_37, custom_field_31, custom_field_50, custom_field_3, group_security, custom_field_19, custom_field_18');
	$condition_item = " WHERE item_id = '".$item_id."'";
	$sql_item = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray_item, $condition_item);
	$result_item = DB::query($sql_item, DSN, OOZ_SET_SHOW_SQL);
	$row_item = DB::fetchArray($result_item);
	return $row_item;
}

function lastID($tableName, $columnName, $condition = '')
{
	$sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}


switch (@$_GET['option'])
{
	case 'recreate_ticket' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		recreate_ticket();
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showSettingsOptions();
		break;
}
?>