<?php

/* 
 *  
 */


defined('BASEPATH') OR exit('No direct script access allowed');

 class Ivr extends MY_Controller { 
    

     
     public function __construct()
    {
        parent::__construct();
        
        $this->load->model("Ivr_model");
        
        //$this->load->modules('tickets');
        
        // load other controller to call service 
        $this->load->module('integrations/Ivr_ws');
        
        // load ticket_model to add comment
        $this->load->model('tickets/ticket_model');
         // load group_model to add comment
        $this->load->model('groups/Groups_model');
        
    }
    

    
     public function ivr_controller($ticket)
    {
        
        $data =  $this->Ivr_model->get_data($ticket);
        $data[0]['group_security']  = $this->Groups_model->get_group_name_by_id($data[0]['group_security']);
       $data[0]['creator_group']  = $this->Groups_model->get_group_name_by_id($data[0]['creator_group']);

        $result = modules::run('integrations/Ivr_ws/Ivr_request', $data);
       
        // save if success or failer 
        if($result->TTSPushTicketResult == 1 ){
            $service_item = array(
                'service_id' => '8',
                'service_request_id' => time(),
                'item_id' => $ticket,
                'created' => time(),
            );
            
            $this->Ivr_model->insert_service_item($service_item);
            
        }else{
            $error_data = array(
                'service_id' => '8',
                'service_request_id' => time(),
                'item_id' => $ticket,
                'status' => '0',
                'created' => time(),
            );
            
            $this->Ivr_model->insert_error_logs($error_data);
        }
        
        
     }
     
 }
