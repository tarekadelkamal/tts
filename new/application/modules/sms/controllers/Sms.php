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
        $this->load->module('tickets/tickets');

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
        } else {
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
     public   function get_client_ip_env() {
            $ipaddress = '';
            if (getenv('HTTP_CLIENT_IP'))
                $ipaddress = getenv('HTTP_CLIENT_IP');
            else if(getenv('HTTP_X_FORWARDED_FOR'))
                $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
            else if(getenv('HTTP_X_FORWARDED'))
                $ipaddress = getenv('HTTP_X_FORWARDED');
            else if(getenv('HTTP_FORWARDED_FOR'))
                $ipaddress = getenv('HTTP_FORWARDED_FOR');
            else if(getenv('HTTP_FORWARDED'))
                $ipaddress = getenv('HTTP_FORWARDED');
            else if(getenv('REMOTE_ADDR'))
                $ipaddress = getenv('REMOTE_ADDR');
            else
                $ipaddress = 'UNKNOWN';

            return $ipaddress;
        }
    
    
    

    public function send_sms() {
    
        if ($this->check_sms_auth()) {
           $mobile_number = $this->sanitize_mobile_number($this->input->post('mobileNumber'),$this->input->post('item_id')); 
            $message = $this->input->post('message');
            $item_id = $this->input->post('item_id');
            $sms_content = $this->input->post('message');

            if (empty($sms_content)) {
                $this->session->set_flashdata('warning', "The Message is required with correct Data (SMS Failed)");
                redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
            }

            $this->form_validation->set_rules('mobileNumber', 'Mobile Number', 'required');
            $this->form_validation->set_rules('message', 'Message', 'required');

            if ($this->form_validation->run()) {
                $input = $this->prepare_sms_input($mobile_number, $message, $item_id, $sms_content);

                $response = $this->send_sms_by_soap($input);

                if ($response['res']) {
                    $this->log_sms($item_id, $response['msg']);
                    
                    $this->session->set_flashdata('message', $response['msg']);
                } else {
                    $this->log_sms($item_id, "SMS not sent ".$response['msg']);
                    $this->session->set_flashdata('warning', $response['msg']);
                }

                redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
            } else {
                $this->session->set_flashdata('warning', validation_errors() . '(SMS Failed)');
                redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
            }
        } else {
            $this->session->set_flashdata('warning', 'Not authorized to send SMS.');
            redirect('sms/create_sms?item_id=' . $item_id . '&mobile_num=' . $mobile_number);
        }
    }

    private function sanitize_mobile_number($mobile_number,$item_id=null) {
        $mobile_number = str_replace(' ', '', $mobile_number); // Remove spaces
        if(!is_numeric($mobile_number))
        {
          
        
            $data_ticket['columns'] = 'custom_field_28';
            $data_ticket['item_id'] = $item_id;
            $ticket_info = $this->tickets->_get_ticket_data_by_id($data_ticket);
       
             $mobile_number =  $ticket_info['custom_field_28']; 
        }
        
     return trim($mobile_number);
    
    
    }
    private function prepare_sms_input($mobile_number, $message, $item_id, $sms_content) {
        return [
            'username' => $this->config->item('sms_queue_username'),
            'password' => $this->config->item('sms_queue_password'),
            'project_name' => 'TTS',
            'mobile' => $mobile_number,
            'message' => $message,
            'wsdl_url' => $this->config->item('sms_queue_url'),
            'item_id' => $item_id,
            'sms_content' => $sms_content,
            'user_id' => $this->session->access_user_id,
            'ip_address' => $this->get_client_ip_env(),
        ];
    }
    

    private function send_sms_by_soap($input) {
        $SOAPEnvelope = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
                            <soapenv:Header/>
                            <soapenv:Body>
                                <tem:SendSMS>
                                    <tem:mobile>' . htmlspecialchars($input['mobile']) . '</tem:mobile>
                                    <tem:message>' . htmlspecialchars($input['message']) . '</tem:message>
                                    <tem:username>' . htmlspecialchars($input['username']) . '</tem:username>
                                    <tem:password>' . htmlspecialchars($input['password']) . '</tem:password>
                                    <tem:ProjectName>TTS</tem:ProjectName>
                                </tem:SendSMS>
                            </soapenv:Body>
                        </soapenv:Envelope>';
    
        $headers = [
            'Content-Type: text/xml; charset=utf-8',
            'Content-Length: ' . strlen($SOAPEnvelope),
           
        ];
    
        $ch = curl_init($input['wsdl_url']);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $SOAPEnvelope);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        
        
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($ch, CURLOPT_SSL_CIPHER_LIST, 'DEFAULT@SECLEVEL=1');
    
        $verbose = fopen('php://temp', 'w+');
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        curl_setopt($ch, CURLOPT_STDERR, $verbose);
    
        try {
            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            
            rewind($verbose);
            $verboseLog = stream_get_contents($verbose);
    
            $this->process_sms_response($input, $result);
			if ($result === FALSE) {
                $error = curl_error($ch);
                $errno = curl_errno($ch);
                $input['response'] = "cURL error ($errno): $error\nVerbose log:\n$verboseLog";
                return ['res' => FALSE, 'msg' => "SMS Failed (cURL error $errno): $error"];
            } elseif ($httpCode >= 400) {
                $input['response'] = "HTTP error: $httpCode\nResponse: $result\nVerbose log:\n$verboseLog";
                return ['res' => FALSE, 'msg' => "SMS Failed (HTTP error $httpCode): " . $result];
            } else {
                $input['response'] = $result;
                if (strpos($result, '<ReturnCode>0</ReturnCode>') !== false) {
                 

                   
                    
                    $start = strrpos($result, '!') + 1; // Find the position after the exclamation mark
                    $number = substr($result, $start);

                    
    // Return success message with SendSMSResult
    return ['res' => TRUE, 'msg' => 'SMS Sent Successfully. Message ID: ' .$number];

                } elseif(strpos($result, '-2') !== false) {
                    return ['res' => FALSE, 'msg' => 'Invalid Mobile Number'];
                }
                elseif(strpos($result, '-1') !== false) {
                    return ['res' => FALSE, 'msg' => 'Wrong Username or Password'];
                }
                elseif(strpos($result, '999') !== false) {
                    return ['res' => FALSE, 'msg' => 'Message Not Sent with exception:'];
                }
                
                else {
                    return ['res' => FALSE, 'msg' => 'SMS Failed (Unexpected response)'];
                }
            }
        } catch (Exception $ex) {
            $input['response'] = $ex->getMessage();
            return ['res' => FALSE, 'msg' => 'SMS Failed (Exception caught): ' . $ex->getMessage()];
        } finally {
            fclose($verbose);
            curl_close($ch);
        }
    
        return $this->process_sms_response($input, $result);
    }
    
   
