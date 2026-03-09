<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 *  controller for the SMS module
 *
 * @author 		OSS Dev Team
 * @package 	TTS\Application\Modules\Sms\Controllers
 */
class Sms extends MY_Controller {

    /**
     * Constructor method
     */
    public function __construct() {
        parent::__construct();
        $this->load->model('sms_model');
        $this->load->library('form_validation');
        $this->load->config('sms/' . ENVIRONMENT . '/config');
    }

    /**
     * SMS form 
     */
    public function create_sms() {

        if ($this->check_sms_auth()) {
            $item_id = $this->input->get('item_id');
            $mobile_num = $this->input->get('mobile_num');

            $this->data["item_id"] = $item_id;
            $this->data["mobile_num"] = $mobile_num;
            $this->data["counter"] = 160;

            $all_sms_template = $this->sms_model->get_all_sms_template();
            $this->data["all_sms_template"] = $all_sms_template;

            $this->data['title'] = 'Send New SMS';
            $this->load->view('sms/create_sms', $this->data);
        }
        else {
            $this->data['title'] = 'Send SMS Not Authorized';
            $this->load->view('sms/not_auth', $this->data);
        }
    }

    /**
     * check SMS status authorize
     */
    public function check_sms_auth() {
        //group info
        $this->load->module('groups/groups');
        $user_groups = $this->groups->get_user_group_ids($this->session->access_user_id);
        $groups_details = $this->groups->get_groups_by_id($user_groups);

        $sms_status = false;
        foreach ($groups_details as $group) {
            if ($group->sendSMS == 'yes') {
                $sms_status = true;
                break;
            }
        }
        return $sms_status;
    }

