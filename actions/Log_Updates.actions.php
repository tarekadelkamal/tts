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
function showSetupUpdateLog($actionID = '')
{
	// Get default field values if we use this form for updating the action
	if ($actionID != '') {
		// Get action information from database
		$columnArray = array('*');
		$condition = "WHERE action_id = '" . $actionID . "'";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$fieldValues = DB::fetchArray($result);
		$action = OOZ_NOT_BASE_URL . '&option=update_action&action_package=Log_Updates&descriptor_name=UpdateLog&action_id=' . $actionID;
	} else {
		$action = OOZ_NOT_BASE_URL . '&option=add_action&action_package=Log_Updates&descriptor_name=UpdateLog';
	}
	$html = Render::startForm($action, 'POST', 'addUpdateActionForm');
	// Create the setup form
	$actionField = startNewAction($actionID, @$fieldValues,false,false); //set the showItemTypes menu option to false as we don't need it
	$roleIDs = array(0, 1, 2, 3, 4, 5);
	$roleNames = array(OOZ_TXT_190, OOZ_TXT_191, OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
	$actionField[ACT_PAK_51] = Render::menu('role', $roleIDs, $roleNames, @$fieldValues['action_parameters'], 'formField').'<span class="error"> * '.ACT_PAK_52.'</span>';
	$fieldValueArray = explode('}-{',@$fieldValues['action_data']);
	if ($fieldValueArray[0] == ''){
		//Set default random unique number
		$fieldValueArray[0] = substr((uniqid(time())), 3, 9);
	}
	$actionField[ACT_PAK_53] = Render::textBox('item_identifier', $fieldValueArray[0], '15', 'formField').' <span class="error">* '.ACT_PAK_54.'</span>';
	$actionField[ACT_PAK_55] = render::textArea('log_text', @$fieldValueArray[1], 15, 100, 'formField');
	$tableRows = '';
	foreach($actionField as $name => $field) {
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', '', '', '', 'tdc1', $cellData, 'row');
	}
	$html .= Render::hiddenField('action_id', @$fieldValues['action_id']);
	$excludeArray = array('create_date','core_log_updated','item_type_id','creator_security','user_security','group_security');
	$dynamicValues = 'LOG_ENTRY';
	//Show avaialle dynamic fields
	$sql = "SHOW COLUMNS FROM ".OOZ_SET_TABLE_PREFIX . "items";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)){
		if (!in_array($row[0],$excludeArray)){
			@$dynamicValues .= ', '.strtoupper($row[0]);
		}
	}
	$tableRows .= Render::tableData('', '', '', '', '', array ('<strong>' . ACT_PAK_60 . '</strong>', $dynamicValues), 'row');
	//Javascript field validation
	$jsFieldNameArray = "['action_name','item_identifier','log_text']";
	$jsTestTypeArray = "['','','']";
	$jsErrorMsgArray = "['','','']";
	$jsRequiredMsgArray = "['".ACT_PAK_36."','".ACT_PAK_56."','".ACT_PAK_57."']";
	$jsRequiredArray = "[true,true,true]";
	$javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton',$javascript);
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endFormButtons = Render::endFormButtons($buttonArray,'1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endFormButtons), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', ACT_PAK_49);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * addUpdateUpdateLog()
 *
 * Add or updates UpdateLog based actions
 *
 * @param string $actionID
 * @param mixed $add
 * @return
 */
