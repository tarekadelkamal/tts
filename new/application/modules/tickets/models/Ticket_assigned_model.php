<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @author		OSS Dev Team
 * @package		TTS-Te\Modules\Tickets\Models
 */
class Ticket_assigned_model extends CI_Model
{
	/**
	 * Get tickets assigned to groups.
	 *
	 * @param array $groups.
	 * @return array
	 */
	public function get_tickets_by_groups($groups, $selected_item)
	{
		if ( ! $groups)
		{ 
			return FALSE;
		}
                $limit_tickets_create_date = strtotime("-".$this->config->item('limit_tickets_create_date')." month", time());
		$limit = $this->config->item('limit_tickets_groups');
		$result = $this->db
					->select($selected_item)
					->from('aims_items i')
					->join('aims_item_group_transfare igt', 'igt.item_id = i.item_id')
					->where_in('group_security', $groups)
					->where('custom_field_3 <>', 'Closed')
                                        ->where('from_unixtime(i.create_date) >=', date('Y-m-d h:i:s', $limit_tickets_create_date))
					->group_by('i.item_id')
		  			->limit($limit)
		  			->get()
					->result();

		return $result;
	}
	
	/**
	 * Get tickets assigned to user.
	 *
	 * @param array $user.
	 * @return array
	 */
	public function get_tickets_by_user($user, $selected_item)
	{
		if ( ! $user)
		{ 
			return FALSE;
		}
                $limit_tickets_create_date = strtotime("-".$this->config->item('limit_tickets_create_date')." month", time());
		$limit = $this->config->item('limit_tickets_users');
		$result = $this->db
					->select($selected_item)
					->from('aims_items i')
					->join('aims_item_group_transfare igt', 'igt.item_id = i.item_id')
					->where('i.user_security', $user)
					->where('i.custom_field_3 <>', 'Closed')
                                        ->where('from_unixtime(i.create_date) >=', date('Y-m-d h:i:s', $limit_tickets_create_date))
					->group_by('i.item_id')
					->limit($limit)
		  			->get()
					->result();

		return $result;
	}

}