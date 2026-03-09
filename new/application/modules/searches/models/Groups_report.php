<?php
/**
*
*
*
*
*
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 5/27/2018
 * Time: 10:38 AM
 */

class Groups_report extends CI_Model{

    public function get_report($group_id){

      return  $this->db->select("*")
                ->from("report_parameter")
                ->where("group_id", $group_id )
                ->get()
                ->result();

    }
    
    public function all_report(){

      return  $this->db->select("*")
                ->from("report_parameters")
                ->get()
                ->result();

    }
    
    public function all_groups(){

      return  $this->db->select("*")
                ->from("aims_groups")
                ->get()
                ->result();
    }

}