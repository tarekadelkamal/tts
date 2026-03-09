<?php

if (!defined('BASEPATH'))
   exit('No direct script access allowed');

/**
 * FCC controller
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Fcc\Controllers
 */
 
class Fcc extends MY_Controller {

    public $RqUID;
    public $fcc_trace_error;
    public $fcc_trace_success;
    public $group_updated;
    public $status_updated;

    /**
     * Constructor method
     */
    function __construct() {
        parent::__construct();
        $this->load->model('fcc/fcc_model');
        // In order to convert XML to array..
        $this->load->library('fcc/xml');
        $this->load->config('fcc/' . ENVIRONMENT . '/config');
        $this->RqUID = time();
        $this->fcc_trace_error = $this->config->item('fcc_trace_error');
        $this->fcc_trace_success = $this->config->item('fcc_trace_success');
    }

    public function index() {
        $this->load->module('integrations/fcc_ws');
        $input = array('RqUID' => $this->RqUID, 'fcc_id' => '3233', 'interrupt_flag' => '1');
    }

    public function archive_fcc_ticket($input_fun) {

        $input_check_close = array('fcc_id' => $input_fun['fcc_id'], 'item_id' => $input_fun['item_id']);
        $closed_on_fcc = $this->fcc_model->check_ticket_closed_fcc($input_check_close);
        if($closed_on_fcc == TRUE  )
        {
            $this->load->module('integrations/fcc_ws');
            $input_fun['RqUID'] = $this->RqUID;
            $input = array('RqUID' => $this->RqUID, 'item_id' => $input_fun['item_id'], 'fcc_id' => $input_fun['fcc_id'], 'ChannelId' => 'TTS');

            $result = $this->fcc_ws->archive_fcc_ticket($input);

            $input_fun['fcc_id'] = $this->_get_last_ticket_fcc($input_fun['item_id']);
            $service_id = 9;

            if ($result) {

                $status_code = $result['status_code'];
                if ($status_code == '0') {

                    $log_text = "complain Closed on Fcc Successfully";
                    $fcc_input_update_column['updated_at'] = time();
                    $fcc_input_update_column['service_id'] = 9;
                    // $update_transfared_tickets_arr = array(
                    //     "updated_at" => time(),
                    //     "service_id" => 9
                    // );
                    $update_transfared_tickets_arr['column'] = array('service_id' => '6','updated_at' => time());
                    
                    
                    $transfer_ticket_date_id = $this->fcc_model->get_transfer_ticket_date_id($input_fun['item_id']);
                    $items = $this->fcc_model->update_transfared_tickets($transfer_ticket_date_id, $update_transfared_tickets_arr);
                }
                elseif ($status_code == '-7') {


                    // Log text
                    //$log_text = 'FCC_Ticket already archived';
                    $log_text = 'An error has occurred from FCC side, and FCC_Ticket already archived, error code : ' . $status_code;
                }
                elseif ($status_code == '-10') {
                    //$log_text = 'Ticket is not Closed';
                    $log_text = 'An error has occurred from FCC side, and Ticket is not Closed, error code : ' . $status_code;
                }
                elseif ($status_code == '-11') {
                    //$log_text = 'Invalid or missing FCC_Ticket_Number';
                    $log_text = 'An error has occurred from FCC side, and Invalid or missing FCC_Ticket_Number, error code : ' . $status_code;
                }
                else{
                    if (!is_numeric($status_code)){
                        $status_code = '-2';
                    }
                    $log_text = 'FCC Service could be down (archive), error code : ' . $status_code;
                }
                if ($status_code == '0') {
                    $input = array('item_id' => $input_fun['item_id'], 'service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id,
                        'return_id' => $input_fun['fcc_id'], 'services_status_code_id' => $status_code, 'source_id' => '');
                    $services_logs_id = $this->fcc_model->insert_service_items($input);
                    $log_type = '0'; // Refere to table services items

                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $result['request'],
                        'service_response' => $result['response'], 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }
                else {

                    $input = array('service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id, 'item_id' => $input_fun['item_id'],
                        'return_id' => $input_fun['fcc_id'], 'services_status_code_id' => $status_code, 'source_id' => '');
                    $services_logs_id = $this->fcc_model->insert_services_error_logs($input);
                    $log_type = '1'; // Refere to table services items

                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $result['request'],
                        'service_response' => $result['response'], 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }

                $this->load->module('logs/core_log');
                $input_log = array('item_id' => $input_fun['item_id'], 'item_identifier' => 0,
                    'security_id' => $this->config->item('fcc_user_id'), 'log_text' => $log_text
                );
                $this->core_log->add($input_log);
                return $result;
            }
        }
    }

