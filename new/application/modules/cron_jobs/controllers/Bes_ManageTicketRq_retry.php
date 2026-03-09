<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * 
 */
class Bes_ManageTicketRq_retry extends Cronjob_Controller {

    function __construct() {
        parent::__construct();
                parent::start_time_exec();
        $this->load->model('Bes_ManageTicketRq_retry_model');
         $this->load->model('cron_jobs/Cron_job_logs');
    }

    /*
     * retry to send info to bes in update
     * */
    public function bes_ManageTicketRq_retry() {
        if ($this->input->is_cli_request())
       {
            $lastid = $this->db->insert_id();
          
        
       
          $first_time= time();
            $tickets = $this->Bes_ManageTicketRq_retry_model->get_failure_ticket();
            
            if (! empty($tickets))
            {
                 $this->load->module('integrations/bes_ws');
				 $this->load->module('bes');
					
					$i = 1;
                    foreach($tickets as $ticket)
                    {
                        // Call function create FCC ticket to create ticket on FCC
                        $this->load->module('tickets');
                         
						$bes_ticket_data['item_id'] = $ticket['item_id'];
						$bes_ticket_data['bes_status'] = $ticket['status'];
						$bes_ticket_data['attempt'] = $ticket['attempt'];
						$bes_ticket_data['type'] = 'cron_job';
						$bes_ticket_data['RequestId'] = time() + $i;
						$ManageTicketRq_result = $this->bes->ManageTicketRq($bes_ticket_data);
						echo $output .= "Ticket No.".$ticket['item_id']." retried successfuly ,";
						$i++;
                    }
                
            } else {
              echo $output= 'there is no failure tickets to rerty or exceed 6 time retry';
                
            }
            
           
           
           $last_time= time();
           $excute_time=$last_time-$first_time;
           
            $this->load->model('cron_jobs/Cron_job_logs');
            
         $data = array(
        'Cron_job_logs_id' => $lastid,
             'output'=>$output,
             'time_of_excution'=>$excute_time,
             'created_at'=> now()
             
        
);
 
         $this->Cron_job_logs->time_excution_file_log($data);
        }
        exit();
    }

}

