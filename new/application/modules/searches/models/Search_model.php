<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** 

 * Dashboard model
 *
 * @author		Ticketing
 * @author		OSS Dev Team
 * @package		TTS-TE\application\Modules\Searches\Models
 *
 */
class Search_model extends MY_Model
{

    
     public function all_validations(){
      return  $this->db->select('*')
                ->from('validation_type')
                ->get()
                ->result();
    }
     public function all_validations_names(){
      return  $this->db->select('*')
                ->from('validation_type')
                ->get()
                ->result_array();
    }
    
    public function get_all_custom_fields(){
        return $this->db->select('*')
                ->from('custom_fields')
                ->where("active",1)
                ->get()
                ->result();
    }
    public function get_all_custom(){
        
          return $this->db->select('*')
                ->from('aims_custom_fields')
                
                ->get()
                ->result();
    }
    public function  check_if_exist_filed($platform,$field,$group_id){
     
             $result=   $this->db->select('*')->from('custom_fields_platforms')
                ->where(
                        array('platform_id'=>$platform,
                            'custom_field_id'=>$field ,'group_id'=>$group_id)
                        )->get();
             if($result->num_rows()){
              $this->db->where( array('platform_id'=>$platform,
                            'custom_field_id'=>$field ,'group_id'=>$group_id));
                        $this->db->update('custom_fields_platforms',array('active'=>0));           
             }
               
        
             
                
    }
    public function  retrieve_all_custom($group_id,$platform_id){
     $platform='';
        foreach ($platform_id as $value) {
           $platform .='platform_id='.$value.' or ';
        }
       $platform=rtrim($platform,' or '); 

        $result= $this->db->select('*')->from('custom_fields_platforms')
                ->where('group_id',$group_id)
                 ->where("($platform)")
                 
                          ->get()  ->result_array();
 return $result;
                
         
         
    }

    /** 
	 * 
	 * @param 
	 * @return 
	 */
	public function get_ticket_search($data_search)
	{
            if ( ! empty ($data_search))
            {
                $result = $this->db
                    ->select("FROM_UNIXTIME(tt.created_at) AS date, au.user_name, tt.area_code, tt.dsl_phone,  tt.complain_no")
                    ->from('TE_tickets AS tt ')
                    ->where('tt.area_code', $data_search['area_code'])
                    ->where('tt.dsl_phone', $data_search['dsl_phone'])
                    ->join('aims_users AS au', 'au.user_id = tt.created_by', 'left')
                    ->get()
                    ->result_array();
 
                return $result;
            }			
	}
        
