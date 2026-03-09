<?php



class Quick_search_model extends CI_Model{
    
    
    
    public function get_all_ticket_not_close($number, $condtion_num){
           
        if($condtion_num  != 'return_id' ){
            $query= $this->db->select("*")
                ->from("aims_items")
                ->where("$condtion_num", $number)
                ->get()
                ->result();
        if(count($query)==0)
        {
          $query= $this->db->select("*")
                ->from("aims_closed_items")
                ->where("$condtion_num", $number)
                ->get()
                ->result();  
        }
       return $query;
        }else{
           $fcc_id = $this->db->select('item_id')
                    ->from("aims_services_items")
                    ->where("$condtion_num", $number)
                    ->get()
                    ->row();
           
           $query= $this->db->select("*")
                ->from("aims_items")
                ->where("item_id", $fcc_id->item_id )
                ->get()
                ->result();
            if(count($query)==0)
        {
          $query= $this->db->select("*")
                ->from("aims_closed_items")
                ->where("item_id", $fcc_id->item_id )
                ->get()
                ->result();  
        }
       return $query;
        }
        
           
    }
    
    public function get_all_ticket_closed($number, $condtion_num){
            return   $this->db->select("*")
                ->from("aims_items_close")
                ->where("$condtion_num", $number)
                ->get()
                ->result();
    }
   
    
}