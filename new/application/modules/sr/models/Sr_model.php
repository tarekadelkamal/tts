<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
/**
*
*
 * Dashboard model
 *
 * @author		Ticketing 
 * @author		OSS Dev Team
 * @package		TTS-TE\application\Modules\sr\Models
 *
 */
 
 
class Sr_model extends MY_Model
{

   public function list_of_sr(){
        return $this->db->select('*')
            ->from('bes_mapping_sr_type')
            ->get()
            ->result_array();
   }
   
   public function check_sr_if_exist($sr){
     $sr =  $this->db->select('id')
               ->from('bes_mapping_sr_type')
               ->where('id',$sr)
               ->get()
               ->row();
     if(!empty($sr)){
         return TRUE;
     }else{
         return FALSE;
     }
   }
   
   public function get_sr_data($sr, $platform = null){
       if(! empty($platform)){
                    $this->db->where('platform',$platform);
                }
       return  
                $this->db->select('*')
               ->from('bes_mapping_sr_type')
               ->where('id',$sr)
               ->get()
               ->row();
   }
   
   public function get_all_srs_with_all_pltforms($sr){
      
       return  $this->db->select('*')
               ->from('bes_mapping_sr_type')
               ->where('id',$sr)
               ->get()
               ->result();
   }
   
   
   public function add_new_sr($data){
       $this->db->insert('bes_mapping_sr_type', $data);
      
   }
   
   
   public function Delete_sr($sr, $platform){
       $this->db->where('id', $sr);
       $this->db->where('platform', $platform);
      $this->db->delete('bes_mapping_sr_type');
       
   }
   
   
   public function update_sr($data,$sr_id,$platform){
      
        $this->db->where('id', $sr_id);
        $this->db->where('platform', $platform);
        $this->db->update('bes_mapping_sr_type', $data);
        return $this->db->last_query();
        die(' oki'); 
   }  
   
   public function check_workflow($group_id, $platform){
      return  $this->db->select('*')
               ->from('group_statuses')
               ->where('group_id', $group_id)
                ->where('platform', $platform)
               ->get()
               ->row();
   }
   
   public function get_group_id($group_name){
      return $this->db->select('group_name, group_id')
               ->from('aims_groups')
               ->where('group_name', $group_name)
               ->get()
               ->row();
   }
   
}