    public function change_status_detractor($input) {

     
         $item_id= $input['ticketID'];
      
        $this->load->module('integrations/fcc_ws');

        $result = $this->fcc_ws->change_status_detractor($input);
        $service_id = 11;

        if ($result) {


            $status_code = $result['status_code'];
            $status_message = $result['status_message'];

           
            if ($status_code == '0') {
                $log_type = '0'; // Refere to table services items
                $log_text = $status_message;
                $input = array('services_logs_id' => '0', 'created' => $this->RqUID, 'service_request' => $result['request'],
                    'service_response' => $status_message, 'log_type' => $log_type, 'item_id' => $input['ticketID'], 'service_id' => $service_id);
                $this->fcc_model->insert_services_request_response($input);
            } else {
                
                $log_type = '1';
                $codes = array('-2', '-1', '-10', '-100');
                ;
                if (!in_array($status_code, $codes)) {
                    $log_text = 'WFFM Service could be down';
                } else {

                    $log_text = $status_message;
                }



                $input = array('services_logs_id' => '0', 'created' => $this->RqUID, 'service_request' => $status_message,
                    'service_response' => $result['response'], 'log_type' => $log_type, 'item_id' => $input['ticketID'], 'service_id' => $service_id);
                $this->fcc_model->insert_services_request_response($input);
            }



            $this->load->module('logs/core_log');
            $input_log = array('item_id' =>$item_id, 'item_identifier' => 0,
                'security_id' => $_SESSION['access_user_id'], 'log_text' => $log_text
            );
           
            $this->core_log->add($input_log);

            return $result;
        }
    }

    public function get_ticket_created_fcc() {
        return $this->fcc_model->get_ticket_created_fcc();
    }

    public function get_ticket_closed_fcc($ticket_id) {
        return $this->fcc_model->get_ticket_closed_fcc($ticket_id);
    }

    public function get_ticket_by_item_id($tickets_id) {
        return $this->fcc_model->get_ticket_by_item_id($tickets_id);
    }

