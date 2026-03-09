<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
 
/**
 *
 */

class Ivr_retry extends Cronjob_Controller {

    function __construct() {
        parent::__construct();
		
		$this->load->model('ivr_retry_model');
		
    }

    /*
     * retry on faild tickets from IVR
     * */
    public function index() {
    	
        if ($this->input->is_cli_request())
        {
        	$results = $this->ivr_retry_model->get_failed_ivr_ticket();
                if (! empty($results))
                {
                    foreach($results as $result)
                    {
                    	$this->load->module("ivr");
						$this->ivr->ivr_controller($result['item_id']);
                    	echo $result['item_id']."<br>"; 
						$this->ivr_retry_model->update_aims_services_error_logs($result['id']);
                    }
                }
                else
                {
                    echo  "all tickets already have been created on IVR";
                }
        }
        exit();
    }

}

