<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Problems controller for the Problems module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Problems\Controllers\api
 */
class Problems extends MY_Controller {
    /*
     * Constructor method
     */

    public function __construct()
    {
        parent::__construct();

        // Load the required classes
        $this->load->model('problems_model');
    }

   
    /**
	 * Using ajax - Get categories by group.
	 *
	 * @param int $group_id.
	 * @return json
	 */
    public function get_problem_by_platform()
    {
    	$platform = $this->input->post('platform');
	    $results = $this->problems_model->get_problems($platform);
		if ($results)
		{
	        echo json_encode($results);
        }
        exit();
    }
	
}
