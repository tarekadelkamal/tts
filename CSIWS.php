<?php
error_reporting(0);
//call library 
require_once ('nusoap.php'); 
//using soap_server to create server object 
$server = new soap_server; 
$server->configureWSDL('TTSIntegrationWithCSI', 'urn:TTS');
$server->xml_encoding = 'UTF-8';
$server->soap_defencoding = 'UTF-8';
$server->decode_utf8 = false;

$server->register(
			'get_last_ticket',
			array("username" => "xsd:string", "password" => "xsd:string", "adsl_no" => "xsd:string"),
			array("ticketCreator" => "xsd:string", "mobileNumber" => "xsd:integer", "mobileStatus" => "xsd:integer", 
			"problemType" => "xsd:string", "customerType" => "xsd:string", "tickerNumber" => "xsd:integer", "ticketStatus" => "xsd:string", "creationDate" => "xsd:string"),
			"get_last_ticket",
			"urn:TTS#get_last_ticket",
			'rpc',
			"encoded",
			'Get last ticket on TTS through CSI'        // documentation
); 

// Create the function to get last ticket for the ADSL number
function get_last_ticket($username, $password, $adsl_no) 
{
	$settings = parse_ini_file('configuration/server_settings.php');
	// Check if user name and password has already been entered
	if ($username != '' && $username !='?' && $password != '' && $password !='?') {
		// Check if user name and password are valid
	 	if($settings['CSIUserName']==$username && $settings['CSIPassword']==$password)
	 	{
	 		// Check if ADSL number has already been entered
	  		if($adsl_no!='' && $adsl_no!='?')
	  		{
	  			$adsl_no = substr($adsl_no,1);
	  			$adsl_no1 = substr($adsl_no,1);
				$areacode1 = substr($adsl_no,0,1);
				$adsl_no2 = substr($adsl_no,2);
				$areacode2 = substr($adsl_no,0,2);
				
	  			$result = array();
				$link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
			    mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
			    $rs=mysql_query("SELECT CONCAT(au.first_name, ' ', au.last_name) AS ticketCreator, custom_field_28 AS mobileNumber, custom_field_18 AS problemType, custom_field_34 AS customerType, item_id AS tickerNumber, custom_field_3 AS ticketStatus, create_date AS creationDate
								FROM aims_items AS ai
								JOIN aims_users AS au ON au.user_id = ai.creator_security 
								WHERE (custom_field_25 = '".$adsl_no1."' AND areacode = '".$areacode1."') 
								OR (custom_field_25 = '".$adsl_no2."' AND areacode = '".$areacode2."')  
								ORDER BY item_id DESC
								LIMIT 1 ",$link);
				$row=mysql_fetch_assoc($rs);
	   			if(mysql_num_rows($rs) > 0){
	   				$result['ticketCreator'] = $row['ticketCreator'];
					$result['mobileNumber']  = $row['mobileNumber'];
					((strlen ($result['mobileNumber'])) ? ((strlen ($result['mobileNumber']) == 11) ? $result['mobileStatus'] = 0 : $result['mobileStatus'] = 3) : $result['mobileStatus'] = 4 );
					$result['problemType']   = $row['problemType'];
					$result['customerType']  = $row['customerType'];
					$result['tickerNumber']  = $row['tickerNumber'];
					$result['ticketStatus']  = $row['ticketStatus'];
					$result['creationDate']  = date("d-m-Y H:i:s",$row['creationDate']);
	   			} else {
	   				// Error if There is no ticket matched with that ADSL No
					$result = new soap_fault('1','Wrong Input','There is no ticket matched with that ADSL number, '.$adsl_no,'Please enter ADSL number contains a ticket');
	   			}
			} else {
				// Error if ADSL number is empty
				$result = new soap_fault('2','Missed Input','ADSL number is required','Please enter ADSL number to get the data');
			}
		} else {
			// Error if Invalid user name or password
			$result = new soap_fault('3','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
		}
	} else {
		// Error if User name or Password are empty
		$result = new soap_fault('4','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
	}
	return $result;
} 

// create HTTP listener 
$server->service($HTTP_RAW_POST_DATA); 
exit(); 
?> 