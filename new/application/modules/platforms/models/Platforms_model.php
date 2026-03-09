<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** 
 * @author      TEData OSS Dev Team
 * @package     Modules\Platforms\Models
 */
class Platforms_model extends CI_Model {

    public function __construct()
    {
        $this->load->database();
    }

    // Get all Platforms
    public function get_platform($platforms = null)
    {
        $this->db->select("menu_value, sub_menu_values")
                ->from("aims_custom_field_menu_values")
                ->where('custom_field_id', '19');

        if ($platforms != null && is_array($platforms))
        {
            $this->db->where_in('menu_value', $platforms);
        }

        $res = $this->db->get()->result_array();

        return $res;
    }

    // get platform from platform table
    public function all_platforms()
    {
        return $this->db->select("*")
            ->from("platforms")
            ->get()
            ->result_array();
    }
public function get_name_by_id($id){
    
   $r= $this->db->select("platform")
            ->from("platforms")
            ->where('id',$id)
            ->get()->result_array();
     return $r;
}
   // Get platform  data from new table platforms
    public function get_platform_by_name($input_fun)
    {
       $res =  $this->db->select("*")
            ->from("platforms")
            ->where($input_fun['condition'])
            ->get()->row();

        return $res;
    }
	
	public function get_all()
    {
       $res =  $this->db->select('platform')
            ->from("platforms")
            ->get()
            ->result();

        return $res;
    }
	

}
