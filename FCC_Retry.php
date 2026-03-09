<?php
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

$settings = parse_ini_file('configuration/server_settings.php');

foreach($settings as $key => $value) {
		define($key, $value);
	}
require_once('oozfw/lib/ooz_xml.class.php');
 
define('OOZ_SET_FRAMEWORK_PATH', OOZ_SET_INSTALL_PATH . 'oozfw'); //OneOrZero Framework Installation Path
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);

$FCCResult = mysql_query("SELECT S.id,areacode,custom_field_25,S.item_id,custom_field_42,custom_field_18,custom_field_37,custom_field_8,custom_field_50 FROM aims_services_error_logs S LEFT JOIN aims_items I ON S.item_id=I.item_id WHERE (custom_field_3='Open' OR custom_field_3='In Progress') AND custom_field_19='ADSL' AND attempt<3  AND service_id=3 AND `status`=0",$link);
$counter=0;
$FCCProblemTypes= array('Data Down', 'Data and Voice Down', 'Voice Down', 'BLQ','Physical Instability', 'Wrong Card and Port', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
if(mysql_num_rows($FCCResult)>0){
while($FCCRow=mysql_fetch_array($FCCResult))
{
 if(in_array($FCCRow['custom_field_18'],$FCCProblemTypes))
 {
  $createFCCTicket='<web:createFCCTicketRequest><msgRqHdr><RqUID>'.time().'</RqUID><ChannelId>FCC</ChannelId><ClientDt>?</ClientDt></msgRqHdr><ticketInfo><ticketId>
    <id>'.$FCCRow['item_id'].'</id><systemId>FCC</systemId></ticketId><subscriberId><adslPhoneNumber><areaCode>'.$FCCRow['areacode'].'</areaCode>
    <localNumber>'.$FCCRow['custom_field_25'].'</localNumber></adslPhoneNumber><customerNumber>?</customerNumber></subscriberId><ticketTitle>?</ticketTitle>
    <ticketDescription>'.$FCCRow['custom_field_42'].'</ticketDescription><problemType>'.$FCCRow['custom_field_18'].'</problemType><ticketStatus>?</ticketStatus>
    <ticketSource>?</ticketSource><dslamPortInfo><exchangeId>'.$FCCRow['custom_field_8'].'</exchangeId><dslamNo>?</dslamNo><cardNo>?</cardNo><portNo>?</portNo>
    <frame>'.$FCCRow['custom_field_37'].'</frame><dslamType>'.$FCCRow['custom_field_50'].'</dslamType></dslamPortInfo></ticketInfo></web:createFCCTicketRequest>';
  $result=create_WSDL_Request($createFCCTicket, $settings['FCC_SOAPAction']."/createFCCTicket");
  //echo $createFCCTicket.'<br><br><br>=============================<br><br><br>'.$result.'<br><br><br>===========888==================<br><br><br>';
 /*}
}
if($t){
if($r) 
{*/
  if(substr($result, 0, 5) == "<?xml") // returned xml data
  {
   $index=XML::XMLtoArray($result);
   /*echo '<pre>';
   print_r($index);
   //print_r($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']);
   echo "</pre>";
   echo '<br><br><br><br>==========<br><br><br><br>';*/
   //die;
   if(is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) // error represented
   {
    $FCCID=0;
    mysql_query("UPDATE aims_services_error_logs SET attempt=attempt+1 WHERE id=".$FCCRow['id']);
    $log_text='An attempt to create FCC ticket has failed, the problem might be at FCC side';
	$coreLogTextArray['id'] = NULL;
	$coreLogTextArray['item_id'] = $FCCRow['item_id'];
	$coreLogTextArray['create_date'] = time();
	$coreLogTextArray['item_identifier'] = 1; //1 Reserved for item status update
	$coreLogTextArray['security_id'] = $settings['FCCUserID'];//$_SESSION['access_user_id'];
	$coreLogTextArray['role_id'] = '1';
	$coreLogTextArray['log_text'] = $log_text;
	$sql=sqlInsert('aims_core_log', $coreLogTextArray);
	mysql_query($sql);
	unset($coreLogTextArray);
    echo 'item_id='.$FCCRow['item_id'].' has failed to create ticket on FCC<br>';
   }
   else // no errors, just add log line
   {
    //echo $createFCCTicket.'<br>';
	//echo die('lll='.$FCCRow['id']);
	/*echo '<pre>';
    $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['WEB:CREATEFCCTICKETRESPONSE'];
	print_r($index);
    echo "</pre>dddd";
	die;*/
    if($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['WEB:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE']=='0') // xml success code
    {
     mysql_query("UPDATE aims_services_error_logs SET `status`=1 WHERE item_id=".$FCCRow['item_id']); // do not retry next time
	 $service_id = '3'; // Refer to FCC
	 $status_code_res = 0;
	 $fcc_id_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['FCCTICKETID']['ID'];
	 $serviceArray['service_id'] = $service_id;
	 $serviceArray['service_request_id'] = $RqUID;
	 $serviceArray['item_id'] = $FCCRow['item_id'];
	 $serviceArray['return_id'] = $fcc_id_res;
	 $serviceArray['services_status_code_id'] = $status_code_res;
	 $serviceArray['created'] = time();
	 $serviceArray['modified'] = '';
	 $sql=sqlInsert('aims_services_items', $serviceArray);
	 mysql_query($sql);
	 unset($serviceArray);
	 // Log text
	 
     $ticketStatus = 'Pending FCC';
	 $coreLogStatusArray['id'] = NULL;
	 $coreLogStatusArray['item_id'] = $FCCRow['item_id'];
	 $coreLogStatusArray['create_date'] = time();
	 $coreLogStatusArray['item_identifier'] = 1; //1 Reserved for item status update
	 $coreLogStatusArray['security_id'] = $settings['FCCUserID'];//$_SESSION['access_user_id'];
	 $coreLogStatusArray['role_id'] = '1';
	 $coreLogStatusArray['status_text'] = $ticketStatus;
	 $sql=sqlInsert('aims_core_log', $coreLogStatusArray);
	 mysql_query($sql);
	 unset($coreLogStatusArray);
	 
	 $log_text ='Ticket has created successfully on FCC, FCC ID: '.$fcc_id_res;
	 $coreLogTextArray['id'] = NULL;
	 $coreLogTextArray['item_id'] = $FCCRow['item_id'];
	 $coreLogTextArray['create_date'] = time();
	 $coreLogTextArray['item_identifier'] = 1; //1 Reserved for item status update
	 $coreLogTextArray['security_id'] = $settings['FCCUserID'];//$_SESSION['access_user_id'];
	 $coreLogTextArray['role_id'] = '1';
	 $coreLogTextArray['log_text'] = $log_text;
	 $sql=sqlInsert('aims_core_log', $coreLogTextArray);
	 mysql_query($sql);
	 unset($coreLogTextArray);
	 //Render::update_status_item($item_id, $ticket_status);
	 echo 'item_id='.$FCCRow['item_id'].' has created ticket on FCC, FCC ID='.$fcc_id_res.'<br>';
    }
   }
  }
  else // service is not reachable
  {
   $log_text='An attempt to create FCC ticket has failed, as FCC service is not reachable';
   $coreLogArray['id'] = NULL;
   $coreLogArray['item_id'] = $FCCRow['item_id'];
   $coreLogArray['create_date'] = time();
   $coreLogArray['item_identifier'] = 1; //1 Reserved for item status update
   $coreLogArray['security_id'] = $settings['FCCUserID'];//$_SESSION['access_user_id'];
   $coreLogArray['role_id'] = '1';
   $coreLogArray['log_text'] = $log_text;
   $sql=sqlInsert('aims_core_log', $coreLogArray);
   mysql_query($sql);
   echo 'FCC service is not reachable<br>';
  }
 }
}
}
else
{
 echo 'No tickets need retries';
}

function sqlInsert($tableName, $columnArray)
{
        // Open statement
        $sql1 = "INSERT INTO $tableName (";
        $sql2 = " VALUES (";
        $otherColumns == false;
        foreach($columnArray as $key => $value) {
            if ($otherColumns == true) {
                // Output other columns and values
                $sql1 .= ", " . $key;
                $sql2 .= ", '$value'";
            } else {
                // Output first column and value
                $sql1 .= $key;
                $sql2 .= "'$value'";
                $otherColumns = true;
            }
        }
        // Close statement and return formatted insert query
        return $sql1 . ")" . $sql2 . ")";
}	

function create_WSDL_Request($soapBody, $action)
{
 $settings = parse_ini_file('configuration/server_settings.php');
	$SOAPEnvelope='<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" 
					xmlns:web="http://webservices.tedata.net"
					xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
					xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd" 
					xmlns:wsa="http://www.w3.org/2005/08/addressing">';
	$SOAPHeader='<soapenv:Header > 
                <wsse:Security soapenv:mustUnderstand="1"> 
                        <wsse:UsernameToken wsu:Id="UsernameToken-66CE9BA9846CAA2D3A142470198291649"> 
                                <wsse:Username>'.$settings["FCC_username"].'</wsse:Username> 
                                <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">'.$settings["FCC_password"].'</wsse:Password> 
                        </wsse:UsernameToken> 
                </wsse:Security> 
        </soapenv:Header>';
	$url = $settings['FCC_WSDL_URL'];
	//$SOAPEnvelope=$envelope; 
	//$SOAPHeader='';
	$SOAPBody='<soapenv:Body>'.$soapBody.'</soapenv:Body></soapenv:Envelope>';	
	
	$finalSOAP=$SOAPEnvelope.$SOAPHeader.$SOAPBody;
	$headers = array(
	     'Content-Type: text/xml; charset=utf-8',
	     'Content-Length: '.strlen($finalSOAP),
	     'SOAPAction: "'.$action.'"'
	);
	    
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_POST, TRUE);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $finalSOAP);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
	    
	if (($result = curl_exec($ch)) === FALSE) {
	     $data='cURL error: '.curl_error($ch).'<br />\n';
	    } else {
	     $data=$result;
	    }
	return $data;
	}
?>