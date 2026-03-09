<?php
error_reporting(0); 
//call library
require_once ('nusoap.php');
require_once('oozfw/lib/ooz_xml.class.php');

//using soap_server to create server object
$server = new soap_server;
$server->configureWSDL('TTSAddTickets', 'urn:TTS');
$server->xml_encoding = 'UTF-8';
$server->soap_defencoding = 'UTF-8';
$server->decode_utf8 = false;
$server->register(
    'AddTicket',
    array(
        "username" => "xsd:string",
        "password" => "xsd:string",
        "AccountNumber" =>"xsd:int",
        "AreaCode" =>"xsd:int",
        "ProductPhone" =>"xsd:int",
        "PopId" =>"xsd:string",
        "DSLAM" =>"xsd:string",
        "Frame" =>"xsd:string",
        "Card" =>"xsd:string",
        "Port" =>"xsd:string",
        "ShortDescription" =>"xsd:string",
        "ItemTitle" =>"xsd:string",
        "CPE" =>"xsd:string",
        "Status" =>"xsd:string",
        "MobileNumber" =>"xsd:string",
        "SecondMobileNumber"=>"xsd:string",
        "SupporterGroup" =>"xsd:string",
        "ProblemType" =>"xsd:string",
        "Creator" =>"xsd:string",
        "TicketManager" =>"xsd:string",
        "IsPremium" =>"xsd:string",
        "TicketSource" =>"xsd:string",
        "NTRAComplaintNo" =>"xsd:string",
        "LastMile" =>"xsd:string",
        "CustomerType" =>"xsd:string",
        "EmailUserName" =>"xsd:string",
        "UserName" =>"xsd:string",
        "ContactName" =>"xsd:string",
        "ContactPhoneNo" =>"xsd:string",
        "LineOwner" =>"xsd:string",
        "Speed" =>"xsd:string",
        "ResellerName" =>"xsd:string",
        "DSLAMTypeName" =>"xsd:string",
        "Priority" =>"xsd:string",
        "ADSLActivationDate" =>"xsd:string",
        "onCall" =>"xsd:string",
        "CPEVersion" =>"xsd:string",
        "IsBusiness" =>"xsd:string",
        "scheduledDate" =>"xsd:string"
    ),
    array("showResult" => "xsd:string", "Result" => "xsd:string"),
    "AddTicket",
    "urn:TTS#AddTicket",
    'rpc',
    "encoded",
    'Add Ticket on TTS through TicketID'  // documentation
);

