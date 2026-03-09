<?php  defined('BASEPATH') OR exit('No direct script access allowed');


class Assign_user_model extends CI_Model {
	

	private $query_time;
	
	
	public function getQuerytime() 
	{
		return $this->query_time;
	}

	public function setQuerytime($query_time) 
	{
		
		$this->query_time = $query_time;
	}
	public function count_tickets_per_user($user_id){
	  
		$this->db->from('aims_items');
		$this->db->where('user_security', $user_id);
		$this->db->where("custom_field_3 !=","Closed");
		$this->db->where("custom_field_3 !=","Waiting for customer");
		$this->db->where("custom_field_3 !=","call back");
		$num_results = $this->db->count_all_results();
		return $num_results;
	   
		   
	}
	public function get_group_supporters($group_ids) {
		$where = "";
		foreach($group_ids as $key=>$value)
		{
			$i = $key+1;
			$where.= " g.groups like '%{" . $value . "}%' ";
			if(count($group_ids) != $i)
			{
				$where.= " OR ";
			}
		}
		$res = $this->db->select('g.user_id, u.user_name')
                ->from('aims_group_members g')
                ->join('aims_users u', 'g.user_id = u.user_id')
                ->where($where)
                ->order_by('u.user_name', 'ASC')
                ->get()
                ->result_array();
        return $res;
    }
	
	public function assign_user_to_support_pool($ticket_data)
	{
		 
		$data = array("user_security" => "3");
		$this->db->where_in("item_id", $ticket_data['tickets_number']);
		/* $this->db->where_in("group_security", $ticket_data['group']);
		$this->db->where("user_security !=","3");
		$this->db->where("custom_field_3 !=","Closed");
		if(!empty($ticket_data['status'])){
			$this->db->where_in("custom_field_3", $ticket_data['status']);
		} */
		 $this->db->update("aims_items", $data );
		 $effected_tickets = $this->db->affected_rows();
		 $query = $this->db->last_query();
		 $query_id = $this->assign_user_to_support_pool_query_log($query);
		 $this->assign_user_to_support_pool_report_actions( $query_id);
		 
		 return $effected_tickets;
		//die(' query');
	}
	
	public function assign_user_to_support_pool_query_log($query)
	{
		$data = array(
			'query_string' => $query,
			'user_action' => $this->session->access_user_id,
			'created_at' => $this->query_time
			);
		$this->db->insert('query_logs', $data);
		return  $this->db->insert_id();
		
	}
	
	public function assign_user_to_support_pool_report_actions($query_id)
	{
		$data = array(
			'query_log_id' => $query_id,
			'user_action' => $this->session->access_user_id,
			'action' => "Assign All Tickets In Specific Group To Support Pool" ,
			'url' => base_url().'index.php/assign_user/assign_to_support_pool',
			'created_at' => $this->query_time
			);
		$this->db->insert('report_actions', $data);
		 
		
	}
	
	public function count_tickets_assigned_to_user($ticket_data)
	{
		 
		$this->db->from('aims_items');
		$this->db->where("group_security", $ticket_data['group']);
		$this->db->where("user_security !=","3");
		$this->db->where("custom_field_3 !=","Closed");
		if(!empty($ticket_data['status'])){
			$this->db->where("custom_field_3", $ticket_data['status']);
		}
		return $this->db->count_all_results();
		  
	} 
	
	public function get_assigned_tickets_for_group_or_more($ticket_data){
		if(!empty($ticket_data['status'])) $this->db->where_in("custom_field_3", $ticket_data['status']);
		$tickets = $this->db->select("item_id")
		 ->from("aims_items")
		->where_in("group_security", $ticket_data['group'])
		->where("custom_field_3 !=","Closed")
		->where("user_security !=", 3)
		->get()
		->result_array();
		 foreach($tickets as $ticket){
			 $tkt[] = $ticket['item_id'];
		 }
		  $query = $this->db->last_query();
		  $query_id = $this->assign_user_to_support_pool_query_log($query);
		 $this->assign_user_to_support_pool_report_actions( $query_id);
		 return  $tkt;
	}
	