        /** 
	 * 
	 * @param 
	 * @return 
	 */
	public function get_ticket_quick_search($limit=50, $offset=0,$data_search)
	{
		if ( ! empty ($data_search))
		{
			$group_name = $data_search['other_data']['group_name'];
			$group_id = $data_search['other_data']['group_id'];
			if (in_array('aims_items.custom_field_7', $data_search['data_search_columns']))
			{

				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_7'), 'aims_items.custom_field_7'));
				
				
			}
			if (in_array('aims_items.creator_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.creator_security'), 'aims_users.user_name creator_security'));
			}
			if (in_array('aims_items.user_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.user_security'), 'aims_users1.user_name user_security'));
			} 
             if(in_array('aims_items.custom_field_67', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_67'), 'aims_services_items.return_id FCC_ID'));
                        }
			 if(in_array('aims_items.customer_segment', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.customer_segment'), 'customer_segment.customer_segment_name customer_segment'));
                        }
						
						 if(in_array('aims_item_group_transfare.toGroupId', $data_search['data_search_columns'])){
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_item_group_transfare.toGroupId'), "count(`aims_item_group_transfare`.`toGroupId`) 'Group Count'"));
			}
            $start = 0 ; 
            if($offset > 0) $start = ($offset - 1) * $limit;
			$query = $this->db
					->select($data_search['data_search_columns'])
					->from('aims_items')
					->where($data_search['data_search'])
					->where('aims_items.custom_field_3 !=','Closed')
					//->join('aims_core_log', "aims_items.item_id = aims_core_log.item_id AND aims_core_log.support_group = '$group_name'" , 'left')
					->join('aims_users', 'aims_items.creator_security = aims_users.user_id' , 'left')
					->join('aims_users  aims_users1', 'aims_items.user_security = aims_users1.user_id' , 'left')
					->join('aims_item_group_transfare', "aims_items.item_id	 = aims_item_group_transfare.item_id AND aims_item_group_transfare.toGroupId = '$group_id'" , 'left')
                    //->join('aims_services_items', "aims_items.item_id  =  aims_services_items.item_id  and aims_services_items.service_id = 3", 'left')
					->join('customer_segment', 'aims_items.customer_segment = customer_segment.customer_segment_id' , 'left')
					->group_by('aims_item_group_transfare.item_id');
					if($group_id == 4){
						$query->order_by('aims_items.custom_field_19', 'ASC');
					}else{
						$query->order_by('custom_field_7', 'ASC');
					}
                   $result =$query ->limit($limit, $start)
					->get() 
					->result_array();
                         $r = $this->db->last_query();
       
   $this->session->set_userdata('last_query',$r);
	  		return $result;
		}			
	}

    public function get_ticket_quick_search_total($data_search)
	{
		if ( ! empty ($data_search))
		{
			$group_name = $data_search['other_data']['group_name'];
			$group_id = $data_search['other_data']['group_id'];
			if (in_array('aims_items.custom_field_7', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_7'), 'aims_items.custom_field_7 `transfareDate`'));
			}
			if (in_array('aims_items.creator_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.creator_security'), 'aims_users.user_name creator_security'));
			}
			if (in_array('aims_items.user_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.user_security'), 'aims_users1.user_name user_security'));
			} 
             if(in_array('aims_items.custom_field_67', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_67'), 'aims_services_items.return_id FCC_ID'));
                        }
			 if(in_array('aims_items.customer_segment', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.customer_segment'), 'customer_segment.customer_segment_name customer_segment'));
                        }
						
						 if(in_array('aims_item_group_transfare.toGroupId', $data_search['data_search_columns'])){
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_item_group_transfare.toGroupId'), "count(`aims_item_group_transfare`.`toGroupId`) 'Group Count'"));
			}
            $start = 0 ; 
            if($offset > 0) $start = ($offset - 1) * $limit;
			$query = $this->db
					->select($data_search['data_search_columns'])
					->from('aims_items')
					->where($data_search['data_search'])
					->where('aims_items.custom_field_3 !=','Closed')
					//->join('aims_core_log', "aims_items.item_id = aims_core_log.item_id AND aims_core_log.support_group = '$group_name'" , 'left')
					->join('aims_users', 'aims_items.creator_security = aims_users.user_id' , 'left')
					->join('aims_users  aims_users1', 'aims_items.user_security = aims_users1.user_id' , 'left')
					->join('aims_item_group_transfare', "aims_items.item_id	 = aims_item_group_transfare.item_id AND aims_item_group_transfare.toGroupId = '$group_id'" , 'left')
                    //->join('aims_services_items', "aims_items.item_id  =  aims_services_items.item_id  and aims_services_items.service_id = 3", 'left')
					->join('customer_segment', 'aims_items.customer_segment = customer_segment.customer_segment_id' , 'left')
					->group_by('aims_item_group_transfare.item_id');
					if($group_id == 4){
						$query->order_by('aims_items.custom_field_19', 'ASC');
					}
					else{
						$query->order_by('custom_field_7', 'ASC');
					}
					$result =$query->limit($limit, $start)
					->get();
					return $result->num_rows();
		}			
	}

	public function get_ticket_quick_search_for_noc($limit=50, $offset=0,$data_search)
	{
		if ( ! empty ($data_search))
		{
			$group_name = $data_search['other_data']['group_name'];
			$group_id = $data_search['other_data']['group_id'];
			if (in_array('aims_items.custom_field_7', $data_search['data_search_columns']))
			{

				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_7'), 'aims_items.custom_field_7'));
				
				
			}
			if (in_array('aims_items.creator_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.creator_security'), 'aims_users.user_name creator_security'));
			}
			if (in_array('aims_items.user_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.user_security'), 'aims_users1.user_name user_security'));
			} 
             if(in_array('aims_items.custom_field_67', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_67'), 'aims_services_items.return_id FCC_ID'));
                        }
			 if(in_array('aims_items.customer_segment', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.customer_segment'), 'customer_segment.customer_segment_name customer_segment'));
                        }
						
						 if(in_array('aims_item_group_transfare.toGroupId', $data_search['data_search_columns'])){
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_item_group_transfare.toGroupId'), "count(`aims_item_group_transfare`.`toGroupId`) 'Group Count'"));
			}
			foreach($data_search['data_search_columns'] as $key => $value)
			{
				if($value == "aims_core_log.log_supporter_sequence")
				{
					$data_search['data_search_columns'][$key] = "count(`aims_item_group_transfare`.`toGroupid`)";
				}
			}
			
            $start = 0 ; 
            if($offset > 0) $start = ($offset - 1) * $limit;
			$query = $this->db
					->select($data_search['data_search_columns'])
					->from('aims_items')
					->where($data_search['data_search'])
					->where('aims_items.custom_field_3 !=','Closed') 
					->join('aims_core_log', "aims_items.item_id = aims_core_log.item_id AND aims_core_log.support_group = '$group_name'" , 'left')
					->join('aims_users', 'aims_items.creator_security = aims_users.user_id' , 'left')
					->join('aims_users  aims_users1', 'aims_items.user_security = aims_users1.user_id' , 'left')
					->join('aims_item_group_transfare', "aims_items.item_id	 = aims_item_group_transfare.item_id AND aims_item_group_transfare.toGroupId = '$group_id'" , 'left')
                    //->join('aims_services_items', "aims_items.item_id  =  aims_services_items.item_id  and aims_services_items.service_id = 3", 'left')
					->join('customer_segment', 'aims_items.customer_segment = customer_segment.customer_segment_id' , 'left')
					->group_by('aims_item_group_transfare.item_id');
					
					if($group_id == 4){
						$query->order_by('aims_items.custom_field_19', 'ASC');
					}else{
						$query->order_by('custom_field_7', 'ASC');
					}
                   $result =$query ->limit($limit, $start)
					->get() 
					->result_array();
                         $r = $this->db->last_query();
						 
						 
						/* foreach($result as $key => $data )
						 {
							foreach($dataas $ky => $val)
							{
								echo $val . " <br />";
							}
						 }
						  
						echo "<pre>";
							//print_r($result);
						echo "</pre>";
						die;*/
				//$this->session->set_userdata('last_query',$r);
	  		return $result;
		}			
	}
	
	
	public function get_ticket_quick_search_total_for_noc($data_search)
	{
		if ( ! empty ($data_search))
		{
			$group_name = $data_search['other_data']['group_name'];
			$group_id = $data_search['other_data']['group_id'];
			if (in_array('aims_items.custom_field_7', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_7'), 'aims_items.custom_field_7 `transfareDate`'));
			}
			if (in_array('aims_items.creator_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.creator_security'), 'aims_users.user_name creator_security'));
			}
			if (in_array('aims_items.user_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.user_security'), 'aims_users1.user_name user_security'));
			} 
             if(in_array('aims_items.custom_field_67', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_67'), 'aims_services_items.return_id FCC_ID'));
                        }
			 if(in_array('aims_items.customer_segment', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.customer_segment'), 'customer_segment.customer_segment_name customer_segment'));
                        }
						
						 if(in_array('aims_item_group_transfare.toGroupId', $data_search['data_search_columns'])){
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_item_group_transfare.toGroupId'), "count(`aims_item_group_transfare`.`toGroupId`) 'Group Count'"));
			}
            $start = 0 ; 
            if($offset > 0) $start = ($offset - 1) * $limit;
			$query = $this->db
					->select($data_search['data_search_columns'])
					->from('aims_items')
					->where($data_search['data_search'])
					->where('aims_items.custom_field_3 !=','Closed')
					->join('aims_core_log', "aims_items.item_id = aims_core_log.item_id AND aims_core_log.support_group = '$group_name'" , 'left')
					->join('aims_users', 'aims_items.creator_security = aims_users.user_id' , 'left')
					->join('aims_users  aims_users1', 'aims_items.user_security = aims_users1.user_id' , 'left')
					->join('aims_item_group_transfare', "aims_items.item_id	 = aims_item_group_transfare.item_id AND aims_item_group_transfare.toGroupId = '$group_id'" , 'left')
                    //->join('aims_services_items', "aims_items.item_id  =  aims_services_items.item_id  and aims_services_items.service_id = 3", 'left')
					->join('customer_segment', 'aims_items.customer_segment = customer_segment.customer_segment_id' , 'left')
					->group_by('aims_item_group_transfare.item_id');
					if($group_id == 4){
						$query->order_by('aims_items.custom_field_19', 'ASC');
					}
					else{
						$query->order_by('custom_field_7', 'ASC');
					}
					$result =$query->limit($limit, $start)
					->get();
					return $result->num_rows();
		}			
	}
	
	
	public function get_ticket_quick_search_all_records($data_search)
	{
		if ( ! empty ($data_search))
		{
			$group_name = $data_search['other_data']['group_name'];
			$group_id = $data_search['other_data']['group_id'];
			if (in_array('aims_items.custom_field_7', $data_search['data_search_columns']))
			{

				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_7'), 'aims_items.custom_field_7'));
				
				
			}
			if (in_array('aims_items.creator_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.creator_security'), 'aims_users.user_name creator_security'));
			}
			if (in_array('aims_items.user_security', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.user_security'), 'aims_users1.user_name user_security'));
			} 
             if(in_array('aims_items.custom_field_67', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.custom_field_67'), 'aims_services_items.return_id FCC_ID'));
                        }
			 if(in_array('aims_items.customer_segment', $data_search['data_search_columns'])){
                            $data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
                            array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_items.customer_segment'), 'customer_segment.customer_segment_name customer_segment'));
                        }
						
						 if(in_array('aims_item_group_transfare.toGroupId', $data_search['data_search_columns'])){
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_item_group_transfare.toGroupId'), "count(`aims_item_group_transfare`.`toGroupId`) 'Group Count'"));
			}
           
			$query = $this->db
					->select($data_search['data_search_columns'])
					->from('aims_items')
					->where($data_search['data_search'])
					->where('aims_items.custom_field_3 !=','Closed')
					//->join('aims_core_log', "aims_items.item_id = aims_core_log.item_id AND aims_core_log.support_group = '$group_name'" , 'left')
					->join('aims_users', 'aims_items.creator_security = aims_users.user_id' , 'left')
					->join('aims_users  aims_users1', 'aims_items.user_security = aims_users1.user_id' , 'left')
					->join('aims_item_group_transfare', "aims_items.item_id	 = aims_item_group_transfare.item_id AND aims_item_group_transfare.toGroupId = '$group_id'" , 'left')
                    //->join('aims_services_items', "aims_items.item_id  =  aims_services_items.item_id  and aims_services_items.service_id = 3", 'left')
					->join('customer_segment', 'aims_items.customer_segment = customer_segment.customer_segment_id' , 'left')
					->group_by('aims_item_group_transfare.item_id');
					
					if($group_id == 4){
						$query->order_by('aims_items.custom_field_19', 'ASC');
					}else{
						$query->order_by('custom_field_7', 'ASC');
					}
					$result =$query->get() 
					->result_array();
       
	  		return $result;
		}			
	}
        

    public function get_report($group_id,$report_id){

        return  $this->db->select("*")
            ->from("report_parameters")
            ->where("group_id", $group_id )
            ->where("id", $report_id )
            ->get()
            ->row();

    }
    
   
    public function get_groups($report_id){
        return $this->db->select("*")->from("custom_field_group_results")->where("report_parameter_id",$report_id)->get()->result();
    }
    
    public function update($data,$group_id,$report_id){
	    $this->db->where("group_id",$group_id);
            $this->db->where("id",$report_id);
	    $this->db->update("report_parameters",$data);

    }

    public function add_new_record($data,$modules_rules,$group_id){
	  
            
            ///////////
            
               $this->db->trans_start();
                
                    $this->db->insert("report_parameters",$data);
                        
                    $this->db->insert('modules_rules',$modules_rules);
                    $insertId = $this->db->insert_id();

                     // add on permission table
                    $dat['group_id'] = $group_id ;
                    $dat['module_rule_id'] = $insertId;
                    $dat['active'] = 1 ;
                    $dat['created_at'] = time() ;
                    $this->db->insert("permissions",$dat);

                if ($this->db->trans_status() === FALSE)
                {
                    # Something went wrong.
                    $this->db->trans_rollback();
                    return FALSE;
                }
                else
                {
                    # Everything is Perfect.
                    # Committing data to the database.
                    $this->db->trans_commit();
                    return TRUE;
                }

                $this->db->trans_complete();
            ///////////
            
    }

    public function all_reports(){
        return  $this->db->select("*")
            ->from("report_parameters")
            ->get()
            ->result();
    }
    
    // select  the group of report 
    public function group_of_report($report){
        return  $this->db->select("*")
            ->from("report_parameters")
            ->where('id',$report)
            ->get()
            ->row();
    }
    
     public function all_groups(){

      return  $this->db->select("*")
                ->from("aims_groups")
                ->get()
                ->result();
    }
    
  
    public function custom_field_groups($report){
        return  $this->db->select("*")
            ->from("custom_fields_groups")
                ->where('report_parameter_id', $report)
             ->where("active",1)
            ->get()
            ->result();
    }

    public function custom_field_update_insert($dat,$group_id)
    {
       
        $this->db->trans_start();
        // update the active column with 0 VALUE
        $this->db->where("group_id",$group_id)->where("active" , 1);
        $data['active']  = 0 ;
        $data['updated_at']  = time() ;
        $data['updated_by']  = $this->session->access_user_id ;
        
        $this->db->update("custom_fields_groups",$data );
        // insert all record with active column = 1
 
       // if(!empty($dat)){
            $this->db->insert_batch("custom_fields_groups" , $dat );
            
        //}
        
        if ($this->db->trans_status() === FALSE)
        {
            # Something went wrong.
            $this->db->trans_rollback();
            return FALSE;
        }
        else
        {
            # Everything is Perfect.
            # Committing data to the database.
            $this->db->trans_commit();
            return TRUE;
        }

        $this->db->trans_complete();
    }

     public function get_report_parameters($report_id) {
        if (empty($report_id)) {
            return false;
        }

        $res = $this->db->query("SELECT * FROM report_parameters WHERE id= \" $report_id \" ")
            ->row_array();

        return $res;
    }
	
	 public function  custom_report($from, $to){
      
       $res = $this->db->query("select cl.status_text, cl.id , cl.item_id, cl.log_status_sequence,

                        `aims_items`.`custom_field_22`,
                            `aims_users`.`user_name`,
                            `aims_items`.`item_title`,
                            `aims_items`.`areacode`,
                            `aims_items`.`custom_field_25`,
                            `aims_items`.`custom_field_10`,
                            `aims_item_group_transfare`.`transfareDate`,
                            `aims_item_group_transfare`.`item_id`,
                            `aims_items`.`custom_field_35`,
                            `aims_items`.`custom_field_31`,
                            `aims_items`.`custom_field_3`,
                            `aims_items`.`custom_field_3`,
                            `aims_items`.`custom_field_19`,
                            `aims_items`.`custom_field_37`,
                            `aims_items`.`custom_field_38`,
                            `aims_items`.`custom_field_39`,
                            `aims_items`.`custom_field_40`,
                            `aims_items`.`custom_field_18`,
                            `aims_items`.`item_id`,
                            `aims_items`.`custom_field_2`,
                            `aims_items`.`create_date`,
                            `aims_items`.`core_log_updated`,
                            `aims_items`.`custom_field_64`

                        from aims_core_log cl
                        RIGHT JOIN `aims_item_group_transfare` ON `aims_item_group_transfare`.`item_id` = `cl`.`item_id`
                      
                        LEFT JOIN           `aims_items` on `aims_item_group_transfare`.`item_id`  = `aims_items`.`item_id`
                          LEFT JOIN   `aims_users`  on `aims_items`.`user_security` = `aims_users`.`user_id`
                        join (SELECT id as group_id, item_id, log_status_sequence from aims_core_log where support_group = 'Installation - Operations' )a
                        where 
                        `transfareDate` between '$from' and '$to'
                            AND `fromGroupId` = 20 
                            AND `toGroupId` = 39

                        and cl.item_id = a.item_id and cl.id < a.group_id
                        and a.log_status_sequence = cl.log_status_sequence
                        and  cl.status_text = 'Pending FCC'
                        GROUP BY            `aims_item_group_transfare`.`item_id`


                        ")
            ->result();
       return $res;

    }

}