<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
/**
*
*
*
*
*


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
    
    public function get_all_custom_fields(){
        return $this->db->select('*')
                ->from('custom_fields')
                ->where("active",1)
                ->get()
                ->result();
    }
    public function get_all_field_types(){
        return $this->db->select('*')
                ->from('field_types')
                ->get()
                ->result();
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
	public function get_ticket_quick_search($data_search)
	{
		if ( ! empty ($data_search))
		{
			$group_name = $data_search['other_data']['group_name'];
			$group_id = $data_search['other_data']['group_id'];
			if (in_array('aims_item_group_transfare.transfareDate', $data_search['data_search_columns']))
			{
				$data_search['data_search_columns'] = array_replace($data_search['data_search_columns'], 
				array_fill_keys(array_keys($data_search['data_search_columns'], 'aims_item_group_transfare.transfareDate'), 'MAX(aims_core_log.create_date) `transfareDate`'));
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
			foreach (($data_search['data_search']) as $key => $value) {
                            if(is_array($value)) {
                                $this->db->where_in($key, $value);
                                unset($data_search['data_search'][$key]);
                            }
                        }
            $this->db
                                ->select($data_search['data_search_columns'])
                                ->from('aims_items')
                                ->where($data_search['data_search'])
                                ->where('aims_items.custom_field_3 !=','Closed')
                                //->join('aims_core_log', "aims_items.item_id = aims_core_log.item_id AND aims_core_log.support_group = '$group_name'" , 'left')
                                ->join('aims_users', 'aims_items.creator_security = aims_users.user_id' , 'left')
                                ->join('aims_users  aims_users1', 'aims_items.user_security = aims_users1.user_id' , 'left')
                                ->join('aims_item_group_transfare', "aims_items.item_id  = aims_item_group_transfare.item_id AND aims_item_group_transfare.toGroupId = '$group_id'" , 'left')
                                ->join('aims_services_items', 'aims_items.item_id = aims_services_items.item_id')//
                                 ->join('aims_Pops_Zone', 'aims_items.custom_field_31 = aims_Pops_Zone.universal')
                                ->where('aims_services_items.service_id', '3')//
                                ->group_by('aims_item_group_transfare.item_id')
                                ->order_by('custom_field_19', 'DESC')
                                ;
                        $result = $this->db->get()->result_array();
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

   public function get_report_status($report_id)
    {
        if ( ! empty($report_id))
        {
            $query = $this->db->select('status')
                    ->from('report_parameters')
                    ->where('id', $report_id)
                    ->get();

            return $query->row_array();
        }
    }
    
    public function get_report_parameters($report_id) {
        if (empty($report_id)) {
            return false;
        }

        $res = $this->db->query("SELECT * FROM report_parameters WHERE id= \" $report_id \" ")
            ->row_array();

        return $res;
    }

}