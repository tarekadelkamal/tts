<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Search_for_ticket_model extends CI_Model{
    
    
    public function get_ticket($ticket_num, $acount_num){
 
        
        if(empty($acount_num)){
            $condtion = "item_id";
            $condtion_num = $ticket_num;
        }elseif(empty($ticket_num)){
            $condtion = "custom_field_22";
            $condtion_num = $acount_num;
        }
            return $this->db->select('*')
                ->from('aims_items as tick')
                ->where("tick.$condtion", $condtion_num)
                ->where('tick.custom_field_3!=', "Closed")
                ->where_in('tick.custom_field_19', array("ADSL", "VDSL", "FTTH"))
                ->where_in('tick.group_security', array(20, 433))
                ->join('aims_services_items as it_ser', 'tick.item_id = it_ser.item_id', 'left')
                ->join('aims_Pops_Zone as pops', 'tick.custom_field_31 = pops.POPName', 'left')
                ->get()
                ->row();
    
    }
    
}