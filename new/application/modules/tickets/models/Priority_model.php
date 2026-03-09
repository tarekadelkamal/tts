<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @author		OSS Dev Team
 * @package		TTS\Modules\Tickets\Models
 */
class Priority_model extends CI_Model
{
	/**
	 * Get all Priority.
	 *
	 * @param no.
	 * @return array
	 */
	public function get_all()
	{
		$result = $this->db
				 	->select('menu_value')
					->from('aims_custom_field_menu_values')
					->where('custom_field_id', '2')
					->get()
					->result();
		return $result;
	}

   
}