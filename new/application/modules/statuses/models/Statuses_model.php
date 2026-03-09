<?php   defined('BASEPATH') OR exit('No direct script access allowed'); 


/**
*
*
*
*
*
 * @author		TEData OSS Dev Team
 * @package		Modules\Statuses\Models
 *
 *tarek
 *
 */



class Statuses_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    /**
     * Get all status.
     *
     * @param 
     * @return array
     */
    public function get_all_statuses() {
        $this->db->select('menu_value');
        $this->db->from('aims_custom_field_menu_values');
        $this->db->where('custom_field_id', 3);
        $this->db->order_by('menu_value', 'ASC');

        $query = $this->db->get();
        return $query->result();
    }
    
   public function get_id_by_name($status) {
            $res = $this->db->select('menu_value_id')
                    ->from('`aims_custom_field_menu_values')
                    ->where('menu_value', $status)
					->where('custom_field_id', '3')
                    ->get()
                    ->row_array();
            return $res['menu_value_id'];
    }

}