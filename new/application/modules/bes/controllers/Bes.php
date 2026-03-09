<?php
/* 
 * Created By TTS team
 */
defined('BASEPATH') OR exit('No direct script access allowed');

 class Bes extends MY_Controller { 
     
     public function __construct()
    {
        parent::__construct();
        
        $this->load->model("bes_model");
        
        $this->load->modules('tickets');
		 // load ticket_model to add comment
        $this->load->model('tickets/ticket_model');
        // load other controller to call service 
        $this->load->module('integrations/bes_ws');
    }
    
     public function ManageTicketRq($input_fun)
     {
	     //$bes_ticket_data['bes_status'] = $input_fun['status'];
		//$bes_ticket_data['attempt'] = $input_fun['attempt'];
		if($input_fun['attempt'] != '6')
		{
			$bes_ticket_data = $this->tickets->_get_ticket_data_bes($input_fun['item_id']);
			if($input_fun['type'] == 'cron_job')
			{
				if($input_fun['attempt'] == '5')
				{
					$input_fun['status'] = '3';
				}
				else
				{
					$input_fun['status'] = '2';
				}
				$input_fun['attempt']++;
			}
			else
			{
				$input_fun['date_of_escalation'] = $bes_ticket_data['date_of_escalation'];
				$bes_ticket_data = $input_fun;
				$bes_ticket_data['status']=$input_fun['ticket_staus'];
			}
			
			if (isset($input_fun['RequestId']))
			{
				$bes_ticket_data['RequestId'] = $input_fun['RequestId'];
			}
			$results = $this->bes_ws->ManageTicketRq($bes_ticket_data);
			$result = $results['0'];
			$request = htmlspecialchars($results['request']);
			$response = htmlspecialchars($results['response']);
			
			$fun_result = $result->ResponseHeader;
			// save if success or failer 
			if($fun_result->ReturnCode === '0' ){
				$this->load->config('bes/' . ENVIRONMENT . '/config');
		        	if($input_fun['status'] =='Closed')
					{
						$FunctionId = $this->config->item('ManageTicketRq_FunctionId_closed');
					}
					else
					{
						$FunctionId = $this->config->item('ManageTicketRq_FunctionId');
					}
				//insert on bes servise success log
				$service_item = array(
					'service_id' => '9',
					'service_request_id' => time(),
					'service_function_id' => $FunctionId,
					'item_id' => $input_fun['item_id'],
					'services_status_code_id' => $fun_result->ReturnCode,
					'message' => $fun_result->ReturnDesc,
					'status'=>'0',
					'created_at' => time()
					);
				$services_logs_id = $this->bes_model->service_success_logs($service_item);
				
				// Update on service error log
				$input['table_name'] = 'bes_service_error_logs';
				$input['condition'] = array('item_id' => $input_fun['item_id']);
				if($this->if_exist($input))
				{
					$input_fun['status'] = '1';
					$error_data['column'] = array(
						'service_request_id' => time(),
						'service_function_id' => $FunctionId,
						'services_status_code_id' => $fun_result->ReturnCode, 
						'message' => $fun_result->ReturnDesc,
						'status'=>$input_fun['status'], 
						'updated_at'=>time()
					);
					$error_data['condition'] = array('item_id' => $input_fun['item_id'], 'service_id' => '9');
					$this->bes_model->update_service_error_logs($error_data);
				}
				
			}else{
				$input['table_name'] = 'bes_service_error_logs';
				$input['condition'] = array('item_id' => $input_fun['item_id']);
				if( ! $this->if_exist($input))
					{
					//insert on bes servise error log
				   $error_data = array(
					'service_id' => '9',//bes service
					'service_request_id' => $fun_result->RequestId,
					'service_function_id' => $fun_result->FunctionId,
					'item_id' => $input_fun['item_id'],
					'services_status_code_id' => $fun_result->ReturnCode,
					'message' => $fun_result->ReturnDesc,
					'status'=>'0',
					'attempt'=>'0', 
					'created_at' => time()//no need
				    );
					//insert
					$services_logs_id = $this->bes_model->insert_service_error_logs($error_data);
				}
				else
				{
						
				    $error_data['column'] = array(
						'service_request_id' => $fun_result->RequestId,
						'service_function_id' => $fun_result->FunctionId,
						'services_status_code_id' => $fun_result->ReturnCode, 
						'message' => $fun_result->ReturnDesc,
						'status'=>$input_fun['status'], 
						'attempt'=>$input_fun['attempt'], 
						'updated_at'=>time()
					);
				    $error_data['condition'] = array('item_id' => $input_fun['item_id'], 'service_id' => '9');
				    $this->bes_model->update_service_error_logs($error_data);
			    }
			}
			//insert req and response
			$request_response_data = array(
					'log_type' => $fun_result->ReturnCode,//0=success,else=failure
					'services_logs_id' => $services_logs_id,
					'item_id' => $input_fun['item_id'],
					'service_request' => $request,
					'service_response' => $response,
					'created_at' => time()
				    );
					//insert
			$this->bes_model->insert_bes_service_request_response($request_response_data);
		}
     }

 /**
     * 
     */
    public function if_exist($input_fun) {
    	
    	$result = $this->bes_model->if_exist($input_fun);
		return $result;

    }

     
 }