    /**
     * Close Ticket on FCC application
     *
     * @param array('item_id' => '', 'interruptFlag' => '')
     * @return void
     */
    public function close_fcc_ticket($input_fun) {
        $close_result='0';
        if ($input_fun['interruptFlag'] == '0') {
            // check if ticket transfered to any group or closed with status returned from FCC
            $service_id = '4'; // Refer to closeFCCTicket
        } elseif ($input_fun['interruptFlag'] == '2') {
            // check if ticket transfered from followup to any group 
            $service_id = '14'; // Refer to new status 134 
            $input_fun['interruptFlag'] = '1';//to call interrupt and FCC will use status 134
        } else {
            // check if ticket transfered to any group or closed with status pending FCC
            $service_id = '5'; // Refer to interruptFCCTicket
        }
        
$last_fcc_last_service_id = $this->_get_last_service_last_fcc_id($input_fun['item_id']);
$input_fun['fcc_id']= $last_fcc_last_service_id->return_id; 

       // $input_fun['fcc_id'] = $this->_get_last_ticket_fcc($input_fun['item_id']);


        // Load controller tickets_ws from module "integration"
        $this->load->module('integrations/fcc_ws');
        $input_fun['RqUID'] = $this->RqUID;
        $result = $this->fcc_ws->close_fcc_ticket($input_fun);
        $service_request = $this->fcc_ws->get_soap_body();

        if (substr($result, 0, 5) == "<?xml") {
            // returned xml data
            $this->load->library('fcc/xml');
            $index = $this->xml->XMLtoArray($result);

            // check if ticket created on FCC
            if (is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) {
                $status_code_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['NS2:FCCTICKETMANAGEMENTFAULT']['STATUSCODE'];
                // When ticket not created on FCC Insert into services_error_logs table
                $input = array('service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id, 'item_id' => $input_fun['item_id'],
                    'return_id' => $input_fun['fcc_id'], 'services_status_code_id' => $status_code_res, 'source_id' => '2');
                $services_logs_id = $this->fcc_model->insert_services_error_logs($input);
                // Log text
                $log_text = 'An error has occurred from FCC side, and FCC ticket has not closed, error code : ' . $status_code_res;

                // When error trace is enable save XML request and response.
                if ($this->fcc_trace_error == '1') {
                    $log_type = '1'; // Refere to table services_error_logs
                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                        'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }
            }
            else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CLOSEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0') {
                // ticket has created successfully
                $status_code_res = '0';
                // Insert into services items table
                $input = array('item_id' => $input_fun['item_id'], 'service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id,
                    'return_id' => $input_fun['fcc_id'], 'services_status_code_id' => $status_code_res, 'source_id' => '2');
                $services_logs_id = $this->fcc_model->insert_service_items($input);
                // Log text
                  $log_text = 'Ticket has closed successfully on FCC';
                   $input_data['updated_at'] = time();
                   $input_data['service_id'] = 4;
                   $close_result='1';
                  #  $items = $this->fcc_model->update_transfared_tickets($input['item_id'], $input_data);
                // When success trace is enable save XML request and response.
                if ($this->fcc_trace_success == '1') {
                    $log_type = '0'; // Refere to table service_items
                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                        'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }
            } else {
                // When error trace is enable save XML request and response.
                if ($this->fcc_trace_error == '1') {
                    $log_type = '1'; // Refere to table services_error_logs
                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                        'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }
            }
        } else {
            // service is not reachable
            // Log text
            $log_text = 'FCC service could be down';
            // when service not reachable.
            $fcc_id = null;
            $status_code_res = 2;
            $input = array('service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id, 'item_id' => $input_fun['item_id'],
                'return_id' => $input_fun['fcc_id'], 'services_status_code_id' => $status_code_res, 'source_id' => '2');
            $services_logs_id = $this->fcc_model->insert_services_error_logs($input);
            // When error trace is enable save XML request with empty response.
            if ($this->fcc_trace_error == '1') {
                $log_type = '1'; // Refere to table services_error_logs
                $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                    'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                $this->fcc_model->insert_services_request_response($input);
            }
        }
        // Insert into Core Log table
        $this->load->module('logs/core_log');
        $input = array('item_id'         => $input_fun['item_id'], 'item_identifier' => 0,
            'security_id'     => $this->config->item('fcc_user_id'), 'log_text'        => $log_text
        );
        $this->core_log->add($input);
        return $close_result;
    }

    /**
     * Create Ticket on FCC application
     *
     * @param array('item_id' => '', 'areacode' => '', 'adsl_no' => '', 'ticket_desc' => '',
     *              'problem_type' => '', 'pop_id' => '', 'frame' => '', 'dslam_type' => '')
     * @return void
     */
    public function create_fcc_ticket($input_fun) {
        //clear local variables
        $this->group_updated = "";
        $this->status_updated = "";

        $service_id = '3'; // Refer to FCC
        // Load controller tickets_ws from module "integration"
        $this->load->module('integrations/fcc_ws');
        $input_fun['RqUID'] = $this->RqUID;
        $result = $this->fcc_ws->create_fcc_ticket($input_fun);
        $service_request = $this->fcc_ws->get_soap_body();
        $retry_log_text = '';
        $create_result = array();
        if (isset($input_fun['attempt']) && $input_fun['attempt'] != 0) {
            $retry_log_text .= 'By retry script ';
        }
        if (substr($result, 0, 5) == "<?xml") { // returned xml data
            $this->load->library('fcc/xml');
            $index = $this->xml->XMLtoArray($result);
            // check if ticket created on FCC
            if (is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) {
                $status_code_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['NS2:FCCTICKETMANAGEMENTFAULT']['STATUSCODE'];
                // When ticket not created on FCC Insert into services_error_logs table
                $input = array('service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id, 'item_id' => $input_fun['item_id'],
                    'services_status_code_id' => $status_code_res, 'source_id' => '2');
                $services_logs_id = $this->fcc_model->insert_services_error_logs($input);

                if (isset($input_fun['custom_field_19']) && $input_fun['custom_field_19'] == 'FTTH') {
                    if ($status_code_res == '-2') {
                        $status_code_res = "Duplicated.";
                    } elseif ($status_code_res == '-5') {
                        $status_code_res = "No defined exchange.";
                    } elseif ($status_code_res == '6') {
                        $status_code_res = "Missing data, routed to data entry.";
                    }
                    // Log text
                    $log_text = $retry_log_text . 'Failed to create ticket in FCC, error code : ' . $status_code_res;
                } elseif ($status_code_res == '-3') {
                    $this->load->module('tickets/core/update_tickets');
                    $input = array('group_security' => 1, 'custom_field_3' => 1, 'close_code_id' => 1);
                    $this->update_tickets->set_columns_updated($input);
                    $log_text = $retry_log_text . 'Major Fault Problem';
                    $create_result['group_security'] = '2';
                    $create_result['custom_field_3'] = 'Major Fault Problem';
                    $create_result['item_id']=$input_fun['item_id'];
                    $create_result['close_code_id']='20';
                    $this->group_updated = '1';
                    $up=$this->update_tickets->_update_ticket($create_result);
                    $transfare_data = array('item_id'       => $input_fun['item_id'], 'user_id'       => $this->config->item('fcc_user_id'), 'fromGroupId'   => 20,
                    'toGroupId'     => $create_result['group_security'], 'transfareDate' => time(), 'status'        => $create_result['custom_field_3']);
                    $this->load->module('group_transfers/group_transfers');
                    $this->group_transfers->add($transfare_data);
                   
                }
                elseif ($status_code_res == '-2') {
                    //This code means there is a duplication in FCC due to a requester outside TEData.
                    $this->load->module('tickets/core/update_tickets');
                    $input = array('group_security' => 1, 'custom_field_3' => 1,'custom_field_7'=>1);
                    $this->update_tickets->set_columns_updated($input);

                    // Log text
                    //$log_text = $retry_log_text . 'Duplicated';
                    $log_text = $retry_log_text . 'ticket update customer already has FCC ticket outside TEData';
                    //$create_result['group_security'] = '20';
                    $create_result['group_security'] = '2';
                    // $create_result['custom_field_3'] = 'Pending FCC Duplicated';//In Progress
                    $create_result['custom_field_3'] = 'Waiting for customer'; //In Progress

                    $this->group_updated = '1';
                    $this->status_updated = '1';
                    /*                     * ******transfer group************ */
                    $transfare_data = array('item_id' => $input_fun['item_id'], 'user_id' => $this->config->item('fcc_user_id'), 'fromGroupId' => 20,
                        'toGroupId' => $create_result['group_security'], 'transfareDate' => time(), 'status' => $create_result['custom_field_3']);
                    $this->load->module('group_transfers/group_transfers');
                    $this->group_transfers->add($transfare_data);
                    /*                     * **************************** */
                }
                elseif ($status_code_res == '-10') {
                    //This code means there is a duplication in FCC due to duplicate request from TEData.
                    $this->load->module('tickets/core/update_tickets');
                    $input = array('group_security' => 1, 'custom_field_3' => 1,'custom_field_7'=>1);
                    $this->update_tickets->set_columns_updated($input);

                    // Log text
                    $log_text = $retry_log_text . 'Duplicated';
                   // $create_result['group_security'] = '20';
                    $create_result['custom_field_3'] = 'Pending FCC';
                    $this->group_updated = '1';
                    $this->status_updated = '1';
                }
                /*                 * * start ***new  update of status code=-5 ******19-9-2019******* */
                elseif ($status_code_res == '-5') {
                    $this->load->module('tickets/core/update_tickets');
                    $input = array('group_security' => 1, 'custom_field_3' => 1,'custom_field_7'=>1);
                    $this->update_tickets->set_columns_updated($input);
                    $log_text = $retry_log_text . 'Wrong ADSL telephone number';
                    $create_result['group_security'] = '49';
                    $create_result['custom_field_3'] = 'In Progress';
                    $this->group_updated = '1';
                    $this->status_updated = '1';
                    /*                     * ******transfer group************ */
                    $transfare_data = array('item_id' => $input_fun['item_id'], 'user_id' => $this->config->item('fcc_user_id'), 'fromGroupId' => 20,
                        'toGroupId' => $create_result['group_security'], 'transfareDate' => time(), 'status' => $create_result['custom_field_3']);
                    $this->load->module('group_transfers/group_transfers');
                    $this->group_transfers->add($transfare_data);
                    /*                     * **************************** */
                }
                else {
                    // Log text
                    $log_text = $retry_log_text . 'An error has occurred from FCC side, and FCC ticket has not created, error code : ' . $status_code_res;
                }


                // When error trace is enable save XML request and response.
                if ($this->fcc_trace_error == '1') {
                    $log_type = '1'; // Refere to table services_error_logs
                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                        'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }
            }
            else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0' OR $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '6') { // ticket has created successfully
                $create_type = '';
                if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0') {
                    $status_code_res = '0';
                }
                else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '6') {
                    $status_code_res = '6';
                    $create_type = ' with missing commercial data and status code 6';
                }
                $fcc_id = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['FCCTICKETID']['ID'];
                // Insert into services items table
                $input = array('item_id' => $input_fun['item_id'], 'service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id,
                    'return_id' => $fcc_id, 'services_status_code_id' => $status_code_res, 'source_id' => '2');
                $services_logs_id = $this->fcc_model->insert_service_items($input);

                // Log text
                $log_text = $retry_log_text . 'Ticket has created successfully on FCC with ID ' . $fcc_id . $create_type;

                //fcc created ticket for FTTH
                if (isset($input_fun['custom_field_19']) && $input_fun['custom_field_19'] == 'FTTH') {
                    // Change ticket status
                    $create_result['custom_field_3'] = 'FTTH-FCC Created';
                }
                else {
                    // Change ticket status
                    $create_result['custom_field_3'] = 'Pending FCC';
                }

                $this->load->module('tickets/core/update_tickets');
                $input = array('custom_field_3' => 1);
                $this->update_tickets->set_columns_updated($input);
                $this->status_updated = '1';

                // When success trace is enable save XML request and response.
                if ($this->fcc_trace_success == '1') {
                    $log_type = '0'; // Refere to table service_items
                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                        'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }
            }
            else {
                // When error trace is enable save XML request and response.
                if ($this->fcc_trace_error == '1') {
                    $log_type = '1'; // Refere to table services_error_logs
                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                        'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }
            }
        }
        else { // service is not reachable
            // Log text
            $log_text = 'FCC service could be down';
            // when service not reachable.
            $fcc_id = null;
            $status_code_res = 2;
            $input = array('service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id, 'item_id' => $input_fun['item_id'],
                'services_status_code_id' => $status_code_res, 'source_id' => '2');
            $services_logs_id = $this->fcc_model->insert_services_error_logs($input);

            // When error trace is enable save XML request with empty response.
            if ($this->fcc_trace_error == '1') {
                $log_type = '1'; // Refere to table services_error_logs
                $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                    'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                $this->fcc_model->insert_services_request_response($input);
            }
        }
        // Insert into Core Log table
        $this->load->module('logs/core_log');
        $input = array('item_id' => $input_fun['item_id'], 'item_identifier' => 0,
            'security_id' => $this->config->item('fcc_user_id'), 'log_text' => $log_text
        );
        $this->core_log->add($input);
		if(isset($input_fun['fcc_retry_flag']) && $input_fun['fcc_retry_flag']==1) $create_result['log_msg_fcc'] =  $input['log_text'];
		
        unset($input['log_text']);
        // adding logs for group_security and status
        if ($this->group_updated == '1') {
            $this->load->module('groups/group');
            $group_name = $this->group->get_group_name_by_id($create_result['group_security']);
            $input['support_group'] = $group_name;
            $input['item_identifier'] = 3;
            $this->core_log->add($input);
            unset($input['support_group']);
        }
        if ($this->status_updated == '1') {
            $input['status_text'] = $create_result['custom_field_3'];
            $input['item_identifier'] = 1;
            $this->core_log->add($input);
        }

        return $create_result;
    }

    /**
     * Reopen Ticket on FCC application
     *
     * @param array('item_id' => '', 'areacode' => '', 'adsl_no' => '', 'ticket_desc' => '',
     * 				'problem_type' => '', 'pop_id' => '', 'frame' => '', 'dslam_type' => '')
     * @return void
     */
    public function reopen_fcc_ticket($input_fun) {
        //clear local variables
        $this->group_updated = "";
        $this->status_updated = "";
        $reopen_result = array();

        $input_fun['fcc_id'] = $this->_get_last_ticket_fcc($input_fun['item_id']);
        if ($input_fun['fcc_id']) {
            $service_id = '6'; // Refer to reopenFCCTicket
            // Load controller tickets_ws from module "integration"
            $this->load->module('integrations/fcc_ws');
            $input_fun['RqUID'] = $this->RqUID;
            $result = $this->fcc_ws->reopen_fcc_ticket($input_fun);
            $service_request = $this->fcc_ws->get_soap_body();
            if (substr($result, 0, 5) == "<?xml") { // returned xml data
                $this->load->library('fcc/xml');
                $index = $this->xml->XMLtoArray($result);
                // check if ticket not reopened on FCC
                if (is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) {
                    $status_code_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['NS2:FCCTICKETMANAGEMENTFAULT']['STATUSCODE'];
                    // When ticket not created on FCC Insert into services_error_logs table
                    $input = array('service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id, 'item_id' => $input_fun['item_id'],
                        'return_id' => $input_fun['fcc_id'], 'services_status_code_id' => $status_code_res, 'source_id' => '2');
                    $services_logs_id = $this->fcc_model->insert_services_error_logs($input);
                   
                        if($status_code_res=="139")
                        {
                        $log_text = 'Ticket is pending IU team validation and ticket status on FCC changed to 139';

                        }
                         else {
                        $log_text = 'An error has occurred from FCC side, and FCC ticket has not reopened, error code : ' . $status_code_res;
                    }
                    // Log text
                    // When error trace is enable save XML request and respons.
                    if ($this->config->item('fcc_trace_error') == '1') {
                        $log_type = '1'; // Refere to table services_error_logs
                        $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                            'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                        $this->fcc_model->insert_services_request_response($input);
                    }


                    if ($status_code_res == '-7') {
                        // Insert into Core Log table
                        $this->load->module('logs/core_log');
                        $input = array('item_id' => $input_fun['item_id'], 'item_identifier' => 0,
                            'security_id' => $this->config->item('fcc_user_id'), 'log_text' => $log_text
                        );
                        $this->core_log->add($input);
                        //create ticket
                        $reopen_result = $this->create_fcc_ticket($input_fun);
                    }
                    /*                     * ******new update************ */
                    elseif ($status_code_res == '-5') {

                        $this->load->module('tickets/core/update_tickets');
                        $input = array('group_security' => 1, 'custom_field_3' => 1,'custom_field_7'=>1);
                        $this->update_tickets->set_columns_updated($input);
                        $log_text = $retry_log_text . 'Wrong ADSL telephone number';
                        $reopen_result['group_security'] = '49';
                        $reopen_result['custom_field_3'] = 'In Progress';
                        $this->group_updated = '1';
                        $this->status_updated = '1';
                        /*                         * ******transfer group************ */
                        $transfare_data = array('item_id' => $input_fun['item_id'], 'user_id' => $this->config->item('fcc_user_id'), 'fromGroupId' => 20,
                            'toGroupId' => $reopen_result['group_security'], 'transfareDate' => time(), 'status' => $reopen_result['custom_field_3']);
                        $this->load->module('group_transfers/group_transfers');
                        $this->group_transfers->add($transfare_data);
                    }
                    elseif ($status_code_res == '-3') {

                    $this->load->module('tickets/core/update_tickets');
                   $input = array('group_security' => 1, 'custom_field_3' => 1,'close_code_id'=>1,'custom_field_7'=>1);
                    $this->update_tickets->set_columns_updated($input);
                  
                    $log_text = $retry_log_text . 'Major Fault Problem';
                    $reopen_result['group_security'] = '2';
                    $reopen_result['custom_field_3'] = 'Major Fault Problem';
                    $reopen_result['item_id']=$input_fun['item_id'];
                    $reopen_result['close_code_id']='20';
                    $this->group_updated = '1';

                    $this->update_tickets->_update_ticket($reopen_result);
                    // $this->status_updated = '1';
                    /*                     * ******transfer group************ */
                    $transfare_data = array('item_id'       => $input_fun['item_id'], 'user_id'       => $this->config->item('fcc_user_id'), 'fromGroupId'   => 20,
                        'toGroupId'     => $reopen_result['group_security'], 'transfareDate' => time(), 'status'        => $reopen_result['custom_field_3']);
                    $this->load->module('group_transfers/group_transfers');
                    $this->group_transfers->add($transfare_data);
                 
                   
                                       
                }
                }
                else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:REOPENFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0' OR $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '6') { // ticket has created successfully
                    if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0') {
                        $status_code_res = '0';
                    }
                    else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '6') {
                        $status_code_res = '6';
                        $create_type = ' with missing commercial data and status code 6';
                    }
                    // Insert into services items table
                    $input = array('item_id'                 => $input_fun['item_id'], 'service_request_id'      => $this->RqUID, 'created'                 => $this->RqUID, 'service_id'              => $service_id,
                        'return_id'               => $input_fun['fcc_id'], 'services_status_code_id' => $status_code_res, 'source_id'               => '2');
                    $services_logs_id = $this->fcc_model->insert_service_items($input);
                    // Log text
                    $log_text = 'Ticket has reopened successfully on FCC' . $create_type;
                    //fcc created ticket for FTTH
                    if (isset($input_fun['custom_field_19']) && $input_fun['custom_field_19'] == 'FTTH') {
                        // Change ticket status
                        $reopen_result['custom_field_3'] = 'FTTH-FCC Created';
                    }
                    else {
                        // Change ticket status
                        $reopen_result['custom_field_3'] = 'Pending FCC';
                    }
                    $this->load->module('tickets/core/update_tickets');
                    $input = array('custom_field_3' => 1);
                    $this->update_tickets->set_columns_updated($input);
                    $this->status_updated = '1';
                    // When success trace is enable save XML request and response.
                    if ($this->config->item('fcc_trace_error') == '1') {
                        $log_type = '0'; // Refere to table service_items
                        $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                            'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                        $this->fcc_model->insert_services_request_response($input);
                    }
                }
                else {
                    // When error trace is enable save XML request and response.
                    if ($this->config->item('fcc_trace_error') == '1') {
                        $log_type = '1'; // Refere to table services_error_logs
                        $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                            'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                        $this->fcc_model->insert_services_request_response($input);
                    }
                }
            }
            else { // service is not reachable
                // Log text
                $log_text = 'FCC service could be down';
                // when service not reachable.
                $status_code_res = 2;
                $input = array('service_request_id' => $this->RqUID, 'created' => $this->RqUID, 'service_id' => $service_id, 'item_id' => $input_fun['item_id'],
                    'return_id' => $input_fun['fcc_id'], 'services_status_code_id' => $status_code_res, 'source_id' => '2');
                $services_logs_id = $this->fcc_model->insert_services_error_logs($input);

                // When error trace is enable save XML request with empty response.
                if ($this->config->item('fcc_trace_error') == '1') {
                    $log_type = '1'; // Refere to table services_error_logs
                    $input = array('services_logs_id' => $services_logs_id, 'created' => $this->RqUID, 'service_request' => $service_request,
                        'service_response' => $result, 'log_type' => $log_type, 'item_id' => $input_fun['item_id'], 'service_id' => $service_id);
                    $this->fcc_model->insert_services_request_response($input);
                }
            }
            if ($status_code_res != '-7') {
                // Insert into Core Log table
                $this->load->module('logs/core_log');
                $input = array('item_id' => $input_fun['item_id'], 'item_identifier' => 0,
                    'security_id' => $this->config->item('fcc_user_id'), 'log_text' => $log_text
                );
                $this->core_log->add($input);
                unset($input['log_text']);
                if ($this->group_updated == '1') {
                    $this->load->module('groups/group');
                    $group_name = $this->group->get_group_name_by_id($reopen_result['group_security']);
                    $input['support_group'] = $group_name;
                    $input['item_identifier'] = 3;
                    $this->core_log->add($input);
                    unset($input['support_group']);
                }
                if ($this->status_updated == '1') {
                    $input['status_text'] = $reopen_result['custom_field_3'];
                    $input['item_identifier'] = 1;
                    $this->core_log->add($input);
                }
            }
        }