	public function get_users_ids($users_name){
		 
		$result =  $this->db->select("user_id, user_name")
           ->where_in("user_name", $users_name)
           ->from("aims_users")
           ->get()
           ->result_array();
		 $last_query = $this->db->last_query();
		 
		return $result;	
   }
   public function get_count_of_tickets_asigned_per_user($user_ids,$ticket_data){
	  
	/* if($ticket_data['custom_field_7'])
	{
		$this->db->where("custom_field_7 < ",$ticket_data['custom_field_7']);
		unset($ticket_data['custom_field_7']);
	}
	if($ticket_data['follow_up_time'])
	{
		$this->db->where("(DATE(FROM_UNIXTIME(follow_up_time)) <='".date("Y-m-d")."' OR follow_up_time IS NULL)", NULL, FALSE);
		// $this->db->where("DATE(FROM_UNIXTIME(follow_up_time))",date("Y-m-d"));
		unset($ticket_data['follow_up_time']);
	} */
	$this->db->select("count('user_security') as total_tickets,user_security");
	$this->db->from("aims_items");
	/* $this->db->where($ticket_data); */
	$this->db->where("custom_field_3 !=","Closed");
	$this->db->where("custom_field_3 !=","Waiting for customer");
	$this->db->where("custom_field_3 !=","call back");
	$this->db->where_in('user_security', $user_ids);
	$this->db->group_by('user_security');
	$result = $this->db->get()->result_array();
	$last_query = $this->db->last_query();
	$this->add_auto_assign_query_log($last_query);
	return $result;	
}
	public function get_tickets_ids($ticket_data,$limit)
	{
		if($ticket_data['custom_field_7'])
		{
			$this->db->where("custom_field_7 < ",$ticket_data['custom_field_7']);
			unset($ticket_data['custom_field_7']);
		}
		if($ticket_data['follow_up_time'])
		{
			$this->db->where("(DATE(FROM_UNIXTIME(follow_up_time)) <='".date("Y-m-d")."' OR follow_up_time IS NULL)", NULL, FALSE);
			/* $this->db->where("DATE(FROM_UNIXTIME(follow_up_time))",date("Y-m-d")); */
			unset($ticket_data['follow_up_time']);
		}
		$this->db->select('item_id');
		$this->db->from('aims_items');
		//$this->db->from('aims_items IGNORE INDEX(custom_field_7_inx)');
		$this->db->where($ticket_data);
		if(!$ticket_data['custom_field_3'])
		{
			$this->db->where("custom_field_3 !=","Closed");
			$this->db->where("custom_field_3 !=","Waiting for customer");
			$this->db->where("custom_field_3 !=","call back");
		}
		$this->db->where("user_security",3);
		$this->db->order_by('custom_field_7', 'ASC');
		$this->db->limit($limit);
		$result= $this->db->get()->result_array();
		$result = array_map (function($value){
			return $value['item_id'];
		} , $result);
		$last_query = $this->db->last_query();
		$this->add_auto_assign_query_log($last_query);
		return $result;
	}
	
	public function assign_tickets($update_array)
	{
		
		$data = array(
			"user_security" => $update_array['user_security']
		);
		$ticket_ids = $update_array['item_ids'];
		$count_effecte_tickets = count($update_array['item_ids']);
		$old_ticket_no = $update_array['old_ticket_no'];
		
		
		$this->db->where_in("item_id", $ticket_ids);
		$this->db->update("aims_items", $data );
		
		$last_query = $this->db->last_query();
		$this->add_auto_assign_query_log($last_query);
		
		$ticket_ids = implode (",", $ticket_ids);
		$this->add_auto_assign_log($update_array['user_security'],$count_effecte_tickets,$old_ticket_no,$ticket_ids,$update_array['created_at']);
		return true;
	}
   
   public function get_tickets_assigned_to_users($user_ids){
    
		if (empty($user_ids))
        {
            return FALSE;
        }
		
       return $this->db->select("count(item_id) as count ,user_security ,GROUP_CONCAT(item_id  SEPARATOR ',') as tickets")
		->from('aims_items')
		->where_in('user_security',$user_ids)->group_by('user_security')
		->where("custom_field_3 !=","Closed")
		->get()
		->result_array();
         $last_query = $this->db->last_query();
		 $query_id = $this->assign_user_to_support_pool_query_log($last_query);
		$data = array(
			'query_log_id' => $query_id,
			'user_action' => $this->session->access_user_id,
			'action' => "Assigned Back tickets from Users to Support_pool" ,
			'url' => base_url().'index.php/assign_user/assigned_back_tickets_to_support_pool',
			'created_at' => $this->query_time
			);
        $this->report_actions($data);
    }
	
	public function add_auto_assign_log($user_id,$tickets_no,$old_no_tickets,$assigned_tickets,$create_at){
	    
	   
		
		$logs_data = array(
			"userid" 			=> $user_id,
			"assigned_tickets" 	=> $assigned_tickets,
			"old_no_tickets" 	=> $old_no_tickets,
			"tickets_no" 		=> $tickets_no,
			"user_action" 		=> $this->session->access_user_id,
			"create_at" 		=> $create_at
		);
		$this->db->insert("auto_assign_logs", $logs_data );
		
	}
	
