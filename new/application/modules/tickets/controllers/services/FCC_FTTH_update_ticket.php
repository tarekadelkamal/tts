<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class FCC_FTTH_update_ticket extends MX_Controller {

    private $server = "";

    function __construct() {
        parent::__construct();
        $this->load->library("nusoap_lib"); //load the library here
        $this->server = new soap_server();
        $this->server->configureWSDL('TTSUpdateTicket', 'urn:TTS');
        $this->server->xml_encoding = 'UTF-8';
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;

        $this->server->register(
                'UpdateTicket', array("username" => "xsd:string",
            "password" => "xsd:string",
            "ticketNumber" => "xsd:string",
            "codeNumber" => "xsd:string",
                ), array("showResult" => "xsd:string", "Result" => "xsd:string"), "UpdateTicket", "urn:TTS#UpdateTicket", 'rpc', "encoded", 'update ticket  at TTS.'  // documentation
        );
    }

    function index() {

        // CI web service will update Ticket to TTS.
        function UpdateTicket($username, $password, $ticketNumber, $CodeNumber) {
            $CI = & get_instance();
            $CI->config->load('tickets/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?') {
                // Check if user name and password are valid
                if ($CI->config->item('FCC_FTTH_user_name') == $username && $CI->config->item('FCC_FTTH_password') == $password) {
                    if (!empty($CodeNumber)) {
                        if (!empty($ticketNumber)) {
                            $CI->load->model('tickets/Ticket_model');
                            $input['columns'] = "*";
                            $input['item_id'] = $ticketNumber;
                            $ticketInfo = $CI->Ticket_model->get_ticket_data_by_id($input);
                            if (!empty($ticketInfo)) {
                                $CI->load->module('tickets/core/update_tickets');
                                //make change if ticket in Fo-fiber group
                                if ($ticketInfo['group_security'] == '433') {
                                    $code_definition_success = array('Change Connector' => '90', 'Change Box Cable' => '91', 'Change Customer Cable' => '92',
                                        'Box Clearance' => '93', 'Cabin Clearance' => '94', 'Global Problem - Solved' => '95', 'Customer Path Problem' => '96',
                                        'Splitted On Right Data' => '98');
//                                $code_number_success = array('90', '91', '92', '93', '94', '95', '96', '98');
                                    $code_definition_fail = array('ONT Failure' => '99');
//                                $code_number_fail = array('99');
                                    $input = array();
                                    $result_update = "";
                                    if (in_array($CodeNumber, $code_definition_success)) {
                                        $CI->load->model('group_transfers/group_transfer_model');
                                        $previous_group_id = $CI->group_transfer_model->get_ticket_previous_group($ticketNumber);
                                        if (!empty($previous_group_id)) {
                                            $input['group_security'] = $previous_group_id;
                                        }
                                        $input['user_security'] = '3';
                                        $input['item_id'] = $ticketNumber;
                                        $input['comment'] = array_search($CodeNumber, $code_definition_success);
                                        $input['custom_field_3'] = 'FTTH-Returned From FCC';
                                         $input['action_take_by']='FCC_FTTH_update_ticket';
                                        $result_update = $CI->update_tickets->_update_ticket($input);
                                    } elseif (in_array($CodeNumber, $code_definition_fail)) {
                                        $input['item_id'] = $ticketNumber;
                                        $input['comment'] = array_search($CodeNumber, $code_definition_fail);
                                        //FTTH Field Support group
                                        $input['group_security'] = '434';
                                        $input['user_security'] = '3';
                                        $input['custom_field_3'] = 'FTTH-Returned From FCC';
                                        $input['action_take_by']='FCC_FTTH_update_ticket';
                                        $result_update = $CI->update_tickets->_update_ticket($input);
                                    } else {
                                        // Error code definition or number not found
                                        $result = new soap_fault('6', 'Not Found', 'Not found code number', 'Error code number not found.');
                                    }
                                    //update ticket result
                                    if (!empty($result_update)) {
                                        if ($result_update['type'] == 'failed') {
                                            // Error .
                                            $result = new soap_fault($result_update['fault_code'], $result_update['fault_string'], $result_update['fault_actor'], $result_update['detail']);
                                        } else if ($result_update['type'] == 'success') {
                                            // The ticket has been added successfully.
                                            $result['showResult'] = $result_update['detail'];
                                        } else {
                                            // Error if invalid value.
                                            $result = new soap_fault('7', 'Error', 'Exception not defined');
                                        }
                                    }
                                } else {
                                    // ticket not in FO-Fiber pool
                                    $input['comment'] = "FCC try to return ticket but ticket group changed from Fo-Fiber group (FTTH).";
                                   $input['action_take_by']='FCC_FTTH_update_ticket';
                                    $result_update = $CI->update_tickets->_update_ticket($input);
                                    $result = new soap_fault('8', 'Group Changed', 'Ticket group changed', 'Ticket not in Fo-Fiber group.');
                                }
                            } else {
                                // Error ticket not found
                                $result = new soap_fault('5', 'Not Found', 'Ticket number not found', 'No ticket found with number #' . $ticketNumber . ".");
                            }
                        } else {
                            // Error if ticket number required
                            $result = new soap_fault('4', 'Missed Input', 'Ticket is required', 'Please enter ticket number.');
                        }
                    } else {
                        // Error if ticket number required
                        $result = new soap_fault('3', 'Missed Input', 'Code number required', 'Please enter code number.');
                    }
                } else {
                    // Error if Invalid user name or password
                    $result = new soap_fault('2', 'Invalid Authentication', 'Invalid user name or password', 'Please enter valid user name and password and try again');
                }
            } else {
                // Error if User name or Password are empty
                $result = new soap_fault('1', 'Missed Input', 'User name and Password is required', 'Please enter user name and password to be able to access');
            }
            return $result;
        }

        //read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
    }

}
