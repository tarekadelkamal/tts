<?php   
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
 
require_once('controllers/nusoap.php');

$settings = parse_ini_file('configuration/server_settings.php');

foreach($settings as $key => $value) {
        define($key, $value);
    }


$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
          mysql_select_db(OOZ_SET_DATABASE_NAME);

$result = mysql_query("select item_id,custom_field_22,custom_field_28 from aims_items where custom_field_3!='Closed' and  custom_field_19='ADSL' and custom_field_18='Data Down' and group_security='20' ",$link);

while ($row=mysql_fetch_array($result))
{
    $client = new nusoap_client(MATRIXURL.'webservice/server.php?wsdl', true);
    $input['subscriptionReference']=$row['custom_field_22'];
     echo  $row['item_id'].'==='.$row['custom_field_22'].'==='; 
     echo  $client->call("operational_status",$input);
     echo '<br>';
     if($client->call("operational_status",$input)=='up')
     {
        mysql_query("update aims_items set custom_field_3='In Progress', group_security='2',core_log_updated='".time()."'  where item_id='".$row['item_id']."'",$link);
        $logIDRow=mysql_fetch_array(mysql_query("select max(log_id) as LastID  from aims_core_log",$link));
        $logID=$logIDRow['LastID'];
        $statusSquRow=mysql_fetch_array(mysql_query("select max(log_status_sequence) as LastStatusSqu aims_core_log  where item_id='".$row['item_id']."'",$link));
        $log_status_sequence=$statusSquRow['log_status_sequence'];
        $groupSquRow=mysql_fetch_array(mysql_query("select max(log_supportgroup_sequence) as LastStatusSqu aims_core_log  where item_id='".$row['item_id']."'",$link));
        $log_supportgroup_sequence=$groupSquRow['log_supportgroup_sequence'];
        $logID++;
        $log_status_sequence++;
        mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_status_sequence,status_text) values ('".$logID."','".$row['item_id']."','".time()."','1','1','0','".$log_status_sequence."','In Progress')",$link);
        $log_supportgroup_sequence++;
        mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_supportgroup_sequence,support_group) values ('".$logID."','".$row['item_id']."','".time()."','1','1','0','".$log_supportgroup_sequence."','CC Second Level Support')",$link);
        
 
        
        //send SMS
    $mobileNumber =$row['custom_field_28'];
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