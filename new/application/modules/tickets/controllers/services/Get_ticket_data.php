<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

class Get_ticket_data extends Cronjob_Controller {

    private $server = ""; 

    function __construct() {
        parent::__construct();
        $this->load->library("nusoap_lib"); //load the library here
        $this->server = new soap_server();
        $this->server->configureWSDL('GetTicketData', 'urn:TTS');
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
                'supporter_group' => array('name'=>'supporter_group','type'=>'xsd:string'),
                'manager' => array('name'=>'manager','type'=>'xsd:string'),
                'status' => array('name'=>'status','type'=>'xsd:string'),
                'sla' => array('name'=>'sla','type'=>'xsd:int'),
                'date_of_escalation' => array('name'=>'date_of_escalation','type'=>'xsd:string'),
                 'supporter_group_id' => array('name'=>'supporter_group_id','type'=>'xsd:int')

            )
        );
		
        $this->server->register(
            'get_ticket_data',
            array("username" => "xsd:string",
                "password" => "xsd:string",
                "ticketID" => "xsd:string"
            ),

            array("showResult" => "xsd:bool", "result" => "tns:ticket_data"),
            "get_ticket_data",
            "urn:TTS#getTicketsData",
            'rpc',
            "encoded",
            'Get ticket from TTS through third party'  // documentation
        );

    }

    function index()
    {
    	// CI web service will get Ticket By ID from TTS.
        function get_ticket_data($username, $password, $ticketID)
        {
            $CI =& get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?')
            {
                // Check if user name and password are valid
                if($CI->config->item('get_ticket_data_ws_un') == $username && $CI->config->item('get_ticket_data_ws_pass') == $password)
                {
                	if ($ticketID != '' && $ticketID != '?')
		            {
		                $CI->load->model('tickets/ticket_model');
						$data['item_id'] = $ticketID;
						$data['columns'] = 'item_id';
						$tiket_exist = $CI->ticket_model->get_ticket_data_by_id($data);
						if($tiket_exist)
						{
			                $result_add = $CI->ticket_model->get_ticket_data_bes($ticketID);
                          
							if($result_add['sla'] == '')
							{
								$result_add['sla'] = '0';
							}
			                $result['showResult'] = true;
			                $result['result'] = $result_add;
						}
						else
						{
							$result = new soap_fault('4','Missed Input','Wrong Ticket Number','Ticket Number Is Not Exist');	
						}
					}
					else
		            {
		                // Error if Ticket Number or Password are empty
		                $result = new soap_fault('3','Missed Input','Ticket Number is required','Please enter Ticket Number');
		            }
                }
                else
                {
                    // Error if Invalid user name or password
                    $result = new soap_fault('2','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
                }
            }
            else
            {
                // Error if User name or Password are empty
                $result = new soap_fault('1','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
            }
            return $result;
        }
        //read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
    }
}