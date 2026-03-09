<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Update_tickets_ivr_ws extends MX_Controller {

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
                "Status" =>"xsd:string",
                "closingReason" =>"xsd:string",
                "supporterGroup" =>"xsd:string",
                "comment" =>"xsd:string"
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
        function updateTickets($username, $password, $source, $ticketID , $status, $closingReason, $supporterGroup, $comment)
        {
             
            $CI =& get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?')
            {
                //echo $CI->config->item('update_ticket_ws_un')." ".$CI->config->item('update_ticket_ws_pass');
                // Check if user name and password are valid 
                if($CI->config->item('update_ticket_ivr_ws_un') == $username && $CI->config->item('update_ticket_ivr_ws_pass') == $password)
                {
                     
                    // Fields must be updated
                    $updated_fields = array(
                        'custom_field_3' => $status,  'comment' => $comment
                    );
                    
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
                    /*if ($updated_fields['group_security'] == '2')
                    {
                        $updated_fields['custom_field_65'] = '0'; 
                    }*/
                   
                    $CI->load->module('tickets/core/update_tickets');
                     
                    $result_add = $CI->update_tickets->_update_multi_tickets_ws($updated_fields, $condition, $required_fields);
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