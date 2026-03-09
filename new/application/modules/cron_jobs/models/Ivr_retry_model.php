<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */ 


/**
 * Description of Ivr_retry_model
 *
 */
class Ivr_retry_model extends CI_Model
{

    public function __construct()
    {
        $this->load->database();
    }
	
     public function get_failed_ivr_ticket()
    {
        
        $results = $this->db->select('id, item_id')
            ->from('aims_services_error_logs')
            ->where('service_id','8')
			->where('status','0')
            ->get()
            ->result_array();
			
        return $results;
    }
 
	public function update_aims_services_error_logs($id)
    {
    	$this->db->set('status', '1')
            ->where('id', $id)
            ->update('aims_services_error_logs');
    }
    
}
