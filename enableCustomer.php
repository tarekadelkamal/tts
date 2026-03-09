<?PHP
 require_once('nusoap.php');
$settings = parse_ini_file('configuration/server_settings.php');
$aimsSettings = parse_ini_file('writeable/configuration/aims_settings.php');
foreach($settings as $key => $value) {
	define($key, $value);
}
foreach($aimsSettings as $key1 => $value1) {
	define($key1, $value1);
}
$server = new soap_server;
$server->configureWSDL('TTS- Matrix Integration', 'urn:TTS_Matrix_Integration');
$server->xml_encoding = 'UTF-8';
$server->soap_defencoding = 'UTF-8';
$server->decode_utf8 = false;

$server->register("getTicketData",
		array("userName" => "xsd:string", "password" => "xsd:string", "accountNumber" => "xsd:integer", "matrixUSer" => "xsd:string"),
		array("ticketInfo"=> "xsd:Array"),
		"getTicketData",
		"urn:TTS_Matrix_Integration#getTicketData",
		'rpc',
		"encoded",
		"Get the ticket information'"
);

function getTicketData($userName, $password, $accountNumber,$matrixUSer)
{
 $settings = parse_ini_file('configuration/server_settings.php');
 if ($userName == matrixUserNameAccess && $password == matrixPasswordAccess) {
 	 if (isset($accountNumber) && $accountNumber != null && $accountNumber != '?' && isset($matrixUSer) && $matrixUSer != null  && $matrixUSer != '?') {
		 $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
		 mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
		 $sql = "SELECT item_id,custom_field_3,group_name,group_security FROM ".OOZ_SET_TABLE_PREFIX."items I LEFT JOIN ".OOZ_SET_TABLE_PREFIX."groups G ON I.group_security=G.group_id WHERE custom_field_3!='Closed' AND custom_field_22='".$accountNumber."' AND custom_field_19='ADSL'";
		 $result = mysql_query($sql);
		 if(mysql_num_rows($result) > 0) {
		 	$row=mysql_fetch_array($result);
		 	if(($row['group_security']==20 && ($row['custom_field_3']=='Open' OR $row['custom_field_3']=='In Progress' OR $row['custom_field_3']=='Pending FCC' OR $row['custom_field_3']=='Returned From FCC'))
				OR ($row['group_security']==40 && ($row['custom_field_3']=='Open' OR $row['custom_field_3']=='In Progress' OR $row['custom_field_3']=='Re-open' OR $row['custom_field_3']=='Pending Schedule' OR $row['custom_field_3']=='Pending Maintenance Visit'))
				OR ($row['group_security']==416 && ($row['custom_field_3']=='Dual Visit' OR $row['custom_field_3']=='Pending FCC Not Created' OR $row['custom_field_3']=='Pending FCC Created' 
					OR $row['custom_field_3']=='In Progress' OR $row['custom_field_3']=='Open' OR $row['custom_field_3']=='Waiting for response'))
			){
		    $return=array('ticketID' => $row['item_id'], 'status' => $row['custom_field_3'], 'suporterPool' => $row['group_name']);
		    $message = 'An attempt has  made by MATRIX user '.$matrixUSer.' to enable the customer. The customer has enabled successfully on MATRIX for 24 hours.';
		    } else {
		    	$return=new soap_fault("Server",'',"The ticket cannot be enabled because it is in pool $row[group_name] with status $row[custom_field_3]");
		    	$message = 'An attempt has  made by MATRIX user '.$matrixUSer.' to enable the customer. TTS has responded with this message 
		    	The ticket cannot be enabled because it is in pool '.$row['group_name'].' with status '.$row['custom_field_3'];
		   	}
		   $log_item_sequence = mysql_fetch_array(mysql_query('SELECT Max(log_item_sequence) AS log_item_sequence FROM aims_core_log WHERE item_id='.$row['item_id'].''));
		   mysql_query("insert into aims_core_log (item_id,create_date,item_identifier,security_id,role_id,log_item_sequence,log_text ) values ('".$row['item_id']."','".time()."','1','1','0', 
	 	   '".$log_item_sequence['log_item_sequence']."' ,'".$message."' )",$link);
		 } else { 
			$return=new soap_fault("Ticket not found",'',"No tickets found for this customer");
			//$message = 'An attempt has made by MATRIX user '.$matrixUSer.' to enable the customer. TTS has responded with this message No tickets found for this customer';
		 }
	 } else {
	 	$return=new soap_fault("Invalid input data",'',"The parameters are missing.");
	 }
 } else {
 	$return = new soap_fault('Login Failed','','Invalid user credentials');
 }
 return $return;
}

$HTTP_RAW_POST_DATA = isset($GLOBALS['HTTP_RAW_POST_DATA'])? $GLOBALS['HTTP_RAW_POST_DATA'] : '';
$server->service($HTTP_RAW_POST_DATA);
exit();
?>