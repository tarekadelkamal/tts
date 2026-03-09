<?php  defined('BASEPATH') OR exit('No direct script access allowed');

/**
*
*
*
*
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 6/7/2018
 * Time: 10:00 AM
 *
 *created by tarek
 *
 */


class Groups_by_user_model extends CI_Model {

   public function groups_by_user(){
      return $this->db->select("*")
           ->where("user_id",$this->session->access_user_id)
           ->from("aims_group_members")
           ->get()
           ->row();
   }

    public function reports_by_group_id($group_id){
       return  $this->db->select("*")
                ->where_in('group_id',$group_id)
                ->where('active', 1 )
                ->from("report_parameters")
                ->get()
                ->result();
    }


}





