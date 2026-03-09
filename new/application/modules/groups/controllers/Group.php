<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Groups controller for the Groups module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Groups\Controllers
 */
class Group extends MY_Controller {
    /*
     * Constructor method 
     */

    public function __construct() {
        parent::__construct();

        // Load the required classes
        $this->load->model('groups_model');
    }

    public function get_user_group_names($group_ids) {

        if (sizeof($group_ids) > 0) {
            $groups = $this->groups_model->get_group_name($group_ids);
            return $groups;
        }

        return false;
    }

    public function get_user_group_ids($user_id) {
        if (!empty($user_id) && $user_id > 0) {
            $group_ids = $this->groups_model->get_user_group_ids($user_id);
            return $group_ids;
        }

        return false;
    }

    public function get_all_groups() {
        $groups = $this->groups_model->get_all_groups();
        return $groups;
    }
    
    public function get_report_groups()
    {
        $array_of_group_ids= $this->groups_model->get_report_group_ids();
        $group_ids = array();
        foreach($array_of_group_ids as $group_id)
        {
           $group_ids[] = $group_id['group_id'];
        }
        $groups = $this->groups_model->get_groups_by_id($group_ids);
        return $groups;
    }

    public function get_group_transfer_statuses($group_id, $transfer_group_id) {
        if ($group_id > 0 && $transfer_group_id > 0) {
            $group_statuses = $this->groups_model->get_group_transfer_statuses($group_id);
            $group_statuses = json_decode($group_statuses->status, true);
            
            if (isset($group_statuses[$transfer_group_id])) {
                return $group_statuses[$transfer_group_id];
            }
        }
        return false;
    }
    
    public function get_group_name_by_id($group_id)
    {
        return $this->groups_model->get_group_name_by_id($group_id);
    }

}
