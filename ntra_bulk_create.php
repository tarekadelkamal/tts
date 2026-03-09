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


// SELECT  security_id FROM FILES
$query_file = "SELECT  user_id, id FROM ".OOZ_SET_TABLE_PREFIX. "files WHERE `active` = '1' ORDER BY id DESC LIMIT 1" ;
$result_file = mysql_query($query_file);
if (mysql_num_rows($result_file) > 0)
{
	$row_file = mysql_fetch_row($result_file);
	$user_id = $row_file[0];
	$file_id = $row_file[1];
}
else 
{
	echo 'There are no files uploaded, please upload NTRA file and try again. ';
	exit();
}

$_REQUEST['func'] = 'searchForCustomer';
/** Include path **/
set_include_path(get_include_path() . PATH_SEPARATOR . 'PHPExcelClasses/');
	
/** PHPExcel_IOFactory */
include 'PHPExcel/IOFactory.php';
$inputFileName = './writeable/itemAttachments/newattach/ntra_bulk_create.csv';
// using IOFactory to identify the format;
$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
$sheetData = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
$count_data =  count($sheetData);
if ($count_data <= 501 && is_numeric($sheetData[2]['A']) && is_numeric($sheetData[2]['B'])) {
	include('ajax.php');

	$updated_tickets_arr = array();
	$created_tickets_arr = array();
	for ($i=2; $i <= $count_data; $i++) 
	{
		$_POST['ADSLAreaCode'] = $sheetData[$i]['A'];
		$_POST['ADSLPhoneNumber'] = $sheetData[$i]['B'];
		$_POST['custom_field_21'] = $sheetData[$i]['C'];
		// Check if this ADSL have any Non closed ticket then update it with the following criteria
		$ticket_data = check_ticket_exist($sheetData[$i]['A'], $sheetData[$i]['B']);
		$item_id = $ticket_data['0'];
		$group_security = $ticket_data['1'];
		if ($ticket_data)
		{
			// E-Mail should be sent to specific groups
			
			// Noc
			if ($group_security == '4')
			{
				$mail_val = 'noc@tedata.net';
				//$mail_val = 'ahmed.elfeel@tedata.net';
				$updated_tickets_arr[$mail_val][$i] = $item_id;
				// Mail should be sent to 'noc@tedata.net' and cc 'Icareteamleaders@tedata.net'
			}	
				// Data Center Unit - DCU
			if ($group_security == '23')
			{
					// Mail should be sent to 'sd@tedata.net' and cc 'Icareteamleaders@tedata.net'
					$mail_val = 'sd@tedata.net';
					//$mail_val = 'ahmed.elfeel@tedata.net';
					$updated_tickets_arr[$mail_val][$i] = $item_id;
			}
			// Alex MCU Field Support
			if ($group_security == '18')
			{
					// Mail should be sent to 'visits-alex@tedata.net' and cc 'Icareteamleaders@tedata.net'
					$mail_val = 'visits-alex@tedata.net';
					//$mail_val = 'ahmed.elfeel@tedata.net';
					$updated_tickets_arr[$mail_val][$i] = $item_id;
			}
			// Installation - Operations
			if ($group_security == '39')
			{
					// Mail should be sent to 'network.maintenance@tedata.net' and cc 'Icareteamleaders@tedata.net'
					$mail_val = 'network.maintenance@tedata.net';
					//$mail_val = 'ahmed.elfeel@tedata.net';
					$updated_tickets_arr[$mail_val][$i] = $item_id;
			}
			// IU Maintenance
			if ($group_security == '20')
			{
					// Mail should be sent to 'MassopsMaintenance@tedata.net' and cc 'Icareteamleaders@tedata.net'
					$mail_val = 'MassopsMaintenance@tedata.net';
					//$mail_val = 'ahmed.elfeel@tedata.net';
					$updated_tickets_arr[$mail_val][$i] = $item_id;
			}
			// Maintenance Visits
			if ($group_security == '40')
			{
					// Mail should be sent to 'FOMaintenanceVisits@tedata.net' and cc 'Icareteamleaders@tedata.net'
					$mail_val = 'FOMaintenanceVisits@tedata.net';
					//$mail_val = 'ahmed.elfeel@tedata.net';
					$updated_tickets_arr[$mail_val][$i] = $item_id;
			}
			// Mansoura MCU Field Support
			if ($group_security == '29')
			{
					// Mail should be sent to 'Fieldsupport-Mans@tedata.net' and cc 'Icareteamleaders@tedata.net'
					$mail_val = 'Fieldsupport-Mans@tedata.net';
					//$mail_val = 'ahmed.elfeel@tedata.net';
					$updated_tickets_arr[$mail_val][$i] = $item_id;
			}
				
				// MCU Field Support
			if ($group_security == '3')
			{
					// Mail should be sent to 'directsupport@tedata.net' and cc 'Icareteamleaders@tedata.net'
					$mail_val = 'directsupport@tedata.net';
					//$mail_val = 'ahmed.elfeel@tedata.net';
					$updated_tickets_arr[$mail_val][$i] = $item_id;
			}	
				// OPENETSEC
			if ($group_security == '406')
			{
					// Mail should be sent to 'opnetsec@tedata.net' and cc 'Icareteamleaders@tedata.net'
					$mail_val = 'opnetsec@tedata.net';
					//$mail_val = 'ahmed.elfeel@tedata.net';
					$updated_tickets_arr[$mail_val][$i] = $item_id;
			}
			else 
			{		
					// Business Technical Support - CC Second Level Support - CC-Follow up - CC-Online Support - CC-Reapers 404 - CC-Service Activation 403
					// CC-VIP 48 - CC-Xceed Technical 405 - CC-XceedBasic 401 - Dsat 414 - I Care 34 - MCU Call Center 2 - Prime Care 411 - VIP-Followup 51
					if ($group_security == '33' OR $group_security == '31' OR $group_security == '49' OR $group_security == '407' OR $group_security == '404' OR $group_security == '403' OR 
					$group_security == '48' OR $group_security == '405' OR $group_security == '401' OR $group_security == '414' OR $group_security == '34' OR $group_security == '2' OR $group_security == '411' OR $group_security == '51')
					{
						// Mail should be sent to 'icare@tedata.net' and cc 'Icareteamleaders@tedata.net'
						$mail_val = 'icare@tedata.net';
						//$mail_val = 'ahmed.elfeel@tedata.net';
						$updated_tickets_arr[$mail_val][$i] = $item_id;
					}
			}
			$ntra_complaint_no = $sheetData[$i]['C'];
			// update priorty to NTRA and NTRA Complaint No 
			$query = "UPDATE ".OOZ_SET_TABLE_PREFIX. "items SET custom_field_21 = $ntra_complaint_no, custom_field_2 = 'NTRA' WHERE item_id = $item_id";
			$result= mysql_query($query);

			// update log file.
	 		$condition = "WHERE item_id='$itemID'";
			$SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
			$log_item_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
			$log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
			$log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
			$log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
			$columnArray['item_id'] = $itemID;
			$columnArray['create_date'] = time();
			$columnArray['item_identifier'] = 1;
			$columnArray['log_item_sequence'] = 0 ;

			$columnArray['security_id'] = $user_id;
			$columnArray['status_text'] = "NTRA";

			// Insert status into log table
			$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
			$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			unset($columnArray['status_text']);
			// Insert NTRA cmplaint into log table
			$columnArray['log_text'] = "NTRA Complaint updated";
			// Insert status into log table
			$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
			$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		} 
		else
		{
			if (is_numeric($_POST['ADSLAreaCode']) && is_numeric($_POST['ADSLPhoneNumber']))
			{
				echo "</br> ADSL No : ".$sheetData[$i]['A'].' - '.$sheetData[$i]['B'];
				$_POST['bulkCreate'] = 'yes';
				$created_tickets_arr['item_id'] = $item_id;
				$resultSearch = searchForCustomer();
				//Start static data
				$_POST['item_title'] 	  = 'NTRA Complaint ';
				$_POST['creator_security']= $user_id;
				$_POST['group_security']  = 34;
				$_POST['user_security']   = 3;
				$_POST['custom_field_19'] = 'ADSL';
				$_POST['custom_field_18'] = 'NTRA Complaint';
				$_POST['custom_field_2']  = 'NTRA';
				$_POST['custom_field_3']  = 'Open';
				$_POST['custom_field_42'] = 'NTRA Complaint';
				$_POST['custom_field_13'] = 'Other';	
				$_POST['custom_field_20'] = 'NTRA';
				$_POST['custom_field_34'] = 'Consumer';
				$_POST['custom_field_5']  = 'NO';
				$_POST['custom_field_10'] = 'NO';
				$_POST['custom_field_30'] = '';
				$_POST['custom_field_4']  = 'Please Select'; // Hidden field
				$_POST['MAX_FILE_SIZE']   = '5000000'; // Hidden field
				$_POST['item_type_id']    = '1'; // Hidden field
				$_POST['custom_field_23'] = 'NO';
				$_POST['custom_field_44'] = '';
				$_POST['submit_button']   = 'Add';
				// End static data
				$_POST['username'] = '';
				$_POST['AccountNumber'] = '';
				foreach ($resultSearch as $key => $value) {
					$_POST[$key] = $value;
				}
				// Remove unwanted form variables
				unset ($_POST['submit'],$_POST['ADSLAreaCode'],$_POST['ADSLPhoneNumber'], $_POST['username'], $_POST['AccountNumber'], $_POST['9'], $_POST['10'], $_POST['custom_field_4']);
				if (empty($_POST['custom_field_22']) OR empty($_POST['custom_field_38']) OR empty($_POST['custom_field_37']) OR empty($_POST['custom_field_39']) OR empty($_POST['custom_field_40'])){
					echo " has not created.";
				} else {
					addItem();
				}
			}
		}
		
	}
	unset($_POST);
	/*echo "<pre>";
	print_r($updated_tickets_arr);
	echo "</pre>";
	*/
	if ($created_tickets_arr['item_id']){
		// Send E-mail with all created tickets numbers to the following mailing list
		$headers  = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
		$headers .= 'From: TTS <TTS@TEDATA.NET>' . "\r\n";
		$headers .= 'Cc: Icareteamleaders@tedata.net' . "\r\n";
		//$headers .= 'Cc: ahmed.elfeel@tedata.net' . "\r\n";
		$message = 'Dear Sir,<br>Appreciate to finalize these tickets ASAP as it’s related to NTRA :<br>"'.implode(', ', $created_tickets_arr['item_id']).'"';
		$to = 'icare@tedata.net';
		//$to = 'ahmed.elfeel@tedata.net';
		mail($to, 'NTRA Complaints – Supporter Group Name – Date', $message, $headers);
	}
	
	if ($updated_tickets_arr)
	{ 
		// Send E-mail with all updated tickets number to the following maoiling list 
		$headers  = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
		$headers .= 'From: TTS <TTS@TEDATA.NET>' . "\r\n";
		$headers .= 'Cc: Icareteamleaders@tedata.net' . "\r\n";
		//$headers .= 'Cc: ahmed.elfeel@tedata.net' . "\r\n";
		$message='Dear Sir,<br>Appreciate to finalize these tickets ASAP as it’s related to NTRA';
		foreach ($updated_tickets_arr as $key => $val) {
			$message = 'Dear Sir,<br>Appreciate to finalize these tickets ASAP as it’s related to NTRA :<br>"'.implode(', ', $val).'"';
			$to = $key;
			mail($to, 'NTRA Complaints – Group Name – Date', $message, $headers);
		}
	}
	
	// update active field in table files ..  
	$query_update_file = "UPDATE ".OOZ_SET_TABLE_PREFIX. "files SET  active = '0' WHERE id = $file_id";
	$result_update_file= mysql_query($query_update_file);
}

function lastID($tableName, $columnName, $condition = '')
{
	$sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}

function check_ticket_exist($area_code, $adsl_phone_number)
{
	$query = 'SELECT item_id, group_security FROM '.OOZ_SET_TABLE_PREFIX. "items WHERE custom_field_3 != 'Closed' AND areacode = $area_code AND custom_field_25 = $adsl_phone_number LIMIT 1";
	$result=mysql_query($query);
	if (mysql_num_rows($result) > 0) 
	{
		return mysql_fetch_row($result);
	}
	else
	{
		return FALSE;
	} 
}

?>
