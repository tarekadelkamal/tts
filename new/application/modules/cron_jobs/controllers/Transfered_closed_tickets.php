<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 *
 */
class Transfered_closed_tickets extends Cronjob_Controller {

    function __construct() {
        parent::__construct();

        $this->load->model('tickets/ticket_model');
        $this->load->model('Transfered_closed_items_log_model');
    }

    
    public function index() {
      if ($this->input->is_cli_request()) {

        $CI = & get_instance();
        $CI->config->load('cron_jobs/' . ENVIRONMENT . '/config');
        $transfered_closed_tickets_limit = $CI->config->item('transfered_closed_tickets_limit');
      
        $input = array('columns' => '*', 'condition' => array('custom_field_3' => "Closed"));
        $items = $this->ticket_model->select_closed_items($input, $transfered_closed_tickets_limit);
      // print_r($items);
//exit();
        $items = array_map("array_unique", $items);
        $i = 1;
        $this->db->trans_start();
        $array=array();
        foreach ($items as $item) {
            $item_id = $item['item_id'];
//echo $item_id;
echo"<br/>";
            $inserted_item_id = $this->ticket_model->insert_closed_items($item);
            var_dump($inserted_item_id) ;
           // exit();
            echo $i . " - " . "inserted item_id" . $inserted_item_id;
            echo"</br>";
            if ($inserted_item_id) {
                $array[]=$inserted_item_id;
                $data = array(
                'action' => 'inserted item_id'."  ".$inserted_item_id,
                 'created_at' => time()
                    );
                $log=$this->Transfered_closed_items_log_model->add($data);
                $delete_from_aims_items = $this->ticket_model->delete_closed_items_from_main_table($inserted_item_id);
                echo $delete_from_aims_items;
                echo "<br/>";
            } else {
                 $data = array(
                'action' => ' faied inserted item_id'."  ".$item_id,
                 'created_at' => time()
                    );
                $log=$this->Transfered_closed_items_log_model->add($data);
            }

            $i++;
        }
         $action_log=implode(",",$array);
         
        $data = array(
                'action' => 'inserted item_id'."  ".$action_log,
                 'created_at' => time()
                    );
                $log=$this->Transfered_closed_items_log_model->add($data);

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            echo "errrooooooooos"; // generate an error... or use the log_message() function to log your error
        }
    }
    }
    
}
