<?php
error_reporting(0);
//call library
require_once ('nusoap.php');
//using soap_server to create server object 
$server = new soap_server;
$server->configureWSDL('TTSAddAndUpdateAndDeletePops', 'urn:TTS');
$server->xml_encoding = 'UTF-8';
$server->soap_defencoding = 'UTF-8';
$server->decode_utf8 = false;
$server->register(
    'addNewPOP',
    array("username" => "xsd:string", "password" => "xsd:string", "areaCode" => "xsd:string", "popID" => "xsd:string",
        "popName" => "xsd:string", "SDM" => "xsd:string", "FCC" => "xsd:string", "Universal" => "xsd:string"),
    array("showResult" => "xsd:string", "Result" => "xsd:string"),
    "addNewPOP",
    "urn:TTS#addNewPOP",
    'rpc',
    "encoded",
    'Add new pop on TTS through Matrix'  // documentation
);
$server->register(
    'UpdatePOP',
    array("username" => "xsd:string", "password" => "xsd:string", "popID" => "xsd:string", "areaCode" => "xsd:string", "popName" => "xsd:string", "SDM" => "xsd:string", "FCC" => "xsd:string", "Universal" => "xsd:string"),
    array("showResult" => "xsd:string", "Result" => "xsd:string"),
    "UpdatePOP",
    "urn:TTS#UpdatePOP",
    'rpc',
    "encoded",
    'Update pop on TTS through Matrix'  // documentation
);
$server->register(
    'deletePOP',
    array("username" => "xsd:string", "password" => "xsd:string", "popID" => "xsd:string"),
    array("showResult" => "xsd:string", "Result" => "xsd:string"),
    "deletePOP",
    "urn:TTS#deletePOP",
    'rpc',
    "encoded",
    'Delete pop on TTS through Matrix'  // documentation
);
$server->register(
    'listPOPs',
    array("username" => "xsd:string", "password" => "xsd:string"),
    array("list"=> "xsd:Array"),
    "listPOPs",
    "urn:TTS#listPOPs",
    'rpc',
    "encoded",
    'List pops from TTS through Matrix'  // documentation
);

