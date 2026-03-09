<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 *
 */
class Fcc_retry_close_tickets extends Cronjob_Controller {

    function __construct() {
        parent::__construct();
            $this->load->module('fcc/fcc');
            $this->load->model('tickets/ticket_model');
            $this->load->model('fcc/fcc_model');
            $this->load->model('cron_jobs/Cron_job_logs');
             
    }




    public function index() {
		

        if ($this->input->is_cli_request())
        {
            $CI = & get_instance();
            $CI->config->load('cron_jobs/' . ENVIRONMENT . '/config');
            $time_start = microtime(true); 

            $fcc_auto_retry_close_limit = $CI->config->item('fcc_auto_retry_close_limit');
            
            
            $coulms=array('max(log.id)','item.custom_field_22','item.item_id','item.custom_field_19','item.custom_field_31','item.group_security','item.custom_field_3','item.custom_field_18','item.custom_field_25','item.areacode','item.close_code_id','log.service_id');
            $tickets=$this->fcc_model->get_not_closed_interrupted_tickets($coulms,$fcc_auto_retry_close_limit);
            $output = "";
            foreach($tickets as $ticket)
            {
                $last_fcc_last_service_id = $this->fcc->_get_last_service_last_fcc_id($ticket['item_id']);
                $fcc_id= $last_fcc_last_service_id->return_id; 
                $last_service_id = $last_fcc_last_service_id->service_id;
                $last_error_last_fcc=$this->fcc_model->get_last_error_code_last_fcc_id($ticket['item_id']);
                $last_error_code=$last_error_last_fcc->services_status_code_id;
                
                if(isset($fcc_id)&& ! in_array($last_error_code,array('-11','-12','-7'))&& ! in_array($last_service_id,array('5','9')))
                {

                    $data['columns']=array('close_code_id');
                    $data['item_id']=$ticket['item_id'];
                    $tickes_data = $this->ticket_model->get_ticket_data_by_id($data);
                    $last_error_servic_id=$last_error_last_fcc->service_id;
                    
                    if($last_error_servic_id=='4')
                    {
                        $input['interruptFlag'] = '0';
                    }
                    elseif($last_error_servic_id=='5')
                    {
                        $input['interruptFlag'] = '1'; 
                    }
                    $input['item_id']=$ticket['item_id'];
                    $input['close_code']=$tickes_data['close_code_id'];
                    $this->fcc->close_fcc_ticket($input);
                    $output.= " Ticket no. " . $ticket['item_id'] . " closed automatically in success way , ";
                }
                
            }

                if (empty($output)) {
                    $output = 'there is no tickets closed automatically';
                }
                $endtime=now();
                $ex_time=$endtime-$time_start;
                echo $time_start;
                echo 'Total execution time in seconds: ' . (microtime(true) - $time_start);
                echo"<br/>";

                $ex_time=microtime(true) - $time_start;
                
                $currentURL = current_url();
                $input = array(
                            'url'=>$currentURL,
                            'created_at'=> now()
                        );
                $cron_job_id=$this->Cron_job_logs->time_for_first_run_log($input);
                
                if($cron_job_id)
                {
                $data=array(
                            'Cron_job_logs_id'=>$cron_job_id,
                            'time_of_excution'=>$ex_time,
                            'output' => $output,
                            'created_at'=>now()
                        );
                $this->Cron_job_logs->time_excution_file_log($data);
                }
        }

        exit();

    }

}