<?php
error_reporting(0);
//call library
require_once ('nusoap.php'); 
//using soap_server to create server object 
$server = new soap_server; 
$server->configureWSDL('getCPEs', 'urn:TTS');
$server->xml_encoding = 'UTF-8';
$server->soap_defencoding = 'UTF-8';
$server->decode_utf8 = false;
$server->register(
	'getCPEs',
	array(
		"username" => "xsd:string",
		"password" => "xsd:string",
	),
	array('result' => 'tns:getCPEs'),
	"getCPEs",
	"urn:TTS#getCPEs",
	'rpc', 
	"encoded",
	'Getting CPEs from TTS'  // documentation
);

$server->wsdl->addComplexType(
    'getCPEs',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
array(),
array(array('ref' => 'SOAP-ENC:arrayType', 
'wsdl:arrayType' => 'xsd:string[]')),
'xsd:string'
);



// This web service will get CPEs from TTS.
function getCPEs($username, $password)
{
	$settings = parse_ini_file('configuration/server_settings.php');
	foreach($settings as $key => $value) {
		define($key, $value);
	}
	require_once('oozfw/lib/ooz_render.class.php');
	require_once('oozfw/abstract/ooz_mysql_wrap.class.php');
	define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
	$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
	mysql_select_db(OOZ_SET_DATABASE_NAME);
	// Check if user name and password has already been entered
	if ($username != '' && $username !='?' && $password != '' && $password !='?') 
	{
		// Check if user name and password are valid
	 	if($settings['CPEUserName']==$username && $settings['CPEPassword']==$password)
	 	{
	 		$result = array();
	  		
	  			
			$sql="SELECT `menu_value` FROM `aims_custom_field_menu_values` WHERE `custom_field_id` = '13'";

			$resultQuery = mysql_query($sql);
			if (mysql_num_rows($resultQuery) > 0) 
			{
				$list = array();
				while($row = mysql_fetch_assoc($resultQuery))
				{
		            array_push($list, $row['menu_value']);
					
				}
				return $list;
			} 
			else 
			{
				return FALSE;
			}
		}
		else 
		{
				// Error if Invalid user name or password
				$result = new soap_fault('4','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
		}
		
	}
	
	else {
		// Error if User name or Password are empty
		$result = new soap_fault('5','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
	}
	return $result;
}

$server->service($HTTP_RAW_POST_DATA); 
exit();

?>