<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Updat_FCC_Log extends MX_Controller {

    private $server = "";

    function __construct() {

        parent::__construct();

        $this->load->library("nusoap_lib"); //load the library here

        error_reporting(-1);
        $this->server = new soap_server();
        $this->server->configureWSDL('UpdateFCCLogs', 'urn:TTS');
        
        $this->server->xml_encoding = 'UTF-8';
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;
        
        
        

        $this->server->register(
                'AddUpdateFccLog', array("username" => "xsd:string", "password" => "xsd:string", "ticketid" => "xsd:string", "description-log" => "xsd:string"),
                array("showResult" => "xsd:string", "Result" => "xsd:string"),
                "AddUpdateFccLog",
                "urn:TTS#AddUpdateFccLog",
                'rpc',
                "encoded",
                'Update FCC Log on TTS through Matrix'  // documentation
        );
      
       }

    function index() {

       
        function AddUpdateFccLog($username, $password, $tickit_id,$description_log) {
           
            $CI = & get_instance();
            $CI->config->load('logs/' . ENVIRONMENT . '/services/config');
           $CI->load->model('logs/Core_log_model');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?') {
               
                // Check if user name and password are valid
                if ($CI->config->item('user_fcc_log') == $username && $CI->config->item('pass_fcc_log') == $password) {
                    if($tickit_id!="" && $tickit_id!="?" &&$description_log!="" && $description_log!="?"  )
                    {
                        $create_date=time();
                                               
                       $input = array('item_id' => $tickit_id, 'item_identifier' => 0,
                      'security_id' => $CI->config->item('fcc_user_id'), 'log_text' => $description_log,'create_date'=>$create_date
                       );
                       $CI->Core_log_model->Add($input);
                     $result = new soap_fault('1', 'Log Added Sucessfully');

                    }
                    elseif($tickit_id =="" || $tickit_id =="?")
                    {
                   $result = new soap_fault('2', 'Please enter Ticket Id and try again');

                    }
                    elseif($description_log =="" || $description_log =="?")
                    {
                   $result = new soap_fault('3', 'Please enter Description Log and try again');

                    }
                   
                }
                       
                 else {
                 $result = new soap_fault('4', 'Invalid Authentication', 'Invalid user name or password', 'Please enter valid user name and password and try again');

                    }     
                  
                    // Error if Invalid user name or password
            } 
                
             else {
                // Error if User name or Password are empty
                $result = new soap_fault('5', 'Missed Input', 'User name and Password is required', 'Please enter user name and password to be able to access');
               
            }
            return $result;
        }

        
     

        //read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
    }

}