        return $reopen_result;
    }

    public function _get_last_ticket_fcc($item_id) {

        return $this->fcc_model->get_last_ticket_fcc($item_id);
    }

    // check ticket created and still opened
    public function _get_last_service_id_fcc($item_id) {
        return $this->fcc_model->get_last_service_id_fcc($item_id);
    }

    public function _check_ticket_closed_fcc($fcc_id) {
        return $this->fcc_model->check_ticket_closed_fcc($fcc_id);
    }

    public function _check_ticket_exist_fcc($item_id) {
        //
    }

    public function _insert_service_items($input) {
        return $this->fcc_model->insert_service_items($input);
    }

    public function _insert_services_error_logs($input) {
        // When ticket not created on FCC Insert into services_error_logs table
        return $this->fcc_model->insert_services_error_logs($input);
    }

    // When enable FCC tracing insert into services_request_response table
    public function _insert_services_request_response($input) {
        return $this->fcc_model->insert_services_request_response($input);
    }

    public function _get_ticket_serivce_id($ticket_id) {
        return $this->fcc_model->get_ticket_serivce_id($ticket_id);
    }

    public function _get_last_service_last_fcc_id($item_id) {

        return $this->fcc_model->get_last_service_last_fcc_id($item_id);
    }

    //update_services_error_logs
    public function _update_services_error_logs($data) {
        return $this->fcc_model->update_services_error_logs($data);
    }

}