function addUpdateUpdateLog($actionID = '', $add = false)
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
			// Check for duplicate name
			$columnArray = array('item_identifier');
			$condition = "WHERE item_identifier = '" . $_POST['item_identifier'] . "'";
			$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray, $condition);
			$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			if (DB::numRows($result) > 0) {
				$html = ACT_PAK_15;
				$html = Render::showResponse(ACT_PAK_58,Render::url('javascript: history.go(-1)', ACT_PAK_42, 'URL'));
				define('OOZ_HEADING', OOZ_TXT_352);
				define('OOZ_BODY', $html);
			}else{
				// Add action to database
				unset($columnArray);
				$columnArray['action_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'action_definitions', 'action_id');
				$columnArray['action_name'] = $_POST['action_name'];
				// Reverse the stripScripts function by decoding html entities as emails will appear scrambled
				$columnArray['action_data'] = $_POST['item_identifier'] . '}-{' . html_entity_decode($_POST['log_text'], ENT_COMPAT, 'UTF-8');
				$columnArray['action_parameters'] = $_POST['role'];
				$columnArray['package_file'] = 'Log_Updates.actions.php';
				$columnArray['package_function'] = 'UpdateLog';
				$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray);
				DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
				$html = Render::showResponse($_POST['action_name'] . ' ' . OOZ_TXT_301,Render::url(OOZ_NOT_BASE_URL . '&option=&option=show_defined_actions', ACT_PAK_21, 'URL'));
				define('OOZ_HEADING', OOZ_TXT_352);
				define('OOZ_BODY', $html);
			}
		}
	} else {
		// Update action
		unset($columnArray);
		$columnArray['action_name'] = $_POST['action_name'];
		// Reverse the stripScripts function by decoding html entities as emails will appear scrambled
		$columnArray['action_data'] = $_POST['item_identifier'] . '}-{' . html_entity_decode($_POST['log_text'], ENT_COMPAT, 'UTF-8');
		$columnArray['action_parameters'] = $_POST['role'];
		$columnArray['package_file'] = 'Log_Updates.actions.php';
		$columnArray['package_function'] = 'UpdateLog';
		$condition = "WHERE action_id ='$actionID'";
		$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$html = Render::showResponse($_POST['action_name'] . ' ' . OOZ_TXT_164, Render::url(OOZ_NOT_BASE_URL . '&option=&option=show_defined_actions', ACT_PAK_21, 'URL'));
		define('OOZ_HEADING', OOZ_TXT_352);
		define('OOZ_BODY', $html);
	}
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Updates log
 *
 * @param integer $ Item Id
 * @param array $preCondition Pre action condition array
 * @param array $triggerCondition Pre action condition array
 * @param string $actionParameters action action parameters
 * @param array $actionData action data
 * @return Boolean Return boolean vale to indicate action execution success
 */
function executeUpdateLog($itemID, $dataArray, $preCondition, $triggerCondition, $actionParameters, $actionData, $actionType = '', $requestingAction = '')
{
	// Get new log id and sequence
	$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
	$condition = "WHERE item_id='$itemID'";
	$SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
	// Add log entry
	$columnArray['id'] = $LogID;
	$columnArray['item_id'] = $itemID;
	$columnArray['create_date'] = time();
	$logEntryArray = explode('}-{',$actionData);
	$columnArray['item_identifier'] = $logEntryArray[0];
	$columnArray['log_item_sequence'] = $SequenceID;
	$logEntry = $logEntryArray[1];
	// Add dynamic variables
	foreach($dataArray as $key => $value) {
		if (!is_int($key)){
			if (preg_match("/\b".strtoupper($key)."\b/",$logEntry)) {
				$logEntry = preg_replace("/\b".strtoupper($key)."\b/", $value, $logEntry);
			}
		}
	}
	$columnArray['log_text'] = addslashes($logEntry);
	$columnArray['security_id'] = $_SESSION['access_user_id'];
	$columnArray['role_id'] = $actionParameters;
	// Insert into log table
	$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	// Update entry in item table
	$condition = "WHERE item_id = '$itemID'";
	$itemColumnArray['core_log_updated'] = $columnArray['create_date'];
	$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

	return true;
}
/**
 * action Descriptors provide the base action name and associated information to the
 * administration_actions controller file so it can create a package actions list
 */
$actionName['UpdateLog'] = ACT_PAK_49;
$actionDescription['UpdateLog'] = ACT_PAK_50;

?>