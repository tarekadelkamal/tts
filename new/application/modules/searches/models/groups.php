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

class get_groups extends CI_Model{

    public function get_report($group_id){

      return  $this->db->select("*")
                ->from("report_parameter")
                ->where("group_id", $group_id )
                ->get()
                ->result();

    }

}