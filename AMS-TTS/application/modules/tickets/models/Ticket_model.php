<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @author		PyroCMS Dev Team
 * @package		PyroCMS\Core\Modules\Users\Models
 */
class Ticket_model extends CI_Model
{
	
	public function __construct() 
	{
		$this->load->database();
	}
	
	public function add_items($data)
	{
		$this->db->insert('tickets', $data);
	}
	
	public function add_customer_info($data)
	{
		$this->db->insert('customers_info', $data);
	}
	
	public function get_tickets_by_user($user_id)
	{
		if (empty($user_id))
		{
			return FALSE;
		}
		$this->db->select('t.id, t.created, ts.name');
		$this->db->from('tickets AS t');
		$this->db->where('t.manager_id', $user_id);
		$this->db->join('tickets_statuses AS ts', 'ts.id = t.status_id', 'left');
		$query = $this->db->get();
		return $query->result();
	}
	
	//
	public function get_tickets_by_group($group_id)
	{
		if (empty($group_id))
		{
			return FALSE;
		}
		$this->db->select('t.id, t.created, ts.name');
		$this->db->from('tickets AS t');
		$this->db->where('t.group_id', $group_id);
		$this->db->join('tickets_statuses AS ts', 'ts.id = t.status_id', 'left');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function get_area_code()
	{
		$this->db->select('area_code_name, area_code_id');
		$this->db->from('area_codes');
		$query = $this->db->get();
		return $query->result();
	}
	public function get_reseller_name()
	{
		$this->db->select('name, id');
		$this->db->from('resellers');
		$query = $this->db->get();
		return $query->result();
	}
	public function get_status()
	{
		$this->db->select('name, id');
		$this->db->from('tickets_statuses');
		$query = $this->db->get();
		return $query->result();
	}
	public function get_problem()
	{
		$this->db->select('name, id');
		$this->db->from('tickets_problems');
		$query = $this->db->get();
		return $query->result();
	}
	public function get_closing_reason()
	{
		$this->db->select('name, id');
		$this->db->from('tickets_closing_reasons');
		$query = $this->db->get();
		return $query->result();
	}
	public function get_cpe()
	{
		$this->db->select('name, id');
		$this->db->from('cpes');
		$query = $this->db->get();
		return $query->result();
	}
	public function get_exchange()
	{
		$this->db->select('exchange_name, exchange_id');
		$this->db->from('exchanges_zones');
		$query = $this->db->get();
		return $query->result();
	}
	/**
	 * Update a user's profile
	 *
	 * 
	 * @param array $input A mirror of $_POST
	 * @param int $id The ID of the profile to update
	 * @return bool
	 */
	public function update_profile($input, $id)
	{
		$set = array(
			'gender'		=> 	$input['gender'],
			'bio'			=> 	$input['bio'],
			'phone'			=>	$input['phone'],
			'mobile'		=>	$input['mobile'],
			'address_line1'	=>	$input['address_line1'],
			'address_line2'	=>	$input['address_line2'],
			'address_line3'	=>	$input['address_line3'],
			'postcode'		=>	$input['postcode'],
	 		'website'		=>	$input['website'],
			'updated_on'	=>	now()
		);

		if (isset($input['dob_day']))
		{
			$set['dob'] = mktime(0, 0, 0, $input['dob_month'], $input['dob_day'], $input['dob_year']);
		}

		// Does this user have a profile already?
		if ($this->db->get_where('profiles', array('user_id' => $id))->row())
		{
			$this->db->update('profiles', $set, array('user_id'=>$id));
		}	
		else
		{
			$set['user_id'] = $id;
			$this->db->insert('profiles', $set);
		}
		
		return true;
	}
}