<?php
class Search_model extends CI_Model{
    
    public function get_all_ticket_not_close($number, $condtion_num){
     


        if($condtion_num  != 'return_id' ){
           
            return  $this->db->select("*")
                ->from("aims_items")
                ->where("$condtion_num", $number)
                ->order_by('item_id' , 'DESC')
                ->get()
                ->result();
        }else{
           $fcc_id = $this->db->select('item_id')
                    ->from("aims_services_items")
                    ->where("$condtion_num", $number)
                    ->get()
                    ->row();
           
           return $this->db->select("*")
                ->from("aims_items")
                ->where("item_id", $fcc_id->item_id )
                ->order_by('item_id' , 'DESC')
                ->get()
                ->result();
        }
     
       
        
           
    }
    

    
    public function get_all_ticket_closed($number, $condtion_num){
            return   $this->db->select("*")
                ->from("aims_items_close")
                ->where("$condtion_num", $number)
                ->get()
                ->result();
    }


    public function Log_search_action_user($data)
    {
        if (!empty($data))
        {
            return $this->db->insert('aims_quick_search_logs', $data);
        }
    }
    
    public function log_search_action_user_result($data)
    { 
        if($data['user_name']  != '' )
        {
            $this->db->where("username", $data['user_name']);
        }
          $res = $this->db->select("*")
                ->from("aims_quick_search_logs")
                ->where("created_at  >=  ", $data['from_date'])
                ->where("created_at  <=  ", $data['to_date'])
                ->get();
                $res->result_object();
            return $res;
        
    }
    
}