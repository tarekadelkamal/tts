<?php
/**
*
*
*
*
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 6/4/2018
 * Time: 11:11 AM
 */

class Custom_field_groups_result_model extends CI_Model{

    public function get_groups_security($report)
    {
      return  $this->db->select('*')->from("custom_field_group_results")
            ->where("report_parameter_id",$report)
            ->get()
            ->result();
    }

    public function get_group($report){
        return  $this->db->select('*')->from("report_parameters")
            ->where("id", $report)
            ->get()
            ->result();
    }
    
    public function get_all_group(){
        return $this->db->select("group_name , group_id")->from("aims_groups")->get()->result();
    }
    
    public function add_custom_fields($input_fun) {
        if ($this->db->insert('custom_fields_platforms', $input_fun)) {
         //  echo $this->db->last_query(); die;
            return TRUE;
        }
        return FALSE;
    }

    public function custom_field_update_insert($dat,$field_id, $group,$report_id)
    {
        $this->db->trans_start();
        // update the active column with 0 VALUE
        $this->db->where_in("custom_field_id",$field_id)->where("group_security",$group)->where("report_parameter_id",$report_id)->where("active" , 1);
        $data['active']  = 0 ;
        $data['updated_at']  = time() ;
        $data['updated_by']  = $this->session->access_user_id ;
        $this->db->update("custom_field_group_results",$data);
        // insert all record with active column = 1

        if(!empty($dat)){
            $this->db->insert_batch("custom_field_group_results" , $dat);
        }
        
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



}