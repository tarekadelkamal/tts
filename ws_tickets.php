<?php
error_reporting(0);
//call library 
require_once ('nusoap.php'); 
require_once('oozfw/lib/ooz_xml.class.php');
$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value) {
	define($key, $value);
}
$ws_user_name = $settings['UUserName'];
$ws_password  = $settings['UPassword'];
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
        'ticket_id' => array('name'=>'ticket_id','type'=>'xsd:int'),
        'customer_name' => array('name'=>'customer_name','type'=>'xsd:string'),
        'compound_name' => array('name'=>'compound_name','type'=>'xsd:string'),
        'villa_no' => array('name'=>'villa_no','type'=>'xsd:string'),
        'TicketStatus' => array('name'=>'TicketStatus','type'=>'xsd:string'),
        'ProblemType' => array('name'=>'ProblemType','type'=>'xsd:string'),
        'CreationDate' => array('name'=>'CreationDate','type'=>'xsd:string'),
        'STBMacAddress' => array('name'=>'STBMacAddress','type'=>'xsd:string'),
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

// Complex Type "ticket_comment":
$server->wsdl->addComplexType(
    'ticket_comment',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'user_name' => array('name'=>'user_id','type'=>'xsd:string'),
        'comment_time' => array('name'=>'comment_time','type'=>'xsd:int'),
        'comment' => array('name'=>'comment','type'=>'xsd:string'),
    )
);

// Complex Type "ticket_comment_array":
$server->wsdl->addComplexType(
    'ticket_comment_array',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
    array(),
    array(
        array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:ticket_comment[]')
    ),
    'tns:ticket_comment'
);


// Get ticket data by ticket id from TTS
$server->register(
	'getTicketDataByID',
	array(
		"username" => "xsd:string",
		"password" => "xsd:string",
		"ticketID" =>"xsd:string",
	),
	array('result' => 'xsd:bool', 'showResult' => 'tns:ticket_data'),
	"Get tickets data by id",
	"urn:TTS#getTicketDataByID",
	'rpc', 
	"encoded",
	'Get ticket data by ticket id from TTS'  // documentation
); 

// List tickets by group from TTS
$server->register(
	'listTicketsByGroup',
	array(
		"username" => "xsd:string",
		"password" => "xsd:string",
		"groupID" =>"xsd:int",
	),
	array('result' => 'xsd:bool', 'showResult' => 'tns:ticket_data_array'),
	"List tickets by group",
	"urn:TTS#ListTicketsByGroup",
	'rpc', 
	"encoded",
	'List tickets by group from TTS'  // documentation
); 

// List tickets by user id from TTS
$server->register(
	'listTicketsByUser',
	array(
		"username" => "xsd:string",
		"password" => "xsd:string",
		"user_id" =>"xsd:string",
	),
	array('result' => 'xsd:bool', 'showResult' => 'tns:ticket_data_array'),
	"List tickets by user",
	"urn:TTS#ListTicketsByUser",
	'rpc', 
	"encoded",
	'List tickets by user from TTS'  // documentation
); 

// Get ticket logs by ticket id from TTS
$server->register(
	'getTicketCommentsByID',
	array(
		"username" => "xsd:string",
		"password" => "xsd:string",
		"ticketID" =>"xsd:int",
		"type" =>"xsd:int",
	),
	array('result' => 'xsd:bool', 'showResult' => 'tns:ticket_comment_array'),
	"Get ticket comments by ticket id",
	"urn:TTS#getTicketCommentsByID",
	'rpc', 
	"encoded",
	'Get ticket comments by ticket id from TTS'  // documentation
); 


