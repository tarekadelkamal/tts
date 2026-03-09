<?php
/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
class Actions {
	/*
	 * @param $itemID Item ID
	 * @param $actionType Action type allows the input of a specific action point for triggers etc (i.e. update_item, create_item)
	 * @param $showResponse Shows the action execution response page
	 * @return Return visual response if set
	 */
	function executeAction($itemID, $requestingAction, $showResponse = true)
	{
		// Get the action(s) associated with the items
		$sql = "SELECT item_type_id FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE item_id = '" . $itemID . "'";
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		// Get the action package information and execute
		$i = 0;
		$rowaction = DB::fetchArray($result);
		// We specify the item type id to fetch the valid defintion and to exclude those actions that are not bound to item type id's such as actions
		// triggered from another action
		// SQL gets all action types like ActionTyps% as we use subset values i.e. update_item has update_item_criteria met etc
		$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "action_definitions WHERE item_type_id = '" . $rowaction['item_type_id'] . "' AND (action_type LIKE '" . $requestingAction . "%' OR action_type = 'all_actions') AND enabled = 'Yes'";
		$resultactionPackage = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($rowActionPackage = DB::fetchArray($resultactionPackage)) {
			require_once OOZ_SET_INSTALL_PATH . 'actions/' . $rowActionPackage['package_file'];
			// This functions name is set from the package_function column value and returns a boolean value if the condition is met
			$functionName = 'execute' . $rowActionPackage['package_function'];
			$actionExecuted = $functionName($itemID, $_POST, $rowActionPackage['action_condition_pre'], $rowActionPackage['action_condition_post'], $rowActionPackage['action_parameters'], $rowActionPackage['action_data'],$rowActionPackage['action_type'], $requestingAction);
			// Setup response message
			if ($i == 0) {
				$html = '<strong>' . $rowActionPackage['action_name'];
			} else {
				$html .= ', ' . $rowActionPackage['action_name'];
			}
			$i++;
		}
		// If no actions executed show an appropriate message or end the response message
		if (!isset($html)) {
			$html = OOZ_TXT_277 . '<br><br>';
		} else {
			if ($actionExecuted == true) {
				$html .= '</strong> ' . OOZ_TXT_275 . '<br><br>';
			} else {
				$html = OOZ_TXT_278 . '<br><br>';
			}
		}
		$html .= '<a href="javascript: history.go(-1)" class="bodyNavigation">' . OOZ_TXT_306 . '</a>';
		if ($showResponse == true) {
			define('OOZ_HEADING', OOZ_TXT_276);
			define('OOZ_BODY', $html);
			Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
		}
	}
}
/**
 * @param $actionID Action ID
 * @param $fieldValues Action field values for defined actions
 * @param $showItemTypes Show item type menu
 * @param $showEnabled Show enabled menu
 * @return Opening action header
 */
function startNewAction($actionID = '', $fieldValues = '', $showItemTypes = true, $showEnabled = true)
{
	// Create standard notification opening form fields
	$actionField[OOZ_TXT_299] = Render::textBox('action_name', $fieldValues['action_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	if($showEnabled){
		$actionField[OOZ_TXT_451] = Render::menu('enabled', array('Yes','No'), array(OOZ_TXT_93,OOZ_TXT_94), $fieldValues['enabled'], 'formField');
	}
	if ($showItemTypes) {
		// Get action information from database
		$columnArray = array('item_type_id', 'item_type_name');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($row = DB::fetchArray($result)) {
			$typeIDArray[] = $row['item_type_id'];
			$typeValueArray[] = $row['item_type_name'];
		}
		$actionField[OOZ_TXT_300] = Render::menu('item_type_id', $typeIDArray, $typeValueArray, $fieldValues['item_type_id'], 'formField') . '&nbsp;&nbsp;*' . OOZ_TXT_95;
	}
	return $actionField;
}

?>
