<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 *
 */
class Cusetomer360_open_ticket extends Cronjob_Controller {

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

            $CI = & get_instance();
            $CI->config->load('cron_jobs/' . ENVIRONMENT . '/config');
            $limit_open_tickets = $CI->config->item('opend_customert360_tickets');
            $column_item = array('item_id');
            $condition_item = "custom_field_3='In Progress' and group_security='422' and custom_field_18 in('SA-Data only','SA-Data and Voice') and core_log_updated<=UNIX_TIMESTAMP(DATE_SUB(NOW(),interval 1.5 hour))";
            $this->load->module('tickets/tickets');
            $items = $this->tickets->_get_ticket_data($column_item, $condition_item, $limit_open_tickets);

            if (!empty($items)) {
                foreach ($items as $item) {
                    print_r($item);
                    echo"<br/>";
                    $this->load->module('tickets/tickets');
                    $this->load->module('logs/core_log');
                    $input['custom_field_3'] = 'Open';
                    $this->tickets->update_items($item['item_id'], $input);
                    $update_date = time();
                    $input_log = array('item_id' => $item['item_id'], 'item_identifier' => 1, 'status_text' => 'Open', 'create_date' => $update_date);
                    $this->core_log->add($input_log);
                    $input_log = array('item_id' => $item['item_id'], 'item_identifier' => 0, 'log_text' => 'ticket opend by admin successfully', 'create_date' => $update_date);
                    $this->core_log->add($input_log);
                }
            }

            $last_time = time();
            $excute_time = $last_time - $first_time;
            $this->load->model('cron_jobs/Cron_job_logs');
            $data = array(
                'Cron_job_logs_id' => $lastid,
                'output'           => $output,
                'time_of_excution' => $excute_time,
                'created_at'       => now()
            );
            $this->Cron_job_logs->time_excution_file_log($data);
        }

        exit();
    }

}