// This web service will add new POP to TTS DB.
function addNewPOP($username, $password, $areaCode, $popID, $popName, $SDM, $FCC)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    // Check if user name and password has already been entered
    if ($username != '' && $username !='?' && $password != '' && $password !='?') {
        // Check if user name and password are valid
        if($settings['UZPUserName']==$username && $settings['UZPPassword']==$password)
        {
            $result = array();
            // Check if area code, pop ID and pop name have already been entered
            if($areaCode != '' && $areaCode != '?' && $popID != '' && $popID != '?' && $popName != '' && $popName != '?')
            {
                $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
                mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
                if (checkPopIDExist($popID) == true)
                {
                    ($SDM == '' OR $SDM == '?') ? $SDM = '0': '';
                    ($FCC == '' OR $FCC == '?') ? $FCC = '0': '';
                    if (($SDM == '0' OR $SDM == '1') && ($FCC == '0' OR $FCC == '1'))
                    {
                        $currentTime = time();
                        // Convert area code to zone id
                        $zoneID = convertAreacodeToZone($areaCode);
                        $insertPopQuery = "INSERT INTO aims_Pops_Zone (Zone, POPId, POPName, SDM, FCC, created) Values ('".$zoneID."',  '".$popID."',  '".$popName."',  '".$SDM."',  '".$FCC."', '".$currentTime."')";
                        mysql_query($insertPopQuery);
                        if (mysql_affected_rows() > 0)
                        {
                            $result['showResult'] = 'The exchange has been added successfully';
                        }
                    } else {
                        $result = new soap_fault('7','Missed Input','popID is duplicated','Please enter valid popID');
                    }
                } else {
                    $result = new soap_fault('8','Missed Input','FCC or SDM are not valid','Please enter 0 or 1 in FCC and SDM');
                }
            }
            // Check if area code has already been entered
            else if($areaCode == '' OR $areaCode == '?')
            {
                // Error if area code is empty
                $result = new soap_fault('1','Missed Input','area code is required','Please enter area code to add new exchange');
            }
            // Check if pop ID has already been entered
            else if($popID == '' OR $popID == '?')
            {
                // Error if pop ID is empty
                $result = new soap_fault('2','Missed Input','pop ID is required','Please enter pop ID to add new exchange');
            }
            // Check if pop name has already been entered
            else if($popName != '' OR $popName != '?')
            {
                // Error if pop name is empty
                $result = new soap_fault('3','Missed Input','pop name is required','Please enter pop name to add new exchange');
            }
        } else {
            // Error if Invalid user name or password
            $result = new soap_fault('4','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
        }
    } else {
        // Error if User name or Password are empty
        $result = new soap_fault('5','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
    }
    return $result;
}

// This web service will update already exists POP on TTS DB.
function UpdatePOP($username, $password, $popID, $areaCode = '', $popName = '', $SDM = '', $FCC = '', $Universal = '')
{
    $settings = parse_ini_file('configuration/server_settings.php');
    $client_soap = new SoapClient($settings['tts_base_url'].'/pops/services/Update_zone_pops?wsdl', array('cache_wsdl' => WSDL_CACHE_NONE));
    $result = $client_soap->__soapCall('UpdatePOP', array('username' => $username, 'password' => $password, 'popID' => $popID,
        'areaCode' => $areaCode, 'popName' => $popName, 'SDM' => $SDM, 'FCC' => $FCC, 'deprecated' => 1, 'universal' => $Universal));

    $result_array = explode(',',$result['showResult']);
    if($result_array[0] == 'error')
    {
        $result = new soap_fault($result_array[1], $result_array[2], $result_array[3], $result_array[4]);
    }

    return $result;
}

// This web service will update already exists POP on TTS DB.
function deletePOP($username, $password, $popID)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    // Check if user name and password has already been entered
    if ($username != '' && $username !='?' && $password != '' && $password !='?') {
        // Check if user name and password are valid
        if($settings['UZPUserName']==$username && $settings['UZPPassword']==$password)
        {
            // Check if area code, pop ID and pop name have already been entered
            if($popID != '' && $popID != '?')
            {
                $result = array();
                $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
                mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
                //echo "DELETE FROM aims_Pops_Zone WHERE POPId = $popID";
                mysql_query("DELETE FROM aims_Pops_Zone WHERE POPId = $popID");
                if (mysql_affected_rows() > 0)
                {
                    $result['showResult'] = "The exchange has been added successfully";
                    //echo $result['showResult'];
                } else {
                    // Error if pop ID is not valid
                    $result = new soap_fault('6','Missed Input','pop ID not valid','Please enter valid pop ID');
                }
            } else {
                // Error if pop ID is empty
                $result = new soap_fault('2','Missed Input','pop ID is required','Please enter pop ID to add new exchange');
            }
        } else {
            // Error if Invalid user name or password
            $result = new soap_fault('4','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
        }
    } else {
        // Error if User name or Password are empty
        $result = new soap_fault('5','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
    }
    return $result;
}

// This web service will update already exists POP on TTS DB.
function listPOPs($username, $password)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    // Check if user name and password has already been entered
    if ($username != '' && $username !='?' && $password != '' && $password !='?') {
        // Check if user name and password are valid
        if($settings['UZPUserName']==$username && $settings['UZPPassword']==$password)
        {
            $result = array();
            $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
            mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
            $listQuery = mysql_query("SELECT POPID, POPName FROM aims_Pops_Zone");
            if (mysql_affected_rows() > 0)
            {
                while ($listResult = mysql_fetch_array($listQuery)) {
                    $POPIDresult[] = $listResult['POPID'];
                    $POPNameresult[] = $listResult['POPName'];
                    $result[] = array('POPID' => $listResult['POPID'], 'POPName' => $listResult['POPName']);
                }
            } else {
                // Error if pop ID is not valid
                $result = new soap_fault('6','Missed Input','There are no POPs','Please try again');
            }
        } else {
            // Error if Invalid user name or password
            $result = new soap_fault('4','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
        }
    } else {
        // Error if User name or Password are empty
        $result = new soap_fault('5','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
    }
    return $result;
}

// Convert area code to zone id 
function convertAreacodeToZone($areaCode)
{
    $zoneAlex =  array(3, 45, 46, 47); // Zone 1
    $zoneCairo =  array(2); // Zone 2
    $zoneDaqahlia =  array(50, 57); // Zone 3
    $zoneUpper = array(65, 88, 92, 93, 95, 96, 97); // Zone 4
    $zoneGovernorates = array(13, 15, 40, 48, 55, 62, 64, 66, 68, 69, 82, 84, 86); // Zone 5
    if (in_array($areaCode, $zoneAlex))
    {
        return '1';
    } else if(in_array($areaCode, $zoneCairo)) {
        return '2';
    } else if(in_array($areaCode, $zoneDaqahlia)) {
        return '3';
    } else if(in_array($areaCode, $zoneUpper)) {
        return '4';
    } else if(in_array($areaCode, $zoneGovernorates)) {
        return '5';
    } else {
        return false;
    }
}

// Check pop id is exist or not 
function checkPopIDExist($popID)
{
    $checkPopQuery = "SELECT POPId FROM aims_Pops_Zone WHERE POPId = $popID";
    $resultQuery = mysql_query($checkPopQuery);
    if (mysql_num_rows($resultQuery) > 0) {
        return false;
    } else {
        return true;
    }
}

// create HTTP listener 
$server->service($HTTP_RAW_POST_DATA);
exit();