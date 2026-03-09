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
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_INSTALL_PATH . '/lib/ooz_actions.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_communications.class.php';

/**
 * action package specific constants
 */
if (!defined('OOZ_NOT_BASE_URL')) {
	define('OOZ_NOT_BASE_URL', 'index.php?controller=administration_main&subcontroller=administration_actions');
}
function showSetupAddTime($actionID = '')
{
	// Get default field values if we use this form for updating the action
	if ($actionID != '') {
		// Get action information from database
		$columnArray = array('*');
		$condition = "WHERE action_id = '" . $actionID . "'";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$fieldValues = DB::fetchArray($result);
		$action = OOZ_NOT_BASE_URL . '&option=update_action&action_package=Time_Manager&descriptor_name=AddTime&action_id=' . $actionID;
	} else {
		$action = OOZ_NOT_BASE_URL . '&option=add_action&action_package=Time_Manager&descriptor_name=AddTime';
	}
	$html = Render::startForm($action, 'POST', 'addUpdateTimeForm');
	// Create the setup form
	$actionField = startNewAction($actionID, @$fieldValues,true,true);
	// Create item list
	$columnArray = array('custom_field_id','custom_field_name');
	$condition = "WHERE field_type LIKE 'worker%'";
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray,$condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)){
		$idArray[] = $row['custom_field_id'];
		$nameArray[] = $row['custom_field_name'];
	}
	$actionField[ACT_PAK_65] = Render::menu('custom_field_id', $idArray, $nameArray, @$fieldValues['action_parameters'], 'formField').' <span class="error">* '.ACT_PAK_66.'</span>';
	$tableRows = '';
	foreach($actionField as $name => $field) {
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', '', '', '', 'tdc1', $cellData, 'row');
	}
	$html .= Render::hiddenField('action_id', @$fieldValues['action_id']);
	//Javascript field validation
	$jsFieldNameArray = "['action_name']";
	$jsTestTypeArray = "['']";
	$jsErrorMsgArray = "['']";
	$jsRequiredMsgArray = "['".ACT_PAK_36."']";
	$jsRequiredArray = "[true]";
	$javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton',$javascript);
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endFormButtons = Render::endFormButtons($buttonArray,'1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endFormButtons), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', ACT_PAK_63);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function addUpdateAddTime($actionID = '', $add = false)
{
	// Get default field values if we use this form for updating the action
	if ($add == true) {
		// Check for duplicate name
		$columnArray = array('action_name');
		$condition = "WHERE action_name = '" . $_POST['action_name'] . "'";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		if (DB::numRows($result) > 0) {
			$html = ACT_PAK_15;
			$html = Render::showResponse(ACT_PAK_15,Render::url('javascript: history.go(-1)', ACT_PAK_42, 'URL'));
			define('OOZ_HEADING', OOZ_TXT_352);
			define('OOZ_BODY', $html);
		} else {
			// Add action to database
			unset($columnArray);
			$columnArray['action_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'action_definitions', 'action_id');
			$columnArray['action_name'] = $_POST['action_name'];
			$columnArray['enabled'] = $_POST['enabled'];
			$columnArray['item_type_id'] = $_POST['item_type_id'] ;
			$columnArray['action_type']  =  'all_actions';
			$columnArray['action_parameters'] = $_POST['custom_field_id'];
			$columnArray['package_file'] = 'Time_Manager.actions.php';
			$columnArray['package_function'] = 'AddTime';
			$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray);
			DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			$html = Render::showResponse($_POST['action_name'] . ' ' . OOZ_TXT_301,Render::url(OOZ_NOT_BASE_URL . '&option=&option=show_defined_actions', ACT_PAK_21, 'URL'));
			define('OOZ_HEADING', OOZ_TXT_352);
			define('OOZ_BODY', $html);
		}
	} else {
		// Update action
		unset($columnArray);
		$columnArray['action_name'] = $_POST['action_name'];
		$columnArray['enabled'] = $_POST['enabled'];
		$columnArray['item_type_id'] = $_POST['item_type_id'] ;
		$columnArray['action_type']  =  'all_actions';
		$columnArray['action_parameters'] = $_POST['custom_field_id'];
		$columnArray['package_file'] = 'Time_Manager.actions.php';
		$columnArray['package_function'] = 'AddTime';
		$condition = "WHERE action_id ='$actionID'";
		$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$html = Render::showResponse($_POST['action_name'] . ' ' . OOZ_TXT_164, Render::url(OOZ_NOT_BASE_URL . '&option=&option=show_defined_actions', ACT_PAK_21, 'URL'));
		define('OOZ_HEADING', OOZ_TXT_352);
		define('OOZ_BODY', $html);
	}
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function executeAddTime($itemID, $dataArray, $preCondition, $triggerCondition, $actionParameters, $actionData, $actionType = '', $requestingAction = '')
{
	if (!empty($dataArray['worker_field_'.$actionParameters])){
	$columnArray['time_entry_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'ooz_timemanager_time_table', 'time_entry_id');
	$time = time();
	$columnArray['start_date'] = $time;
	$columnArray['add_date'] = $time;
	$columnArray['ammended_add_date'] = '0';
	$columnArray['user_id'] =  $_SESSION['access_user_id'];
	$columnArray['item_id'] = $itemID;
	$columnArray['entry_identifier'] = '3';
	$condition = "WHERE item_id = '".$itemID."'";
	$columnArray['sequence'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'ooz_timemanager_time_table', 'sequence',$condition);
	$columnArray['minutes'] = intval($dataArray['worker_field_'.$actionParameters]);
	$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'ooz_timemanager_time_table', $columnArray);
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	}
	return true;
}
/**
 * action Descriptors provide the base action name and associated information to the
 * administration_actions controller file so it can create a package actions list
 */
$actionName['AddTime'] = ACT_PAK_63;
$actionDescription['AddTime'] = ACT_PAK_64;

?>