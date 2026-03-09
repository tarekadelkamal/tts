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
/**
 * action methods for sending an email when a custom field value changes to a defined value
 */
/**
 * Shows the setup page for the send email upon defined custom field value change
 *
 * @param string $actionID
 * @return
 */
function showSetupSendEmail($actionID = '')
{
	// Get default field values if we use this form for updating the action
	if ($actionID != '') {
		// Get action information from database
		$columnArray = array('*');
		$condition = "WHERE action_id = '" . $actionID . "'";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$fieldValues = DB::fetchArray($result);
		$action = OOZ_NOT_BASE_URL . '&option=update_action&action_package=Email_Notifications&descriptor_name=SendEmail&action_id=' . $actionID;
	} else {
		$subject = 'Include ITEM_ID in the subject to include the item id';
		$content = 'Include ITEM_ID in the email content to include the item id';
		$action = OOZ_NOT_BASE_URL . '&option=add_action&action_package=Email_Notifications&descriptor_name=SendEmail';
	}
	$html = Render::startForm($action, 'POST', 'addUpdateactionForm');
	// Create the setup form
	$actionField = startNewAction($actionID, @$fieldValues, false,false); //set the showItemTypes menu option to false as we don't need it
	$fieldValueArray = explode ('}-{', @$fieldValues['action_data']);
	// Set some default values if a new item exists
	if (count($fieldValueArray) < 2) {
		@$fieldValueArray[1] = 'Include ITEM_ID in the email subject to include the item id';
		@$fieldValueArray[2] = 'Include ITEM_ID in the email content to include the item id';
	}
	$actionField[ACT_PAK_59] = Render::textBox('from_address_name', @$fieldValueArray[3], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$actionField[ACT_PAK_8] = Render::textBox('from_address', @$fieldValueArray[0], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$emailAddressArray = explode ('}-{', @$fieldValues['action_parameters']);
	$optionArray = array('recipients','creator','owner','creator_owner','creator_groups','owner_groups','creator_owner_groups','groups');
	$displayNameArray = array(ACT_PAK_29,ACT_PAK_70,ACT_PAK_30,ACT_PAK_68,ACT_PAK_69,ACT_PAK_32,ACT_PAK_71,ACT_PAK_31);
	$actionField[ACT_PAK_33] = Render::menu('recipient_options', $optionArray,$displayNameArray, @$emailAddressArray[1], 'formField');
	$actionField[ACT_PAK_3] = Render::textBox('email_addresses', $emailAddressArray[0], OOZ_SET_FORM_FIELD_WIDTH, 'formField') . '<span class="error"> * ' . ACT_PAK_4.'</span>';
	$actionField[ACT_PAK_9] = Render::textBox('subject', $fieldValueArray[1], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$actionField[ACT_PAK_7] = render::textArea('email_contents', $fieldValueArray[2], 15, 100, 'formField');
	$tableRows = '';
	foreach($actionField as $name => $field) {
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', '', '', '', 'tdc1', $cellData, 'row');
	}

	$html .= Render::hiddenField('action_id', @$fieldValues['action_id']);
	//Show avaialle dynamic fields
	$sql = "SHOW COLUMNS FROM ".OOZ_SET_TABLE_PREFIX . "items";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$excludeArray = array('create_date','core_log_updated','item_type_id','creator_security','user_security','group_security');
	$dynamicValues = 'LOG_ENTRY';
	while ($row = DB::fetchArray($result)){
		if (!in_array($row[0],$excludeArray)){
			@$dynamicValues .= ', '.strtoupper($row[0]);
		}
	}
	$tableRows .= Render::tableData('', '', '', '', '', array ('<strong>' . ACT_PAK_60 . '</strong>', $dynamicValues), 'row');
	//Javascript field validation
	$jsFieldNameArray = "['action_name','from_address','email_addresses','subject','email_contents']";
	$jsTestTypeArray = "['','email','','','']";//Only validate from email as to email can have multiples
	$jsErrorMsgArray = "['','".ACT_PAK_41."','','','']";
	$jsRequiredMsgArray = "['".ACT_PAK_36."','".ACT_PAK_37."', '".ACT_PAK_38."','".ACT_PAK_39."', '".ACT_PAK_40."']";
	$jsRequiredArray = "[true,true,false,true,true]";
	$javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton',$javascript);
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endFormButtons = Render::endFormButtons($buttonArray);
	$tableRows .= Render::tableData('2', '', '', 'btn-form-bg' , 'tdc1', array($endFormButtons), 'row');
	$html .= Render::table('95%', '0', '5', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', ACT_PAK_6);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * addUpdateSendEmail()
 *
 * Add or updates SendEmail based actions
 *
 * @param string $actionID
 * @param mixed $add
 * @return
 */
function addUpdateSendEmail($actionID = '', $add = false)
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
			$columnArray['enabled'] = 'Yes';
			// Reverse the stripScripts function by decoding html entities as emails will appear scrambled
			$columnArray['action_data'] = $_POST['from_address'] . '}-{' . html_entity_decode($_POST['subject'], ENT_COMPAT, 'UTF-8') . '}-{' . html_entity_decode($_POST['email_contents'], ENT_COMPAT, 'UTF-8').'}-{'.$_POST['from_address_name'] ;
			$columnArray['action_parameters'] = $_POST['email_addresses']. '}-{'.$_POST['recipient_options'];
			$columnArray['package_file'] = 'Email_Notifications.actions.php';
			$columnArray['package_function'] = 'SendEmail';
			$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray);
			DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			$html = Render::showResponse($_POST['action_name'] . ' ' . OOZ_TXT_301,Render::url(OOZ_NOT_BASE_URL . '&option=&option=show_defined_actions', ACT_PAK_21, 'URL'));
			define('OOZ_HEADING', OOZ_TXT_352);
			define('OOZ_BODY', $html);
		}
	} else {
		// Update action
		unset($columnArray);
		$columnArray['action_name'] = $_POST['action_name'] ;
		$columnArray['enabled'] = 'Yes';
		// Reverse the stripScripts function by decoding html entities as emails will appear scrambled
		$columnArray['action_data'] = $_POST['from_address'] . '}-{' . html_entity_decode($_POST['subject'], ENT_COMPAT, 'UTF-8') . '}-{' . html_entity_decode($_POST['email_contents']).'}-{'.$_POST['from_address_name'] ;
		$columnArray['action_parameters'] = $_POST['email_addresses']. '}-{'.$_POST['recipient_options'];
		$columnArray['package_file'] = 'Email_Notifications.actions.php';
		$columnArray['package_function'] = 'SendEmail';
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
 * Sends an email based on custom field values
 *
 * @param integer $ Item Id
 * @param array $preCondition Pre action condition array
 * @param array $triggerCondition Pre action condition array
 * @param string $actionParameters action action parameters
 * @param array $actionData action data
 * @return Boolean Return boolean vale to indicate action execution success
 */
function executeSendEmail($itemID, $dataArray, $preCondition, $triggerCondition, $actionParameters, $actionData, $actionType = '', $requestingAction = '')
{
	if (is_array($dataArray)){
		// If the pre and post connditions are empty it means this is triggered from another action so don't run
		$columnArray = array ('item_id');
		$paramaterArray = explode('}-{', $actionData);
		//Setup recipients
		$toArray = explode('}-{',$actionParameters);
		// Make the item ID available
		$subject = str_replace('ITEM_ID', $itemID, $paramaterArray[1]);
		$message = str_replace('ITEM_ID', $itemID, $paramaterArray[2]);
		$recipients = $toArray[0];
		// i.e. $dataArray['item_title'] replaces ITEM_TITLE
		foreach($dataArray as $key => $value) {
			if (!is_int($key)){
				if (preg_match("/\b".strtoupper($key)."\b/",$subject)) {
					$subject = preg_replace("/\b".strtoupper($key)."\b/", $value, $subject);
				}
				if (preg_match("/\b".strtoupper($key)."\b/",$message)) {
					$message = preg_replace("/\b".strtoupper($key)."\b/", $value, $message);
				}
				if (preg_match("/\b".strtoupper($key)."\b/",$recipients)) {
					$recipients = preg_replace("/\b".strtoupper($key)."\b/", $value, $recipients);
				}
			}
		}
		$to = '';
		switch ($toArray[1]) { //Options
			case 'recipients':
				$to = $recipients;
				break;
			case 'owner':
				// Get owners email address
				$columnArray = array('email');
				$condition = "WHERE user_id = '" . $dataArray['user_security'] . "'"; //item $dataArray array available
				$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
				$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
				$row = DB::fetchArray($result);
				$to = $row['email'];
				break;
			case 'creator':
				// Get owners email address
				$columnArray = array('email');
				$condition = "WHERE user_id = '" . $dataArray['creator_security'] . "'"; //item $dataArray array available
				$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
				$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
				$row = DB::fetchArray($result);
				$to = $row['email'];
				break;
			case 'creator_owner':
				// Get owners email address
				$columnArray = array('email');
				$condition = "WHERE user_id = '" . $dataArray['user_security'] . "' OR user_id = '" . $dataArray['creator_security'] . "'"; //item $dataArray array available
				$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
				$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
				$i = 0;
				while ($row = DB::fetchArray($result)){
					if ($row['email'] != ''){
						$to .= ($i == 0) ? $row['email'] : ','.$row['email'];
						$i++;
					}
				}
				break;
			case 'groups':
				// Get group members
				$groupArray = explode('}-{',$dataArray['group_security']);
				$i = 0;
				foreach ($groupArray as $group){
					$columnArray = array('user_id');
					$condition = "WHERE groups LIKE '}-{" . $group . "}-{'";
					$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray, $condition);
					$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					if (DB::numRows($result) >  0){
						while ($row = DB::fetchArray($result)){
							$groupMemberArray[] = $row['user_id'];
						}
					}
					//Remove duplicate user ids
					if(is_array($groupMemberArray)){
						$groupMemberArray = array_unique($groupMemberArray);
						foreach ($groupMemberArray as $userID){
							$columnArray = array('email');
							$condition = "WHERE user_id = '" . $userID . "'";
							$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
							$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
							$row = DB::fetchArray($result);
							if ($row['email'] != ''){
								$to .= ($i == 0) ? $row['email'] : ','.$row['email'];
								$i++;
							}
						}
					}
				}
				break;
			case 'creator_groups':
				// Get group members
				$groupArray = explode('}-{',$dataArray['group_security']);
				$i = 0;
				foreach ($groupArray as $group){
					$columnArray = array('user_id');
					$condition = "WHERE groups LIKE '%}-{" . $group . "}-{%'";
					$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray, $condition);
					$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					while ($row = DB::fetchArray($result)){
						$groupMemberArray[] = $row['user_id'];
					}
				}
				//Add the creator id into the group member array
				$groupMemberArray[] = $dataArray['creator_security'];
				//Remove duplicate user ids
				if(is_array($groupMemberArray)){
					$groupMemberArray = array_unique($groupMemberArray);
					foreach ($groupMemberArray as $userID){
						$columnArray = array('email');
						$condition = "WHERE user_id = '" . $userID . "'";
						$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
						$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
						$row = DB::fetchArray($result);
						if ($row['email'] != ''){
							$to .= ($i == 0) ? $row['email'] : ','.$row['email'];
							$i++;
						}
					}
				}
				break;
			case 'owner_groups':
				// Get group members
				$groupArray = explode('}-{',$dataArray['group_security']);
				$i = 0;
				foreach ($groupArray as $group){
					$columnArray = array('user_id');
					$condition = "WHERE groups LIKE '%}-{" . $group . "}-{%'";
					$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray, $condition);
					$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					while ($row = DB::fetchArray($result)){
						$groupMemberArray[] = $row['user_id'];
					}
				}
				//Add the owner id into the group member array
				$groupMemberArray[] = $dataArray['user_security'];
				//Remove duplicate user ids
				if(is_array($groupMemberArray)){
					$groupMemberArray = array_unique($groupMemberArray);
					foreach ($groupMemberArray as $userID){
						$columnArray = array('email');
						$condition = "WHERE user_id = '" . $userID . "'";
						$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
						$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
						$row = DB::fetchArray($result);
						if ($row['email'] != ''){
							$to .= ($i == 0) ? $row['email'] : ','.$row['email'];
							$i++;
						}
					}
				}
				break;
			case 'creator_owner_groups':
				// Get group members
				$groupArray = explode('}-{',$dataArray['group_security']);
				$i = 0;
				foreach ($groupArray as $group){
					$columnArray = array('user_id');
					$condition = "WHERE groups LIKE '%}-{" . $group . "}-{%'";
					$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray, $condition);
					$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					while ($row = DB::fetchArray($result)){
						$groupMemberArray[] = $row['user_id'];
					}
				}
				//Add the creator id into the group member array
				$groupMemberArray[] = $dataArray['creator_security'];
				//Add the owner id into the group member array
				$groupMemberArray[] = $dataArray['user_security'];
				//Remove duplicate user ids
				if(is_array($groupMemberArray)){
					$groupMemberArray = array_unique($groupMemberArray);
					foreach ($groupMemberArray as $userID){
						$columnArray = array('email');
						$condition = "WHERE user_id = '" . $userID . "'";
						$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
						$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
						$row = DB::fetchArray($result);
						if ($row['email'] != ''){
							$to .= ($i == 0) ? $row['email'] : ','.$row['email'];
							$i++;
						}
					}
				}
				break;
		}
		//Trim Recipient list and Send Email
		if ($to != '' AND $paramaterArray[0] != ''){
			$subject = '[AIMS-'.$itemID.'] '.stripslashes(html_entity_decode($subject, ENT_COMPAT, 'UTF-8'));
			$message = stripslashes(html_entity_decode($message, ENT_COMPAT, 'UTF-8'));
			try {
				Communications::SMTP(OOZ_SET_SMTP_HOST, OOZ_SET_SMTP_PORT, OOZ_SET_SMTP_AUTHENTICATION, OOZ_SET_SMTP_USER, OOZ_SET_SMTP_PASSWORD, $paramaterArray[3], $paramaterArray[0] , $to, $subject, $message, false, false);
			} catch (Zend_Mail_Protocol_Exception $e) {
				return false;
			}
		}

		return true;
	}else{
		return false;
	}
}
/**
 * action Descriptors provide the base action name and associated information to the
 * administration_actions controller file so it can create a package actions list
 */
$actionName['SendEmail'] = ACT_PAK_6;
$actionDescription['SendEmail'] = ACT_PAK_11;

?>