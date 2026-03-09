<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */ 


/**
 * 
 *
 */
class Cronjobs_model extends CI_Model
{

    public function __construct()
    {
        $this->load->database();
    }
	
 
	public function update_batch_item($flag_tickets, $condition) {
        $this->db->update_batch('aims_items', $flag_tickets, $condition);
        if ($this->db->affected_rows() > 0) {
            return TRUE;
        }
        return FALSE;
    }
	
    public function get_tickets_transfer_null($limit)
    {
        
        $results = $this->db->select('item_id')
            ->from('aims_items')
			->where('custom_field_3 <>', 'Closed')
			->where('custom_field_7 IS NULL')
			->limit($limit)
            ->get()
            ->result_array();
		//echo	$this->db->last_query();//die("pp");
        return $results;
    }

public function get_tickets_transferdate($tickets)
    {
        
        $results = $this->db->select('item_id, MAX( transfareDate ) AS custom_field_7 ')
            ->from('aims_item_group_transfare')
			->where_in('item_id', $tickets)
			->group_by('item_id')
            ->get()
            ->result_array();
		//echo	$this->db->last_query();//die("pp");
        return $results;
    }
}
