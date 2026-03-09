<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 *
 */
class New_sla_archive_tickets extends Cronjob_Controller {

    function __construct() {

        parent::__construct();

        parent::start_time_exec();
        $this->load->model('cron_jobs/Cron_job_logs');
        $this->load->module('tickets/tickets');
        $this->load->model('tickets/ticket_model');
        $this->load->module('logs/core_log');
        $this->load->module('users/users');
        $this->load->model('fcc/fcc_model');
    }
   /*
     * this script is running every minute 
     * purpose : is to check if ticket pass 5 days (120H) and not archive through sls archive (mean that followup transfer the ticket within 24 hours)
	 * Action : ticket will be closed and newArcFlag will set to `1`
     * */

    public function index() {

     if ($this->input->is_cli_request()) 
     {
            $CI = & get_instance();
            $CI->config->load('cron_jobs/' . ENVIRONMENT . '/config');
            $this->load->model('cron_jobs/fcc_model');
            $transfer_tickets_limit = $CI->config->item('transfer_tickets_limit');
            $column_item = array('item_id', 'id');
            $condition_item = "newArcFlag='0' and  service_id='4'and  created_at< UNIX_TIMESTAMP(DATE_SUB(NOW(),interval 120 hour))"; 
         
            $items = $this->fcc_model->get_transfared_sl_tickets($column_item, $condition_item, $transfer_tickets_limit);
           if (!empty($items)) {
                
                foreach ($items as $item) {
                   echo $item['item_id'];
                   echo"<br/>  ";
                   echo $item['id'];
                         
                    
					$data=$this->ticket_model->get_ticket_data_by_id($item);
					$input_data['item_id']=$item['item_id'];
                    $input_data['newArcFlag']='1';
                    //$input_data['flag']='1';
                    $input_data['service_id']='9';
                    $items = $this->fcc_model->update_transfared_tickets($item['id'], $input_data);
                  if($data['custom_field_3']!="Closed")
                  {
                   
                    $this->load->module('logs/core_log');
                    $input['custom_field_3'] = 'Closed';
                    $input['item_id']=$item['item_id'];
                    $input['transfer_ticket_date_id']=$item['id'];
                    $input['security_id']=1;
                    $input['service_id']='9';
                    $this->load->module('tickets/core/update_tickets');
                    
                    $result_update = $this->update_tickets->_update_ticket($input);
                   
                    $update_date = time();
                    $this->load->module('logs/core_log');
                    $log = array('item_id' => $item['item_id'], 'security_id' => 1, 'item_identifier' => 0, 'log_text' => 'Ticket archived after violating SLA', 'create_date' => $update_date);
                    //$log = array('item_id' => $item['item_id'], 'security_id' => 1, 'item_identifier' => 0, 'log_text' => 'Ticket transfared to Sls-Archive group by admin', 'create_date' => $update_date);
                    $this->core_log->add($log);
                  }
                    
                }
            }

            $last_time = time();
            $excute_time = $last_time - $first_time;
            $data = array(
                'Cron_job_logs_id' => $lastid,
                'output'           => $output,
                'time_of_excution' => $excute_time,
                'created_at'       => now()
            );
            $this->Cron_job_logs->time_excution_file_log($data);
    }

        exit();
    }

}

