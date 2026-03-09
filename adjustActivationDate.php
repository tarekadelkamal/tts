<?php
	
	/**
	 * Search for customer in CRM unsing:
	 * 1. subscription ref.
	 * 2. ADSL phone no.
	 * 3. ADSL user name.
	 */
		

header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); 
$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value)
{
 define($key, $value);
}

$advancedSettings = parse_ini_file('writeable/configuration/advanced_settings.php');
foreach($advancedSettings as $key => $value)
{
 define($key, $value);
}
	
define('OOZ_SET_FRAMEWORK_PATH', OOZ_SET_INSTALL_PATH . 'oozfw'); //OneOrZero Framework Installation Path
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

require_once('nusoap.php');

$columnArray=array('item_id','custom_field_22');
$condition =' WHERE (custom_field_41="" OR custom_field_41=NULL OR custom_field_41="01/01/1970") AND custom_field_19="ADSL" AND custom_field_3!="Closed" ';
$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX.'items', $columnArray, $condition);
echo '<br/>'.$sql.'<br>';
//die;
$result =DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
while($row=mysql_fetch_array($result))
{
 $client = new nusoap_client(ORDERSURL.'webservices/ordersTTSInterface.php?wsdl', true);
 $client->setCredentials("ttsWS", "s02cl2o4", 'basic');
 $resofpop = $client->call("getAutomatiConfigurationDate", array("customerNo" =>$row['custom_field_22']));
 echo 'Cust_id='.$row['custom_field_22'].' date='.date("d/m/Y",$resofpop ).'<br>';
 
 $columnArrayUpdate['custom_field_41'] = date("d/m/Y",$resofpop );
 $conditionUpdate = "WHERE item_id = '".$row['item_id']."'";
 $sqlUpdate = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArrayUpdate, $conditionUpdate);
 //echo $sqlUpdate.'<br>';
 $resultUpdate = DB::query($sqlUpdate, DSN, OOZ_SET_SHOW_SQL);
}
?>