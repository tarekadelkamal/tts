<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

class Get_ticket_data_by_phone_number extends Cronjob_Controller {

    private $server = ""; 

    function __construct() {
        parent::__construct();
        $this->load->library("nusoap_lib"); //load the library here
        $this->server = new soap_server();
        $this->server->configureWSDL('GetTicketDataByAccNum', 'urn:TTS');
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
                'ticket_id' => array('name'=>'ticket_id','type'=>'xsd:int'),
                'supporter_group' => array('name'=>'supporter_group','type'=>'xsd:string'),
                'problem' => array('name'=>'problem','type'=>'xsd:string'),
                'pop_id' => array('name'=>'pop_id','type'=>'xsd:int'),
                'universal_flag' => array('name'=>'universal_flag','type'=>'xsd:string'),
                'status' => array('name'=>'status','type'=>'xsd:string'),
                'sla' => array('name'=>'sla','type'=>'xsd:int'),
                'sdm' => array('name'=>'sdm','type'=>'xsd:string'),
                'date_of_escalation' => array('name'=>'date_of_escalation','type'=>'xsd:string'),
                'closed_date' => array('name'=>'closed_date','type'=>'xsd:string'),
                'closed_code' => array('name'=>'close_code','type'=>'xsd:string')
            )
        );
        
        $this->server->register(
            'get_ticket_by_phone_number',
            array("username" => "xsd:string",
                "password" => "xsd:string",
                "area_code" => "xsd:int",
                "phone_number" => "xsd:int"
            ),

            array("showResult" => "xsd:boolean", "result" => "tns:ticket_data"),
            "get_ticket_by_phone_number",
            "urn:TTS#getTicketsDataByPhoneNum",
            'rpc',
            "encoded",
            'Get ticket from TTS through third party'  // documentation
        );

    }

    function index()
    {
        // CI web service will get Ticket By phone number from TTS.
        function get_ticket_by_phone_number($username, $password, $area_code, $phone_number)
        {
            $CI =& get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?')
            {
                // Check if user name and password are valid
                if($CI->config->item('get_ticket_by_phone_number_ws_un') == $username && $CI->config->item('get_ticket_by_phone_number_ws_pass') == $password)
                {
                    if ($area_code != '' && $area_code != '?' && $phone_number != '' && $phone_number != '?')
                    {
                        $CI->load->model('tickets/ticket_model');
                        $CI->load->model('pops/pops_model');
                        $ticket_id = $CI->ticket_model->check_opened_tickets_by_phone_number($area_code,$phone_number);
                         
                        if($ticket_id)
                        {
                            $data['item_id'] = $ticket_id;
                            $data['columns'] = array('i.item_id ticket_id', 'i.group_security supporter_group', 'i.custom_field_18 problem', 'i.custom_field_62 sla', 'i.custom_field_3 status', 'i.custom_field_8 pop_id', 
                            'i.custom_field_52 sdm', 'i.custom_field_19', 'MAX(igt.transfareDate) date_of_escalation', 'i.create_date create_date');
                                    $result_add = $CI->ticket_model->get_ticket_data_with_join($data);
                            $ticket_data = $result_add;
                            $CI->load->module('groups');
                            $group_info = $CI->groups->get_groups_by_id($result_add['supporter_group']);
                            $group_name = $group_info['0']->group_name;
                            $ticket_data['supporter_group']= $group_name;
                            $ticket_data['closed_date'] = null; 
                            $ticket_data['closed_code'] = null; 
                            if ($result_add['custom_field_19'] == 'FTTH')
                            {
                                $poptype = '2'; 
                            }
                            else 
                            {
                                $poptype = '1'; 
                            } 
                            $pop_info = $CI->pops_model->get_pop_byid_platform($result_add['pop_id'], $poptype);
                            $ticket_data['sdm'] = $pop_info['0']['SDM'];
                            $ticket_data['universal_flag'] = $pop_info['0']['Universal'];
                            if($result_add['sla'] == '')
                            {
                                $ticket_data['sla'] = '0';
                            }
                            if($result_add['date_of_escalation'] == '')
                            {
                                $ticket_data['date_of_escalation'] = $result_add['create_date'];
                            }
                            $result['showResult'] = true;
                            $result['result'] = $ticket_data;
                        }
                        elseif($ticket_id = $CI->ticket_model->check_closed_tickets_by_phone_number($area_code,$phone_number))
                        { 
                             
                            $data['item_id'] = $ticket_id->item_id;
                            $data['columns'] = array('i.item_id ticket_id', 'i.group_security supporter_group', 'i.custom_field_18 problem', 'i.custom_field_62 sla', 'i.custom_field_3 status', 'i.custom_field_8 pop_id', 
                            'i.custom_field_52 sdm', 'i.custom_field_19', 'MAX(igt.transfareDate) date_of_escalation', 'i.create_date create_date', 'igt.transfareDate', 'i.close_code_id');
                                    $result_add = $CI->ticket_model->get_ticket_data_with_join($data);
                                     
                            $ticket_data = $result_add;
                            $CI->load->module('groups');
                            $group_info = $CI->groups->get_groups_by_id($result_add['supporter_group']);
                            $group_name = $group_info['0']->group_name;
                            $ticket_data['supporter_group']= $group_name;
                            $ticket_data['closed_date'] = $result_add['transfareDate'] || '' ;
                            $ticket_data['closed_code']= $result_add['close_code_id'];
                            if ($result_add['custom_field_19'] == 'FTTH')
                            {
                                $poptype = '2';
                            }
                            else 
                            {
                                $poptype = '1';
                            }
                            $pop_info = $CI->pops_model->get_pop_byid_platform($result_add['pop_id'], $poptype);
                            $ticket_data['sdm'] = $pop_info['0']['SDM'];
                            $ticket_data['universal_flag'] = $pop_info['0']['Universal'];
                            if($result_add['sla'] == '')
                            {
                                $ticket_data['sla'] = '0';
                            }
                            if($result_add['date_of_escalation'] == '')
                            {
                                $ticket_data['date_of_escalation'] = $result_add['create_date'];
                            }
                            
                            $result['showResult'] = true;
                            $result['result'] = $ticket_data;
                            //$result = new soap_fault('4','error message','there is no opened ticket for this Phone number','there is no opened ticket for this Phone number');    
                        }else
                        {
                            $result = new soap_fault('4','error message','there is no opened ticket for this Phone number','there is no opened ticket for this Phone number');  
                        }
                    }
                    else
                    {
                        // Error if Ticket Number or Password are empty
                        $result = new soap_fault('3','Missed Input','Area code And phone Number is required','Please enter Area code And phone Number');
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