<?php defined('BASEPATH') OR exit('No direct script access allowed');

/** 
 * Ajax Group statuses controller for the Workflows module
 *
 * @author      OSS Dev Team
 * @package	Modules\Workflows\Controllers\ajax
 */
class Group_statuses extends MY_Controller {
	
    /* 
     * Constructor method 
    */
    public function __construct()
    {
            parent::__construct();
    }

        /**
	 * Using ajax - Get Problems by group Id and platform.
	 *
	 * @param int $group_id.
         * @param str $platform.
	 * @return json
	 */
    public function ajax_get_problems()
    {
        $this->load->model('workflows/group_statuses_model');
        $my_group = $this->input->post('my_group');
        $group_id = $this->input->post('group_id');
        $platform = $this->input->post('platform');
        $problems_res = $this->group_statuses_model->get_problems($my_group, $platform);
        if ($problems_res != FALSE )
        {
            $problems_res = json_decode($problems_res->problem);
            if ($problems_res->$group_id)
            {
                echo json_encode($problems_res->$group_id);
                exit();
            }
        }
        
        // Get all problems for this platform
        $this->load->module('problems/problems');
        $problems = $this->problems->_get_platform_problems($platform);
        echo json_encode($problems);
        exit();
    }

}