private function process_sms_response($input, $result) {
    
    $this->save_sms_log($input);

    
    $this->load->library('fcc/xml');
    $result_array = $this->xml->XMLtoArray($result);

    
    if (isset($result_array['soap:Envelope']['soap:Body']['SendSMSResponse']['SendSMSResult']['ReturnCode'])) {
        $return_code = $result_array['soap:Envelope']['soap:Body']['SendSMSResponse']['SendSMSResult']['ReturnCode'];
        $return_desc = isset($result_array['soap:Envelope']['soap:Body']['SendSMSResponse']['SendSMSResult']['ReturnDesc']) ?
            $result_array['soap:Envelope']['soap:Body']['SendSMSResponse']['SendSMSResult']['ReturnDesc'] :
            'SMS Failed';

        switch ($return_code) {
            case '999':
                return ['res' => FALSE, 'msg' => 'Message Not Sent with exception: ' . $return_desc];
            case '-1':
                return ['res' => FALSE, 'msg' => 'Wrong Username or Password'];
                case '-2':
                    return ['res' => FALSE, 'msg' => 'Invalid Mobile Number.'];
            default:
                return ['res' => TRUE, 'msg' => ''];
        }
    } else {
        return ['res' => FALSE, 'msg' => 'Unexpected response format'];
    }
}

private function save_sms_log($input) {
    $sms_log = [
        'item_id' => $input['item_id'],
        'phone_number' => $input['mobile'],
        'sms_content' => $input['sms_content'],
        'user_id' => $input['user_id'],
        'ip_address' => $input['ip_address'],
        'request' => htmlspecialchars($input['request']),
        'response' => htmlspecialchars($input['response']),
        'created_date' => time(),
    ];

    $this->sms_model->sms_log($sms_log);
}

private function log_sms($item_id, $message) {
    $this->load->module('logs/core_log');
    $input = [
        'item_id' => $item_id,
        'item_identifier' => 0,
        'log_text' => $message,
        'create_date' => time()
    ];
    $this->core_log->add($input);
}
public function send_bulk_sms() {
	 
        if ($this->check_sms_auth()) {

           $mobile_type = $this->input->post('mobileNumber');
          
            $message = $this->input->post('sms_templet');
            
			if ($mobile_type == 'primary_mobile')
			{
				$mobile_numbers = $this->input->post('primary_mobile');
			}
			else if ($mobile_type == 'secandary_mobile')
			{
				$mobile_numbers = $this->input->post('secandary_mobile');
			}
			else
			{
				// Redirect
				redirect($this->config->item('base_url').'/index.php/static_pages/home'); 
			}
                 
            $sms_queue_url = $this->config->item('sms_queue_url');
            $sms_queue_username = $this->config->item('sms_queue_username');
              $sms_content = $this->input->post('message') ;
            $sms_queue_password = $this->config->item('sms_queue_password');
                 
			foreach ($mobile_numbers as $item_id => $mobile_number)
			{
                 $mobile_number = $this->sanitize_mobile_number($mobile_number); 
                $message = $this->input->post('message');
              
                $sms_content = $this->input->post('message');
                            $input = $this->prepare_sms_input($mobile_number, $message, $item_id, $sms_content);
                            $response = $this->send_sms_by_soap($input);
                            if ($response['res']) {
                                $this->log_sms($item_id, "SMS has been Sent");
                                
                               
                            } else {
                                $this->log_sms($item_id, "SMS not sent ".$response['msg']);
                              
                            }
			}
            $this->session->set_flashdata('message', 'Action done refer back to tickets log');
        
        } else {
            $this->session->set_flashdata('warning', 'Not authorized to send SMS.');
			redirect($this->config->item('base_url').'/index.php/static_pages/home');     
		}
        redirect($this->config->item('base_url').'/index.php/static_pages/home'); 
    }

	public function send_bulk_sms_form() {
           
	$this->form_validation->set_rules('mobileNumber', 'Mobile Number', 'required');
        $this->form_validation->set_rules('message', 'Message', 'required');
                if ($this->form_validation->run())
                {
                    $this->send_bulk_sms();
		}
		else
		{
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
