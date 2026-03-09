<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @author      TEData OSS Dev Team
 * @package     Modules\Groups\Models
 * 
 */

class Groups_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function get_group_id($group_name) {
        if (empty($group_name) && !is_array($group_name)) {
            return FALSE;
        }
        $res = $this->db->select('group_id')
                ->from('aims_groups')
                ->where('group_name', $group_name)
                ->get()
                ->row_array();
        return $res['group_id'];
    }

    public function get_user_group_ids($user_id) {
        if (empty($user_id)) {
            return FALSE;
        }

        $res = $this->db->select('groups')
                ->from('aims_group_members')
                ->where('user_id', $user_id)
                ->get()
                ->row_array();

        $res = explode('}-{', $res['groups']);

        return array_filter($res);
    }

    public function get_group_name($group_ids) {
        if (empty($group_ids) && !is_array($group_ids)) {
            return FALSE;
        }
        $res = $this->db->select('group_id,group_name')
                ->from('aims_groups')
                ->where('group_id in (' . implode(',', $group_ids) . ')')
                ->get()
                ->result();
        return $res;
    }

    public function get_all_groups($group_ids = null) {
        $query = $this->db->select('*')
                ->from('aims_groups')
                ->where('active', '1');
        if (!empty($group_ids) && is_array($group_ids)) {
            $query->where_in('group_id', $group_ids);
        }
        $res = $query->order_by('group_name', 'asc')
                ->get()->result();
        
//        echo $this->db->last_query();
//        die(' p\kis');
        return $res;
    }

    public function get_groups_by_id($group_id = array()) {
        if (sizeof($group_id) > 0) {
            $res = $this->db->select('*')
                    ->from('aims_groups')
                    ->where_in('group_id', $group_id)
                    ->get()
                    ->result();
            return $res;
        } else {
            return false;
        }
    }

    public function get_group_transfer_statuses($group_id = null, $platform = null) {
   
        if (!empty($group_id)) {
            $query = $this->db->select('*')
                    ->from('group_statuses')
                    ->where('active', '1');
            if($platform == 'FTTH')
            {
                $query->where('platform', 'FTTH');
            }else{
                $query->where('platform', 'ADSL');
            }
            if (is_array($group_id)) {
                $res = $query->where_in('group_id', $group_id)->get()->result();
                return $res;
            } else {
                $res = $query->where('group_id', $group_id)
                                ->limit('1')->get()->result();
                return $res[0];
            }
        }
        return false;
    }

    public function get_report_group_ids() {
        $res = $this->db->select('group_id')
                ->from('group_statuses')
                ->where('active', '1')
                ->get()
                ->result_array();
        return $res;
    }

    public function get_group_name_by_id($id) {
        $result = $this->db
                ->select('group_name')
                ->from('aims_groups')
                ->where('group_id', $id)
                ->get()
                ->row_array();

        return $result['group_name'];
    }

    public function get_group_supporters($group_id) {
        if (empty($group_id)) {
            return false;
        }

        $res = $this->db->select('g.user_id, u.user_name')
                ->from('aims_group_members g')
                ->join('aims_users u', 'g.user_id = u.user_id')
                ->where("g.groups like '%{" . $group_id . "}%'")
				->where('u.active',1)
                ->order_by('u.user_name', 'ASC')
                ->get()
                ->result_array();
        return $res;
		
    }
     public function get_groups($groups=null) {
        
          $res = $this->db->select('g.user_id ,u.user_name,g.groups,u.email')
                ->from('aims_group_members g')
                                  ->join('aims_users u', 'g.user_id = u.user_id');
                  
          
                   if (is_array($groups)) {
                       $result='';
                     //  $final_result=array();
for($i=0;$i<count($groups); $i++){
    if($i==0){
     $res->like('groups','}-{'.$groups[$i].'}-{');
    //$final_result['group']=$this->get_group_name_by_id($groups[$i]);
  // echo $final_result['group']; die;
    }
    else
    {
      $res->or_like('groups','}-{'.$groups[$i].'}-{');
      //$final_result['group']+=$this->get_group_name_by_id($groups[$i]);
    }
                  
}
                   }
                   // ->where('groups like','%}-{3}-{%')
               $final_result=$res->get()
                ->result_array();

      //  $res = explode('}-{', $res['groups']);
      //print_r($final_result); die;
        return  $final_result;
       

       
    }

}
