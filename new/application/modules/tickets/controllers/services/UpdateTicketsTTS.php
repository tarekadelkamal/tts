<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

class UpdateTicketsTTS extends Cronjob_Controller {
	


    private $server = ""; 


    function __construct() {
        parent::__construct();
        $this->load->library("nusoap_lib"); //load the library here
        $this->server = new soap_server();
        $this->server->configureWSDL('UpdateTicketsTTS', 'urn:TTS');
        $this->server->xml_encoding = 'UTF-8';
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;

        $this->server->register(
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
$this->server->register(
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

    }

    function index()
    {

        // CI web service will get Tickets from TTS.
        function UpdateTicket($username, $password, $ticketID, $Status, $closingreason, $Problem, $CPE, $Group, $TicketSource, $UserName, $UserAction, $SecondMobileNumber, $scheduledDate,$follow_up_time)
        {
		
//ini_set('error_reporting', E_ALL);
 
            $CI = & get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');
            /***modules */
            $CI->load->module('users');
		    $CI->load->model('ticket_model');
            $CI->load->module('custom_fields');
            $CI->load->module('problems');
            $CI->load->module('groups');
            $CI->load->module('pops');

            /*** end modules */
		  
            // Check if user name and password has already been entered
            if ($username != '' && $username !='?' && $password != '' && $password !='?') {
                // Check if user name and password are valid
                if($CI->config->item('UTUserName') == $username && $CI->config->item('UTPassword') == $password)
                {
                	
			if ($ticketID == '' OR $ticketID == '?')
              {
                $result = new soap_fault('1','Missed Input','Ticket ID is required','Please enter Ticket ID to enable editing');
             }
			 else if (($UserAction == '' OR $UserAction == '?' OR $CI->users->if_exist($UserName)== false) && (strpos($UserAction, 'BSS_') === false))

			
			  {
				
				 $result = new soap_fault('-5','Missed Input','User action is required','Please enter User action to enable editing');
				}
			 else{

				if($CI->ticket_model->check_exit_ticket_id($ticketID)==true)
				{
					if ($UserName != '' && $UserName != '?' && (strpos($UserName, 'BSS_') !== false OR $CI->users->if_exist($UserName) !== false)){
						$data['item_id']=$ticketID;
						$ticket_data=$CI->ticket_model->get_ticket_data_by_id($data);
						//var_dump($ticket_data);
						if (strpos($UserName, 'BSS_') !== false) {
							$UserId = '3';   	
							$user_bes =  substr($UserName,4);
							$_POST['bes_user_security'] = $user_bes;
						 }
						 else
						 {
							
							 $UserId = $CI->users->if_exist($UserName);
							
						 }
						 if (strpos($UserAction, 'BSS_') !== false) {
							$UserActionId = '5';
						 }
						 else
						 {
						 $UserActionId = $CI->users->if_exist($UserAction);
						
						 }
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

/*start ** update ticket */
elseif($ticket_data['custom_field_3'] !='Closed') // closed ticket cannot be updated
{
if (($Status != '' && $Status != '?')  OR  ($Problem != '' &&  $Problem != '?') OR ($CPE != '' && $CPE != '?') OR ($Group != '' && $Group != '?') OR ($TicketSource != '' && $TicketSource != '?') OR ($SecondMobileNumber != '' && $SecondMobileNumber != '?'))
    {
		if ($Status != '' && $Status != '?')
		{
           if( $CI->custom_fields->if_exist('3',$Status ))
           {
            if ($Status == 'Closed')
            {
                if ($closingreason != '' && $closingreason !='?')
                {
                    $_POST['custom_field_48'] = $closingreason;
                    
                }
                else
                {
                    $result = new soap_fault('2','Missing Closing Reason','Please enter Closing Reason to Update');
                }
            }
            else
            {
                $_POST['custom_field_3'] = $Status;
            }
           }
           else
           {
            $result = new soap_fault('20','Invalid Status','Please enter Right Status to Add');
           }

			
		}
        if ($Problem != '' && $Problem != '?')
        {
            if ($CI->problems->if_exist($Problem,"ADSL"))
            {
                $_POST['custom_field_18'] = $Problem;
                
            }
            else
            {
                $result = new soap_fault('4','Invaled Problem','Please enter Right Problem Type to Update');
            }
        }
        if ($CPE != '' && $CPE != '?')
        {
            if ($CI->custom_fields->if_exist('13',$CPE))
            {
                $_POST['custom_field_13'] = $CPE;
                
            }
            else
            {
                $result = new soap_fault('5','Invaled CPE','Please enter Right CPE to Update');
            }
        }
        if ($Group != '' && $Group != '?')
        {
          $group_id =  $CI->groups->if_exist($Group);
            if(($group_id == '20' ||  $group_id == '40') AND $_POST['custom_field_3'] !== 'Closed'  ){
                //get user id by user_name
                 
                $get_user_id = $CI->users->if_exist($UserName);
               
                $groups_id =  $CI->groups->get_user_group_ids($get_user_id);
                $groups_id = explode("}-{",$groups_id);
                if(in_array('20',$groups_id)  || in_array('40',$groups_id) ){
//                                         
                }else{
                    $_POST['custom_field_3'] =  "Open";
                }
            }
            if ($CI->groups->if_exist($Group) != FALSE)
            {
                $group_id = $CI->groups->if_exist($Group); // Group security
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
                if(($_POST['oldGroup'] != $group_id) and ($group_id == 20) and ($_POST['custom_field_19'] == 'ADSL'))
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
            else
            {
                $result = new soap_fault('6','Invalid Group Name','Please enter Right Group Name to Update');
            }
        }
        if ($TicketSource != '' && $TicketSource != '?')
        {
            if ($CI->custom_fields->if_exist('20',$TicketSource))
            {
                $_POST['custom_field_20'] = $TicketSource;
               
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
               
            }
            else
            {
                $result = new soap_fault('#######','Invalid Second Mobile Number','Please enter Right Second Mobile Number to Update');
            }
        }
        if ($scheduledDate != '' && $scheduledDate != '?')
        {
        $user_groups=$CI->groups->get_user_group_ids($creatorId);

            
            //CR#25543
            if(!in_array(40, $user_groups))
            {
               
                $result = new soap_fault('#######','Not Allow',"you can't add scheduled date user must be in (Maintenance Visits) pool");
            }else{
                $_POST['custom_field_64'] = strtotime($scheduledDate);
            }
        }
        $CI->load->module('tickets/core/update_tickets');
            
        $result_update = $CI->update_tickets->_update_ticket($_POST);
        $update_date = time();
        $CI->load->module('logs/core_log');
        $log = array('item_id' => $ticket_data['item_id'], 'security_id' => 1, 'item_identifier' => 0, 'log_text' => 'Ticket update by BES', 'create_date' => $update_date);
        $CI->core_log->add($log);
        $result['showResult'] = 'The modification has been updated successfully '.$iu_sla;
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

/** end update tickete */




					}
					//end heck username
				}
				//end check exit ticket
			
			}

		}

		        // Error if User name or Password are empty
		       
        else{
            $result = new soap_fault('10','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');

		  }
            // Error if Invalid user name or password
        
		    }
            else
            {
                // Error if User name or Password are empty
                $result = new soap_fault('11','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
            }
		    return $result;
		}
                   
       // update log entry
       function UpdateLogEntry($username, $password, $User_Name, $ticketID, $addLogEntry)
         {
            $CI = & get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');
            $CI->load->module('users');
		    $CI->load->model('ticket_model');
            if ($username != '' && $username !='?' && $password != '' && $password !='?')
            {
           
                if( $CI->config->item('ULUserName')==$username && $CI->config->item('ULPassword')==$password)
                {
                    
                    if ($ticketID == '' OR $ticketID == '?')
                    {
                $result = new soap_fault('1','Missed Input','Ticket ID is required','Please enter Ticket ID to enable updating');
                }
                else
                {
                if ($User_Name != '' && $User_Name != '?' && (strpos($User_Name, 'BSS_') !== false OR $CI->users->if_exist($User_Name) !== false))
                {
                   
                    // Check if this Ticket is Exist or not
                    if ($CI->ticket_model->check_exit_ticket_id($ticketID)==true)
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
                                
	                       $UserId = $CI->users->if_exist($User_Name);
                        
							}
                             if (strpos($User_Name, 'BSS_') !== false) { 
                                   /* $log_text =  "( Ticket Update : " . $User_Name . " )"  ;                         
                                    $currentTime = time();
                                    $condition = "WHERE  `item_id` = $ticketID ";*/
                                    $CI->load->module('logs/core_log');
                                    $log = array('item_id' =>$ticketID , 'security_id' =>  $UserId, 'item_identifier' => 0, 'log_text' => $log_text, 'create_date' =>  $currentTime);
                                    $CI->core_log->add($log);
                                    /* $SequenceID = last_ID_number('aims_core_log', 'log_item_sequence', $condition);
                                    $SequenceID++;
                                    $item_identifier = '0';
                                    insert_core_log ($ticketID, $currentTime, $UserId, $SequenceID, $log_text, '', '', '1', '1', $item_identifier);*/
                             }
                            $log_text = $addLogEntry.'-'.$ticketID.'-';                         
                            $currentTime = time();
                            $condition = "WHERE  `item_id` = $ticketID ";
                            $CI->load->module('logs/core_log');
                            $log = array('item_id' => $ticketID, 'security_id' => $UserId, 'item_identifier' => 0, 'log_text' => $log_text, 'create_date' =>  $currentTime);
                            $CI->core_log->add($log);
                           /* $SequenceID = last_ID_number('aims_core_log', 'log_item_sequence', $condition);
                            $SequenceID++;
                            $item_identifier = '0';
                            insert_core_log ($ticketID, $currentTime, $UserId, $SequenceID, $log_text, '', '', '1', '1', $item_identifier);*/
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
        
//end update entry

        //read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
    }
	
}