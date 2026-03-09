<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

class Get_tickets_ws extends MX_Controller {
	

    private $server = ""; 

    function __construct() {
        parent::__construct();
        $this->load->library("nusoap_lib"); //load the library here
        $this->server = new soap_server();
        $this->server->configureWSDL('TTSTicketDetails', 'urn:TTS');
        $this->server->xml_encoding = 'UTF-8';
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;

        // Complex Type "ticket_data":
        $this->server->wsdl->addComplexType(
            'ticket_data',
            'complexType',
            'struct',
            'all',
            '',
            array(
                'item_id' => array('name'=>'item_id','type'=>'xsd:int'),
                'account_no' => array('name'=>'account_no','type'=>'xsd:int'),
                'supporter_group' => array('name'=>'supporter_group','type'=>'xsd:string'),
                'problem_type' => array('name'=>'problem_type','type'=>'xsd:string'),
                'status' => array('name'=>'status','type'=>'xsd:string'),
                'product_phone' => array('name'=>'product_phone','type'=>'xsd:string'),
                'domain_name' => array('name'=>'domain_name','type'=>'xsd:string'),
                'mobile' => array('name'=>'mobile','type'=>'xsd:string'),
                'secondary_mobile' => array('name'=>'secondary_mobile','type'=>'xsd:string'),
                'ticket_source' => array('name'=>'ticket_source','type'=>'xsd:string'),
                'is_platinum' => array('name'=>'is_platinum','type'=>'xsd:string'),
                'emil_user_name' => array('name'=>'emil_user_name','type'=>'xsd:string'),
                'dsl_exchange' => array('name'=>'dsl_exchange','type'=>'xsd:string'),
                'customer_type' => array('name'=>'customer_type','type'=>'xsd:string'),
                'dslam' => array('name'=>'dslam','type'=>'xsd:string'),
                'card' => array('name'=>'card','type'=>'xsd:string'),
                'port' => array('name'=>'port','type'=>'xsd:string'),
                'frame' => array('name'=>'frame','type'=>'xsd:string'),
                'priority' => array('name'=>'priority','type'=>'xsd:string'),
                'cpe' => array('name'=>'cpe','type'=>'xsd:string'),
                'is_business' => array('name'=>'is_business','type'=>'xsd:string'),
                'on_call' => array('name'=>'on_call','type'=>'xsd:string'),
                'creator_supporter_group' => array('name'=>'creator_supporter_group','type'=>'xsd:string')
            )
        );

        // Complex Type "ticket_data_array":
        $this->server->wsdl->addComplexType(
            'ticket_data_array',
            'complexType',
            'array',
            '',
            'SOAP-ENC:Array',
            array(),
            array(
                array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:ticket_data[]')
            ),
            'tns:ticket_data'
        );

        $this->server->register(
            'getTickets',
            array("username" => "xsd:string",
                "password" => "xsd:string",
                "source" => "xsd:string",
                "Limit" => "xsd:string",
                "ticketSource" =>"xsd:string",
                "Platform" => "xsd:string",
                "supporterGroup" =>"xsd:string",
                "Status" =>"xsd:string",
                "problemType" =>"xsd:string",
                "Exchange" =>"xsd:string"
            ),

            array("showResult" => "xsd:string", "result" => "tns:ticket_data_array"),
            "getTickets",
            "urn:TTS#getTickets",
            'rpc',
            "encoded",
            'Get tickets from TTS through third party'  // documentation
        );

        // Complex Type "ticket_data_by_id":
        $this->server->wsdl->addComplexType(
            'ticket_data_by_id',
            'complexType',
            'struct',
            'all',
            '',
            array(
                'supporter_group' => array('name'=>'supporter_group','type'=>'xsd:string'),
                'status' => array('name'=>'status','type'=>'xsd:string')
            )
        );
        $this->server->register(
            'getTicketByID',
            array("username" => "xsd:string",
                "password" => "xsd:string",
                "source" => "xsd:string",
                "ticketID" => "xsd:string"
            ),

            array("showResult" => "xsd:bool", "result" => "tns:ticket_data_by_id"),
            "getTicketByID",
            "urn:TTS#getTicketsByID",
            'rpc',
            "encoded",
            'Get ticket by ID from TTS through third party'  // documentation
        );

    }

