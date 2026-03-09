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
/**
 * action package specific constants
 */
if (!defined('OOZ_NOT_BASE_URL')) {
	define('OOZ_NOT_BASE_URL', 'index.php?controller=administration_main&subcontroller=administration_actions');
}
/**
 * * Shows the setup page for the trigger action for custom fields
 *
 * @param string $actionID
 * @return
 */
function showSetupTriggerActionCustomField($actionID = '')
{
	// Get default field values if we use this form for updating the action
	if ($actionID != '') {
		// Get action information from database
		$columnArray = array('*');
		$condition = "WHERE action_id = '" . $actionID . "'";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$fieldValues = DB::fetchArray($result);
		$action = OOZ_NOT_BASE_URL . '&option=update_action&action_package=Action_Triggers&descriptor_name=TriggerActionCustomField&action_id=' . $actionID;
	} else {
		$action = OOZ_NOT_BASE_URL . '&option=add_action&action_package=Action_Triggers&descriptor_name=TriggerActionCustomField';
	}
	$html = Render::startForm($action, 'POST', 'addUpdateactionForm');
	// Get custom field menu
	$columnArray = array('custom_field_id', 'custom_field_name', 'field_type');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$i = 0;
	while ($row = DB::fetchArray($result)) {
		if (stristr($row['field_type'],'workerField')){
			$customFieldIDArray[$i] = 'worker_field_' . $row['custom_field_id'];
		}else{
			$customFieldIDArray[$i] = 'custom_field_' . $row['custom_field_id'];
		}
		$customFieldNameArray[$i] = $row['custom_field_name'];
		$i++;
	} //
	// Create the setup form
	$actionField = startNewAction($actionID, @$fieldValues,true,true);
	// Get list of existing actions defined
	$columnArray = array('action_id', 'action_name');
	$condition = "WHERE package_function <> 'TriggerActionCustomField' AND package_function <> 'TriggerActionSystemField'";//exclude these action types as they are this action package	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray,$condition);
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray,$condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		$actionIDArray[] = $row['action_id'];
		$actionNameArray[] = $row['action_name'];
	}
	$actionField[ACT_PAK_14] = Render::menu('action_data', $actionIDArray, $actionNameArray, @$fieldValues['action_data'], 'formField');
	$actionField[ACT_PAK_19] = Render::menu('action_type', array('create_item_trigger_met', 'create_item_every_item', 'log_entry', 'update_item_trigger_met', 'update_item_any_trigger', 'update_item_all_met'), array(ACT_PAK_23, ACT_PAK_24, ACT_PAK_25, ACT_PAK_26, ACT_PAK_27, ACT_PAK_28), @$fieldValues['action_type'], 'formField');
	$conditionArrayPre = explode('}-{', @$fieldValues['action_condition_pre']);
	$conditionArrayPost = explode('}-{', @$fieldValues['action_condition_post']);
	$roleIDs = array(2, 3, 4, 5);
	$roleNames = array(OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
	$actionField[ACT_PAK_72] = Render::menu('log_role', $roleIDs, $roleNames,@$conditionArrayPost[3], 'formField');
	// Use SQL operators for pre action conditions
	$operatorValues = array('=', '<>');
	$operatorDisplayValues = array(OOZ_TXT_81, OOZ_TXT_318);
	$customFieldMenuPre = Render::menu('custom_field_pre', $customFieldIDArray, $customFieldNameArray, @$conditionArrayPre[0], 'formField');
	$operatorMenuPre = Render::menu('operator_pre', $operatorValues, $operatorDisplayValues, @$conditionArrayPre[1], 'formField');
	$conditionPre = Render::textBox('condition_pre', @$conditionArrayPre[2], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$actionField[ACT_PAK_2] = $customFieldMenuPre . ' ' . $operatorMenuPre . ' ' . $conditionPre;
	$customFieldMenuPost = Render::menu('custom_field_post', $customFieldIDArray, $customFieldNameArray, @$conditionArrayPost[0], 'formField');
	// Use PHP operators for trigger conditions
	$operatorValues = array('==', '!=');
	$operatorDisplayValues = array(OOZ_TXT_81, OOZ_TXT_318);
	$operatorMenuPost = Render::menu('operator_post', $operatorValues, $operatorDisplayValues, @$conditionArrayPost[1], 'formField');
	$conditionPost = Render::textBox('condition_post', @$conditionArrayPost[2], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$actionField[ACT_PAK_10] = $customFieldMenuPost . ' ' . $operatorMenuPost . ' ' . $conditionPost;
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
	$endFormButtons = Render::endFormButtons($buttonArray,'1','1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endFormButtons), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', ACT_PAK_13);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Add or update triggered action definition
 *
 * @param string $actionID
 * @param mixed $add
 * @return
 */
function addUpdateTriggerActionCustomField($actionID = '', $add = false)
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
			$columnArray['action_condition_pre'] = $_POST['custom_field_pre'] . '}-{' . html_entity_decode($_POST['operator_pre'], ENT_COMPAT, 'UTF-8') . '}-{' . $_POST['condition_pre'];
			$columnArray['action_condition_post'] = $_POST['custom_field_post'] . '}-{' . html_entity_decode($_POST['operator_post'], ENT_COMPAT, 'UTF-8') . '}-{' . $_POST['condition_post'].'}-{' . $_POST['log_role'];
			$columnArray['action_type'] = $_POST['action_type'];
			$columnArray['action_data'] = $_POST['action_data'];
			$columnArray['package_file'] = 'Action_Triggers.actions.php';
			$columnArray['package_function'] = 'TriggerActionCustomField';
			$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray);
			DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			$html = Render::showResponse($_POST['action_name'] . ' ' . OOZ_TXT_301,Render::url(OOZ_NOT_BASE_URL . '&option=&option=show_defined_actions', ACT_PAK_21, 'URL'));
			define('OOZ_HEADING', OOZ_TXT_352);
			define('OOZ_BODY', $html);
		}
	} else {
		$columnArray['action_name'] = $_POST['action_name'];
		$columnArray['enabled'] = $_POST['enabled'];
		$columnArray['item_type_id'] = $_POST['item_type_id'];
		$columnArray['action_condition_pre'] = $_POST['custom_field_pre'] . '}-{' . html_entity_decode($_POST['operator_pre'], ENT_COMPAT, 'UTF-8') . '}-{' . $_POST['condition_pre'];
		$columnArray['action_condition_post'] = $_POST['custom_field_post'] . '}-{' . html_entity_decode($_POST['operator_post'], ENT_COMPAT, 'UTF-8') . '}-{' . $_POST['condition_post'].'}-{' . $_POST['log_role'];
		$columnArray['action_type'] = $_POST['action_type'];
		$columnArray['action_data'] = $_POST['action_data'];
		$columnArray['package_file'] = 'Action_Triggers.actions.php';
		$columnArray['package_function'] = 'TriggerActionCustomField';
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
 * Executes an action based on the saved trigger action id
 *
 * @param integer $ Item Id
 * @param array $preCondition Pre action condition array
 * @param array $triggerCondition Pre action condition array
 * @param string $actionParameters action action parameters
 * @param array $actionData action data
 * @param string $requestingAction Requesting Action allows the input of a specific action point for triggers etc (i.e. update_item, create_item)
 * @return Boolean Return boolean vale to indicate action execution success
 */
function executeTriggerActionCustomField($itemID, $dataArray, $preCondition, $triggerCondition, $actionParameters, $actionData, $actionType,$requestingAction)
{
	// Set the conditionTrue variable to false and get our arguments ot prove otherwise
	$conditionTrue = false;
	// Get our pre and post condition arrays
	$preConditionArray = explode ('}-{', $preCondition);
	$triggerConditionArray = explode ('}-{', $triggerCondition);
	// Start working with the logic
	switch ($requestingAction) {
		case 'create_item':
			// Options called from the create item function
			switch ($actionType) {
				case 'create_item_every_item':
					// Will always return true
					$conditionTrue = true;
					break;
				case 'create_item_trigger_met':
					// We evaluate using == and != and require the evaluation result
					$conditionTrue = ($triggerConditionArray[1] == '==') ? $dataArray[$triggerConditionArray[0]] == $triggerConditionArray[2] : $dataArray[$triggerConditionArray[0]] != $triggerConditionArray[2];
					break;
			}
			break;
		case 'update_item':
			// Options called from the update item function
			switch ($actionType) {
				case 'update_item_trigger_met':
					// We evaluate trigger condition using == and != and require the evaluation result
					$conditionTrue = ($triggerConditionArray[1] == '==') ? $dataArray[$triggerConditionArray[0]] == $triggerConditionArray[2] : $dataArray[$triggerConditionArray[0]] != $triggerConditionArray[2];
					break;
				case 'update_item_all_met':
					$columnArray = array ('item_id');
					// Get existing item data and evaluate pre condition
					$condition = "WHERE ($preConditionArray[0] $preConditionArray[1] '$preConditionArray[2]') AND item_id='$itemID'";
					$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
					$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					$preCheck = (DB::numRows($result) > 0) ? true : false;
					// We evaluate trigger condition using == and != and require the evaluation result
					$postCheck = ($triggerConditionArray[1] == '==') ? $dataArray[$triggerConditionArray[0]] == $triggerConditionArray[2] : $dataArray[$triggerConditionArray[0]] != $triggerConditionArray[2];
					// Both must evaluate as true or we return false
					$conditionTrue = ($preCheck == true AND $postCheck == true) ? true : false;
					break;
				case 'update_item_any_trigger':
					$columnArray = array ($triggerConditionArray[0]);
					// Get existing item data and evaluate pre condition
					$condition = "WHERE item_id='$itemID'";
					$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
					$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					$row = DB::fetchArray($result);
					$conditionTrue = ($dataArray[$triggerConditionArray[0]] != $row[$triggerConditionArray[0]]) ? true : false;
					break;
			}
			break;
		case 'log_entry':
			if ($dataArray['role_id'] <= $triggerConditionArray[3]){
				// returns true if the item log entry base viewer role id is equal or less than the action setting
				$conditionTrue = true ;
			}
			break;
	}
	// We've done our evaluation - now execute the reqired action
	if ($conditionTrue == true) {
		$columnArray = array ('*');
		// Get all action information from actions triggered by this action
		$condition = "WHERE action_id = '$actionData' AND enabled = 'Yes'";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($row = DB::fetchArray($result)) {
			// Execute actions
			require_once OOZ_SET_INSTALL_PATH . '/actions/' . $row['package_file'];
			// This functions name is set from the package_function column value and returns a boolean value if the condition is met
			$functionName = 'execute' . $row['package_function'];
			$functionName($itemID, $_POST, $row['action_condition_pre'], $row['action_condition_post'], $row['action_parameters'], $row['action_data']);
		}
		return true;
	} else {
		return false;
	}
}
/**
 * Shows the setup page for the trigger action for system fields
 *
 * @param string $actionID
 * @return
 */
function showSetupTriggerActionSystemField($actionID = '')
{
	// Get default field values if we use this form for updating the action
	if ($actionID != '') {
		// Get action information from database
		$columnArray = array('*');
		$condition = "WHERE action_id = '" . $actionID . "'";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$fieldValues = DB::fetchArray($result);
		$action = OOZ_NOT_BASE_URL . '&option=update_action&action_package=Action_Triggers&descriptor_name=TriggerActionSystemField&action_id=' . $actionID;
	} else {
		$action = OOZ_NOT_BASE_URL . '&option=add_action&action_package=Action_Triggers&descriptor_name=TriggerActionSystemField';
	}
	$html = Render::startForm($action, 'POST', 'addUpdateActionForm');
	// Create the setup form
	$actionField = startNewAction($actionID, @$fieldValues,true,true);
	// Get list of existing actions defined
	$columnArray = array('action_id', 'action_name');
	$condition = "WHERE package_function <> 'TriggerActionCustomField' AND package_function <> 'TriggerActionSystemField'";//exclude these action types as they are this action package	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray,$condition);
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray,$condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		$actionIDArray[] = $row['action_id'];
		$actionNameArray[] = $row['action_name'];
	}
	$actionField[ACT_PAK_14] = Render::menu('action_data', $actionIDArray, $actionNameArray, @$fieldValues['action_data'], 'formField');
	// Setup System Menu
	$systemFieldValueArray[0] = 'item_title';
	$systemFieldNameArray[0] = ACT_PAK_20;
	$systemFieldValueArray[1] = 'creator_security';
	$systemFieldNameArray[1] = ACT_PAK_67;
	$systemFieldValueArray[2] = 'user_security';
	$systemFieldNameArray[2] = ACT_PAK_44;
	$systemFieldValueArray[3] = 'group_security';
	$systemFieldNameArray[3] = ACT_PAK_45;
	$actionField[ACT_PAK_46] = Render::menu('system_field_pre', $systemFieldValueArray, $systemFieldNameArray, @$fieldValues['action_condition_pre'], 'formField');;
	$tableRows = '';
	foreach($actionField as $name => $field) {
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', '', '', '', 'tdc1', $cellData, 'row');
	}
	$endFormButtons = Render::hiddenField('action_id', @$fieldValues['action_id']);
	//Javascript field validation
	$jsFieldNameArray = "['action_name']";
	$jsTestTypeArray = "['']";
	$jsErrorMsgArray = "['']";
	$jsRequiredMsgArray = "['".ACT_PAK_36."']";
	$jsRequiredArray = "[true]";
	$javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton',$javascript);
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endFormButtons = Render::endFormButtons($buttonArray, '1','1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endFormButtons), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', ACT_PAK_47);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Add or update triggered action definition
 *
 * @param string $actionID
 * @param mixed $add
 * @return
 */
function addUpdateTriggerActionSystemField($actionID = '', $add = false)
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
			$columnArray['action_name'] = $_POST['action_name'] ;
			$columnArray['item_type_id'] = $_POST['item_type_id'] ;
			$columnArray['action_condition_pre'] = $_POST['system_field_pre'];
			$columnArray['action_data'] = $_POST['action_data'];
			$columnArray['enabled'] = $_POST['enabled'];
			$columnArray['action_type'] = 'update_item';
			$columnArray['package_file'] = 'Action_Triggers.actions.php';
			$columnArray['package_function'] = 'TriggerActionSystemField';
			$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray);
			DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			$html = Render::showResponse($_POST['action_name'] . ' ' . OOZ_TXT_301,Render::url(OOZ_NOT_BASE_URL . '&option=&option=show_defined_actions', ACT_PAK_21, 'URL'));
			define('OOZ_HEADING', OOZ_TXT_352);
			define('OOZ_BODY', $html);
		}
	} else {
		$columnArray['action_name'] = $_POST['action_name'] ;
		$columnArray['item_type_id'] = $_POST['item_type_id'] ;
		$columnArray['action_condition_pre'] = $_POST['system_field_pre'];
		$columnArray['enabled'] = $_POST['enabled'];
		$columnArray['action_data'] = $_POST['action_data'];
		$columnArray['action_type'] = 'update_item';
		$columnArray['package_file'] = 'Action_Triggers.actions.php';
		$columnArray['package_function'] = 'TriggerActionSystemField';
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
 * Executes an action based on the saved trigger action id
 *
 * @param integer $ Item Id
 * @param array $preCondition Pre action condition array
 * @param array $triggerCondition Pre action condition array
 * @param string $actionParameters action action parameters
 * @param array $actionData action data
 * @param string $requestingAction Requesting Action allows the input of a specific action point for triggers etc (i.e. update_item, create_item)
 * @return Boolean Return boolean vale to indicate action execution success
 */
function executeTriggerActionSystemField($itemID, $dataArray, $preCondition, $triggerCondition = '', $actionParameters, $actionData, $actionType,$requestingAction)
{
	// Set the conditionTrue variable to false and get our arguments ot prove otherwise
	$conditionTrue = false;
	// Get existing item information - the update
	$columnArray = array('item_title','creator_security','user_security','group_security');
	$condition = "WHERE item_id = '$itemID'";
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	switch ($preCondition) {
		case 'item_title':
			if ($row['item_title'] != $dataArray['item_title']){
				$conditionTrue = true;
			}
			break;
		case 'creator_security':
			if ($row['creator_security'] != $dataArray['creator_security']){
				$conditionTrue = true;
			}
			break;
		case 'user_security':
			if ($row['user_security'] != $dataArray['user_security']){
				$conditionTrue = true;
			}
			break;
		case 'group_security':
			if ($row['group_security'] != $dataArray['group_security']){
				$conditionTrue = true;
			}
			break;
	}
	// We've done our evaluation - now execute the reqired action
	if ($conditionTrue == true) {
		$columnArray = array ('*');
		// Get all action information from actions triggered by this action
		$condition = "WHERE action_id = '$actionData'";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($row = DB::fetchArray($result)) {
			// Execute actions
			require_once OOZ_SET_INSTALL_PATH . '/actions/' . $row['package_file'];
			// This functions name is set from the package_function column value and returns a boolean value if the condition is met
			$functionName = 'execute' . $row['package_function'];
			$functionName($itemID, $_POST, $row['action_condition_pre'], $row['action_condition_post'], $row['action_parameters'], $row['action_data']);
		}
		return true;
	} else {
		return false;
	}
}
/**
 * action Descriptors provide the base action name and associated information to the
 * administration_actions controller file so it can create a package actions list
 */
//Custom Field Trigger Action
$actionName['TriggerActionCustomField'] = ACT_PAK_13;
$actionDescription['TriggerActionCustomField'] = ACT_PAK_16;
//System Field Trigger Action
$actionName['TriggerActionSystemField'] = ACT_PAK_34;
$actionDescription['TriggerActionSystemField'] = ACT_PAK_48;

?>