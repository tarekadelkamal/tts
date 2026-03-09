<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Core_log extends MY_Controller {


    private $current_date = "";
    private $current_user_id = ""; 

    public function __construct() {
        parent::__construct();
        $this->load->model('core_log_model');
        $this->current_date = time();
        $this->current_user_id = $this->session->access_user_id;
    }

    /** Add to log
     * @param  array 
     * @return Boolean
     */
    public function add($input_fun) {
        if (!empty($input_fun)) {
            if (!isset($input_fun['security_id'])) {
                $input_fun['security_id'] = $this->current_user_id;
            }
            if (!isset($input_fun['create_date'])) {
                $input_fun['create_date'] = $this->current_date;
            }
            $this->core_log_model->add($input_fun);
        } else {
            return FALSE;
        }
    }

    public function add_multiple_log($input_fun) {
       if (!empty($input_fun)) {
            $this->core_log_model->add_multiple_log($input_fun);
        } else {
            return FALSE;
        }
    }

    public function _get_ticket_last_log($ticket_id, $user_id) {
        if ($ticket_id > 0) {
            $res = $this->core_log_model->get_ticket_last_log($ticket_id, $user_id);
            return $res;
        }
        return false;
    }

    public function _get_last_create_date($input_fun) {
        $res = $this->core_log_model->get_last_create_date($input_fun);
        return $res;
    }

    /* get all logs for ticket */

    public function get_all_ticket_logs() {
        $ticket_id = $this->input->get('ticket_id');
        $log_entry = $this->input->get('log_entry');

        if (!empty($ticket_id)) {
//            unset($this->data);

//            $this->data = array();
            if ($log_entry == '1' || !empty($log_entry)) {
                $this->data['log_entry'] = '1';
            }
            $this->data['item_id'] = $ticket_id;
            //change char_set and database collection to latin1
            $this->db->char_set = 'latin1';
            $this->db->dbcollat = 'latin1_swedish_ci';
            $this->db->close();
            $this->db->initialize();
            $this->load->module('tickets/ticktes');
            //get ticket data
           // $columns = array('*');
            //$condition = array('item_id' => $ticket_id);
			$data_ticket['columns'] = '*';
			$data_ticket['item_id'] = $ticket_id;
            $ticket_data = $this->ticktes->_get_ticket_data_by_id($data_ticket);
           // $ticket_data = $ticket_data[0];
            $this->data['ticket_data'] = $ticket_data;
            $this->data['all_comments'] = array();
            $this->data['show_comments'] == 0;

            $this->load->module('groups/groups');
            $all_groups = $this->groups->get_all_groups();
            $this->data['all_groups'] = $all_groups;
            $this->data['create_date'] = $ticket_data->create_date;
            // to get the creator
            $this->load->module('users/users');
            $input['columns'] = '*';
            $input['condition'] = array('user_id' => $ticket_data['creator_security']);
            $user_info = $this->users->get_user($input);
            $user_info = $user_info[0];
            $this->data['user_info'] = $user_info;

            $groupArray = $this->groups->get_user_group_ids($ticket_data->creator_security);

            if ($groupArray != '') {
                $this->data['user_group_names'] = $this->groups->get_user_group_names($groupArray);
            }

            //all logs
            $login_user_groups = $this->groups->get_user_group_ids($this->session->access_user_id);
            $this->config->load('logs/' . ENVIRONMENT . '/config');
            $ssp_group_id = $this->config->item('ssp_group_id');
            if (in_array($ssp_group_id, $login_user_groups)) {
                $this->data['show_comments'] = 1;
                // Get all comments
                $input['columns'] = "au.user_name, aic.user_id, aic.time, aic.`comment`";
                $input['condition'] = "item_id = '" . $ticket_id . "'";
                $this->data['all_comments'] = $this->core_log_model->get_all_comments($input);
            }
            $get_logs_input['condition'] = "";
            $drp_group = $this->input->post('drpGroup');
            if (!empty($drp_group)) {
                $this->data['group_filter'] = $drp_group;
                $users_in_group = $this->groups->_get_group_supporters($drp_group);
                $users_string = "";
                foreach ($users_in_group as $user) {
                    $users_string .= $user['user_id'] . ',';
                }

                $users_string = substr($users_string, 0, -1);
                $get_logs_input['condition'] .= " l.security_id in (" . $users_string . ") and ";
            }
            //get all logs
            $get_logs_input['columns'] = "l.create_date as log_date,l.log_text,l.security_id,l.status_text,l.support_group,l.supporter_text ,l.priority_text,l.sla_text , u.user_name";
            $get_logs_input['condition'] .= " l.item_id ='" . $ticket_id . "' ";
            $this->data['all_logs'] = $all_logs = $this->core_log_model->get_all_logs($get_logs_input);
            $this->data['main_content'] = 'logs/ticket_logs';
//            $this->data['title'] = 'Ticket Logs #' . $ticket_data['item_id'];
            $this->load->view('layouts/create_update', $this->data);
        }
        return FALSE;
    }

    /** Add new log entry
     * @param  array 
     * @return Boolean
     */
    public function add_new_log_entry() {
        $ticket_id = $this->input->post('item_id');
        $log_entry = $this->input->post('log_entry');
        if (!empty($ticket_id)) {
            if (empty($log_entry)) {
                $this->session->set_flashdata('warning', 'Please add some text add log box.');
                redirect('logs/core_log/get_all_ticket_logs?ticket_id=' . $ticket_id . '&log_entry=1');
            } else {
                $log_entry = $log_entry . " --" . $ticket_id . "--";
                //insert into core_log
                $input = array('item_id' => $ticket_id, 'item_identifier' => 0, 'log_text' => $log_entry);
                $this->add($input);
                $this->session->set_flashdata('message', 'The New Log Added Successfully.');
                redirect('logs/core_log/get_all_ticket_logs?ticket_id=' . $ticket_id . '&log_entry=1');
            }
        } else {
            return FALSE;
        }
    }

}
