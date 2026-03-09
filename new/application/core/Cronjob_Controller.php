<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Code here is run before ALL controllers
 */
class Cronjob_Controller extends MX_Controller {

    public function __construct() {
        parent::__construct();
 $this->load->library('session');
        $user_id = $this->session->access_user_id;
        if ( empty($user_id)) {
            $this->session->access_user_id = '1';
        }
     
    }
public function start_time_exec(){
        $this->load->model('cron_jobs/Cron_job_logs');
         $data = array(
        'url' => current_url(),
         'created_at'=> time()
        
);
         $this->Cron_job_logs->time_for_first_run_log($data);
       
    }

}