	public function assign_ticket_to_support_pool($user_id)
	{
  
		if (empty($user_id))
        {
            return FALSE;
        }
       $res = $this->db->set('user_security',3)
            ->where_in('user_security', $user_id)
			->where("custom_field_3 !=","Closed")
            ->update('aims_items');
         $last_query = $this->db->last_query();
	   
		$query_id = $this->assign_user_to_support_pool_query_log($last_query);
		$data = array(
			'query_log_id' => $query_id,
			'user_action' => $this->session->access_user_id,
			'action' => "Assigned Back tickets from Users to Support_pool" ,
			'url' => base_url().'index.php/assign_user/assigned_back_tickets_to_support_pool',
			'created_at' => $this->query_time
			);
        $this->report_actions($data);
    return  $res;
    }
	
	public function report_actions($data)
	{
		
		$this->db->insert('report_actions', $data);
		 
		
	}
	public function get_tickets_report($columns, $condition) {

        $res['data'] = $this->db->select($columns)
                ->from('aims_items i')
                ->join('aims_users u','u.user_id=i.user_security')
				->join('fcc_error_close_codes cc','cc.close_code_id=i.close_code_id','left')
                ->where($condition)
                ->order_by('custom_field_7', 'ASC')
                ->get()
                ->result_array();
       $res['query']=$this->db->last_query();
       
              return $res;
    }
	public function count_all_tickets_all_user($user_id){
	  
		$this->db->from('aims_items');
		$this->db->where_in('user_security', $user_id);
		$this->db->where("(custom_field_3 !='call back' OR custom_field_3 !='Waiting for customer')");
		$num_results = $this->db->count_all_results();
		return $num_results;
	   
		   
	}
	public function get_all_tickets($data_input){
		$custom_field_3 = array('Closed','Waiting for customer','call back');
			$result = $this->db->select('item_id')
	                ->from('aims_items')
	            	->where_in('user_security', $data_input)
			        ->where_not_in('custom_field_3', $custom_field_3)
	                ->get()
	                ->result_array();
					//echo $this->db->last_query();die("oo");
					return $result;
	}
	public function assign_tickets_users($data_input){
		 $user_action = $this->session->access_user_id;
		$data = array(
	        "user_security" => $data_input['user_id']
				);
		$this->db->where_in("item_id", $data_input['item_id']);
				$this->db->update("aims_items", $data );
				$last_query = $this->db->last_query();
				$this->add_auto_assign_query_log($last_query);
				
				foreach ($data_input['item_id'] as $ticket) {
					
				$insert[] = array(
                      "item_id" => $ticket,
                      "security_id" => $user_action,
                      "create_date" => time(),
                      "supporter_text" => $data_input['user_name']
                     );
				}
				$this->db->insert_batch('aims_core_log',$insert);
				$last_query = $this->db->last_query();
				$this->add_auto_assign_query_log($last_query);
				if($this->db->affected_rows()){
				   return true;
				}
				else
				{
					return null; 
				}
	}
	public function count_tickets_user($user_id)
	{
		$custom_field_3 = array('Closed','Waiting for customer','call back');
		$res = $this->db->select('COUNT(item_id) AS `numrows` , user_security')
		->from('aims_items')
		->where_in('user_security', $user_id)
		->where_not_in('custom_field_3', $custom_field_3)
		->group_by('user_security')
        ->get()
        ->result_array();

		//echo $this->db->last_query();die("oo");
		return $res;
	}
	public function add_auto_assign_query_log($query){
		    
		   
			
			$logs_data = array(
				"query_string" 		=> $query,
				"user_action" 		=> $this->session->access_user_id,
				"created_at" 		=> $this->query_time
			);
			$this->db->insert("query_logs", $logs_data );
	}

	public function check_tickets_ids($ticketIds,$groups_ids)
	{
		$this->db->select('item_id');
		$this->db->from('aims_items');
		$this->db->where_in("group_security", $groups_ids);
		$this->db->where_in("item_id", $ticketIds);
		$this->db->where("custom_field_3 !=","Closed");
		$result= $this->db->get()->result_array();
		$result = array_map (function($value){
			return $value['item_id'];
		} , $result);
		$last_query = $this->db->last_query();
		$this->add_auto_assign_query_log($last_query);
		return $result;
	}

}