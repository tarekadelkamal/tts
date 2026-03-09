<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @author		TEData OSS Dev Team
 * @package		Modules\Web Services\Models
 */
class Problems_model extends CI_Model
{
	/**
	 * problem_model
	 * Get all problems by platform.
	 * @param no
	 * @return array
	 */
	public function get_problems($platform)
	{
		$result = $this->db
					->select('sub_menu_values')
					->from('aims_custom_field_menu_values')
					->where('custom_field_id', '19')
					->where('menu_value', $platform)
					->get()
					->row_array();
				
			$arr = explode(',',$result['sub_menu_values']);		

		return $arr;
	}
        public function get_all_problems()
	{
		$result = $this->db
					->select('sub_menu_values')
					->from('aims_custom_field_menu_values')
					->where('custom_field_id', '19')
					
					->get()
					->row_array();
				
			$arr = explode(',',$result['sub_menu_values']);		

		return $arr;
	}

    public function get_platform_problems($platform)
    {
        $result = $this->db
            ->select('sub_menu_values')
            ->from('aims_custom_field_menu_values')
            ->where('custom_field_id', '19')
            ->where('menu_value', $platform)
            ->get()
            ->row_array();

        $arr = explode(',',$result['sub_menu_values']);
		
        return $arr;
    }
}