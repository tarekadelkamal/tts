<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 *
 */


class Archive_automatic_retry extends Cronjob_Controller {

    function __construct() {

        parent::__construct();

        
        $this->load->model('cron_jobs/Cron_job_logs');
        
        $this->load->model('tickets/ticket_model');
    }

    /*
     * Automatic Retry on faild Archiving Tickets
     *  
     * */

    public function index() {
 
       if ($this->input->is_cli_request()) {

             $CI = & get_instance();
             $CI->config->load('cron_jobs/' . ENVIRONMENT . '/config');
             $data['day'] =  strtotime("-1 day", time());
              $limit = $this->config->item('failed_archiving_ticket_limit');
             $data['limit'] = $limit;
             $items = $this->ticket_model->get_failed_tickets_archiving($data);
             
           if (!empty($items)) {
                foreach ($items as $item) {
                    print_r($item);
                    echo"<br/>";
                    $this->load->module('fcc/fcc');
                    $data['condition'] = array("service_id" => '9', "item_id" => $item->item_id, "status" => '0');
                    $data['data'] = array("status" => '1', "modified" => time());
                    $fcc_id = $this->fcc->_update_services_error_logs($data);
                    $item->fcc_id = $item->return_id;
                    $this->fcc->archive_fcc_ticket((array) $item);
                }
            }
       }

        exit();
    }

}
