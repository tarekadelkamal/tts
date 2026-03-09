<?php  
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
 
require_once('controllers/nusoap.php');

$settings = parse_ini_file('configuration/server_settings.php');

foreach($settings as $key => $value) {
		define($key, $value);
	}

require_once('oozfw/abstract/ooz_mysql_wrap.class.php');
require_once('oozfw/lib/ooz_render.class.php');

define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);

$resultIU = mysql_query("select item_id,custom_field_22,custom_field_28,custom_field_25, custom_field_3 FROM aims_items where custom_field_3!='Closed' and  custom_field_19='ADSL' and custom_field_18='Data Down' and group_security='40'  ",$link);
$counter=0;

while (@$rowIU=mysql_fetch_array($resultIU))
{
	$time_start = microtime(true);
	$client = new nusoap_client(MATRIXURL.'/webservice/server.php?wsdl', true);
	$client->response_timeout = $settings['DSLAMTimeOut'];
	$input['account']=$rowIU['custom_field_22'];
	 echo  $rowIU['item_id'].'==='.$rowIU['custom_field_22'].'==='; 
	 $IUopStatus=$client->call("operational_status",$input);
	 echo $IUopStatus;
	 $time_end = microtime(true);//end it on the line you want to end it
     $time = $time_end - $time_start;
	 echo ' it took '. $time;
	 echo '<br>';
	 $IUopStatus = strtolower($IUopStatus);
	 if($IUopStatus=='up' || $IUopStatus==1 || $IUopStatus=="1")
	 {

	 	$counter++;
		mysql_query("update aims_items set custom_field_3='In Progress', group_security='49',user_security='3',core_log_updated='".time()."'  where item_id='".$rowIU['item_id']."'",$link);
		setSLATime($rowIU['item_id'],$rowIU['custom_field_25'],'ADSL','49','In Progress');

		 mysql_query("insert into ".OOZ_SET_TABLE_PREFIX."item_group_transfare (id,item_id,user_id,fromGroupId,toGroupId,transfareDate,status) values(NULL,".$rowIU['item_id'].",1,20,49,'".time()."','In Progress')");
		//// End of CR# 6732 /////////////////
		
	 	$statusSquRow=mysql_fetch_array(mysql_query("select max(log_status_sequence) as LastStatusSqu FROM aims_core_log  where item_id='".$rowIU['item_id']."'",$link));
	 	$log_status_sequence=$statusSquRow['LastStatusSqu'];
	 	$groupSquRow=mysql_fetch_array(mysql_query("select max(log_supportgroup_sequence) as LastStatusSqu FROM aims_core_log  where item_id='".$rowIU['item_id']."'",$link));
	 	$log_supportgroup_sequence=$groupSquRow['LastStatusSqu'];
	 	//$logID++;
		$log_status_sequence++;
		mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_status_sequence,status_text) values (NULL,'".$rowIU['item_id']."','".time()."','1','1','0','".$log_status_sequence."','In Progress')",$link);
		$log_supportgroup_sequence++;
		$logID++;
		mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_supportgroup_sequence,support_group) values (NULL,'".$rowIU['item_id']."','".time()."','1','1','0','".$log_supportgroup_sequence."','CC-Follow up')",$link);
		
		// Add comment "Customer Problem Solved without a visit".
		mysql_query("insert into aims_core_log (id, item_id, create_date, item_identifier, security_id, role_id, log_text) values (NULL,'".$rowIU['item_id']."','".time()."','1','1','0', 'Customer Problem Solved without a visit')",$link);
		
		$client = new nusoap_client(MATRIXURL.'webservice/server.php?wsdl', true);
		$input['account']=$rowIU['custom_field_22'];
		$MaxAttainableSpeed=$client->call("getMaxAttainableSpeed",$input);
 		$groupSquRow=mysql_fetch_array(mysql_query("select max(log_item_sequence) as log_item_sequence FROM aims_core_log  where item_id='".$rowIU['item_id']."'",$link));
	 	$log_supportgroup_sequence=$groupSquRow['log_item_sequenced'];
	 	//$logID++;
		mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_item_sequence,log_text ) values (NULL,'".$rowIU['item_id']."','".time()."','1','1','0','.$log_item_sequence.' ,'Max Attainable Speed : ".$MaxAttainableSpeed."' )",$link);
		
         //send sms
		$mobileNumber =$rowIU['custom_field_28'];
         $input = array(
             'user_name' => sms_queue_username,
             'user_password' => sms_queue_password,
             'template_name' => 'TTS_DAILY_UPDATE',
             'communication_language' => 'ENGLISH',
             'message_type' => 'SMS',
             'receiver_reference' => $mobileNumber,
             'wsdl_url' => sms_queue_url

         );
         $res = send_sms_by_sms_queue($input);

		if($res)
		{
		 $logMessage='SMS send : عميلنا العزيز،تم اختبار خط الإنترنت الخاص بكم وهو الآن يعمل بكفاءة، فى حالة وجود ملاحظات أخرى برجاء الاتصال بنا على رقم 111. شكراً.
إدارة الدعم الفني بشركة WE'; 
		}
		else
		{
		 $logMessage='SMS was not send';
		}
        $groupSquRow=mysql_fetch_array(mysql_query("select max(log_item_sequence) as log_item_sequence FROM aims_core_log  where item_id='".$rowIU['item_id']."'",$link));
	 	$log_supportgroup_sequence=$groupSquRow['log_item_sequenced'];

		 mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_item_sequence,log_text ) values ('NULL','".$rowIU['item_id']."','".time()."','1','1','0','.$log_item_sequence.' ,'".$logMessage."' )",$link);
	 }	
	
}
		
 $LastCounterResult=mysql_query("SELECT MAX(id) AS lastID FROM aims_tickets_count");
 $lastID=mysql_result($LastCounterResult,0,"lastID")+1;
 if($counter>0){
  mysql_query("INSERT INTO aims_tickets_count (id,ticket_count,creation_date) 
            VALUES(".$lastID.",".$counter.",CURRENT_TIMESTAMP)");
 }

 
function setSLATime($itemID,$clientPhone,$platform,$group,$status)
{
	//select SLA rule 
	$sqlSLA=  'select '.OOZ_SET_TABLE_PREFIX .'sla_rules.first_sla,'.OOZ_SET_TABLE_PREFIX .'sla_rules.sla
            from  '.OOZ_SET_TABLE_PREFIX .'sla_rules left join '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as platformtable on platformtable.menu_value_id ='.OOZ_SET_TABLE_PREFIX .'sla_rules.platform_id
            left join '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as Statustable on Statustable.menu_value_id ='.OOZ_SET_TABLE_PREFIX .'sla_rules.Status_id where platformtable.custom_field_id=19 and platformtable.menu_value=\''.$platform.'\' and Statustable.custom_field_id=3 and Statustable.menu_value=\''.$status.'\' and '.OOZ_SET_TABLE_PREFIX .'sla_rules.group_id=\''.$group.'\'';
   //echo '<br/><br/><br/>'.$sql;
   $resultSLA = mysql_query($sqlSLA);
   //echo '<br>NUM='.DB::numRows($result).'ddddddddddddd';
	if (mysql_num_rows($resultSLA) == 0){
	   $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
	   $result = mysql_query("UPDATE ".OOZ_SET_TABLE_PREFIX . "items SET sla_date='0' ".$condition);
	   //echo die('<br/><br/><br/><br/><br/>'.$sql);
	   
	}else{
	    $row       = mysql_fetch_array($resultSLA);
	    $first_sla =$row['first_sla'];
	    $sla       =$row['sla'];
	    
	    $lastMonth = time() - (30*7 * 24 * 60 * 60);
		//$lastMonth= date(strtotime("-1 month"));
	    // count user ticket  in last month 
	    $condition = "WHERE  custom_field_25='".$clientPhone."' and custom_field_19='".$platform ."' and create_date >'".$lastMonth."'";
	    $resultItem = mysql_query("SELECT item_id FROM ".OOZ_SET_TABLE_PREFIX . "items ".$condition);
	    if	(mysql_num_rows($resultItem) == 1)	   
	          $sla=$first_sla ;
	    //update sla date       
	   $newSLADate = time() +($sla*60);
	   $condition = "WHERE item_id = '" . $itemID . "'";
	   //echo die('<br/><br/><br/>'.$sql);
	   mysql_query("UPDATE ".OOZ_SET_TABLE_PREFIX . "items SET sla_date='".$newSLADate."' ".$condition);
	   
	    
	    
			 
	} 
	
}

//send sms
function send_sms_by_sms_queue($input_fun)
{

    $SOAPEnvelope='<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
                            xmlns:ext="http://external.services.SMSQueue.tedata.net/">';

    $SOAPHeader='<soapenv:Header>
                      <ext:user>
                         <username>'.$input_fun['user_name'].'</username>
                         <password>'.$input_fun['user_password'].'</password>
                                  <!--Optional:-->
                         <optionalUser>'.$input_fun['optional_user'].'</optionalUser>
                      </ext:user>
                   </soapenv:Header>';

    $listADSLOrderRequest = '<ext:sendMessage>
                                     <message>
                                        <!--Optional:-->
                                        <id>'.$input_fun['id'].'</id>
                                        <templateName>'.$input_fun['template_name'].'</templateName>
                                        <communicationLanguage>'.$input_fun['communication_language'].'</communicationLanguage>
                                        <messageType>'.$input_fun['message_type'].'</messageType>
                                        <receiverReference>'.$input_fun['receiver_reference'].'</receiverReference>
                                        <!--Optional:-->
                                        <status>'.$input_fun['status'].'</status>
                                        <!--Optional:-->
                                        <sender>
                                           <username>'.$input_fun['sender_user_name'].'</username>
                                           <password>'.$input_fun['sender_password'].'</password>
                                           <!--Optional:-->
                                           <optionalUser>'.$input_fun['sender_optional_user'].'</optionalUser>
                                        </sender>
                                        <!--Zero or more repetitions:-->
                                        <templateAttributes>
                                           <name>'.$input_fun['template_attributes_name'].'</name>
                                           <value>'.$input_fun['template_attributes_value'].'</value>
                                        </templateAttributes>
                                        <!--Optional:-->
                                        <!--Optional:-->
                                        <finalMessage>'.$input_fun['final_message'].'</finalMessage>
                                        <!--Optional:-->
                                        <sentDate>'.$input_fun['sent_date'].'</sentDate>
                                     </message>
                                  </ext:sendMessage>';

    $SOAPBody='<soapenv:Body>'.$listADSLOrderRequest.'</soapenv:Body></soapenv:Envelope>';
    $finalSOAP=$SOAPEnvelope.$SOAPHeader.$SOAPBody;
    $headers = array(
        'Content-Type: text/xml; charset=utf-8',
        'Content-Length: '.strlen($finalSOAP),
        'SOAPAction: "sendMessage'
    );

    $url = $input_fun['wsdl_url'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $finalSOAP);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    $result = curl_exec($ch);
    require_once('oozfw/lib/ooz_xml.class.php');
    $result =XML::XMLtoArray($result);

    if (isset($result['S:ENVELOPE']['S:BODY']['NS2:SENDMESSAGERESPONSE']['MESSAGEID'])) {
        return TRUE;
    } else {
        return FALSE;
    }
}

?>