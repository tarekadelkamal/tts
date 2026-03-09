<?php

defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * created : Tarek.Kamaleldin
 */


class Ivr_model extends CI_Model {
 
    public function get_data($ticket){
        return $this->db->select('*')
                ->from('aims_items')
                ->where('item_id', $ticket)
                ->get()
                ->result_array();
    }
    
    

    

    
    public function insert_service_item($data){

        $this->db->insert("aims_services_items", $data);
        
    }
    
    public function insert_error_logs($error_data){
        $this->db->insert('aims_services_error_logs', $error_data);
    }
    
    
    
}
