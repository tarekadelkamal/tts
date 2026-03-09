<?php  
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Groups controller for the Groups module
 *
 *
 *
 *
 * @author       OSS Dev Team
 * @package  Modules\Groups\Controllers
 */
/*
 *  
*/

class Groups extends MX_Controller {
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

    public function get_all_groups($group_ids = null) {
        $groups = $this->groups_model->get_all_groups($group_ids);
        return $groups;
    }

    public function get_groups_by_id($group_id) {
        $groups = $this->groups_model->get_groups_by_id($group_id);
        return $groups;
    }

    public function get_report_groups() {
        $array_of_group_ids = $this->groups_model->get_report_group_ids();
        $group_ids = array();
        foreach ($array_of_group_ids as $group_id) {
            $group_ids[] = $group_id['group_id'];
        }
        $groups = $this->groups_model->get_groups_by_id($group_ids);
        return $groups;
    }

    public function get_group_transfer_statuses($group_id, $transfer_group_id, $platform = null) {
        if (!empty($group_id) && !empty($transfer_group_id)) {

            $group_statuses = $this->groups_model->get_group_transfer_statuses($group_id, $platform);

           
            if (is_array($group_id)) {
                $transfer_statuses = array();
                $transfer_groups = array();
                //get statues for more than group
                foreach ($group_statuses as $status) {
                    $transfer_group_status = json_decode($status->status, true);
                    $transfer_groups  = array_merge($transfer_groups, array_keys($transfer_group_status));
                    if (isset($transfer_group_status[$transfer_group_id])) {
                        $transfer_group_status = $transfer_group_status[$transfer_group_id];
                        $transfer_statuses = array_merge($transfer_statuses, $transfer_group_status);
                    }
                    
                }
                $res['transfer_statuses'] = array_values(array_unique($transfer_statuses));
                $res['transfer_groups'] = array_values(array_unique($transfer_groups));
                return $res;
            } else {
                $group_statuses = json_decode($group_statuses->status, true);
                return array_values(array_unique($group_statuses[$transfer_group_id]));
            }
        }
        return false;
    }

    public function get_group_name_by_id($group_id) {
        return $this->groups_model->get_group_name_by_id($group_id);
    }

    public function _get_group_supporters($group_id) {
        return $this->groups_model->get_group_supporters($group_id);
    }

    public function if_exist($group_name) {
        if (empty($group_name)) {
            return FALSE;
        }

        $group_id = $this->groups_model->get_group_id($group_name);

        if ($group_id) {
            return $group_id;
        }
        return FALSE;
    }
	
	
	public function get_group_assign_user_status_transfer_statuses($transfer_group_id) {
        if (!empty($transfer_group_id)) {

            $group_statuses = $this->groups_model->get_group_assign_user_status_transfer_statuses($transfer_group_id);
            $transfer_statuses = array();
            $transfer_groups = array();
                //get statues for more than group
			foreach ($group_statuses as $key => $status) {
                $transfer_group_status = json_decode($status->status, true);
                $transfer_groups  = array_merge($transfer_groups, array_keys($transfer_group_status));
                if (isset($transfer_group_status[$transfer_group_id])) {
					$transfer_group_status = $transfer_group_status[$transfer_group_id];
                    $transfer_statuses = array_merge($transfer_statuses, $transfer_group_status);
				}
                    
            }
            $res['transfer_statuses'] = array_values(array_unique($transfer_statuses));
            $res['transfer_groups'] = array_values(array_unique($transfer_groups));
            return $res;
           
        }
        return false;
    }

}