// This web service will add new Ticket to TTS.
function AddTicket($username, $password, $AccountNumber, $AreaCode, $ProductPhone, $PopId, $DSLAM, $Frame, $Card, $Port, $ShortDescription,
                   $ItemTitle, $CPE, $Status, $MobileNumber,$SecondMobileNumber, $SupporterGroup, $ProblemType, $Creator, $TicketManager, $IsPremium = 'No', $TicketSource = 'Telephone',
                   $NTRAComplaintNo = '', $LastMile = 'true', $CustomerType = 'Consumer', $EmailUserName = '', $UserName = '', $ContactName = '', $ContactPhoneNo = '',
                   $LineOwner = '', $Speed = '', $ResellerName = '', $DSLAMTypeName = '', $Priority = 'Normal', $ADSLActivationDate = '', $onCall = 'No', $CPEVersion = '', $IsBusiness = 'No', $scheduledDate = '')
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
    if ($username != '' && $username !='?' && $password != '' && $password !='?') {
        // Check if user name and password are valid
        if($settings['ATUserName']==$username && $settings['ATPassword']==$password)
        {// Error if Ticket ID is empty
            if($AccountNumber != '' && $AccountNumber != '?' && $ProductPhone != '' && $ProductPhone != '?' && $PopId != '' && $PopId != '?'  && $DSLAM != '' && $DSLAM != '?'
                && $Frame != '' && $Frame != '?'&& $Card != '' && $Card != '?'&& $Port != '' && $Port != '?'&& $ShortDescription != '' && $ShortDescription != '?'
                && $ItemTitle != '' && $ItemTitle != '?'&& $CPE != '' && $CPE != '?'&& $Status != '' && $Status != '?'&& $SupporterGroup != '' && $SupporterGroup != '?'
                && $ProblemType != '' && $ProblemType != '?'&& $Creator != '' && $Creator != '?'&& $TicketManager != '' && $TicketManager != '?') //&& $PopName != '' && $PopName != '?'
            {
                $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
                mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
                if (check_data_exist('13',$CPE ) == false ){
                    $result = new soap_fault('19','Invalid CPE','Please enter Right CPE to Add');
                }elseif (check_data_exist('3',$Status ) == false){
                    $result = new soap_fault('20','Invalid Status','Please enter Right Status to Add');
                }elseif (check_group_type($SupporterGroup) == false){
                    $result = new soap_fault('22','Invalid Supporter Group','Please enter Right Supporter Group to Add');
                }elseif (check_problem_type($ProblemType ) == false){
                    $result = new soap_fault('21','Invalid Problem','Please enter Right Problem to Add');
                }elseif(checkUserNameExist($Creator) == false){
                    $result = new soap_fault('23','Invalid Creator Name','Please enter Right Creator Name to Add');
                }elseif(checkPopIDExist($PopId)== false){
                    $result = new soap_fault('24','Invalid Pop Id','Please enter Right Pop Id to Add');
                    // change function to ckeck with phone number
                }elseif(checkOpenedTickets($AccountNumber) != false){
                    $opend_ticket = checkOpenedTickets($AccountNumber);
                    $result = new soap_fault('25','Invalid Creation Ticket','This Ticket already exist with the same Account number ticket#  '. $opend_ticket);
                }elseif(!empty($scheduledDate) && $scheduledDate != '?' && checkScheduledDateAdding($Creator) == false){
                        //CR#25543
                        $result = new soap_fault('26','Not Allow',"you can't add scheduled date user must be in (Maintenance Visits) pool");
                }
                else
                {
                    if ($IsPremium == '' OR $IsPremium == '?' )
                    {
                        $IsPremium = 'No';
                    }
                    if ($TicketSource == '' OR $TicketSource == '?' )
                    {
                        $TicketSource = 'Telephone';
                    }
                    if ($LastMile == '' OR $LastMile == '?' )
                    {
                        $LastMile = 'true';
                    }
                    if ($CustomerType == '' OR $CustomerType == '?' )
                    {
                        $CustomerType = 'Consumer';
                    }
                    if ($Priority == '' OR $Priority == '?' )
                    {
                        $Priority = 'Normal';
                    }
                    if ($onCall == '' OR $onCall == '?' )
                    {
                        $onCall = 'No';
                    }
                    if ($IsBusiness == '' OR $IsBusiness == '?' )
                    {
                        $IsBusiness = 'No';
                    }
                    if ($NTRAComplaintNo ==  '?' )
                    {
                        $NTRAComplaintNo = '';
                    }
                    if ($EmailUserName ==  '?' )
                    {
                        $EmailUserName = '';
                    }
                    if ($UserName ==  '?' )
                    {
                        $UserName = '';
                    }
                    if ($MobileNumber ==  '?' )
                    {
                        $MobileNumber = '';
                    }
                    if ($SecondMobileNumber ==  '?' )
                    {
                        $SecondMobileNumber = '';
                    }
                    if ($ContactName ==  '?' )
                    {
                        $ContactName = '';
                    }
                    if ($ContactPhoneNo ==  '?' )
                    {
                        $ContactPhoneNo = '';
                    }
                    if ($LineOwner ==  '?' )
                    {
                        $LineOwner = '';
                    }
                    if ($Speed ==  '?' )
                    {
                        $Speed = '';
                    }
                    if ($ResellerName ==  '?' )
                    {
                        $ResellerName = '';
                    }
                    if ($DSLAMTypeName ==  '?' )
                    {
                        $DSLAMTypeName = '';
                    }
                    if ($ADSLActivationDate ==  '?' )
                    {
                        $ADSLActivationDate = '';
                    }
                    if ($CPEVersion ==  '?' )
                    {
                        $CPEVersion = '';
                    }
                    //CR#25543
                    if (empty($scheduledDate) || $scheduledDate == '?')
                    {
                        $scheduledDate = '';
                    }else{
                        $scheduledDate = strtotime($scheduledDate);
                    }

                    $UserId=checkUserNameExist($Creator);
                    $pop_name = checkPopIDExist($PopId );
                    $group_id = check_group_type($SupporterGroup); // Group security
                    $currentTime = time();
                    $item_type_id = '1';
                    $custom_field_19 = 'ADSL'; // Platform
                    $custom_field_44 = '';  // Validation
                    $aims_IUgroup_update_count = '0';
                    $aims_MVgroup_update_count = '0';
                    // check group security if IU or MV
                    //get user id by user_name 
                    $get_user_id = mysql_query("SELECT user_id FROM `aims_users` WHERE user_name = '".$UserName."'");  
                    $user_id = mysql_fetch_row($get_user_id);
                    $user_id = $user_id[0];
                    // get groups_id wich assgined to this user 
                    $get_group_id = mysql_query("SELECT groups FROM `aims_group_members` WHERE user_id = '".$user_id."'");  
                    $group_ids = mysql_fetch_row($get_group_id);
                    $groups_id =  $group_ids[0];
                    $groups_id = explode("}-{",$groups_id);

                    if ($group_id == '20'  AND in_array('20',$groups_id) )
                    {
                        $aims_IUgroup_update_count = '1';
                    }elseif(  $group_id == '20'  AND !in_array('20',$groups_id) ){
                        $Status = "Open";
                    }
                    else if ($group_id == '40' AND in_array('40',$groups_id))
                    {
                        $aims_MVgroup_update_count = '1';
                        
                    }else{
                        $Status = "Open";
                    }
                    $sql_items = "INSERT INTO `aims_items` ( `item_title`,  `custom_field_3`, `custom_field_13`,  `custom_field_18`,  `custom_field_22`, `areacode`, `custom_field_25`,
					`custom_field_37`, `custom_field_38`, `custom_field_39`, `custom_field_40`, `custom_field_42`, `group_security`, `creator_security`, `user_security`, `create_date`,
					`custom_field_19`, `custom_field_23`, `custom_field_20`, `custom_field_21`, `custom_field_43`, `custom_field_44`, `custom_field_34`, `custom_field_26`, `custom_field_45`, `custom_field_27`,
					`custom_field_29`, `custom_field_32`, `custom_field_33`, `custom_field_36`, `custom_field_50`, `custom_field_2`, `custom_field_41`, `custom_field_10`, `custom_field_30`, `custom_field_5`,
					`item_type_id`, `core_log_updated`, `aims_IUgroup_update_count`, `aims_MVgroup_update_count`, `custom_field_31`, `custom_field_28`, `custom_field_54`, `custom_field_8`, `custom_field_64`
					)
					VALUES ('$ItemTitle', '$Status',  '$CPE',  '$ProblemType',  '$AccountNumber', '$AreaCode', '$ProductPhone',
					'$Frame', '$DSLAM', '$Card', '$Port', '$ShortDescription','$group_id', '$UserId', '$UserId', '$currentTime',
					'$custom_field_19', '$IsPremium', '$TicketSource', '$NTRAComplaintNo', '$LastMile', '$custom_field_44', '$CustomerType', '$EmailUserName', '$UserName', '$ContactName',
					'$ContactPhoneNo', '$LineOwner', '$Speed', '$ResellerName', '$DSLAMTypeName', '$Priority', '$ADSLActivationDate', '$onCall','$CPEVersion', '$IsBusiness',
					'$item_type_id', '$currentTime', '$aims_IUgroup_update_count', '$aims_MVgroup_update_count', '$pop_name', '$MobileNumber', '$SecondMobileNumber', '$PopId', '$scheduledDate'
					)";
                    //echo $sql_items;
                    //die;
                    mysql_query($sql_items);
                    $last_id = mysql_insert_id();
                    if (mysql_affected_rows() > 0)
                    {
                        // Insert into aims_item_group_transfare
                        $sql_group_transfare = "INSERT INTO `aims_item_group_transfare`
						(
						`item_id`, `user_id`, `fromGroupId`, `toGroupId`, `transfareDate`, `status`
						)
						VALUES
						(
						'$last_id', '$UserId', '$group_id', '$group_id', '$currentTime', '$Status'
						)";
                        mysql_query($sql_group_transfare);

                        // INsert into aims_core_log
                        $log_item_sequence = '1';
                        $item_identefier = '';
                        $role_id = '0';
                        // insert_core_log ($item_id, $create_date, $security_id, $log_item_sequence, $log_text = '', $status_text= '', $support_group = '', $log_status_sequence = '', $log_supportgroup_sequence = '')

                        insert_core_log ($last_id, $currentTime, $UserId, '', '', $Status, $SupporterGroup, '1', '1');

                        insert_core_log ($last_id, $currentTime, $UserId, $log_item_sequence, "Ticket Title is $ItemTitle");
                        $log_item_sequence++;
                        insert_core_log ($last_id, $currentTime, $UserId, $log_item_sequence, "New CPE: $CPE Version: $CPEVersion");
                        //set SLA
                        $sla =  setSLATime($last_id, $ProductPhone, $custom_field_19, $group_id, $Status, $pop_name);
                        $sla = ($sla == 'N/A')? $sla.'.' : $sla.' Days.';
                        $log_item_sequence++;
                        insert_core_log ($last_id, $currentTime, $UserId, $log_item_sequence, "SLA = $sla");

                        if ($IsBusiness == 'Yes')
                        {
                            $log_item_sequence++;
                            insert_core_log ($last_id, $currentTime, $UserId, $log_item_sequence, "Ticket is business? $IsBusiness");
                        }
                        if ($onCall == 'Yes')
                        {
                            $log_item_sequence++;
                            insert_core_log ($last_id, $currentTime, $UserId, $log_item_sequence++, "Ticket On Call? $onCall");
                        }
                        if (!empty($scheduledDate))
                        {
                            $log_item_sequence++;
                            insert_core_log ($last_id, $currentTime, $UserId, $log_item_sequence++, "Scheduled Date: ".date('Y/m/d H:i',$scheduledDate));
                        }

                        $lastLogId = mysql_insert_id();
                        // update lastLogId in aims_items
                        $update_lastLogId = mysql_query("UPDATE aims_items SET lastLogId = $lastLogId WHERE item_id = $last_id");

                        // Check and create ticket on FCC when ticket created on TTS
                        $problem_types_fcc = array('Data Down', 'Data and Voice Down', 'Voice Down', 'BLQ','Physical Instability', 'Wrong Card and Port', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
                        if($SupporterGroup == 'IU Maintenance' && in_array($ProblemType, $problem_types_fcc) && ($Status == 'Open' OR $Status == 'In Progress'))
                        {
                            $pop_name = checkPopIDExist($PopId );
                            Render::create_fcc_ticket($AreaCode, $ProductPhone, $last_id, $ShortDescription, $ProblemType, $Frame, $pop_id, '');
                        }
                        $result['showResult'] = 'The Ticket has been added successfully# '.$last_id;
                    }
                }
            }
            elseif($AccountNumber == '' OR $AccountNumber == '?')
            {
                // Error if Account Number is empty
                $result = new soap_fault('1','Missed Input','Missing Account Number','Please enter Account Number to add new Ticket');
            }
            elseif($AreaCode == '' OR $AreaCode == '?')
            {
                // Error if Area Code is empty
                $result = new soap_fault('2','Missed Input','Missing Area Code','Please enter Area Code to add new Ticket');
            }
            elseif($PopId == '' OR $PopId == '?')
            {
                // Error if Pop Name is empty
                $result = new soap_fault('3','Missed Input','Missing Pop Id','Please enter Pop Id to add new Ticket');
            }
            elseif($ProductPhone == '' OR $ProductPhone == '?')
            {
                // Error if Product Phone is empty
                $result = new soap_fault('4','Missed Input','Missing Product Phone','Please enter Product Phone to add new Ticket');
            }
            elseif($DSLAM == '' OR $DSLAM == '?')
            {
                // Error if DSLAM is empty
                $result = new soap_fault('5','Missed Input','Missing DSLAM','Please enter DSLAM to add new Ticket');
            }
            elseif($Frame == '' OR $Frame == '?')
            {
                // Error if Frame is empty
                $result = new soap_fault('6','Missed Input','Missing Frame','Please enter Frame to add new Ticket');
            }
            elseif($Card == '' OR $Card == '?')
            {
                // Error if Card is empty
                $result = new soap_fault('7','Missed Input','Missing Card','Please Card code to add new Ticket');
            }
            elseif($Port == '' OR $Port == '?')
            {
                // Error if Port is empty
                $result = new soap_fault('8','Missed Input','Missing Port','Please enter Port to add new Ticket');
            }
            elseif($ShortDescription == '' OR $ShortDescription == '?')
            {
                // Error if Short Description is empty
                $result = new soap_fault('9','Missed Input','Missing Short Description','Please enter Short Description to add new Ticket');
            }
            elseif($ItemTitle == '' OR $ItemTitle == '?')
            {
                // Error if Item Title is empty
                $result = new soap_fault('10','Missed Input','Missing Item Title','Please enter Item Title to add new Ticket');
            }
            elseif($CPE == '' OR $CPE == '?' )
            {
                // Error if CPE is empty
                $result = new soap_fault('11','Missed Input','Missing CPE','Please enter CPE to add new Ticket');
            }
            elseif($Status == '' OR $Status == '?')
            {
                // Error if Status is empty
                $result = new soap_fault('12','Missed Input','Missing Status','Please enter Status to add new Ticket');
            }
            else if($SupporterGroup == '' OR $SupporterGroup == '?')
            {
                // Error if Supporter Group is empty
                $result = new soap_fault('13','Missed Input','Missing Supporter Group','Please enter Supporter Group to add new Ticket');
            }
            elseif($ProblemType == '' OR $ProblemType == '?')
            {
                // Error if Problem Type is empty
                $result = new soap_fault('14','Missed Input','Missing Problem Type','Please enter Problem Type to add new Ticket');
            }
            elseif($Creator == '' OR $Creator == '?')
            {
                // Error if Creator is empty
                $result = new soap_fault('15','Missed Input','Missing Creator','Please enter Creator to add new Ticket');
            }
            elseif($TicketManager == '' OR $TicketManager == '?')
            {
                // Error if Ticket Manager is empty
                $result = new soap_fault('16','Missed Input','Missing Ticket Manager','Please enter Ticket Manager to add new Ticket');
            }
        }
        else
        {
            // Error if Invalid user name or password
            $result = new soap_fault('17','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
        }
    }
    else
    {
        // Error if User name or Password are empty
        $result = new soap_fault('18','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
    }
    return $result;
}



function check_data_exist($custom_field_id , $value)
{
    $checkStatusQuery = "SELECT menu_value_id FROM `aims_custom_field_menu_values` WHERE `custom_field_id`=$custom_field_id AND menu_value = '$value'";
    $resQuery = mysql_query($checkStatusQuery);
    if (mysql_num_rows($resQuery) != 0)
    {
        return true;
    }
    else {
        return false;
    }
}

// Check pop id is exist or not
function checkPopIDExist($popId)
{
    $checkPopQuery = "SELECT POPName FROM aims_Pops_Zone WHERE POPId = '$popId'";
    $resultQuery = mysql_query($checkPopQuery);
    $popName= mysql_fetch_row($resultQuery);
    if (mysql_num_rows($resultQuery) > 0) {
        return $popName[0];
    } else {
        return false;
    }
}

// Check user name is exist or not
function checkUserNameExist($Creator)
{
    $checkUserQuery = "SELECT `user_id` FROM `aims_users` WHERE `user_name` = '$Creator'";
    $resultQuery = mysql_query($checkUserQuery);
    $userId= mysql_fetch_row($resultQuery);
    if (mysql_num_rows($resultQuery) > 0) {
        return $userId[0];
    } else {
        return false;
    }
}

// Check problem type is exist or not
function check_problem_type($Problem)
{
    $checkproblemQuery = "SELECT `sub_menu_values` FROM `aims_custom_field_menu_values` WHERE `menu_value` = 'ADSL'";
    $resQuery = mysql_query($checkproblemQuery);
    $listResult= mysql_fetch_array($resQuery);
    $s=explode(',',$listResult[0]);
    if (in_array($Problem, $s))
    {
        return true;
    }
    else
    {
        return false;
    }
}

// check Group
function check_group_type($Group)
{
    $checkGroupQuery = "SELECT `group_id` FROM `aims_groups` WHERE `group_name`= '$Group'";
    $resQuery = mysql_query($checkGroupQuery);
    if (mysql_num_rows($resQuery) != 0)
    {
        $row = mysql_fetch_row($resQuery);
        return $row['0'];
    }
    else
    {
        return false;
    }
}

function checkOpenedTickets ($AccountNumber)
{
    $checkTicketsQuery = "SELECT  `item_id` FROM  `aims_items` WHERE  `custom_field_3` !=  'closed' AND  `custom_field_22` = '$AccountNumber'";
    $resQuery = mysql_query($checkTicketsQuery);
    $row = mysql_fetch_row($resQuery);
    if (mysql_num_rows($resQuery) != 0)
    {
        return $row['0'];
    }
    else
    {
        return false;
    }
}

//CR#25543
function checkScheduledDateAdding($creator)
{
    $UserId=checkUserNameExist($creator);
    $user_groups = getUserGroups($UserId);
    //just Maintenance Visits can add and edit scheduled date
    if(in_array(40, $user_groups)){
        return true;
    }
    else{

        return false;
    }
}

function insert_core_log ($item_id, $create_date, $security_id, $log_item_sequence, $log_text = '', $status_text= '', $support_group = '', $log_status_sequence = '', $log_supportgroup_sequence = '')
{
    $item_identifier = '1';
    $role_id = '0';
    $sql_core_log = "INSERT INTO `aims_core_log` ( `item_id`,  `create_date`, `item_identifier`,  `security_id`,  `log_text`, `status_text`, `support_group`, `role_id`, `log_status_sequence`, `log_item_sequence`, `log_supportgroup_sequence`
					)
					VALUES ('$item_id', '$create_date',  '$item_identifier',  '$security_id',  '$log_text', '$status_text', '$support_group', '$role_id', '$log_status_sequence', '$log_item_sequence', '$log_supportgroup_sequence'
					)";
    mysql_query($sql_core_log);
}

