<?php
 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

 
class UpdateTTDataTTS extends Cronjob_Controller {
 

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
            'updateTTData',
            array("username" => "xsd:string",
                "password" => "xsd:string",
                "ticketID" => "xsd:string",
                "Status" =>"xsd:string",
                "supporterGroup" =>"xsd:string",
                "logDescription"  =>"xsd:string",
                "problemType" =>"xsd:string",
                "closingCode" =>"xsd:string",
                "ticket_source" =>"xsd:string",
                "ClosedByTeamLead" => "xsd:string"
            ),
            array("showResult" => "xsd:string", "result" => "xsd:string"),
            "updateTTData",
            "urn:TTS#updateTTData",
            'rpc',
            "encoded",
            'Update tickets on TTS through third party'  // documentation
        );
    }

    function index() {

//        ini_set('error_reporting', E_ALL);
        // CI web service will update Tickets on TTS.
        function updateTTData($username, $password, $ticketID, $status, $supporterGroup, $logDescription, $problemType, $closingCode, $ticket_source, $ClosedByTeamLead) {
            //ini_set('error_reporting', E_ALL);
            $CI = & get_instance();
            $CI->config->load('tickets/' . ENVIRONMENT . '/services/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?') {
                // Check if user name and password are valid
                if ($CI->config->item('update_ticket_ws_user') == $username && $CI->config->item('update_ticket_ws_password') == $password) {
                    if ($ticketID != '?' && $ticketID != "") {
                        if ($status != '?' && $status != "" && $status != " " OR $supporterGroup != '?' && $supporterGroup != '' && $supporterGroup != ' ' OR $logDescription != "?" && $logDescription != "" && $logDescription != " " OR $problemType != "?" && $problemType != "" && $problemType != " " OR $closingCode != "?" && $closingCode != "" && $closingCode != " " OR $ticket_source != "?" && $ticket_source != "" && $ticket_source != " ") {
                            $CI->load->model('Ticket_model');
                            $data['item_id'] = $ticketID;
                            $data['columns'] = "custom_field_3,group_security,custom_field_2";
                            $ticket_data = $CI->Ticket_model->get_ticket_data_by_id($data);

                            


                            if ($status == "Returned From FCC" && ($ticket_data['custom_field_3'] == "Pending FCC" OR $ticket_data['custom_field_3'] == "Pending FCC Duplicated" )) {
                                if ($ClosedByTeamLead != '?' && $ClosedByTeamLead != '') {
                                    if ($ClosedByTeamLead == "Y" OR $ClosedByTeamLead == 'N') {
                                        if ($closingCode != "?" && $closingCode != "") {
                                            if ($ClosedByTeamLead == 'Y') {
                                                $ClosedByTeamLead = '1';
                                            } elseif ($ClosedByTeamLead == 'N') {
                                                $ClosedByTeamLead = '2';
                                            }
                                            $time = time();
                                           
                                            if ($ticket_data['group_security'] == '20' && $ticket_data['custom_field_2'] == 'High') {
                                        $status = 'Detractor';
                                    } else {
                                        $status = 'In Progress';
                                    } 
                                           
                                            $res = $CI->Ticket_model->get_rpa_closuer_code();
                                            foreach($res as $item)
                                             {
                                                $arr[] =  $item['close_code_id']; 
                                             }
                                             if($ticket_data['group_security'] == '20' && $status == 'In Progress' && in_array($closingCode, $arr))
                                              {
                                                    $updated_fields = array(
                                                     'custom_field_3' => 'Waiting for customer', 'group_security' => '2', 'close_code_id' => $closingCode, 'core_log_updated' => $time,
                                                     'custom_field_7' => $time, 'ClosedByTeamLead' => $ClosedByTeamLead
                                                      );   
                                                     $status = 'Waiting for customer';
                                                     $support_group_id = '2';
                                                     $support_group_name = 'MCU Call Center';

                                              }else{
                                                     $updated_fields = array(
                                                     'custom_field_3' => $status, 'group_security' => '49', 'close_code_id' => $closingCode, 'core_log_updated' => $time,
                                                     'custom_field_7' => $time, 'ClosedByTeamLead' => $ClosedByTeamLead
                                                         );
                                                      $support_group_id = '49';
                                                     $support_group_name = 'CC-Follow up';
                                              }

                                                    
                                            // Condition for get tickets.
                                            $condition = array(
                                                'item_id' => $ticketID
                                            );
                                            $required_fields = array(
                                                'item_id' => 'Ticket ID'
                                            );

                                            $CI->Ticket_model->update_item($ticketID, $updated_fields);
                                            $CI->load->module('logs/core_log');
                                            // log Status
                                            $input_status = array('item_id' => $ticketID, 'item_identifier' => 1, 'status_text' => $status, 'create_date' => $time);
                                            $CI->core_log->add($input_status);
                                            // log Group 
                                            $transfare_data = array('item_id' => $ticketID, 'user_id' => '9935', 'fromGroupId' => '20',
                                                'toGroupId' => $support_group_id, 'transfareDate' => $time, 'status' => $status);
                                            $CI->load->module('group_transfers/group_transfers');
                                            $CI->group_transfers->add($transfare_data);
                                            $input_group = array('item_id' => $ticketID, 'item_identifier' => 3, 'support_group' => $support_group_name, 'create_date' => $time);
                                            $CI->core_log->add($input_group);
                                            // log Close Code
                                            $close_code_data['columns'] = 'close_code_name';
                                            $close_code_data['condition'] = array('close_code_id' => $closingCode);
                                            $new_close_code_name = $CI->Ticket_model->get_fcc_close_code_by_id($close_code_data);
                                            $log_text = "Close Code (" . $closingCode . "):" . $new_close_code_name['close_code_name'];
                                            $input_close_code = array('item_id' => $ticketID, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $time);
                                            $CI->core_log->add($input_close_code);
                                            // Log comment
                                            $input_comment = array('item_id' => $ticketID, 'item_identifier' => 1, 'log_text' => 'FCC return Ticket after close it on FCC', 'create_date' => $time);
                                            $CI->core_log->add($input_comment);
                                            // insert close fcc suucess
                                            $CI->load->module('fcc/fcc');
                                            $last_fcc_last_service_id = $CI->fcc->_get_last_service_last_fcc_id($ticketID);
                                            $transfer_ticket_date['fcc_id'] = $last_fcc_last_service_id->return_id;
                                            $input_close_success = array('item_id' => $ticketID, 'service_request_id' => $time, 'created' => $time, 'service_id' => '4',
                                                'return_id' => $transfer_ticket_date['fcc_id'], 'services_status_code_id' => '0', 'source_id' => '2');
                                            $services_logs_id = $CI->fcc_model->insert_service_items($input_close_success);

                                            // inset transfer_ticket_date
                                            $input_transfer_ticket_date = array('item_id' => $ticketID, 'fcc_id' => $transfer_ticket_date['fcc_id'], 'created_at' => $time, 'service_id' => '4');

                                            $CI->fcc_model->insert_transfer_ticket_date($input_transfer_ticket_date);

                                            $result['showResult'] = 'The ticket has been updated successfully';
                                        } elseif ($closingCode == "?" OR $closingCode == "") {
                                            $result = new soap_fault('20', 'Close Code Mandatory', 'Must Enter The Close Code', 'Please enter The Close Code');
                                        }
                                    } else {
                                        $result = new soap_fault('22', 'ClosedByTeamLead Flag is not valid', 'Must Enter valid ClosedByTeamLead Flag', 'Please enter valid ClosedByTeamLead Flag');
                                    }
                                } else {
                                    $result = new soap_fault('21', 'ClosedByTeamLead Flag Mandatory', 'Must Enter ClosedByTeamLead Flag', 'Please enter ClosedByTeamLead Flag');
                                }
                            } elseif ($status != "Returned From FCC") {

                                $CI->load->module('groups');
                                $group_id = $CI->groups->if_exist($supporterGroup);
                                if ($group_id) {
                                    $supporterGroup = $group_id;
                                }
                                // Fields must be updated
                                $updated_fields = array(
                                    'item_id' => $ticketID, 'custom_field_20' => $ticket_source, 'custom_field_3' => $status, 'group_security' => $supporterGroup, 'close_code_id' => $closingCode, 'custom_field_18' => $problemType
                                );

                                // Condition for get tickets.
                                $condition = array(
                                    'item_id' => $ticketID
                                );
                                $required_fields = array(
                                    'item_id' => 'Ticket ID'
                                );


                                foreach ($updated_fields as $con_key => $con_value) {
                                    if (empty($con_value) OR $con_value == '?') {
                                        unset($updated_fields[$con_key]);
                                    }
                                }

                                $CI->load->module('tickets/core/update_tickets');
                                $result_add = $CI->update_tickets->_update_ticket_ws($updated_fields, $condition, $required_fields);
                                if ($result_add['type'] == 'failed') {
                                    // Error.
                                    $result = new soap_fault($result_add['fault_code'], $result_add['fault_string'], $result_add['fault_actor'], $result_add['detail']);
                                } else if ($result_add['type'] == 'success') {
                                    // The ticket has been added successfully.
                                    $result['showResult'] = $result_add['detail'];
                                } else {
                                    // Error if invalid value.
                                    $result = new soap_fault('-1', 'Error', 'Exception not defined');
                                }
                            } else {
                                $result = new soap_fault('23', 'Invalid', 'Ticket Closed on FCC');
                            }
                        } else {
                            // Error if one of them empty (status, logDescription, SupporterGroup, Source, problemType)
                            $result = new soap_fault('19', 'Empty Fields', 'Fields Must Enter', 'Please enter at least one of them (status, logDescription, SupporterGroup, Source, problemType)');
                        }
                    } else {
                        // Error if Invalid user name or password
                        $result = new soap_fault('19', 'Empty Fields', 'Fields Must Enter', 'Please enter Ticket ID');
                    }
                } else {
                    // Error if Invalid user name or password
                    $result = new soap_fault('17', 'Invalid Authentication', 'Invalid user name or password', 'Please enter valid user name and password and try again');
                }
            } else {
                // Error if User name or Password are empty
                $result = new soap_fault('18', 'Missed Input', 'User name and Password is required', 'Please enter user name and password to be able to access');
            }
            return $result;
        }

        //read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
    }

}
