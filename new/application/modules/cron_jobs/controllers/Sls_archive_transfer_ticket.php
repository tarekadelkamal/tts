<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 *
 */
class Sls_archive_transfer_tickets extends Cronjob_Controller {

    function __construct() {

        parent::__construct();

        parent::start_time_exec();
        $this->load->model('cron_jobs/Cron_job_logs');
        $this->load->module('tickets/tickets');
        $this->load->model('tickets/ticket_model');
        $this->load->module('logs/core_log');
        $this->load->module('users/users');
        $this->load->model('fcc/fcc_model');
    }

    /*
     * create fcc ticket for pops that updated to fcc
     * Close_waiting_for_customer_tickets
     * */

    public function index() {


        if ($this->input->is_cli_request()) {

            $CI = & get_instance();
            $CI->config->load('cron_jobs/' . ENVIRONMENT . '/config');
            $this->load->model('cron_jobs/fcc_model');
            $transfer_tickets_limit = $CI->config->item('transfer_tickets_limit');
            $column_item = array('item_id');
            $condition_item = "flag='0' and created_at< UNIX_TIMESTAMP(DATE_SUB(NOW(),interval 24 hour))";
            $items = $this->fcc_model->get_transfared_tickets_date($column_item, $condition_item, $transfer_tickets_limit);

            $this->load->module('tickets/tickets');
            if (!empty($items)) {
                foreach ($items as $item) {
                    print_r($item);
                    echo"<br/>";

                    $this->load->module('tickets/tickets');
                    $this->load->module('logs/core_log');
                    $input['custom_field_3'] = 'In Progress';
                    $input['group_security'] = 442;
                    $this->tickets->update_items($item['item_id'], $input);
                    $input_data['flag'] = '1';
                    $input_data['updated_at'] = time();
                    $items = $this->fcc_model->update_transfared_tickets($item['item_id'], $input_data);
                    //die($items);
                    $update_date = time();
                    $log = array('item_id' => $item['item_id'], 'security_id' => 1, 'item_identifier' => 3, 'Support_group' => 'SLS-Archive', 'create_date' => $update_date);
                    $this->core_log->add($log);
                    $log = array('item_id' => $item['item_id'], 'security_id' => 1, 'item_identifier' => 1, 'status_text' => 'In Progress', 'create_date' => $update_date);
                    $this->core_log->add($log);
                    $log = array('item_id' => $item['item_id'], 'security_id' => 1, 'item_identifier' => 0, 'log_text' => 'Ticket transfared to Sls-Archive group by admin', 'create_date' => $update_date);

                    $this->core_log->add($log);
                }
            }

            $last_time = time();
            $excute_time = $last_time - $first_time;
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
