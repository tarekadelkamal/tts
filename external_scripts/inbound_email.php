<?php
/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
(phpversion() >= "5.1.4") or exit
('ERROR: You must have PHP Verson 5.1.4 or higher installed!');
$chdir = dirname(__FILE__);
chdir("$chdir");
// Initialize OneOrZero
require_once '../lib/ooz_initialise_external.php';
$inboundEmailSettings = @parse_ini_file(OOZ_SET_WRITEABLE_DIRECTORY . 'configuration/inbound_email_settings.php');
$lineBreak = (isset($_SERVER['REMOTE_ADDR']) OR isset($_SERVER['REMOTE_HOST'])) ? "<br>" : "\n";
// halt the execution of this script if the token and requesting host is incorrect
if (isset($_SERVER['REMOTE_ADDR']) OR isset($_SERVER['REMOTE_HOST'])){
	if (!isset($_GET['token'])){
		echo 'You are not allowed access to this resource without a token';
		die;
	}elseif ($inboundEmailSettings['TOKEN'] != html_entity_decode($_GET['token'], ENT_COMPAT, 'UTF-8')){
		echo 'You are not allowed access to this resource as the token does not match the inbound email token settings';
		die;
	}
}
require_once 'Zend/Loader/Autoloader.php';
$autoloader = Zend_Loader_Autoloader::getInstance();
$autoloader->setFallbackAutoloader(true);
$success = false;
$i = 1;
while ($i <= $inboundEmailSettings['INBOUND_EMAIL_COUNT']){
	//Get item type configuration
	$sql = "SELECT * FROM ".OOZ_SET_TABLE_PREFIX."item_types WHERE item_type_id = '".$inboundEmailSettings['ITEM_TYPE_ID_'.$i]."'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$itemRow = DB::fetchArray($result);
	//Connect to server
	$configArray = array('host'     => $inboundEmailSettings['MAIL_HOST_NAME_'.$i],
    										'port'     => $inboundEmailSettings['MAIL_HOST_PORT_'.$i],                                     
											'user'     => $inboundEmailSettings['MAIL_USER_'.$i],
                                         	'password' => $inboundEmailSettings['MAIL_PASSWORD_'.$i]);
	//Set SSL
	if($inboundEmailSettings['SSL_TYPE_'.$i] == 'SSL'){
		$configArray['ssl'] = 'SSL';
	}
	//Set TLS
	if($inboundEmailSettings['SSL_TYPE_'.$i] == 'TLS'){
		$configArray['ssl'] = 'TLS';
	}
	if ($inboundEmailSettings['SERVER_TYPE_'.$i] == 'pop3'){
		$mail = new Zend_Mail_Storage_Pop3($configArray);
	}else{
		$mail = new Zend_Mail_Storage_Imap($configArray);
	}
	echo $mail->countMessages().' messages found'.$lineBreak.$lineBreak;
	$messageNumber = 1;
	foreach ($mail as $messageNum => $message) {
		$partNumber = 1;
		$attachmentNumber = 0;
		$mainHeaders = $message->getHeaders();
		if($message->isMultipart()){//Handle Multi part message
			$numParts = $message->countParts();
			while ($partNumber <= $numParts){
				$part = $message->getPart($partNumber);
				$partHeaders = $part->getHeaders();
				if (strtok($partHeaders['content-type'], ';') == 'multipart/alternative'){
					//This is a message with alternate bodies (parts)
					$numMultiParts = $part->countParts();
					$multiPartNumber = 1;
					while ($multiPartNumber <= $numMultiParts){
						$multiPart = $part->getPart($multiPartNumber);
						$multiPartHeaders = $multiPart->getHeaders();
						//Get both types of email
						if (strtok($multiPartHeaders['content-type'], ';') == 'text/plain' AND !stristr($multiPartHeaders['content-type'],'name')){
							$textBody = $multiPart->getContent();
						}elseif(strtok($multiPartHeaders['content-type'], ';') == 'text/html' AND !stristr($multiPartHeaders['content-type'],'name')){
							$htmlBody = $multiPart->getContent();
						}
						$multiPartNumber++;
					}
					$body =(isset($textBody)) ? $textBody : stripHTML($htmlBody);  // we really want text, but if we get html convert it
				}elseif ((strtok($partHeaders['content-type'], ';') == 'text/plain' OR strtok($partHeaders['content-type'], ';') == 'text/html') AND !stristr($partHeaders['content-type'],'name')){
					if (strtok($partHeaders['content-type'], ';') == 'text/plain'){
						$textBody = $part->getContent();
					}elseif(strtok($partHeaders['content-type'], ';') == 'text/html'){
						$htmlBody = $part->getContent();
					}
					$body =(isset($textBody)) ? $textBody : stripHTML($htmlBody);  // we really want text, but if we get html convert it
				}else{
					//Deal with attachments
					if(isset($partHeaders['content-transfer-encoding'])){
						//Determine encoding
						if ($partHeaders['content-transfer-encoding'] == 'base64'){
							$attachment[$attachmentNumber] = base64_decode($part->getContent());
						}elseif($partHeaders['content-transfer-encoding'] == 'quoted-printable'){
							$attachment[$attachmentNumber] = quoted_printable_decode($part->getContent());
						}else{
							$attachment[$attachmentNumber] = $part->getContent();
						}
						//Determine and name
						$contentTypeArray = explode('=',$partHeaders['content-type']);
						$fileTypeArray = explode(';',$contentTypeArray[0]);
						$attachmentType[$attachmentNumber] = $fileTypeArray[0];
						$dispositionArray = explode('=',$partHeaders['content-disposition']);
						$attachmentFileName[$attachmentNumber] = str_replace('"','',$dispositionArray[1]);
						$attachmentNumber++;
					}
				}
				$partNumber++;
			}
			unset($partNumber);
		}else{
			$body = $message->getContent();
		}
		//Deal with non utf-8 encoded email
		/**$encodingType = mb_detect_encoding($body) ;
		if($encodingType != "UTF-8" AND !mb_check_encoding($body,"UTF-8")){
			$body = utf8_encode($body);
			$subject = utf8_encode($mainHeaders['subject']);
		}else{
			$subject = $mainHeaders['subject'];
		}
		**/
		$subject = $mainHeaders['subject'];
		$body = addslashes($body);
		$subject = addslashes($subject);
		// Deal with the item
		$newItem = (!stristr($subject,'[AIMS-'))	? true : false;
		if ($newItem){
			$itemID = DB::newID(OOZ_SET_TABLE_PREFIX.'items','item_id');
			$columnArray['item_id'] = $itemID;
		}
		$time = time();
		if ($newItem){
			$columnArray['create_date'] = $time;
		}
		$columnArray['core_log_updated'] = $time;
		if ($newItem){
			$columnArray['item_type_id'] = $inboundEmailSettings['ITEM_TYPE_ID_'.$i];
		}
		//Set item title
		if ($newItem){
			$columnArray['item_title'] = $subject;
		}
		$fromArray = explode('<',$mainHeaders['from']);
		$fromAddress = str_replace('>','',$fromArray[1]);
		$atPosition = strpos($fromAddress,'@');
		if($inboundEmailSettings['MATCH_METHOD_'.$i] == 'domain'){
			$sql = "SELECT user_id FROM ".OOZ_SET_TABLE_PREFIX."users WHERE user_name = '".substr($fromAddress,$atPosition)."'";
		}else{
			$sql = "SELECT user_id FROM ".OOZ_SET_TABLE_PREFIX."users WHERE email = '".$fromAddress."'";
		}
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		if (DB::numRows($result) == 0){ //No match so default assign
			$userID = $inboundEmailSettings['USER_ID_'.$i];
			//amend email body to include the user
			$body = OOZ_TXT_592.": ".$fromAddress."\n\n".$body;
		}else{
			$row = DB::fetchArray($result);
			$userID = $row['user_id'];
		}
		if ($newItem){
			//Set item security
			if ($inboundEmailSettings['OWNER_'.$i] == ''){
				$columnArray['user_security'] = $userID;
			}else{
				$columnArray['user_security'] = $inboundEmailSettings['OWNER_'.$i];
			}
			$columnArray['creator_security'] = $userID;
			$columnArray['group_security'] = $itemRow['group_security'];
			//Set custom field values
			$customFieldValueArray = explode(',',$inboundEmailSettings['CUSTOM_FIELD_POPULATION_'.$i]);
			if (is_array($customFieldValueArray)){
				foreach ($customFieldValueArray as $customFieldKey){
					$customFieldArray = explode('=',$customFieldKey);
					$columnArray[trim($customFieldArray[0])] = addslashes(trim($customFieldArray[1]));
				}
			}
			//Set email body assignment
			$columnArray['custom_field_'.$inboundEmailSettings['EMAIL_BODY_CUSTOM_FIELD_ID_'.$i]] = $body;
		}
		if ($newItem){
			//Create new item
			$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX.'items',$columnArray);
			$success =(DB::query($sql, DSN, OOZ_SET_SHOW_SQL)) ? true : false;
			$actionArray = $columnArray;
			stripslashes($actionArray['item_title']);
			stripslashes($actionArray['custom_field_'.$inboundEmailSettings['EMAIL_BODY_CUSTOM_FIELD_ID_'.$i]]);
		}else{
			//Update existing item with last log update date
			$subjectArray = explode('-',$subject);
			$endPosition = stripos($subjectArray[1],']');
			$itemID = substr($subjectArray[1],0,$endPosition);
			$condition = "WHERE item_id = '".$itemID."'";
			$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX.'items',$columnArray,$condition);
			$success =(DB::query($sql, DSN, OOZ_SET_SHOW_SQL)) ? true : false;
			$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX.'items',array('*'),$condition);
			$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			$actionArray = DB::fetchArray($result);
			$actionArray['log_entry'] = $body;
		}
		unset($columnArray);
		// Add log entry
		if($newItem){
			$columnArray['log_text'] = OOZ_TXT_598;
			$SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence');
		}else{
			$columnArray['log_text'] = $body;
			$condition = "WHERE item_id='$itemID'";
			$SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
		}
		//$columnArray['id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
		$columnArray['id'] = NULL;
		$columnArray['item_id'] = $itemID;
		$columnArray['create_date'] = time();
		$columnArray['item_identifier'] = 0; //0 Reserved for item log update
		$columnArray['log_item_sequence'] = $SequenceID;
		$columnArray['security_id'] = $userID;
		$columnArray['role_id'] = 5;
		// Insert into log table
		$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
		$success =(DB::query($sql, DSN, OOZ_SET_SHOW_SQL)) ? true : false;
		unset($columnArray);
		//Add attachments
		$count = 0;
		if ($attachmentNumber > 0){
			while ($count < $attachmentNumber){
				if ($attachmentFileName[$count] != ''){
					// Save the attachment
					$handle = fopen(OOZ_SET_ATTACHMENTS_PATH.$time.'_'.$attachmentFileName[$count], 'w');
					$attachmentSize = fwrite($handle, $attachment[$count]);
					fclose($handle);
					$time = time();
					// Create new attachment entry
					$attachmentColumnArray['id'] = DB::newID(OOZ_SET_TABLE_PREFIX.'item_attachments','id');
					$attachmentColumnArray['item_id'] = $itemID;
					$attachmentColumnArray['file_name'] = $time.'_'.$attachmentFileName[$count];
					$attachmentColumnArray['file_type'] = $attachmentType[$count];
					$attachmentColumnArray['file_size'] = $attachmentSize;
					$attachmentColumnArray['added_by'] = $userID;
					$attachmentColumnArray['create_date'] =  $time;
					$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'item_attachments', $attachmentColumnArray);
					DB::query($sql, DSN);
					unset($attachmentColumnArray);
				}
				$count++;
			}
			unset($attachmentNumber);
		}
		//Send email response using defined notification action
		require_once OOZ_SET_INSTALL_PATH . 'actions/Email_Notifications.actions.php';
		if($newItem){
			$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "action_definitions WHERE action_id = '" . $inboundEmailSettings['ACTION_NAME_CREATE_'.$i] . "' AND enabled = 'Yes'";
		}else{
			$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "action_definitions WHERE action_id = '" . $inboundEmailSettings['ACTION_NAME_UPDATE_'.$i] . "' AND enabled = 'Yes'";
		}
		$resultactionPackage = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$rowActionPackage = DB::fetchArray($resultactionPackage);
		executeSendEmail($itemID, $actionArray, $rowActionPackage['action_condition_pre'], $rowActionPackage['action_condition_post'], $rowActionPackage['action_parameters'], $rowActionPackage['action_data'],$rowActionPackage['action_type'], '');
		unset($newItem);
		unset($actionArray);
		if ($success){
			$mail->removeMessage($messageNumber);
			echo 'Sucessfully processed and removed message number: '.$messageNumber.$lineBreak.'The message subject is :'.$subject.$lineBreak.$lineBreak;
			$messageNumber++;
		}else{
			echo 'Unable to process message number: '.$messageNumber.' - processing has been halted.'.$lineBreak.'The message subject is :'.$subject;
			die;
		}
	}//end mesages
	$i++;
}//end email profile
/*
 * Strip out HTML content from emails
 */
function stripHTML($text){
	$search = array ("'<script[^>]*?>.*?</script>'si",  // Strip out javascript
                 "'<[/!]*?[^<>]*?>'si",          // Strip out HTML tags
                 "'([rn])[s]+'",                // Strip out white space
                 "'&(quot|#34);'i",                // Replace HTML entities
                 "'&(amp|#38);'i",
                 "'&(lt|#60);'i",
                 "'&(gt|#62);'i",
                 "'&(nbsp|#160);'i",
                 "'&(iexcl|#161);'i",
                 "'&(cent|#162);'i",
                 "'&(pound|#163);'i",
                 "'&(copy|#169);'i",
                 "'&#(d+);'e");                    
	$replace = array ("",
                 "",
                 "\1",
                 "\"",
                 "&",
                 "<",
                 ">",
                 " ",
	chr(161),
	chr(162),
	chr(163),
	chr(169),
                 "chr(\1)");
	return preg_replace($search, $replace, $text);
}
?>