    function index()
    {
        // CI web service will get Tickets from TTS.
        function getTickets($username, $password, $source, $limit , $ticketSource, $platform, $supporterGroup,  $status, $problemType, $exchange)
        {
            $CI =& get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?')
            {
                // Check if user name and password are valid
                if($CI->config->item('get_ticket_ws_un') == $username && $CI->config->item('get_ticket_ws_pass') == $password)
                {
                    $CI->load->module('tickets/core/get_tickets');
                    // Fields must be retrieved
                    $fields = array(
                        'item_id', 'custom_field_22 account_no', 'group_security supporter_group' , 'custom_field_18 problem_type',
                        'custom_field_3 status', 'custom_field_25 product_phone', 'custom_field_9 domain_name', 'custom_field_28 mobile',
                        'custom_field_54 secondary_mobile', 'custom_field_20 ticket_source', 'custom_field_23 is_platinum',
                        'custom_field_26 emil_user_name', 'custom_field_31 dsl_exchange', 'custom_field_34 customer_type',
                        'custom_field_38 dslam', 'custom_field_39 card', 'custom_field_40 port', 'custom_field_37 frame',
                        'custom_field_2 priority', 'custom_field_13 cpe', 'custom_field_5 is_business', 'custom_field_10 on_call',
                        'group_name creator_supporter_group'
                    );
                    // Condition for get tickets.
                    $condition = array(
                        'custom_field_20' => $ticketSource, 'custom_field_19' => $platform, 'group_security' => $supporterGroup,
                        'custom_field_3' => $status, 'custom_field_18' => $problemType, 'custom_field_31' => $exchange
                    );
                    if (empty($status) OR $status == '?')
                    {
                        $condition['custom_field_3 <> '] = 'Closed';
                    }
                    if ($limit == '' OR $limit == '?')
                    {
                        $limit = '1';
                    }
                    foreach ($condition as $con_key => $con_value)
                    {
                        if(empty($con_value) OR $con_value == '?')
                        {
                            unset($condition[$con_key]);
                        }
                    }
                    $required_fields = array(
                        'custom_field_19' => 'Plateform', 'group_security' => 'Supporter Group'
                    );
                    $result_add = $CI->get_tickets->_get_tickets_by($fields, $condition, $required_fields, $limit, $source = 'ivr');
                    if ($result_add['type'] == 'failed')
                    {
                        // Error.
                        $result = new soap_fault($result_add['fault_code'],$result_add['fault_string'], $result_add['fault_actor'], $result_add['detail']);
                    }
                    else
                    {
                        // The tickets have been selected successfully.
                        $result['showResult'] = true;
                        $result['result'] = $result_add;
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

        // CI web service will get Ticket By ID from TTS.
        function getTicketByID($username, $password, $source, $ticketID)
        {
            $CI =& get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?')
            {
                // Check if user name and password are valid
                if($CI->config->item('get_ticket_by_id_ws_un') == $username && $CI->config->item('get_ticket_by_id_ws_pass') == $password)
                {
                    $CI->load->module('tickets/core/get_tickets');
                    // Fields must be retrieved
                    $fields = array(
                        'group_security supporter_group', 'custom_field_3 status'
                    );
                    // Condition for get tickets.
                    $condition = array(
                        'item_id' => $ticketID
                    );
                    $required_fields = array(
                        'item_id' => 'Ticket ID'
                    );
                    foreach ($condition as $con_key => $con_value)
                    {
                        if(empty($con_value) OR $con_value == '?')
                        {
                            unset($condition[$con_key]);
                        }
                    }
                    $limit = 1;
                    $result_add = $CI->get_tickets->_get_tickets_by($fields, $condition, $required_fields, $limit);
                    if ($result_add['type'] == 'failed')
                    {
                        // Error.
                        $result = new soap_fault($result_add['fault_code'],$result_add['fault_string'], $result_add['fault_actor'], $result_add['detail']);
                    }
                    else
                    {
                        // The tickets have been selected successfully.
                        $result['showResult'] = true;
                        $result['result'] = $result_add[0];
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