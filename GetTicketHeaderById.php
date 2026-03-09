<?php
error_reporting(0);
//call library 
require_once ('nusoap.php'); 
require_once('oozfw/lib/ooz_xml.class.php');
$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value) {
	define($key, $value);
}
$ws_user_name = $settings['TicketInfoUserName'];
$ws_password  = $settings['TicketInfoPassword'];
//using soap_server to create server object 
$server = new soap_server; 
$server->configureWSDL('TTSUsers', 'urn:TTS');
$server->xml_encoding = 'UTF-8';
$server->soap_defencoding = 'UTF-8';
$server->decode_utf8 = false;
// Complex Type "ticket_data":
$server->wsdl->addComplexType(
    'ticket_data',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'AccountNumber' => array('name'=>'AccountNumber','type'=>'xsd:int'),
        'AreaCode' => array('name'=>'AreaCode','type'=>'xsd:int'),
        'ProductPhone' => array('name'=>'ProductPhone','type'=>'xsd:int'),
        'PopId' => array('name'=>'PopId','type'=>'xsd:string'),
        'DSLAM' => array('name'=>'DSLAM','type'=>'xsd:string'),
        'Frame' => array('name'=>'Frame','type'=>'xsd:string'),
        'Card' => array('name'=>'Card','type'=>'xsd:string'),
        'Port' => array('name'=>'Port','type'=>'xsd:string'),
        'ShortDescription' => array('name'=>'ShortDescription','type'=>'xsd:string'),
        'ItemTitle' => array('name'=>'ItemTitle','type'=>'xsd:string'),
        'CPE' => array('name'=>'CPE','type'=>'xsd:string'),
        'Status' => array('name'=>'Status','type'=>'xsd:string'),
        'MobileNumber' => array('name'=>'MobileNumber','type'=>'xsd:string'),
        'SupporterGroup' => array('name'=>'SupporterGroup','type'=>'xsd:string'),
        'ProblemType' => array('name'=>'ProblemType','type'=>'xsd:string'),
        'Creator' => array('name'=>'Creator','type'=>'xsd:string'),
        'TicketManager' => array('name'=>'TicketManager','type'=>'xsd:string'),
        'IsPremium' => array('name'=>'IsPremium','type'=>'xsd:string'),
        'TicketSource' => array('name'=>'TicketSource','type'=>'xsd:string'),
        'NTRAComplaintNo' => array('name'=>'NTRAComplaintNo','type'=>'xsd:string'),
        'LastMile' => array('name'=>'LastMile','type'=>'xsd:string'),
        'CustomerType' => array('name'=>'CustomerType','type'=>'xsd:string'),
        'EmailUserName' => array('name'=>'EmailUserName','type'=>'xsd:string'),
        'UserName' => array('name'=>'UserName','type'=>'xsd:string'),
        'ContactName' => array('name'=>'ContactName','type'=>'xsd:string'),
        'ContactPhoneNo' => array('name'=>'ContactPhoneNo','type'=>'xsd:string'),
        'LineOwner' => array('name'=>'LineOwner','type'=>'xsd:string'),
        'Speed' => array('name'=>'Speed','type'=>'xsd:string'),
        'ResellerName' => array('name'=>'ResellerName','type'=>'xsd:string'),
        'DSLAMTypeName' => array('name'=>'DSLAMTypeName','type'=>'xsd:string'),
        'Priority' => array('name'=>'Priority','type'=>'xsd:string'),
        'ADSLActivationDate' => array('name'=>'ADSLActivationDate','type'=>'xsd:string'),
        'onCall' => array('name'=>'onCall','type'=>'xsd:string'),
        'CPEVersion' => array('name'=>'CPEVersion','type'=>'xsd:string'),
        'IsBusiness' => array('name'=>'IsBusiness','type'=>'xsd:string'),
    )
);

// Complex Type "ticket_data_array":
$server->wsdl->addComplexType(
    'ticket_data_array',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
    array(),
    array(
        array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:ticket_data[]')
    ),
    'tns:ticket_data'
);


// Get ticket data by ticket id from TTS
$server->register(
	'GetTicketHeaderById',
	array(
		"username" => "xsd:string",
		"password" => "xsd:string",
		"ticketID" =>"xsd:string",
	),
	array('result' => 'xsd:bool', 'showResult' => 'tns:ticket_data'),
	"Get tickets info by id",
	"urn:TTS#getTicketInfoByID",
	'rpc', 
	"encoded",
	'Get ticket info by ticket id from TTS'  // documentation
); 



