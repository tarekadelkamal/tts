<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Permission model
 *
 * @author		TEData Dev Team
 * @package		PyroCMS\Core\Modules\Permissions\Models
 *
 */
class Permission_model extends CI_Model
{
	private $_groups = array();

	/**
	 * Get the permission rules for a group.
	 *
	 * @param int $group_id The id for the group.
	 * @return array
	 */
	public function get_group_permissions($group_id)
	{
		if (empty($group_id))
		{
			return FALSE;
		}
		$result = $this->db->select('p.group_id, p.group_access, mr.rule_slug, mr.rule_name, mr.menu, mr.action_name')
				->from('permissions AS p')
				->join('modules_rules AS mr', 'mr.id = p.module_rule_id', 'left')
				->join('modules AS m', 'm.id = mr.module_id', 'left')
				->where('p.group_id', $group_id)
				->get()->result_array();

		return $result;
	}

	/**
	 * Get the permission rules for a group.
	 *
	 * @param int $group_id The id for the group.
	 * @return array
	 */
	public function get_group($group_id, $group_access = '')
	{
		if (empty($group_id))
		{
			return FALSE;
		}
		($group_access != '') ? $this->db->where('p.group_access', $group_access): '';
		$this->db->select('m.slug AS slug, mr.rule_slug AS rule_slug, mr.id AS module_rule_id');
		$this->db->from('permissions AS p');
		$this->db->join('modules_rules AS mr', 'mr.id = p.module_rule_id', 'left');
		$this->db->join('modules AS m', 'm.id = mr.module_id', 'left');
		$this->db->where('p.group_id', $group_id);
		$result = $this->db->get()->result();
		
		// Store the final rules here
		$rules = array();

		foreach ($result as $row)
		{
			// Either pass roles or just true
			$rules[$row->slug][$row->module_rule_id] = true;
			//$rules[$row->slug][$row->rule_name] = true;
		}

		// Save this result for later
		//$this->_groups[$group_id] = $rules;
		return $rules;
	}

	/**
	 * Get a role based on the group slug
	 *
	 * @param string|array $roles Either a single role or an array
	 * @param null|string $module The module to check access against
	 * @param bool $strict If set to true the user must have every role in $roles. Otherwise having one role is sufficient
	 * @return bool
	 */
	public function has_role($roles, $module = null, $strict = false)
	{
		$access = array();
		$module === null and $module = $this->module;

		// must be logged in
		if ( ! $this->current_user) return false;

		// admins can have anything
		if ($this->current_user->group == 'admin') return true;

		// do they even have access to the module?
		if ( ! isset($this->permissions[$module])) return false;

		if (is_array($roles))
		{
			foreach ($roles as $role)
			{
				if (array_key_exists($role, $this->permissions[$module]))
				{
					// if not strict then one role is enough to get them in the door
					if ( ! $strict)
					{
						return true;
					}
					else
					{
						array_push($access, false);
					}
				}
			}

			// we have to have a non-empty array but one false in the array gets them canned
			return $access and ! in_array(false, $access);
		}
		else
		{
			// they just passed one role to check
			return array_key_exists($roles, $this->permissions[$module]);
		}
	}

	/**
	 * Get a rule based on the ID
	 *
	 * @param int $group_id The id for the group to get the rule for.
	 * @param null|string $module The module to check access against
	 * @return bool
	 */
	public function check_access($group_id, $module = null)
	{
		// If no module is set, just make sure they have SOMETHING
		if ($module !== null)
		{
			$this->db->where('module', $module);
		}

		return $this->db
			->where('group_id', $group_id)
			->count_all_results('permissions') > 0;
	}

