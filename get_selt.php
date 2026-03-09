<?php

if ($argv)
{
	parse_str(implode('&', array_slice($argv, 1)), $_GET);
	$ticket_number = $_GET['ticket_number'];
	getSelt($ticket_number);
}

function getSelt($ticketNumber)
{
	$settings = parse_ini_file('configuration/server_settings.php');
	foreach($settings as $key => $value) {
		define($key, $value);
	}
	//require_once('oozfw/lib/ooz_render.class.php');
	//require_once('oozfw/abstract/ooz_mysql_wrap.class.php');
	define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
	$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
	mysql_select_db(OOZ_SET_DATABASE_NAME);
 	
 	$accountNumber=getCurrentItems('custom_field_22','aims_items'," WHERE item_id='".$ticketNumber."'");
 	$currentProblemType=getCurrentItems('custom_field_18','aims_items'," WHERE item_id='".$ticketNumber."'");
 	if($currentProblemType=='Data Down' || $currentProblemType=='Data and Voice Down' || $currentProblemType=='Change Frame')
 	{
		$RqUID=time();
		require_once('oozfw/lib/ooz_render.class.php');
		require_once('oozfw/lib/ooz_xml.class.php');
		$FCCID=get_last_FCC_tickets($ticketNumber);
	  	if($FCCID != false)
	  	{
		   	require_once('WSDLs/FCC/getSELTTestResultAsyncBody.php');
		   	$result = Render::create_WSDL_Request($getSELTTestResultAsyncRequest,$settings['SELT_SOAPAction']."/GetSELTTestResultAsync");
		   	if(substr($result, 0, 5) == "<?xml") // returned xml data
		   	{
                            $index=XML::XMLtoArray($result);
                            $columnArray['service_id'] = 1;
                            $columnArray['service_request_id'] = $RqUID;
                            $columnArray['item_id'] = $ticketNumber;
                            $columnArray['return_id'] = $FCCID;
                            $columnArray['status'] = 0;
                            $columnArray['attempt'] = 1;
                            $columnArray['created'] = time();
                            $columnArray['modified'] = '';
			    if(is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) // error represented
			    {
                                $statusCode=$index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['ESBGENERALEXCEPTION']['STATUSCODE']; 
                                $columnArray['services_status_code_id'] = $statusCode; 
                                $sql=sqlInsert('aims_services_error_logs', $columnArray);
                                mysql_query($sql);
                               get_selt_logs($ticketNumber,$getSELTTestResultAsyncRequest, $result );
			    }
			    else
			    {
                                $SeltStatus=$index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['WEB:GETSELTTESTRESULTASYNCRESPONSE']['WEB:RETURN']['WEB:RESULT'];
                                $seltValue="SELT: ".$SeltStatus;
                                updateLog($ticketNumber,$seltValue,$source);
                                get_selt_logs($ticketNumber,$getSELTTestResultAsyncRequest, $result );
			    } 
	   		}
  		}
		else
		{
   			$return = new soap_fault("Server",'Missed Input','Ticket number '.$ticketNumber.' does not have FCC ticket','');
  		}
 	} 
}

function get_selt_logs($ticket_number, $request, $response){
    $created_at = time();
     $sql = "INSERT INTO `get_selt_logs`  (item_id, request, response, created_date)VALUES ($ticket_number,$request, $response, $created_at ) ";
     $result = mysql_query($sql);
}

function get_last_FCC_tickets($item_id)
{
	$sql = "SELECT return_id FROM aims_services_items WHERE item_id = '".$item_id."' ORDER BY id DESC LIMIT 1";
	$result = mysql_query($sql);
	if (mysql_num_rows($result) > 0) {
		$row = mysql_fetch_array($result);
		$fcc_id = $row['return_id'];
		return $fcc_id;
	} else {
		return false;
	}
}

function getCurrentItems($item,$table,$condition)
{
 $settings = parse_ini_file('configuration/server_settings.php');
 $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
 mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
 $rsItem=mysql_query("SELECT ".$item." FROM ".$table."  ".$condition,$link);
 //echo "SELECT ".$item." FROM ".$table."  ".$condition;
 return mysql_result($rsItem,0,$item);
}
