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
// Complex Type "Game":
$server->wsdl->addComplexType(
    'user_data', // the type's name
    'complexType',
    'struct',
    'all',
    '',
    array(
        'user_id' => array('name'=>'user_id','type'=>'xsd:int'),
        'role' => array('name'=>'role','type'=>'xsd:int'),
    )
);
$server->register(
			'getUserDataByName',
			array(
				"username" => "xsd:string",
			 	"password" => "xsd:string",
			  	"name" =>"xsd:string",
				),
			array('result' => 'xsd:bool', 'showResult' => 'tns:user_data'),
			"Get user data",
			"urn:TTS#GetUserDataByName",
			'rpc', 
			"encoded",
			'Get User Data By Name from TTS '  // documentation
); 

// This web service will get user data by name from TTS.
function getUserDataByName($username, $password, $name) 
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
		 		$resulr = check_data_empty('Name', $name, '-5');
		 		if( ! isset($result->faultcode)) 
				{
		  			define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
					$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
					mysql_select_db(OOZ_SET_DATABASE_NAME);
		  			$user_id = checkUserNameExist($name);
					if($user_id == false){
						$result = new soap_fault('-6','Invalid User Name','Please enter Right Name');
					}
					else
					{
						$user_data = get_user_data_by_name($name);
						$result = array("result" => true, "showResult" => $user_data);
					}
				}
			}
			else
			{
				// Error if Invalid user name or password
				$result = new soap_fault('-4','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
			}
		}
	}
	return $result;
}

// Check user name is exist or not 
function checkUserNameExist($user_name)
{
	$checkUserQuery = "SELECT `user_id` FROM `aims_users` WHERE `user_name` = '$user_name'";
	$resultQuery = mysql_query($checkUserQuery);
	$userId= mysql_fetch_row($resultQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		return $userId[0];
	} else {
		return false;
	}
}

// Get user data by user name 
function get_user_data_by_name($user_name)
{
	$checkUserQuery = "SELECT user_id, role FROM `aims_users` WHERE `user_name` = '$user_name'";
	$resultQuery = mysql_query($checkUserQuery);
	$user= mysql_fetch_assoc($resultQuery);
	if (mysql_num_rows($resultQuery) > 0) {
		return $user;
	} else {
		return false;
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