// This web service will list tickets by group id from TTS.
function GetTicketHeaderById($username, $password, $ticket_id) 
{
	// Check if user name and password has already been entered
	$result = check_data_empty('User Name', $username, '-1');
	if ( ! isset($result->faultcode))
	{
		$result = check_data_empty('Password', $password, '-2');
		if ( ! isset($result->faultcode))
		{
			global $ws_user_name, $ws_password;
			// Check if user name and password are valid
		 	if($username == $ws_user_name && $password == $ws_password)
		 	{
		 		$result = check_data_empty('Ticket ID', $ticket_id, '-4');
		 		if( ! isset($result->faultcode)) 
				{
		  			define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
					$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
					mysql_select_db(OOZ_SET_DATABASE_NAME);
		  			$ticket_id = check_ticket_id_exist($ticket_id);
					if($ticket_id == FALSE){
						$result = new soap_fault('-5','Invalid Ticket ID','Ticket ID Not Exist');
					}
					else
					{
						$ticket_data = get_ticket_by_id($ticket_id);
						$result = array("result" => true, "showResult" => $ticket_data);
					}
				}
			}
			else
			{
				// Error if Invalid user name or password
				$result = new soap_fault('-3','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
			}
		}
	}
	return $result;
}

// Check ticket id is exist or not 
function check_ticket_id_exist($ticket_id)
{
	$checkUserQuery = "SELECT `item_id` FROM `aims_items` WHERE `item_id` = '$ticket_id'";
	$resultQuery = mysql_query($checkUserQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		$ticket_id = mysql_fetch_row($resultQuery);
		return $ticket_id[0];
	} else {
		return FALSE;
	}
}

// Get ticket by ticket id
function get_ticket_by_id($ticket_id)
{
	$ticketQuery = "SELECT  custom_field_22 AS AccountNumber, areacode AS AreaCode, custom_field_25 AS ProductPhone,
						custom_field_8 AS PopId, custom_field_38 AS DSLAM, custom_field_37 AS Frame, custom_field_39 AS Card,
						custom_field_40 AS Port, custom_field_42 AS ShortDescription, item_title AS ItemTitle, custom_field_13 AS CPE,
						custom_field_3 AS Status, custom_field_28 AS MobileNumber, group_security AS SupporterGroup, custom_field_18 AS ProblemType,
						creator_security AS Creator, user_security AS TicketManager, custom_field_23 AS IsPremium, custom_field_20 AS TicketSource,
						custom_field_21 AS NTRAComplaintNo, custom_field_43 AS LastMile, custom_field_34 AS CustomerType, custom_field_26 AS EmailUserName,
						custom_field_45 AS UserName, custom_field_27 AS ContactName, custom_field_29 AS ContactPhoneNo, custom_field_32 AS LineOwner,
						custom_field_33 AS Speed, custom_field_36 AS ResellerName, custom_field_50 AS DSLAMTypeName, custom_field_2 AS Priority,
						custom_field_41 AS ADSLActivationDate, custom_field_10 AS onCall, custom_field_30 AS CPEVersion, custom_field_5 AS IsBusiness
						FROM aims_items
						WHERE item_id = '$ticket_id'
						LIMIT 1";
	$resultQuery = mysql_query($ticketQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		$ticket_data = mysql_fetch_assoc($resultQuery);
		$ticket_data['SupporterGroup'] = get_group_name($ticket_data['SupporterGroup']);
		$ticket_data['TicketManager'] = get_user_name($ticket_data['TicketManager']);
		$ticket_data['Creator'] = get_user_name($ticket_data['Creator']);
		return $ticket_data;
	} else {
		return FALSE;
	}
}

// Get group name by  id  
function get_group_name($group_id)
{
	$getGroupQuery = "SELECT `group_name` FROM `aims_groups` WHERE `group_id` = '$group_id'";
	$resultQuery = mysql_query($getGroupQuery);
	$group_name = mysql_fetch_row($resultQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		return $group_name[0];
	} else {
		return '';
	}
}

// Get user name by  id  
function get_user_name($user_id)
{
	$getUserQuery = "SELECT `user_name` FROM `aims_users` WHERE `user_id` = '$user_id'";
	$resultQuery = mysql_query($getUserQuery);
	$user_name = mysql_fetch_row($resultQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		return $user_name[0];
	} else {
		return '';
	}
}

// Check data was sent empty or not 
function check_data_empty($name, $element, $fault_code)
{
	if ($element == '' OR $element == '?')
	{
		$res = new soap_fault($fault_code,'Missed Input','Missing '.$name,'Please enter '.$name.' in order to proceed');
	}
	else
	{
		$res = TRUE;
	}
	return $res;
}

// create HTTP listener 
$server->service($HTTP_RAW_POST_DATA); 
exit();