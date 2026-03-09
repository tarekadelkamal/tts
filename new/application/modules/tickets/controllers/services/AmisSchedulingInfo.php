<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class AmisSchedulingInfo extends Cronjob_Controller {
    
 
  
    private $server = "";

    public function __construct() {
        parent::__construct();
        $this->load->library("nusoap_lib");
        $this->load->database();


        $this->server = new soap_server();
        $this->server->configureWSDL('AmisSchedulingInfo', 'urn:AmisScheduling');
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;

        $this->server->wsdl->addComplexType(
            'AmisSchedulingInfoResponse',
            'complexType',
            'struct',
            'all',
            '',
            array(
                'showResult' => array('name' => 'showResult', 'type' => 'xsd:boolean'),
                'Result' => array('name' => 'Result', 'type' => 'xsd:string'),
                'Result.universal_flag' => array('name' => 'Result.universal_flag', 'type' => 'xsd:string')
            )
        );

        $this->server->register(
            'AmisSchedulingInfo.amis_scheduling_info',
            array(
                "Username" => "xsd:string",
                "Password" => "xsd:string",
                "Ticket_ID" => "xsd:string",
                "Preferred_From" => "xsd:string",
                "Preferred_To" => "xsd:string",
                "Scheduling_From" => "xsd:string",
                "Scheduling_to" => "xsd:string",
                "Action_source" => "xsd:string",
                "Action_date" => "xsd:string"
            ),
            array('return' => 'tns:AmisSchedulingInfoResponse'),
            'urn:AmisScheduling',
            'urn:AmisScheduling#amis_scheduling_info',
            'rpc',
            'encoded',
            'AMIS Scheduling Information'
        );
    }

    public function index() {
        if (!isset($HTTP_RAW_POST_DATA)) {
            $HTTP_RAW_POST_DATA = file_get_contents("php://input");
        }
        $this->server->service($HTTP_RAW_POST_DATA);
        exit();
    }

    public function amis_scheduling_info($Username, $Password, $Ticket_ID, $Preferred_From, $Preferred_To, 
                                          $Scheduling_From, $Scheduling_to, $Action_source, $Action_date) {
        $this->config->load('tickets/'.ENVIRONMENT.'/services/config');

        // Authenticate user
        if (empty($Username) || empty($Password) || 
            $Username == '?' || $Password == '?' || 
            $this->config->item('AmisSchedulingUsername') != $Username || 
            $this->config->item('AmisSchedulingPassword') != $Password) {
            return new soap_fault('9', 'Invalid Authentication', 'Invalid username or password', 'Please enter valid username and password and try again');
        }

        // Validate inputs
        $input_validations = array(
            'Ticket_ID' => $Ticket_ID,
            'Preferred_From' => $Preferred_From,
            'Preferred_To' => $Preferred_To,
            'Scheduling_From' => $Scheduling_From,
            'Scheduling_to' => $Scheduling_to,
            'Action_date' => $Action_date
        );

        foreach ($input_validations as $key => $value) {
            if (empty($value) || $value == '?') {
                return new soap_fault('1', 'Missed Input', "Missing $key", "Please provide a valid $key");
            }
        }

        $this->load->model('Ticket_model');
		
        if (!$this->Ticket_model->is_valid_action_source($Action_source)) {
            return new soap_fault('4', 'Invalid Input', 'Invalid Action Source', 'The provided Action Source is not valid');
        }

        $ticket_data = $this->Ticket_model->get_ticket_data_($Ticket_ID);
        if (!$ticket_data) {
            return new soap_fault('6', 'Invalid Ticket', 'Ticket not found', 'The provided Ticket ID does not exist');
        }

        if ($ticket_data->custom_field_3 == 'Closed') {
            return new soap_fault('7', 'Invalid Ticket Status', 'Ticket is closed', 'Cannot schedule a closed ticket');
        }

        $this->load->model('pops/pops_model');
        $universal_flag = $this->pops_model->get_universal_flag($ticket_data->custom_field_8);

        $scheduling_data = array(
            'ticket_id' => $Ticket_ID,
            'preferred_from' => $Preferred_From,
            'preferred_to' => $Preferred_To,
            'scheduling_from' => $Scheduling_From,
            'scheduling_to' => $Scheduling_to,
            'action_source' => $Action_source,
            'action_date' => $Action_date
        );

        if ($this->Ticket_model->insert_scheduling_info($scheduling_data)) {
            return array(
                'showResult' => 1, // true,
                'Result' => 'Scheduling information successfully added',
                'Result.universal_flag' => $universal_flag
            );
        } else {
            return new soap_fault('8', 'Database Error', 'Failed to insert scheduling information', 'An error occurred while saving the scheduling information');
        }
    }
}


