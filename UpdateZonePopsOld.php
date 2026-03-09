<?php
// your WSDl code here
$settings = parse_ini_file('configuration/server_settings.php');
require_once('oozfw/lib/ooz_xml.class.php');
foreach($settings as $key => $value)
{
 define($key, $value);
}

$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
mysql_select_db(OOZ_SET_DATABASE_NAME);
mysql_query('TRUNCATE  aims_Pops_Zone',$link);

addPOP(array(3,45,46,47),1);  //Alex
addPOP(array(2),2); 		  //Cairo
addPOP(array(50,57),3); 	  //Daqahlia
addPOP(array(65,88,92,93,95,96,97),4);  //Upper
addPOP(array(13,15,40,48,55,62,64,66,68,69,82,84,86),5);  //Governorates
//echo 'done';

function create_WSDL_Request($soapBody, $action)
{
 $settings = parse_ini_file('configuration/server_settings.php');
 $url = $settings['POPAdminURL'];
 $SOAPEnvelope='<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/" xmlns:arr="http://schemas.microsoft.com/2003/10/Serialization/Arrays">
   <soapenv:Header/>';
 $SOAPBody='<soapenv:Body>'.$soapBody.'</soapenv:Body>';	
 $finalSOAP=$SOAPEnvelope.$SOAPBody.'</soapenv:Envelope>';
 $headers = array(
	     'Content-Type: text/xml; charset=utf-8',
	     'Content-Length: '.strlen($finalSOAP),
	     'SOAPAction: '.$action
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

function addPOP($codesArray,$zoneID)
{
 $SOAPBody='<tem:GetPopInfoList><tem:AreaCodeList>';
 foreach($codesArray AS $code)
 {		 
  $SOAPBody.='<arr:string>'.$code.'</arr:string>';
 }
 $SOAPBody.='</tem:AreaCodeList></tem:GetPopInfoList>';
 $result=create_WSDL_Request($SOAPBody, 'http://tempuri.org/IAdminPopWS/GetPopInfoList');
 $index=XML::XMLtoArray($result);
 $count=0;
 foreach($index as $resPOP)
 {
  $arr=$resPOP['S:BODY']['GETPOPINFOLISTRESPONSE']['GETPOPINFOLISTRESULT']['A:POPDATAINFO'];
  foreach($arr as $items)
  {
   ($items['A:SDM']=='false')?$SDMvalue=0:$SDMvalue=1;
   ($items['A:FCC']=='false') ? $FCCvalue=0 : $FCCvalue=1;
   mysql_query("INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId`,POPName,SDM, FCC) VALUES (NULL ,  '".$zoneID."',  '".$items['A:POPID']."','".$items['A:POPNAME']."','".$SDMvalue."','".$FCCvalue."')");
   echo 'Zone='.$zoneID.' POPId='.$items['A:POPID'].' => Name='. $items['A:POPNAME'].' SDM='.$SDMvalue.' FCC='.$FCCvalue.' has added successfully<br>';
   //echo "INSERT INTO `aims_Pops_Zone` (`Id` ,`Zone` ,`POPId`,POPName,SDM) VALUES (NULL ,  '".$zoneID."',  '".$items['A:POPID']."','".$items['A:POPNAME']."','".$SDMvalue."')<br>";
   $count++;
  }
 }
 echo 'total='.$count;
}
?>