	/**
	 * Save the permissions passed
	 *
	 * @param int $group_id
	 * @param array $modules
	 * @param array $module_roles
	 * @return bool
	 */
	public function save($group_id, $module_roles, $group_access = '')
	{
		// Clear out the old permissions
		if ($group_access != '')
		{
			$this->db->where('group_access', $group_access);
		}
		$this->db->where('group_id', $group_id)->delete('permissions');
		
		if ($module_roles)
		{
			// For each module mentioned (with a value of 1 for most browser compatibility).
			foreach ($module_roles as  $module_role_id => $val)
			{
				if ( ! empty($module_role_id))
				{
					$data = array(
						'group_id' => $group_id,
						'module_rule_id' => $module_role_id,
						'created_at' => time(),
					);
					if ($group_access != '')
					{
						$data['group_access'] = $group_access;
					}
					// Save this module in the list of "allowed modules"
					if ( ! $result = $this->db->insert('permissions', $data))
					{
						// Fail, give up trying
						return false;
					}
				}
			}
			return true;
		}

		return false;
	}
	
	public function list_roles()
	{
		$this->db->select('m.name AS name, m.slug AS slug, m.id AS module_id, mr.rule_slug AS rule_slug, mr.id AS module_rule_id, mr.rule_name');
		$this->db->from('modules AS m');
		$this->db->join('modules_rules AS mr', 'mr.module_id = m.id', 'left');
		$this->db->where('mr.enabled', '1');
		$result = $this->db->get()->result();

		// Store the final rules here
		$rules = array();

		foreach ($result as $key => $row)
		{
			// Either pass roles or just true
			$rules[$row->slug]['name'] = $row->name;
			$rules[$row->slug]['module_id'] = $row->module_id;
			$rules[$row->slug]['slug'] = $row->slug;
			$rules[$row->slug]['module_rule_id'] = $row->module_rule_id;
			$rules[$row->slug]['roles'][$row->module_rule_id] = $row->rule_name;
		}
		
		return $rules;
	}
	
	/**
	 * Get the permission rules for a group.
	 *
	 * @param Array of integers $group_ids.
	 * @return array
	 */
	public function get_permissions($group_ids,$menu_id)
	{
		if (empty($group_ids))
		{
			return FALSE;
		}
		$result = $this->db->select('distinct(p.module_rule_id), mr.rule_name, m.name as menu_name, m.action as menu_action, mr.action_name, mr.template, mr.type, mr.active')
				->from('permissions AS p')
				->join('modules_rules AS mr', 'mr.id = p.module_rule_id', 'left')
				->join('menus AS m', 'm.id = mr.menu_id', 'left')
				->where('p.active','1')
				->where('mr.menu_id',$menu_id)
				->where_in('(p.group_id', $group_ids, FALSE)
				->or_where('p.user_id', $this->session->access_user_id.')', FALSE)
				->order_by('mr.sort','ASC')
				->get()->result_array();

		return $result;
	}
	
	 /**
	 * Get All permissions.
	 *
	 * @param Integer $user_id.
	 * @return Array
	 */
	public function get_all_permissions($menu_id)
	{
		if (empty($menu_id))
		{
			return FALSE;
		}
		$result = $this->db->select('mr.id, mr.rule_name, m.name as menu_name, m.action as menu_action, mr.action_name, mr.template, mr.type, mr.active')
				->from('modules_rules AS mr')
				->join('menus AS m', 'm.id = mr.menu_id', 'left')
				->where('mr.active','1')
				->where('mr.menu_id',$menu_id)
				->order_by('mr.sort','ASC')
				->get()->result_array();
	//echo $this->db->last_query();
		return $result;
	}
	
	/**
	 * Get navbar menus.
	 *
	 * @param Array of integers $group_ids.
	 * @return array
	 */
	public function get_navbar_menus($group_ids)
	{
		if (empty($group_ids))
		{
			return FALSE;
		}
		$result = $this->db->select('distinct(m.id), m.name as menu_name, m.action as menu_action, m.type type') 
				->from('menus AS m')
				->join('modules_rules AS mr', 'mr.menu_id = m.id', 'left')
				->join('permissions AS p', 'p.module_rule_id = mr.id', 'left')
				->where('p.active','1')
				->where('m.active','1')
				->where_in('p.group_id', $group_ids)
				->or_where('p.user_id', $this->session->access_user_id)
				//->order_by('m.id','ASC')
				->get()->result_array();
				
		return $result;
	}

