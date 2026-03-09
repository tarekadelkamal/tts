<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 *
 */
class Automatic_return_followup extends Cronjob_Controller {

    function __construct() {
        parent::__construct();
            $this->load->module('tickets/tickets');
            $this->load->module('ticket_transfers/ticket_transfers');
            $this->load->model('cron_jobs/Cron_job_logs');
            $this->load->module('groups/groups');
            $this->load->module('logs/core_log');
            $this->load->module('tickets/core/update_tickets');
             
    }



    public function index() {

        if ($this->input->is_cli_request())
        {
            
            $CI = & get_instance();
            $CI->config->load('cron_jobs/' . ENVIRONMENT . '/config');
            $time_start = microtime(true); 
            $input['columns'] = "item_id,current_group,previous_previous_group";
            $data = $this->ticket_transfers->get_not_closed_cron_ticket_transfer_data($input);
            $output = "";
            foreach($data as $row)
            {
                $input['columns'] = "custom_field_3";
                $input['item_id'] = $row['item_id'];
                $res = $this->ticket_model->get_ticket_data_by_id($input);
                if($res['custom_field_3'] == "Closed")
                {
                    $update_data['status'] = "Closed";
                    $this->ticket_transfers->update_row($row['item_id'],$update_data);
                }
                else
                {
                    $input_arr['custom_field_3'] = 'Waiting for response';
                    $input_arr['group_security'] = $row['previous_previous_group'] == 437 ? 407 : $row['previous_previous_group'];
					$input_arr['item_id']=$row['item_id'];
					$this->update_tickets->_update_ticket($input_arr);

                    $transfer_data = array(
                        "item_id" =>$row['item_id'],
                        "transfareDate" =>time(),
                        "status" => "Waiting for response",
                        "toGroupId" => $row['previous_previous_group'] == 437 ? 407 : $row['previous_previous_group'],
                        "fromGroupId" =>$row['current_group'] 
                    );
                    $this->ticket_transfers->add_or_update($transfer_data);
                    $output.= " Ticket no. " . $row['item_id'] . " transfered successfully with status Waiting for response , ";


                    $update_date = time();
                    $group_id = $row['previous_previous_group'] == 437 ? 407 : $row['previous_previous_group'];
                    $group_name = $this->groups->get_group_name_by_id($group_id);
                    $input = array('item_id' => $row['item_id'], 'item_identifier' => 3, 'support_group' => $group_name, 'create_date' => $update_date);
                    $this->core_log->add($input);

                    $input = array('item_id' => $row['item_id'], 'item_identifier' => 1, 'status_text' => $input_arr['custom_field_3'], 'create_date' => $update_date);
                    $this->core_log->add($input);
                    
                }
                
            }

                if (empty($output)) {
                    $output = 'there is no tickets closed automatically';
                }
                $endtime=now();
                $ex_time=$endtime-$time_start;
                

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
            echo $output;
        }
        exit();

    }

  


}