    // Function to get the client ip address
    public function get_client_ip_env() {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if (getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if (getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if (getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if (getenv('HTTP_FORWARDED'))
            $ipaddress = getenv('HTTP_FORWARDED');
        else if (getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';

        return $ipaddress;
    }

    /*
     * send SMS message
     */

    public function send_sms() {

        if ($this->check_sms_auth()) {

            $mobile_number = $this->input->post('mobileNumber');
            $message = $this->input->post('sms_templet');
            $item_id = $this->input->post('item_id');
            $sms_content = $this->input->post('message');
            if ($this->input->post('message') == '0' || $this->input->post('message') == ' ') {
                $this->session->set_flashdata('warning', "Tthe Message is required with righ Data" . '(SMS Failed)');
                redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
            }
            $this->form_validation->set_rules('mobileNumber', 'Mobile Number', 'required');
            $this->form_validation->set_rules('message', 'Message', 'required');

            if ($this->form_validation->run()) {
                $sms_queue_url = $this->config->item('sms_queue_url');
                $sms_queue_username = $this->config->item('sms_queue_username');
                $sms_queue_password = $this->config->item('sms_queue_password');

                $input = array(
                    'user_name'                 => $sms_queue_username,
                    'user_password'             => $sms_queue_password,
                    'template_name'             => 'TTS_CUSTOM',
                    'communication_language'    => 'ENGLISH',
                    'message_type'              => 'SMS',
                    'receiver_reference'        => $mobile_number,
                    'template_attributes_name'  => 'CONTENT',
                    'template_attributes_value' => $message,
                    'wsdl_url'                  => $sms_queue_url,
                    'item_id'                   => $item_id,
                    'sms_content'               => $sms_content,
                    'user_id'                   => $this->session->access_user_id,
                    'ip_address'                => $this->get_client_ip_env()
                );
                $log_message = "SMS (" . $input['sms_content'] . ") has been Sent to " . $input['receiver_reference'] . "";

                $res = $this->send_sms_by_sms_queue($input);

                if ($res['res']) {
                    $log_message = "SMS " . $input['sms_content'] . " has been Sent to " . $input['receiver_reference'] . "";
                    $this->load->module('logs/core_log');
                    $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => $log_message, 'create_date' => time());
                    $this->core_log->add($input);
                    $this->session->set_flashdata('message', 'The SMS Sent');
                    redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
                }
                else {
                    $this->session->set_flashdata('warning', $res['msg']);
                    redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
                }
            }
            else {
                $this->session->set_flashdata('warning', validation_errors() . '(SMS Failed)');
                redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
            }
        }
        else {
            $this->session->set_flashdata('warning', 'Not authorized to send SMS.');
            redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
        }
    }

    /* send sms by SMS queue */

    public function send_sms_by_sms_queue($input_fun) {
        header('Content-Type: text/html; charset=ISO-8859-1');
        $SOAPEnvelope = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
                            xmlns:ext="http://external.services.SMSQueue.tedata.net/">';

        $SOAPHeader = '<soapenv:Header>
                      <ext:user>
                         <username>' . $input_fun['user_name'] . '</username>
                         <password>' . $input_fun['user_password'] . '</password>
                                  <!--Optional:-->
                         <optionalUser>' . $input_fun['optional_user'] . '</optionalUser>
                      </ext:user>
                   </soapenv:Header>';

        $listADSLOrderRequest = '<ext:sendMessage>
                                     <message>
                                        <!--Optional:-->
                                        <id>' . $input_fun['id'] . '</id>
                                        <templateName>' . $input_fun['template_name'] . '</templateName>
                                        <communicationLanguage>' . $input_fun['communication_language'] . '</communicationLanguage>
                                        <messageType>' . $input_fun['message_type'] . '</messageType>
                                        <receiverReference>' . $input_fun['receiver_reference'] . '</receiverReference>
                                        <!--Optional:-->
                                        <status>' . $input_fun['status'] . '</status>
                                        <!--Optional:-->
                                        <sender>
                                           <username>' . $input_fun['sender_user_name'] . '</username>
                                           <password>' . $input_fun['sender_password'] . '</password>
                                           <!--Optional:-->
                                           <optionalUser>' . $input_fun['sender_optional_user'] . '</optionalUser>
                                        </sender>
                                        <!--Zero or more repetitions:-->
                                        <templateAttributes>
                                           <name>' . $input_fun['template_attributes_name'] . '</name>
                                           <value>' . $input_fun['template_attributes_value'] . '</value>
                                        </templateAttributes>
                                        <!--Optional:-->
                                        <finalMessage>' . $input_fun['final_message'] . '</finalMessage>
                                        <!--Optional:-->
                                        <sentDate>' . $input_fun['sent_date'] . '</sentDate>
                                     </message>
                                  </ext:sendMessage>';

        $SOAPBody = '<soapenv:Body>' . $listADSLOrderRequest . '</soapenv:Body></soapenv:Envelope>';
        $finalSOAP = $SOAPEnvelope . $SOAPHeader . $SOAPBody;
        $headers = array(
            'Content-Type: text/xml; charset=utf-8',
            'Content-Length: ' . strlen($finalSOAP),
            'SOAPAction: "sendMessage'
        );

        $input_fun['request'] = htmlspecialchars($finalSOAP);

        $url = $input_fun['wsdl_url'];
        $response = array();

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $finalSOAP);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        try {

            $result = curl_exec($ch);
            $data = "";
            if ($result === FALSE) {
                $data = 'cURL error: ' . curl_error($ch) . '<br />\n';
            }
            else {
                $data = $result;
            }
            $input_fun['response'] = $data;
        }
        catch (Exception $ex) {
            $input_fun['response'] = $ex;
            $response = array(
                'res' => FALSE,
                'msg' => 'SMS Failed (service could be down.)',
            );
            return $response;
        }
        // save the sms logs
        $sms_log = array(
            'item_id'      => $input_fun['item_id'],
            'phone_number' => $input_fun['receiver_reference'],
            'sms_content'  => $input_fun['sms_content'],
            'user_id'      => $input_fun['user_id'],
            'ip_address'   => $input_fun['ip_address'],
            'request'      => $input_fun['request'],
            'response'     => $input_fun['response'],
            'created_date' => time()
        );

        $arr = $this->sms_model->sms_log($sms_log);
        $this->load->library('fcc/xml');
        $result = $this->xml->XMLtoArray($result);

        if (isset($result['S:ENVELOPE']['S:BODY']['NS2:SENDMESSAGERESPONSE']['MESSAGEID'])) {
            $response = array(
                'res' => TRUE,
                'msg' => '',
            );
            return $response;
        }
        else {
            $response = array(
                'res' => FALSE,
                'msg' => 'SMS Failed',
            );
            return $response;
        }
    }

    public function send_bulk_sms() {

        if ($this->check_sms_auth()) {

            $mobile_type = $this->input->post('mobileNumber');

            $message = $this->input->post('sms_templet');

            if ($mobile_type == 'primary_mobile') {
                $mobile_numbers = $this->input->post('primary_mobile');
            }
            else if ($mobile_type == 'secandary_mobile') {
                $mobile_numbers = $this->input->post('secandary_mobile');
            }
            else {
                // Redirect
                redirect($this->config->item('tts_url'));
            }

            $sms_queue_url = $this->config->item('sms_queue_url');
            $sms_queue_username = $this->config->item('sms_queue_username');
            $sms_content = $this->input->post('message');
            $sms_queue_password = $this->config->item('sms_queue_password');

            foreach ($mobile_numbers as $item_id => $mobile_number) {
                $input = array(
                    'user_name'                 => $sms_queue_username,
                    'user_password'             => $sms_queue_password,
                    'template_name'             => 'TTS_CUSTOM',
                    'communication_language'    => 'ENGLISH',
                    'message_type'              => 'SMS',
                    'receiver_reference'        => $mobile_number,
                    'template_attributes_name'  => 'CONTENT',
                    'template_attributes_value' => $message,
                    'wsdl_url'                  => $sms_queue_url,
                    'item_id'                   => $item_id,
                    'user_id'                   => $this->session->access_user_id,
                    'ip_address'                => $this->get_client_ip_env(),
                    'sms_content'               => $sms_content
                );
                $res = $this->send_sms_by_sms_queue($input);
                if ($res['res']) {
                    $log_message = "SMS has been Sent";
                    $this->load->module('logs/core_log');
                    $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => $log_message, 'create_date' => time());
                    $this->core_log->add($input);
                }
            }
        }
        else {
            $this->session->set_flashdata('warning', 'Not authorized to send SMS.');
            redirect($this->config->item('tts_url'));
        }
        redirect($this->config->item('tts_url'));
    }

    public function send_bulk_sms_form() {

        $this->form_validation->set_rules('mobileNumber', 'Mobile Number', 'required');
        $this->form_validation->set_rules('message', 'Message', 'required');
        if ($this->form_validation->run()) {
            $this->send_bulk_sms();
        }
        else {
            foreach ($this->input->post('primary_mobile') as $pri_key => $pri_value) {
                if (in_array($pri_key, $this->input->post('action')))
                    $primary_mobile[$pri_key] = $pri_value;
            }
            foreach ($this->input->post('secandary_mobile') as $sec_key => $sec_value) {
                if (in_array($sec_key, $this->input->post('action')))
                    $secandary_mobile[$sec_key] = $sec_value;
            }
            $this->data['primary_mobile'] = $primary_mobile;
            $this->data['secandary_mobile'] = $secandary_mobile;
            $this->data['sms_templet'] = $this->sms_model->get_all_sms_template();
            $this->data["counter"] = 160;
            $this->data['main_content'] = 'sms/send_bulk_sms';
            $this->data['title'] = 'Return To Bullk Report';
            $this->load->view('layouts/default', $this->data);
        }
    }

}