   /**
	 * Get navbar menus.
	 *
	 * @param Array of integers $group_ids.
	 * @return array
	 */
	public function get_all_navbar_menus()
	{
		$result = $this->db->select('distinct(m.id), m.name menu_name, m.action menu_action, m.type type')
				->from('menus AS m')
				->where('m.active','1')
				//->order_by('m.id','ASC')
				->get()->result_array();
			//echo $this->db->last_query();	
		return $result;
	}


    /**
	 * Get user name by userid.
	 *
	 * @param Integer $user_id.
	 * @return String
	 */
	public function get_username($user_id)
	{
		if (empty($user_id))
		{
			return FALSE;
		}
		$result = $this->db->select('user_name')
				->from('aims_users AS au')
				->where('user_id',$user_id)
				->get()->result();
		
		return $result[0]->user_name;
	}
	
	 /**
	 * Get user rule bu userid.
	 *
	 * @param Integer $user_id.
	 * @return Integer
	 */
	public function get_user_rule($user_id)
	{
		if (empty($user_id))
		{
			return FALSE;
		}
                
		$result = $this->db->select('au.role as rule')
				->from('aims_users AS au')
				->where('user_id',$user_id)
				->get()->result();
		
		return $result[0]->rule;
	}
	
	/**
	 * Get the menu ID for specific action name.
	 *
	 * @param string $action_name The action name for the request.
	 * @return array
	 */
	public function get_menu_id($action_name)
	{
		if (empty($action_name))
		{
			return FALSE;
		}
		$result = $this->db->select('menu_id')
				->from('modules_rules')
				->where('action_name', $action_name)
				->get()->row('menu_id');

		return $result;
	}

	public function get_module_rule_id($rule_name)
	{
		if (empty($rule_name))
		{
			return FALSE;
		}
		$result = $this->db->select('id')
				->from('modules_rules')
				->where('rule_name', $rule_name)
				->get()->row('id');

		return $result;
	}
	
	public function add_permission($data)
	{
		$this->db->insert('permissions', $data);
		return $this->db->insert_id();
	}
	public function get_module_rules_per_group_or_user($data)
	{
			$result = $this->db->select('modules_rules.rule_name , modules_rules.id , permissions.id as per_id')->from('modules_rules');
			
			if($data["group_id"])
			{
				$result = 	$this->db->join('permissions', 'permissions.module_rule_id = modules_rules.id and permissions.group_id ='.$data["group_id"], 'left',true);	
			}	
			elseif($data["user_id"])
			{
				$result = 	$this->db->join('permissions', 'permissions.module_rule_id = modules_rules.id and permissions.user_id ='.$data["user_id"], 'left',true);
			}				
			
			$result = 	$this->db->get()->result_array();
		return $result;
	}
	
	public function remove_permission($data)
	{
		return $this->db->where($data)->delete('permissions');
	}
	
	public function get_permissions_user_group($data)
	{
		return $this->db->select('module_rule_id')->where($data)->from('permissions')->get()->result_array();
	}
	
	public function add_permission_log($data)
	{
		$this->db->insert('permissions_logs', $data);
		return true;
	}
	public function if_exist_access_users_data($data)
	{
		if (empty($data))
		{
			return FALSE;
		}
		$result = $this->db->select($data['columns'])
				->from('access_users_data')
				->where($data['conditions'])
				->get()->row('id');

		return $result;
	}
	public function update_access_users_data($data) {
		$this->db->where($data['conditions'])
				 ->update('access_users_data', $data['columns']);
    }
	public function add_access_users_data($data)
	{
		$this->db->insert('access_users_data', $data);
		return $this->db->insert_id();
	}
	public function get_all_access_users()
	{
		$result = $this->db->select('ud.user_id, u.user_name, ud.active')
				->from('access_users_data ud')
				->join('aims_users AS u', 'u.user_id = ud.user_id', 'left')
				->where('ud.access_user_type_id','2')
				->get()->result_array();
		//echo $this->db->last_query();;
		return $result;
	}
}