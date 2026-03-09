<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 *
 */
class Closed_tickets extends Cronjob_Controller {

    function __construct() {

        parent::__construct();

        parent::start_time_exec();
        $this->load->model('cron_jobs/Cron_job_logs');
        $this->load->module('tickets/tickets');
        $this->load->model('tickets/ticket_model');

        $this->load->module('users/users');
    }

    /*
     * create fcc ticket for pops that updated to fcc
     * Close_waiting_for_customer_tickets
     * */

    public function index() {

        if ($this->input->is_cli_request()) {


            $lastid = $this->db->insert_id();
            $first_time = time();

            // Select all tickets not created on FCC related some exchanges.
            $column_item = array('item_id', 'custom_field_68', 'group_security', 'user_security');
            $condition_item = "custom_field_3='waiting for reseller response' AND core_log_updated<=UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 3 day)) AND group_security=33";
            //echo $condition_item;
            // die;
            $this->load->module('tickets/tickets');
            $items = $this->tickets->_get_ticket_data($column_item, $condition_item, '50000');
            // print_r($items); 
            if (!empty($items)) {

                foreach ($items as $item) {
                    print_r($item);
                    $this->load->module('tickets/tickets');
                    $this->load->module('logs/core_log');
                    $input['custom_field_3'] = 'Closed';
                    $input['custom_field_48'] = 'Closed by Admin';
                    $this->tickets->update_items($item['item_id'], $input);
                    $update_date = time();
                    $inputt = array('item_id' => $item['item_id'], 'item_identifier' => 1, 'status_text' => 'Closed', 'create_date' => $update_date);
                    $this->core_log->add($inputt);
                    $inputt = array('item_id' => $item['item_id'], 'item_identifier' => 0, 'log_text' => 'Closed by Admin', 'create_date' => $update_date);
                    $this->core_log->add($inputt);
                    echo $output .= "Ticket no. " . $item['item_id'] . " closed by admin successfully ,";
                    // call bes WS when update status group or problem
                    if ($item['custom_field_68'] == 'BES') {
                        $bes_ticket_data = array('item_id' => $item['item_id'], 'status' => '0', 'attempt' => '0');
                        $this->load->module('bes');
                        $this->load->module('groups/groups');
                        $bes_ticket_data['supporter_group'] = $this->groups->get_group_name_by_id($item['group_security']);
                        $bes_ticket_data['ticket_staus'] = $input['custom_field_3'];
                        $input['columns'] = 'user_name';
                        $input['condition'] = array('user_id' => $item['user_security']);
                        $user_name = $this->users->get_user($input);
                        $bes_ticket_data['manager'] = $user_name['0']->user_name;
                        if ($input_fun['custom_field_62'] == '') {
                            $input_fun['custom_field_62'] = '0';
                        }
                        $bes_ticket_data['sla'] = $input_fun['custom_field_62'];
                        $ManageTicketRq_result = $this->bes->ManageTicketRq($bes_ticket_data);
                    }
                }
            }
            if (empty($output)) {
                $output = 'there is no change';
            }
            $last_time = time();
            $excute_time = $last_time - $first_time;

            $this->load->model('cron_jobs/Cron_job_logs');

            $data = array(
                'Cron_job_logs_id' => $lastid,
                'output' => $output,
                'time_of_excution' => $excute_time,
                'created_at' => now()
            );

            $this->Cron_job_logs->time_excution_file_log($data);
        }
        exit();
    }

}
