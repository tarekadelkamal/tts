<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
 
/**
 *
 */

class Update_aims_items_with_transferdate extends Cronjob_Controller {

    function __construct() {
        parent::__construct();
		
		$this->load->model('cronjobs_model');
		$this->config->load('cron_jobs/' . ENVIRONMENT . '/config');
		$this->load->model('debug/debug_model');
		
    }

    /*
     * 
     * */
    public function index() {
		$bechmark_users = $this->debug_model->get_benchmark_users();
		foreach ($bechmark_users as $bechmark_user)
		{
			$bechmark_user_id[] =$bechmark_user['user_id'];
		}
       if ($this->input->is_cli_request() OR in_array($_SESSION['access_user_id'], $bechmark_user_id))
        {
        	$limit = $this->config->item('limit_ticket');
			$start_time = time();
			$output = '';
        	$tickets = $this->cronjobs_model->get_tickets_transfer_null($limit);
			
			
                if (! empty($tickets))
                {
                	foreach ($tickets as $ticket) {
				$tickets_update[] = $ticket['item_id'];
					}
                	$transferdate_by_tickets = $this->cronjobs_model->get_tickets_transferdate($tickets_update);
					if(! empty($transferdate_by_tickets))
					{
	                	$results = $this->cronjobs_model->update_batch_item($transferdate_by_tickets, 'item_id');
						$output = "tickets updated successfuly".serialize($transferdate_by_tickets);
					}
					else{
						$output = "there is no transfer date to update";
					}
                }
                
				if (empty($output)) {
                $output = 'there is no change';
            }
            $endtime=time();
               $ex_time=$endtime-$start_time;
               echo $output."===";
               echo 'Total execution time in seconds: ' . (microtime(true) - $time_start);
               echo"<br/>";

              $ex_time=microtime(true) - $time_start;
               
              $currentURL = current_url();
              $input = array(
             'url'=>$currentURL,
             'created_at'=> time()
                     );
					 $this->load->model('cron_jobs/Cron_job_logs');
             $cron_job_id=$this->Cron_job_logs->time_for_first_run_log($input);
             if($cron_job_id)
             {
              $data=array(
                'Cron_job_logs_id'=>$cron_job_id,
                'time_of_excution'=>$ex_time,
                'output' => $output,
                'created_at'=>time()
                 );
               $cron_result=$this->Cron_job_logs->time_excution_file_log($data);
             } 
        }
        exit();
    }

}

