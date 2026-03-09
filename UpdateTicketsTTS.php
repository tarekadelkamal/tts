<?php

error_reporting(0);
//call library
define('OOZ_SET_THEME', 'oneorzero');
define('OOZ_SET_INSTALL_PATH', '/var/www/html/TTS/');
//define('OOZ_SET_INSTALL_PATH', '/var/www/html/LTTS2_sara/');
define('OOZ_SET_FRAMEWORK_PATH', OOZ_SET_INSTALL_PATH . 'oozfw');

require_once ('nusoap.php');
require_once('oozfw/lib/ooz_xml.class.php');


//using soap_server to create server object
$server = new soap_server;
$server->configureWSDL('TTSUpdateTickets', 'urn:TTS');
$server->xml_encoding = 'UTF-8';
$server->soap_defencoding = 'UTF-8';
$server->decode_utf8 = false;
$server->register(
    'UpdateTicket',
    array("username" => "xsd:string",
        "password" => "xsd:string",
        "ticketID" =>"xsd:string",
        "Status" =>"xsd:string",
        "closingreason" =>"xsd:string",
        "Problem" =>"xsd:string",
        "CPE" =>"xsd:string",
        "Group" =>"xsd:string",
        "TicketSource" =>"xsd:string",
        "UserName" =>"xsd:string",
        "UserAction" => "xsd:string",
        "SecondMobileNumber" => "xsd:string",
        "scheduledDate" => "xsd:string" ,
        "FollowUpTime" => "xsd:string" 
       
   ),

    array("showResult" => "xsd:string", "Result" => "xsd:string"),
    "UpdateTicket",
    "urn:TTS#UpdateTicket",
    'rpc',
    "encoded",
    'Update Ticket on TTS through TicketID'  // documentation
);
$server->register(
    'UpdateLogEntry',
    array(
        "username" => "xsd:string",
        "password" => "xsd:string",
        "UserName" => "xsd:string",
        "ticketID" =>"xsd:string",
        "addLogEntry" => "xsd:string",
    ),
    array("showResult" => "xsd:string", "Result" => "xsd:string"),
    "UpdateLogEntry",
    "urn:TTS#UpdateLogEntry",
    'rpc',
    "encoded",
    'Update LogEntry on TTS through TicketID'  // documentation
);
function UpdateLogEntry($username, $password, $User_Name, $ticketID, $addLogEntry)
{
    // Check if user name and password has already been entered
    if ($username != '' && $username !='?' && $password != '' && $password !='?')
    {
        $settings = parse_ini_file('configuration/server_settings.php');
        foreach($settings as $key => $value)
        {
            define($key, $value);
        }

        require_once('oozfw/lib/ooz_render.class.php');
        require_once('oozfw/abstract/ooz_mysql_wrap.class.php');
        define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
        $link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
        mysql_select_db(OOZ_SET_DATABASE_NAME);
        // Check if user name and password are valid
        if($settings['ULUserName']==$username && $settings['ULPassword']==$password)
        {
            if ($ticketID == '' OR $ticketID == '?')
            {
                $result = new soap_fault('1','Missed Input','Ticket ID is required','Please enter Ticket ID to enable updating');
            }
            else
            {
                if ($User_Name != '' && $User_Name != '?' && (strpos($User_Name, 'BSS_') !== false OR checkUserNameExist($User_Name) !== false))
                {
                    // Check if this Ticket is Exist or not
                    if (checkTicketIDExist($ticketID) == true)
                    {
                        if($addLogEntry == '' OR $addLogEntry == '?')
                        {
                            $result = new soap_fault('2','Missed Input','Log Entry is required','Please enter log entry to add');
                        }
                        else
                        {
                            if (strpos($User_Name, 'BSS_') !== false) {
                               $UserId = '5';       
                            }
                            else
                            {
                                $UserId = checkUserNameExist($User_Name);
                            }
                             if (strpos($User_Name, 'BSS_') !== false) { 
                                    $log_text =  "( Ticket Update : " . $User_Name . " )"  ;                         
                                    $currentTime = time();
                                    $condition = "WHERE  `item_id` = $ticketID ";
                                    $SequenceID = last_ID_number('aims_core_log', 'log_item_sequence', $condition);
                                    $SequenceID++;
                                    $item_identifier = '0';
                                    insert_core_log ($ticketID, $currentTime, $UserId, $SequenceID, $log_text, '', '', '1', '1', $item_identifier);
                             }
                            $log_text = $addLogEntry.'-'.$ticketID.'-';                         
                            $currentTime = time();
                            $condition = "WHERE  `item_id` = $ticketID ";
                            $SequenceID = last_ID_number('aims_core_log', 'log_item_sequence', $condition);
                            $SequenceID++;
                            $item_identifier = '0';
                            insert_core_log ($ticketID, $currentTime, $UserId, $SequenceID, $log_text, '', '', '1', '1', $item_identifier);
                            $result['showResult'] = 'The Log Entry has been added successfully';
                        }
                    }
                    else
                    {
                        $result = new soap_fault('3','Worng Ticket ID','Check Ticket ID Again','Please enter right Ticket ID to enable editing');
                    }
                }
                else
                {
                    $result = new soap_fault('4','Missed Input','Please enter valid user name');
                }


            }
        }
        else
        {
            // Error if Invalid user name or password
            $result = new soap_fault('5','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
        }
    }
    else
    {
        // Error if User name or Password are empty
        $result = new soap_fault('6','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
    }
    return $result;
}
// This web service will update ticket on TTS DB.
function UpdateTicket($username, $password, $ticketID, $Status, $closingreason, $Problem, $CPE, $Group, $TicketSource, $UserName, $UserAction, $SecondMobileNumber, $scheduledDate,$follow_up_time)
{
    // Check if user name and password has already been entered
    if ($username != '' && $username !='?' && $password != '' && $password !='?') {
        $settings = parse_ini_file('configuration/server_settings.php');
        foreach($settings as $key => $value) {
            define($key, $value);
        }

        require_once('oozfw/lib/ooz_render.class.php');
        require_once('oozfw/abstract/ooz_mysql_wrap.class.php');
        define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
        $link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
        mysql_select_db(OOZ_SET_DATABASE_NAME);
        $result = '';
        // Check if user name and password are valid
        if($settings['UTUserName']==$username && $settings['UTPassword']==$password)
        {
            // Error if Ticket ID is empty
            if ($ticketID == '' OR $ticketID == '?')
            {
                $result = new soap_fault('1','Missed Input','Ticket ID is required','Please enter Ticket ID to enable editing');
            }
            // Error if Ticket ID is empty
            else if (($UserAction == '' OR $UserAction == '?' OR checkUserNameExist($UserAction) == false) && (strpos($UserAction, 'BSS_') === false))
            {
                $result = new soap_fault('-5','Missed Input','User action is required','Please enter User action to enable editing');
            }
            else
            {
                // Check if this Ticket is Exist or not
                if (checkTicketIDExist($ticketID) == true)
                {
                    if ($UserName != '' && $UserName != '?' && (strpos($UserName, 'BSS_') !== false OR checkUserNameExist($UserName) !== false))
                    {
                        $ticket_data = get_ticket_data($ticketID);
                        //.. Check if user from BSS, set it in support_pool for user name and user action
                        if (strpos($UserName, 'BSS_') !== false) {
                           $UserId = '3';       
                           $user_bes =  substr($UserName,4);
                           $_POST['bes_user_security'] = $user_bes;
                        }
                        else
                        {
                            $UserId = checkUserNameExist($UserName);
                        }
                        if (strpos($UserAction, 'BSS_') !== false) {
                           $UserActionId = '5';
                        }
                        else
                        {
                            $UserActionId = checkUserNameExist($UserAction);
                        }
                        //..
                          if (strpos($UserAction, 'BSS_') !== false) {
                              $_POST['user_name'] = $UserAction ;
                          }                     
                        
                        $currentTime = time();
                        $_GET['update_ticket_ws'] = TRUE;
                        $_POST['creator_security'] = $ticket_data['creator_security'];
                        $_POST['group_security'] = $ticket_data['group_security'];
                        $_POST['user_security'] = $UserId;
                        $_SESSION['access_user_id'] = $UserActionId;
                        $_POST['item_title'] = $ticket_data['item_title'];
                        $_POST['custom_field_19'] = $ticket_data['custom_field_19'];
                        $_POST['custom_field_18'] = $ticket_data['custom_field_18'];
                        $_POST['custom_field_22'] = $ticket_data['custom_field_22'];
                        $_POST['custom_field_9'] = $ticket_data['custom_field_9'];
                        $_POST['areacode'] = $ticket_data['areacode'];
                        $_POST['custom_field_25'] = $ticket_data['custom_field_25'];
                        $_POST['custom_field_23'] = $ticket_data['custom_field_23'];
                        $_POST['custom_field_28'] = $ticket_data['custom_field_28'];
                        $_POST['custom_field_20'] = $ticket_data['custom_field_20'];
                        $_POST['custom_field_21'] = $ticket_data['custom_field_21'];
                        $_POST['custom_field_43'] = $ticket_data['custom_field_43'];
                        $_POST['custom_field_45'] = $ticket_data['custom_field_45'];
                        $_POST['custom_field_26'] = $ticket_data['custom_field_26'];
                        $_POST['custom_field_27'] = $ticket_data['custom_field_27'];
                        $_POST['custom_field_44'] = $ticket_data['custom_field_44'];
                        $_POST['custom_field_29'] = $ticket_data['custom_field_29'];
                        $_POST['custom_field_32'] = $ticket_data['custom_field_32'];
                        $_POST['custom_field_31'] = $ticket_data['custom_field_31'];
                        $_POST['custom_field_33'] = $ticket_data['custom_field_33'];
                        $_POST['custom_field_34'] = $ticket_data['custom_field_34'];
                        $_POST['custom_field_36'] = $ticket_data['custom_field_36'];
                        $_POST['custom_field_38'] = $ticket_data['custom_field_38'];
                        $_POST['custom_field_37'] = $ticket_data['custom_field_37'];
                        $_POST['custom_field_50'] = $ticket_data['custom_field_50'];
                        $_POST['custom_field_39'] = $ticket_data['custom_field_39'];
                        $_POST['custom_field_40'] = $ticket_data['custom_field_40'];
                        $_POST['custom_field_2'] = $ticket_data['custom_field_2'];
                        $_POST['custom_field_3'] = $ticket_data['custom_field_3'];
                        $_POST['custom_field_42'] = $ticket_data['custom_field_42'];
                        $_POST['custom_field_41'] = $ticket_data['custom_field_41'];
                        $_POST['custom_field_10'] = $ticket_data['custom_field_10'];
                        $_POST['custom_field_13'] = $ticket_data['custom_field_13'];
                        $_POST['custom_field_30'] = $ticket_data['custom_field_30'];
                        $_POST['custom_field_48'] = $ticket_data['custom_field_48'];
                        $_POST['custom_field_8'] = $ticket_data['custom_field_8'];
                        $_POST['custom_field_5'] = $ticket_data['custom_field_5'];
                        $_POST['custom_field_4'] = $ticket_data['custom_field_4'];
                        $_POST['log_entry'] = '';
                        $_POST['role_id'] = '5';
                        $_POST['item_type_id'] = $ticket_data['item_type_id'];
                        $_POST['item_id'] = $ticket_data['item_id'];
                        $_POST['oldonCall'] = $ticket_data['custom_field_10'];
                        $_POST['oldProblem'] = $ticket_data['custom_field_18'];
                        $_POST['oldIsbusiness'] = $ticket_data['custom_field_5'];
                        $_POST['oldOwner'] = $ticket_data['user_security'];
                        $_POST['oldGroup'] = $ticket_data['group_security'];
                        $_POST['olditem_title'] = $ticket_data['item_title'];
                        $_POST['oldCPE'] = $ticket_data['custom_field_13'];
                        $_POST['submit_button'] = Update;
                        $_POST['custom_field_54'] = $ticket_data['custom_field_54'];
            $_POST['follow_up_time'] = strtotime($follow_up_time); 
            if($ticket_data['custom_field_3'] == 'Closed' && $Status == 'Closed')
            {
                $result['showResult'] = 'The Ticket already Closed';
            }
            elseif($ticket_data['custom_field_3'] !='Closed') // closed ticket cannot be updated
                        {
                            //$sql = "UPDATE aims_items  SET core_log_updated = $currentTime";
                            if (($Status != '' && $Status != '?')  OR  ($Problem != '' &&  $Problem != '?') OR ($CPE != '' && $CPE != '?') OR ($Group != '' && $Group != '?') OR ($TicketSource != '' && $TicketSource != '?') OR ($SecondMobileNumber != '' && $SecondMobileNumber != '?'))
                            {
                                if ($Status != '' && $Status != '?')
                                {
                                    if (check_data_exist('3', $Status) == true)
                                    {
                                        $_POST['custom_field_3'] = $Status;
                                        if ($Status == 'Closed')
                                        {
                                            if ($closingreason != '' && $closingreason !='?')
                                            {
                                                $_POST['custom_field_48'] = $closingreason;
                                                $sql .= ", custom_field_3 = '$Status' ";
                                                $sql .= ", custom_field_48 = '$closingreason' ";
                                            }
                                            else
                                            {
                                                $result = new soap_fault('2','Missing Closing Reason','Please enter Closing Reason to Update');
                                            }
                                        }
                                        else
                                        {
                                            $sql .= ", custom_field_3 = '$Status' ";
                                        }
                                        //insert_core_log ($last_id, $currentTime, $UserId, '', '', $Status, $Group, '1', '1');
                                    }
                                    else
                                    {
                                        $result = new soap_fault('3','Invaled Status','Please enter Right Status to Update');
                                    }
                                }
                                if ($Problem != '' && $Problem != '?')
                                {
                                    if (check_problem_type($Problem ) == true)
                                    {
                                        $_POST['custom_field_18'] = $Problem;
                                        $sql .= " ,custom_field_18 = '$Problem'";
                                    }
                                    else
                                    {
                                        $result = new soap_fault('4','Invaled Problem','Please enter Right Problem Type to Update');
                                    }
                                }
                                if ($CPE != '' && $CPE != '?')
                                {
                                    if (check_data_exist('13', $CPE) == true)
                                    {
                                        $_POST['custom_field_13'] = $CPE;
                                        $sql .= " ,custom_field_13 = '$CPE'";
                                    }
                                    else
                                    {
                                        $result = new soap_fault('5','Invaled CPE','Please enter Right CPE to Update');
                                    }
                                }
                                if ($Group != '' && $Group != '?')
                                {
                                    
                                  $group_id =  get_group_id($Group);
                                
                                    if(($group_id == '20' ||  $group_id == '40') AND $_POST['custom_field_3'] !== 'Closed'  ){
                                        //get user id by user_name 
                                        $get_user_id = mysql_query("SELECT user_id FROM `aims_users` WHERE user_name = '".$UserName."'");  
                                        $user_id = mysql_fetch_row($get_user_id);
                                        $user_id = $user_id[0];
                                        // get groups_id wich assgined to this user 
                                        $get_group_id = mysql_query("SELECT groups FROM `aims_group_members` WHERE user_id = '".$user_id."'");  
                                        $group_id = mysql_fetch_row($get_group_id);
                                        $groups_id =  $group_id[0];
                                        $groups_id = explode("}-{",$groups_id);
                                        if(in_array('20',$groups_id)  || in_array('40',$groups_id) ){
//                                         
                                        }else{
                                            $_POST['custom_field_3'] =  "Open";
                                        }
                                    }
                                    if (get_group_id($Group) != FALSE)
                                    {
                                        $group_id = get_group_id($Group); // Group security
                                        $_POST['group_security'] = $group_id;
                                        if($group_id == '20')
                                        {
                                            $pop_sla_sql = mysql_query("SELECT sla FROM `aims_Pops_Zone` WHERE POPName = '".$ticket_data['custom_field_31']."'");
                                            $pop_sla = mysql_fetch_row($pop_sla_sql);
                                            if($pop_sla['0'] != '' && $pop_sla['0'] != NULL)
                                            {
                                                $iu_sla = 'IU SLA IS '.$pop_sla['0'].' Days';
                        $_POST['custom_field_62'] = $pop_sla['0'];
                                            }
                                            else
                                            {
                        $_POST['custom_field_62'] = 'N/A';
                                                $iu_sla = 'IU SLA IS N/A';
                                            }
                                        }

                                        /*restrict problem when ticket transfer to IU*/
                                        
                                      if($_POST['oldGroup'] != $group_id)
                                        {
                                            
                                            $_POST['custom_field_7']=time();
                                            $sql .= " ,custom_field_7 = ".time()."";
                                        


                                         if (($group_id == 20) and ($_POST['custom_field_19'] == 'ADSL'))
                                        {
                                            $IU_transfer_problem = array('Data Down','Voice Down','Data and Voice Down','Wrong Card and Port','BLQ','Physical Instability','Voice Overlapping');
                                            $problem_error_messages = 'Problem must be one of the follows:(Data Down, Voice Down, Data and Voice Down, Wrong Card and Port, BLQ, Physical Instability, Voice Overlapping';
                                            if($_POST['oldGroup'] == 40)
                                            {
                                                $IU_transfer_problem[] = 'Change Frame';
                                                $problem_error_messages .= ', Change Frame';
                                            }
                                            $problem_error_messages .= ').';

                                            if(! in_array($_POST['custom_field_18'], $IU_transfer_problem))
                                            {
                                                $result = new soap_fault('13',$problem_error_messages);
                                            }
                                        }
                                        }
                                    }
                                    else
                                    {
                                        $result = new soap_fault('6','Invalid Group Name','Please enter Right Group Name to Update');
                                    }
                                }
                                
                                if ($TicketSource != '' && $TicketSource != '?')
                                {
                                    if (check_data_exist('20', $TicketSource) == true)
                                    {
                                        $_POST['custom_field_20'] = $TicketSource;
                                        $sql .= " ,custom_field_20 = '$TicketSource'";
                                    }
                                    else
                                    {
                                        $result = new soap_fault('#######','Invalid Ticket Source','Please enter Right Ticket Source to Update');
                                    }
                                }
                                if ($SecondMobileNumber != '' && $SecondMobileNumber != '?')
                                {
                                    $SecondMobileNumber = htmlspecialchars(mysql_real_escape_string($SecondMobileNumber));
                                    if (preg_match("/^\d([- ]*\d){10}$/", $SecondMobileNumber) == 1 OR (strlen($SecondMobileNumber) == 10 && substr($SecondMobileNumber,0 ,1) !== '0'))
                                    {
                                        if(strlen($SecondMobileNumber) == 10  && substr($SecondMobileNumber,0 ,1) !== '0'){
                                            $SecondMobileNumber = 0 . $SecondMobileNumber;
                                        }
                                        $_POST['custom_field_54'] = $SecondMobileNumber;
                                        $sql .= " ,custom_field_54 = '$SecondMobileNumber'";
                                    }
                                    else
                                    {
                                        $result = new soap_fault('#######','Invalid Second Mobile Number','Please enter Right Second Mobile Number to Update');
                                    }
                                }
                                
                                if ($scheduledDate != '' && $scheduledDate != '?')
                                {
                                    //CR#25543
                                    if(checkScheduledDateAdding($UserId) == false)
                                    {
                                        $result = new soap_fault('#######','Not Allow',"you can't add scheduled date user must be in (Maintenance Visits) pool");
                                    }else{
                                        $_POST['custom_field_64'] = strtotime($scheduledDate);
                                    }
                                }
                                if ($result->faultcode == '')
                                {
                                    
                                    //error_reporting(E_ALL);
                                    $_GET['option'] = 'update_item';
                                    
                                    require_once('controllers/item_management_manage.php');
                                    $update_item = updateItem($ticketID);
                                    $update_item = '';
                                    $result['showResult'] = 'The modification has been updated successfully '.$iu_sla;
                                }
                            }
                            else
                            {
                                $result = new soap_fault('7','Missed Input','Please enter one item at least  to enable editing');
                            }
                        }
                        else
                        {
                            $result = new soap_fault('12', 'Wrong Input', 'Ticket is closed, and cannot modifie');
                        }
                    }
                    else
                    {
                        $result = new soap_fault('8','Missed Input','Please enter username or valid one');
                    }
                }
                else
                {
                    $result = new soap_fault('9','Worng Ticket ID','Check Ticket ID Again','Please enter right Ticket ID to enable editing');
                }

            }
        }
        else
        {
            // Error if Invalid user name or password
            $result = new soap_fault('10','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
        }
    }
    else
    {
        // Error if User name or Password are empty
        $result = new soap_fault('11','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
    }
    return $result;
}

// Check pop id is exist or not
function checkTicketIDExist($ticketID)
{
    $checkTicketQuery = "SELECT item_id FROM aims_items WHERE item_id = $ticketID";
    $resultQuery = mysql_query($checkTicketQuery);
    if (mysql_num_rows($resultQuery) > 0) {
        return true;
    } else {
        return false;
    }
}

function check_data_exist($custom_field_id , $value)
{
    $checkStatusQuery = "SELECT menu_value_id FROM `aims_custom_field_menu_values` WHERE `custom_field_id`=$custom_field_id AND BINARY  menu_value = '$value'";
    $resQuery = mysql_query($checkStatusQuery);
    if (mysql_num_rows($resQuery) != 0)
    {
        return true;
    }
    else
    {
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

// Get Ggroup name
function get_group_id($grooup_name)
{
    $checkGroupQuery = "SELECT `group_id` FROM `aims_groups` WHERE `group_name`= '$grooup_name'";
    $resQuery = mysql_query($checkGroupQuery);
    if (mysql_num_rows($resQuery) != 0)
    {
        $row = mysql_fetch_row($resQuery);
        return $row['0'];
    }
    else
    {
        return FALSE;
    }
}


// Get ticket data
function get_ticket_data($item_id)
{
    $sql_ticket = mysql_query("SELECT * FROM `aims_items` WHERE `item_id`= '$item_id' LIMIT 1");
    if (mysql_num_rows($sql_ticket) != 0)
    {
        $result = mysql_fetch_assoc($sql_ticket);
        return $result;
    }
    else
    {
        return false;
    }
}
//insert_core_log ($ticketID, $currentTime, $UserId, '', '', $Status, $Group, '1', '1');
function insert_core_log ($item_id, $create_date, $security_id, $log_item_sequence, $log_text = '', $status_text= '', $support_group = '', $log_status_sequence = '', $log_supportgroup_sequence = '', $item_identifier = '1')
{
    $role_id = '0';
    $sql_core_log = "INSERT INTO `aims_core_log` ( `item_id`,  `create_date`, `item_identifier`,  `security_id`,  `log_text`, `status_text`, `support_group`, `role_id`, `log_status_sequence`, `log_item_sequence`, `log_supportgroup_sequence`
                    )
                    VALUES ('$item_id', '$create_date',  '$item_identifier',  '$security_id',  '$log_text', '$status_text', '$support_group', '$role_id', '$log_status_sequence', '$log_item_sequence', '$log_supportgroup_sequence'
                    )";
    mysql_query($sql_core_log);
}

function last_ID_number($tableName, $columnName, $condition = '')
{
    $sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}

//CR#25543
function checkScheduledDateAdding($creatorId)
{
    $user_groups = getUserGroupsWS($creatorId);
    //just Maintenance Visits can add and edit scheduled date
    if(in_array(40, $user_groups)){
        return true;
    }
    else{

        return false;
    }
}

//CR#25543
function getUserGroupsWS($userID)
{
    $group_select_sql = "select groups From aims_group_members WHERE user_id = ".$userID;
    $result_of_group_selection = DB::query($group_select_sql, DSN, OOZ_SET_SHOW_SQL);
    $user_groups = DB::fetchArray($result_of_group_selection);
    $user_group_array = explode('}-{',$user_groups['groups']);

    return $user_group_array;
}

// create HTTP listener
$server->service($HTTP_RAW_POST_DATA);
exit();
