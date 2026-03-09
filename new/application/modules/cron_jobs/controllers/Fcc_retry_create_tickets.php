<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 *
 */
class Fcc_retry_create_tickets extends Cronjob_Controller {

    function __construct() {
        parent::__construct();
      
            $this->load->module('tickets/tickets');
            $this->load->model('tickets/ticket_model');
            $this->load->model('cron_jobs/Cron_job_logs');
             
    }

    public function index() {
         if ($this->input->is_cli_request()) {
        $time_start = microtime(true); 
        $tickets = $this->tickets->crone_jobs_fcc_retry_report();
                    
            $tickets_res = array();
                        $i=1;

            foreach ($tickets as $ticketinfo) {
                 $columns = "*";
            $condition = "item_id = ".$ticketinfo['item_id'];
            
            $tickets_data = $this->ticket_model->get_ticket_data($columns, $condition);
            foreach($tickets_data as $ticket)
            {
                $new_customer_segment_name = "";
                if (!empty($ticket['customer_segment'])) {
                  $input_new_customer_segment = array('columns' =>array('customer_segment_name'), 'condition'=>array('active' => '1', 'customer_segment_id' => $ticket['customer_segment']));
                  $new_customer_segment_name = $this->ticket_model->get_customer_segment($input_new_customer_segment);
                  if(isset($new_customer_segment_name) && isset($new_customer_segment_name[0]))
                  {
                    $new_customer_segment_name = $new_customer_segment_name[0]['customer_segment_name'];
                  }
                }
                $input = array('item_id' => $ticket['item_id'], 'old_group' => '', 'old_status' => '',
                'custom_field_19' => $ticket['custom_field_19'], 'custom_field_18' => $ticket['custom_field_18'], 'custom_field_8' => $ticket['custom_field_8'],
                'areacode' => $ticket['areacode'], 'custom_field_25' => $ticket['custom_field_25'], 'custom_field_42' => $ticket['custom_field_42'],
                'custom_field_37' => $ticket['custom_field_37'], 'custom_field_50' => $ticket['custom_field_50'], 'group_security' => $ticket['group_security'],
                'custom_field_3' => $ticket['custom_field_3'], 'custom_field_54' => $ticket['custom_field_54'],
                'custom_field_22' => $ticket['custom_field_22'], 
                'customer_segment' => $new_customer_segment_name, 
                'custom_field_2' => $ticket['custom_field_2']
				);
                  //try to create ticket at FCC
                  $this->load->module('tickets/core/integration');
                  $res = $this->integration->_check_fcc_create_or_reopen($input);
                  
                  
                  
                if (!empty($res)) {
                    //update info
                    $this->ticket_model->update_item($ticket['item_id'], $res);
                    $columns = "*";
                    $condition = "item_id = ".$ticket['item_id'];
                    $ticket = $this->ticket_model->get_ticket_data($columns, $condition);
                    $ticket = $ticket[0];
                }

                if (isset($res['custom_field_3']) && ($res['custom_field_3'] == "Pending FCC Not Created - Major Fault" || $res['custom_field_3'] == "Pending FCC Duplicated")) {
                      //major fault error or duplicated error
                      $ticket['success'] = 0;
                      $ticket['msg'] = "Ticket not created (".$res['custom_field_3'].")";
                } elseif (isset($res['custom_field_3']) && $res['custom_field_3'] == "Pending FCC") {
                      //created successfully
                      $ticket['success'] = 1;
                      $ticket['msg'] = "Ticket created at fcc successfully.";
                } else {
                      //ticket failed to created on FCC
                      $ticket['success'] = 0;
                      $ticket['msg'] = "Ticket not created";
                }
                  //list chosen tickets
                  $tickets_res[] = $ticket;
                  print_r( $i." =".$ticket['item_id']);
                  echo "<br/>";
                  $i++;
                  
            }
           // var_dump( $tickets_res);

            } 
               $endtime=now();
               $ex_time=$endtime-$start_time;
               echo $start_time;
               echo 'Total execution time in seconds: ' . (microtime(true) - $time_start);
               

           
               echo"<br/>";

              $ex_time=microtime(true) - $time_start;
               
              $currentURL = current_url();
              $input = array(
             'url'=>$currentURL,
             'created_at'=> now()
                     );
             $cron_job_id=$this->Cron_job_logs->time_for_first_run_log($input);
             if($cron_job_id)
             {
              $data=array(
                'Cron_job_logs_id'=>$cron_job_id,
                'time_of_excution'=>$ex_time,
                'created_at'=>now()
                 );
               $cron_result=$this->Cron_job_logs->time_excution_file_log($data);
               //echo"cronresult".$cron_result;
             }    }
   }
}