// This web service will list tickets by group id from TTS.
function getTicketDataByID($username, $password, $ticket_id) 
{
	// Check if user name and password has already been entered
	$result = check_data_empty('User Name', $username, '-2');
	if ( ! isset($result->faultcode))
	{
		$result = check_data_empty('Password', $password, '-3');
		if ( ! isset($result->faultcode))
		{
			global $ws_user_name, $ws_password;
			// Check if user name and password are valid
		 	if($username == $ws_user_name && $password == $ws_password)
		 	{
		 		$result = check_data_empty('Ticket ID', $ticket_id, '-5');
		 		if( ! isset($result->faultcode)) 
				{
		  			define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
					$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
					mysql_select_db(OOZ_SET_DATABASE_NAME);
		  			$ticket_id = check_ticket_id_exist($ticket_id);
					if($ticket_id == FALSE){
						$result = new soap_fault('-6','Invalid Ticket ID','Please enter Right Ticket ID');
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
				$result = new soap_fault('17','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
			}
		}
	}
	return $result;
}

// This web service will list tickets by group id from TTS.
function listTicketsByGroup($username, $password, $group_id) 
{
	// Check if user name and password has already been entered
	$result = check_data_empty('User Name', $username, '-2');
	if ( ! isset($result->faultcode))
	{
		$result = check_data_empty('Password', $password, '-3');
		if ( ! isset($result->faultcode))
		{
			global $ws_user_name, $ws_password;
			// Check if user name and password are valid
		 	if($username == $ws_user_name && $password == $ws_password)
		 	{
		 		$result = check_data_empty('Group ID', $group_id, '-5');
		 		if( ! isset($result->faultcode)) 
				{
		  			define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
					$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
					mysql_select_db(OOZ_SET_DATABASE_NAME);
		  			$group_id = check_group_id_exist($group_id);
					if($group_id == FALSE){
						$result = new soap_fault('-6','Invalid Group ID','Please enter Right Group ID');
					}
					else
					{
						$ticket_data = get_tickets_by_group($group_id);
						$result = array("result" => true, "showResult" => $ticket_data);
					}
				}
			}
			else
			{
				// Error if Invalid user name or password
				$result = new soap_fault('17','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
			}
		}
	}
	return $result;
}

// This function will list tickets by user id from TTS.
function listTicketsByUser($username, $password, $user_id) 
{
	// Check if user name and password has already been entered
	$result = check_data_empty('User Name', $username, '-2');
	if ( ! isset($result->faultcode))
	{
		$result = check_data_empty('Password', $password, '-3');
		if ( ! isset($result->faultcode))
		{
			global $ws_user_name, $ws_password;
			// Check if user name and password are valid
		 	if($username == $ws_user_name && $password == $ws_password)
		 	{
		 		$result = check_data_empty('User ID', $user_id, '-5');
		 		if( ! isset($result->faultcode)) 
				{
		  			define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
					$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
					mysql_select_db(OOZ_SET_DATABASE_NAME);
		  			$user_id = check_user_id_exist($user_id);
					if($user_id == FALSE){
						$result = new soap_fault('-6','Invalid Group ID','Please enter Right User ID');
					}
					else
					{
						$ticket_data = get_tickets_by_user($user_id);
						$result = array("result" => true, "showResult" => $ticket_data);
					}
				}
			}
			else
			{
				// Error if Invalid user name or password
				$result = new soap_fault('17','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
			}
		}
	}
	return $result;
}


// This web service will list tickets by group id from TTS.
function getTicketCommentsByID($username, $password, $ticket_id, $type) 
{
	// Check if user name and password has already been entered
	$result = check_data_empty('User Name', $username, '-2');
	if ( ! isset($result->faultcode))
	{
		$result = check_data_empty('Password', $password, '-3');
		if ( ! isset($result->faultcode))
		{
			global $ws_user_name, $ws_password;
			// Check if user name and password are valid
		 	if($username == $ws_user_name && $password == $ws_password)
		 	{
		 		$result = check_data_empty('Ticket ID', $ticket_id, '-5');
		 		if( ! isset($result->faultcode)) 
				{
					$result = check_data_empty('Type', $type, '-6');
			 		if( ! isset($result->faultcode)) 
					{
			  			define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
						$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
						mysql_select_db(OOZ_SET_DATABASE_NAME);
			  			$ticket_id = check_ticket_id_exist($ticket_id);
						if($ticket_id == FALSE){
							$result = new soap_fault('-7','Invalid Ticket ID','Please enter Right Ticket ID');
						}
						else
						{
							$ticket_data = get_comments_by_ticket_id($ticket_id, $type);
							//print_r($ticket_data); die;
							if ($ticket_data != FALSE)
							{
								$result = array("result" => TRUE, "showResult" => $ticket_data);
							}
							else 
							{
								$ticket_data = Array ('' => Array('user_name' => '', 'comment_time' => '', 'comment' => '') );
								$result = array("result" => 0, "showResult" => $ticket_data);
							}
						}
					}
				}
			}
			else
			{
				// Error if Invalid user name or password
				$result = new soap_fault('17','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
			}
		}
	}
	return $result;
}


// Check group id is exist or not 
function check_group_id_exist($group_id)
{
	$checkUserQuery = "SELECT `group_id` FROM `aims_groups` WHERE `group_id` = '$group_id'";
	$resultQuery = mysql_query($checkUserQuery);
	$group_id = mysql_fetch_row($resultQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		return $group_id[0];
	} else {
		return FALSE;
	}
}

// Check group id is exist or not 
function check_user_id_exist($user_id)
{
	$checkUserQuery = "SELECT `user_id` FROM `aims_users` WHERE `user_id` = '$user_id'";
	$resultQuery = mysql_query($checkUserQuery);
	$user_id = mysql_fetch_row($resultQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		return $user_id[0];
	} else {
		return FALSE;
	}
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
	$ticketQuery = "SELECT item_id AS ticket_id, custom_field_27 AS customer_name, custom_field_15 AS compound_name, custom_field_51 AS villa_no,
						custom_field_3 AS TicketStatus, custom_field_18 AS ProblemType, create_date AS CreationDate, custom_field_53 AS STBMacAddress
						FROM aims_items
						WHERE item_id = '$ticket_id'
						LIMIT 1";
	$resultQuery = mysql_query($ticketQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		$ticket_data = mysql_fetch_assoc($resultQuery);
		return $ticket_data;
	} else {
		return FALSE;
	}
}


// Get tickets by group id
function get_tickets_by_group($group_id)
{
	$listTicketsQuery = "SELECT item_id AS ticket_id, custom_field_27 AS customer_name, custom_field_15 AS compound_name, custom_field_51 AS villa_no,
						custom_field_3 AS TicketStatus, custom_field_18 AS ProblemType, create_date AS CreationDate, custom_field_53 AS STBMacAddress
						FROM aims_items
						WHERE group_security = '$group_id' AND custom_field_3 != 'Closed'
						LIMIT 100";
	$resultQuery = mysql_query($listTicketsQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		$list = array();
		while($row = mysql_fetch_assoc($resultQuery))
		{
    		array_push($list, array('ticket_id' => $row['ticket_id'], 'customer_name' => $row['customer_name'], 'compound_name' => $row['compound_name'], 'villa_no' => $row['villa_no'],
			'TicketStatus' => $row['TicketStatus'], 'ProblemType' => $row['ProblemType'], 'CreationDate' => $row['CreationDate'], 'STBMacAddress' => $row['STBMacAddress']));
		}
		return $list;
	} else {
		return FALSE;
	}
}


// Get tickets by user id
function get_tickets_by_user($user_id)
{
	$listTicketsQuery = "SELECT item_id AS ticket_id, custom_field_27 AS customer_name, custom_field_15 AS compound_name, custom_field_51 AS villa_no,
						custom_field_3 AS TicketStatus, custom_field_18 AS ProblemType, create_date AS CreationDate, custom_field_53 AS STBMacAddress
						FROM aims_items
						WHERE user_security = '$user_id' AND custom_field_3 != 'Closed'
						LIMIT 100";
	$resultQuery = mysql_query($listTicketsQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		$list = array();
		while($row = mysql_fetch_assoc($resultQuery))
		{
    		array_push($list, array('ticket_id' => $row['ticket_id'], 'customer_name' => $row['customer_name'], 'compound_name' => $row['compound_name'], 'villa_no' => $row['villa_no'],
			'TicketStatus' => $row['TicketStatus'], 'ProblemType' => $row['ProblemType'], 'CreationDate' => $row['CreationDate'], 'STBMacAddress' => $row['STBMacAddress']));
		}
		return $list;
	} else {
		return FALSE;
	}
}

// Get comments by ticket id
function get_comments_by_ticket_id($ticket_id, $type)
{
	$list_comments_query = "SELECT u.user_name , ic.`time` AS comment_time, ic.comment
						FROM aims_item_comments AS ic
						JOIN aims_users AS u ON ic.user_id = u.user_id
						WHERE ic.item_id = '$ticket_id' AND ic.type = '$type'";
	$result_query = mysql_query($list_comments_query);
	if (mysql_num_rows($result_query) > 0) {
		$list = array();
		while($row = mysql_fetch_assoc($result_query))
		{
    		array_push($list, array('user_name' => $row['user_name'], 'comment_time' => $row['comment_time'], 'comment' => $row['comment']));
		}
		return $list;
	} else {
		return FALSE;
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