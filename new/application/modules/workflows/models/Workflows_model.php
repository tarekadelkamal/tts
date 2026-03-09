<?php defined('BASEPATH') OR exit('No direct script access allowed');

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class workflows_model extends CI_Model {

	public function get_all()
	{
        return $this->db
        	->select('*')
        	->get('group_statuses')
         	->result();  
    }

    public function get_by_group_platform($id,$platform)
    {
        $this->db->select('*')
        ->where('group_id',$id)
        ->where('platform',$platform);
        $query = $this->db->get('group_statuses');
        return $query->result();  
    }

    public function update_status_json($group_id,$da=null,$problem,$active = null, $platform )
    {
        $data['status'] = $da;
        if( $active == 1  ) {
            $data['active'] = 1 ;
        } else {
            $data['active']  = 0 ;
        }
        $data['updated_at'] = time();
        $data['problem'] =$problem ;
        $data['updated_by'] = $this->session->access_user_id ;
        $this->db->where(array('group_id'=>$group_id , 'platform' => $platform ));
        $this->db->update('group_statuses',$data);
    }
    
    public function insert_row($data)
    {
        $data['created_at'] =  time() ;
        $data['created_by'] = $this->session->access_user_id;
        $this->db->insert('group_statuses',$data);        
    }
	
	public function update_group_statuses_by_id($input_fun)
    {
        $input_fun['updated_at'] =  time() ;
        $input_fun['updated_by'] = $this->session->access_user_id;
        $this->db->where($input_fun['condition']);
        $this->db->update('group_statuses',$input_fun['column']);  
    }

}

?>