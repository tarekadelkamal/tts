<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Update_tickets_rpa_ws extends MX_Controller {
 

    private $server = "";
  
    function __construct() {
		  
        parent::__construct();
        $this->load->library("nusoap_lib"); //load the library here
        $this->server = new soap_server();
        $this->server->configureWSDL('TTSTicketDetails', 'urn:TTS');
        $this->server->xml_encoding = 'UTF-8';
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;

        $this->server->register(
            'updateTickets',
            array("username" => "xsd:string",
                "password" => "xsd:string",
                "source" => "xsd:string",
                "ticketID" => "xsd:string",
                "current_group" => "xsd:string",
                "current_status" => "xsd:string",
                "Status" =>"xsd:string",
                "closingReason" =>"xsd:string",
                "supporterGroup" =>"xsd:string",
                "comment" =>"xsd:string",
				"problemtype" =>"xsd:string"
            ),
 
            array("showResult" => "xsd:string", "result" => "xsd:string"),
            "updateTickets",
            "urn:TTS#updateTickets",
            'rpc',
            "encoded",
            'Update tickets on TTS through third party'  // documentation
        );

    }

    function index()
    {
        // CI web service will update Tickets on TTS.
        function updateTickets($username, $password, $source, $ticketID , $current_group, $current_status, $status, $closingReason, $supporterGroup, $comment, $problemtype)
        {
            $CI =& get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?')
            {
                // Check if user name and password are valid
                if($CI->config->item('update_ticket_rpa_ws_un') == $username && $CI->config->item('update_ticket_rpa_ws_pass') == $password)
				{
					if ($current_group != '' && $current_group != '?' && $current_status != '' && $current_status != '?' && $ticketID != '' && $ticketID != '?')
					{
						$CI->load->model('Ticket_model');
						$data['item_id'] = $ticketID;
						$data['columns'] = array('item_id','custom_field_3','group_security');
						$ticket_old_data = $CI->Ticket_model->get_ticket_data_by_id($data);
						if($ticket_old_data['custom_field_3'] != 'Closed')
						{
							//print_r($ticket_old_data);
							if($ticket_old_data['custom_field_3'] == $current_status && $ticket_old_data['group_security'] == $current_group)
							{
								//echo $current_status."====".$current_group;
								if($status != '?' && $status != "" && $status != " "  OR  $supporterGroup != '?' && $supporterGroup != '' && $supporterGroup != ' '  OR $comment != "?" && $comment != "" && $comment != " "  OR $problemType != "?" && $problemType != "" && $problemType != " ")
								 {
									// Fields must be updated
									$updated_fields = [
										'custom_field_3' => $status,
										'group_security' => $supporterGroup,
										'comment' => $comment,
										'custom_field_18' => $problemtype,
										'source' => $source,
										'custom_field_48' => $closingReason,
									];
									
									// Condition for get tickets.
									$condition = array(
										'item_id' => $ticketID
									);
									$required_fields = array(
										'item_id' => 'Ticket ID'
									);

									if ($status == 'Closed')
									{
										$required_fields['custom_field_48'] = 'Closing Reason';
										$updated_fields['custom_field_48'] = $closingReason;
										$condition['custom_field_48'] = $closingReason;
									}

									foreach ($updated_fields as $con_key => $con_value)
									{
										if(empty($con_value) OR $con_value == '?')
										{
											unset($updated_fields[$con_key]);
										}
									}
									if ($updated_fields['group_security'] == '2')
									{
										$updated_fields['custom_field_65'] = '0'; 
									}
								   
									$CI->load->module('tickets/core/update_tickets');
									$result_add = $CI->update_tickets->_update_ticket_ws($updated_fields, $condition, $required_fields);
									if ($result_add['type'] == 'failed')
									{
										// Error.
										$result = new soap_fault($result_add['fault_code'],$result_add['fault_string'], $result_add['fault_actor'], $result_add['detail']);
									}
									else if($result_add['type'] == 'success')
									{
										// The ticket has been added successfully.
										$result['showResult'] = $result_add['detail'];
									}
									else
									{
										// Error if invalid value.
										$result = new soap_fault('-1','Error','Exception not defined');
									}
								}
								else
								{
									// Error if Invalid user name or password
									$result = new soap_fault('21','Empty Fields','Fields Must Enter','Please enter at least one of them (status, comment, SupporterGroup,  problemType)');
								}
							}
							else
							{
								// Error if Invalid user name or password
								$result = new soap_fault('19','Error','ticket not in the same group or Status','ticket not in the same group or Status');
							}
						}
						else
						{
							// Error if Invalid user name or password
								$result = new soap_fault('20','Error','ticket closed in TTS','Please enter  ticket   not closed to get data');
							
							
						}
					}
					else
					{
						// Error if Invalid user name or password
						$result = new soap_fault('22','Missed Input','ticketID, current_group AND current_status is required','Please enter ticketID, current_group AND current_status and try again');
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

       //read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
    }
}