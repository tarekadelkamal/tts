<?php defined('BASEPATH') OR exit('No direct script access allowed');  
/**
 * @author      TEData OSS Dev Team
 * @package     Modules\Users\Models
 */
class Users_model extends CI_Model
{
  /**
     * 
     * Add New user.
     * @param array
     * @return element
     */
    public function add($data)
    {
        $this->db->insert('aims_users', $data);
       // print_r($this->db->last_query());  die;
        return $this->db->insert_id();
    }

    /**
     * Add New user groups.
     * @param array
     * @return no
     */
    public function add_new_groups_for_new_user($data)
    {
        //print_r($data); die;
        $this->db->insert('aims_group_members', $data);
      //  print_r($this->db->last_query()); die;
    }

    public function update_user_groups($groups_id, $user_id)
    {

        $this->db->set('groups', $groups_id)
            ->where('user_id', $user_id)
            ->update('aims_group_members');
    }
    public function update_user_data($data,$user_id){
        $this->db->where('user_id', $user_id);
        $this->db->update('aims_users', $data);
       
    }

    public function add_group_to_user($groups_id, $user_id)
    {
        $this->db->set('groups', 'CONCAT(groups, "'.$groups_id.'")', FALSE)
            ->where('user_id', $user_id)
            ->update('aims_group_members');
    }

    /**
     * update user active or deactivate
     * */
    public function active_deactivate_user($user_name,$active,$modified_by,$modified)
    {
        $data = array('active' => $active, 'modified_by' =>$modified_by, 'modified' =>$modified);
        $res = $this->db->update('aims_users', $data, array('user_name' => $user_name));
        if($res){
            return true;
        }else{
            return false;
        }

    }

    /**
     * get user data
     * */
    public function get_user_data($user_name)
    {
        if (empty($user_name))
        {
            return FALSE;
        }
        $res = $this->db->select('*')
            ->from('aims_users')
            ->where('user_name',$user_name)
            ->get()
            ->result();
        return $res;

    }

    /**
     * get user id by name
     * @param array
     * @return element
     * */
    public function get_id_by_name($user_name)
    {
        if (empty($user_name))
        {
            return FALSE;
        }
        $user_name = strtolower($user_name);
        $res = $this->db->select('user_id')
            ->from('aims_users')
            ->where('LOWER(user_name)',$user_name)
            ->get()
            ->row();
        return $res->user_id;

    }

    /**
     * get user
     * @param array
     * @return element
     * */
    public function get_user($input)
    {
        if (empty($input))
        {
            return FALSE;
        }

        $res = $this->db->select($input['columns'])
            ->from('aims_users')
            ->where($input['condition'])
            ->get()
            ->result();
        return $res;

    }

    /**
     * get user groups by user id
     * @param array
     * @return element
     * */
    public function get_user_group($user_id)
    {
        if (empty($user_id))
        {
            return FALSE;
        }
        $res = $this->db->select('groups')
            ->from('aims_group_members')
            ->where('user_id',$user_id)
            ->get()
            ->row_array();
        $arr = array_filter(explode('}-{',$res['groups']));

        return $arr;

    }
    public function  get_user_specific_data($condition,$user_id){
       
        $res = $this->db->select($condition)
            ->from('aims_users')
            ->where('user_id',$user_id)
            ->get()
            ->row_array();
        

        return $res;
    }

    public function get_user_information($user_id)
    {
        if (empty($user_id)|| !is_numeric($user_id))
        {
            return FALSE;
        }
        $res = $this->db->select('*')
            ->from('aims_users')
            ->where('user_id',$user_id)
            ->get()
            ->row_array();
        

        return $res;

    }
    /*update user info*/
    public function update_user_info($input_fun)
    {
        if(empty($input_fun))
        {
            return FALSE;
        }

        $this->db->set($input_fun['column'])
            ->where($input_fun['condition'])
            ->update('aims_users');
        return TRUE;
    }
	
	 public function get_group_users($group_id)
    {
            
        if (empty($group_id))
        {
            return FALSE;
        }
        $res = $this->db->select('u.user_id AS id, u.user_name AS name')
            ->from('aims_group_members g')
			->join('aims_users u', 'g.user_id = u.user_id')
            ->like('g.groups',$group_id)
            ->get()
            ->result();
		
        return $res;
    }


     public function get_group_users_Noc($group_id)
    {
            
        if (empty($group_id))
        {
            return FALSE;
        }
        $res = $this->db->select('u.user_id AS id, u.user_name AS name')
            ->from('aims_group_members g')
            ->join('aims_users u', 'g.user_id = u.user_id')
            ->like('g.groups',"}-{".$group_id."}-{")
            ->get()
            ->result();
        
        return $res;
    }

}