function lastID($tableName, $columnName, $condition = '')
{
    $sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}

//CR#25543
function getUserGroups($userID)
{
    $group_select_sql = "select groups From aims_group_members WHERE user_id = ".$userID;
    $result_of_group_selection = DB::query($group_select_sql, DSN, OOZ_SET_SHOW_SQL);
    $user_groups = DB::fetchArray($result_of_group_selection);
    $user_group_array = explode('}-{',$user_groups['groups']);

    return $user_group_array;
}

function setSLATime($itemID,$clientPhone,$platform,$group,$status, $exchange = '')
{
    if ($group == '20')
    {
        $sql = 'SELECT sla FROM  '.OOZ_SET_TABLE_PREFIX .'Pops_Zone WHERE POPName = "'.$exchange.'"';
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) == 0){
            $itemColumnArray['sla_date'] = '0';
            $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            RETURN'N/A';
        }else{
            $result    = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row       = DB::fetchArray($result);
            //$first_sla = $row['sla'];
            $sla       = $row['sla'];

            $columnArray = array ('item_id');
            //$sla=$first_sla ;
            //update sla date
            $itemColumnArray['sla_date'] = time() +($sla*24*60*60);
            $condition = "WHERE item_id = '" . $itemID . "'";
            //echo die('<br/><br/><br/>'.$sql);
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            RETURN $sla;
        }
    }
    else
    {
        //select SLA rule
        $sql=  'select '.OOZ_SET_TABLE_PREFIX .'sla_rules.first_sla,'.OOZ_SET_TABLE_PREFIX .'sla_rules.sla
	            from  '.OOZ_SET_TABLE_PREFIX .'sla_rules left join '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as platformtable on platformtable.menu_value_id ='.OOZ_SET_TABLE_PREFIX .'sla_rules.platform_id
	            left join '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as Statustable on Statustable.menu_value_id ='.OOZ_SET_TABLE_PREFIX .'sla_rules.Status_id where platformtable.custom_field_id=19 and platformtable.menu_value=\''.$platform.'\' and Statustable.custom_field_id=3 and Statustable.menu_value=\''.$status.'\' and '.OOZ_SET_TABLE_PREFIX .'sla_rules.group_id=\''.$group.'\'';
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

        if (DB::numRows($result) == 0){
            $tableRows = Render::tableData('3', '', '', 'trc1', 'tdc1', array(OOZ_TXT_627), 'row');
            $itemColumnArray['sla_date'] = '0';
            $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            RETURN 'N/A';

        }else{
            $result    =DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row       = DB::fetchArray($result);
            $first_sla =$row['first_sla'];
            $sla       =$row['sla'];

            $columnArray = array ('item_id');
            $lastMonth = time() - (30*7 * 24 * 60 * 60);
            // count user ticket  in last month
            $condition = "WHERE  custom_field_25='".$clientPhone."' and custom_field_19='".$platform ."' and create_date >'".$lastMonth."'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            if	(DB::numRows($result) == 1)
                $sla=$first_sla ;
            //update sla date
            $itemColumnArray['sla_date'] = time() +($sla*60);
            $condition = "WHERE item_id = '" . $itemID . "'";
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            RETURN ($sla/60)/24;
        }
    }

}

// create HTTP listener
$server->service($HTTP_RAW_POST_DATA);
exit();