<?php defined('BASEPATH') OR exit('No direct script access allowed');


/**
 * Get_bulk_last_comment controller for the Get_bulk_last_comment module
 *
 * @author       OSS Dev Team
 * @package  Modules\add_permission\Controllers
 */
class Add extends MY_Controller {

    /*
     * Constructor method
     */
    public function __construct()
    {
        parent::__construct();
 
        // Load the required classes
        $this->load->module('users');
        $this->load->model('permission_model');
        $this->load->library('form_validation');
		$this->lang->load('permissions/permissions');
        $this->load->module('files');
    }

    /**
     *  actvie and deactivate bulk of users by excel sheet
     */
    public function add_permission()
    {
    	$uploadButton= $this->input->post('upload_button');
        $resutArray = array();
        $modified = time();
        $modified_by = $this->session->access_user_id;
        if($uploadButton == 'Upload')
        {
            $file_name = $this->session->access_user_id."_".date('m-d-Y_h_i_s_a');
            $upload_path = './uploads/users/';
            $allowed_types = 'csv';
            $field_name = 'users_file';
            $redirect = 'users/active_deactivate_bulk_of_users';
            $upload_res = $this->files->upload_file($file_name,$upload_path,$allowed_types,$field_name,$redirect);
 
            if($upload_res)
            {
                $file_path = './uploads/users/'.$file_name.'.'.$allowed_types;
                $type = '2';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
				
				
                foreach($sheetData as $key=>$row)
                {
                   	if($key > 1)
                    {
                        $user_name= htmlspecialchars(trim($row['A']));
                        $rule_name = htmlspecialchars(trim($row['B']));
						$rule_name = explode(",", $rule_name);
						
						$user_id = $this->users->if_exist($user_name);
						 
						foreach($rule_name as $ky => $item)
						{
							 
							if(! empty($user_name) AND  count($item) > 0)
							{
								 
								 
								$module_rule_id = $this->permission_model->get_module_rule_id($item);
								if(! empty($user_id))
								{
									if(! empty($module_rule_id))
									{
										$permission_data = array('user_id' => $user_id, 'module_rule_id'  => $module_rule_id, 'active'  => '1',);
										 
										$permission_id = $this->permission_model->add_permission($permission_data);
										 
										$resutArray[$ky+$key]['user_name'] = $user_name;
										$resutArray[$ky+$key]['rule_name'] = $item;
										
										$resutArray[$ky+$key]['result'] = lang('users:succeed');
										$resutArray[$ky+$key++]['msg'] = '';
									}else{
									$resutArray[$ky+$key]['result'] = lang('users:failed');
									$resutArray[$ky+$key++]['msg'] = 'Link not exist';
									continue;
									}
								}else{
									$resutArray[$ky+$key]['result'] = lang('users:failed');
									$resutArray[$ky+$key++]['msg'] = 'user not exist';
									continue;
								}
							}else
							{
								//validation of empty username or group
								$resutArray[$ky+$key]['result'] = 'Faild';
								$resutArray[$ky+$key++]['msg'] = 'User Name or link Name empty';
							} 
						}

                    }
                }

            }

        }
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $resutArray;
    	$this->data['main_content'] = 'permissions/admin/add_permission';
        $this->data['title'] = 'Add Permission';
        $this->load->view('layouts/default', $this->data);
    }
	
	
	public function add_remove_permission()
    {
		$this->load->module('groups/groups');
		$groups = $this->groups->get_all_groups();
		$this->data['get_group_users_permissions'] = base_url() . '/index.php/permissions/admin/add/load_permissions';
		$this->data['groups'] = $groups;
    	$this->data['main_content'] = 'permissions/admin/add_remove_permission';
        $this->data['title'] = 'Edit Permissions per user or group';
		$this->data['js'] = array('permissions/js/load_permissions.js');
        $this->load->view('layouts/default', $this->data);
	}
	
	public function load_permissions ()
	{
		if ($this->input->is_ajax_request()) 
		{
			$group_id = $this->input->get('group_id');
			$user_name = $this->input->get('user_name');
			if($user_name)
			{
				$user_id = $this->users->if_exist($user_name);
				if($user_id)
				{
					$input_data = array('user_id'  => $user_id);
					$this->data['data'] = $this->permission_model->get_module_rules_per_group_or_user($input_data);	
					return $this->load->view('permissions/admin/load_permissions',$this->data);	
				}
				else
				{
					exit(-1);
				}
			}
			elseif($group_id)
			{
				$input_data = array('group_id' => $group_id);
				$this->data['data'] = $this->permission_model->get_module_rules_per_group_or_user($input_data);	
				return $this->load->view('permissions/admin/load_permissions',$this->data);
			}
			
			
		}
		else
		{
			exit('No direct script access allowed');
		}
	}
	
	public function add_remove_permission_post()
	{
		
		if($this->input->post('group_id') || $this->input->post('user_name'))
		{
			$permission_data = null;
			$log_data = null;
			if($this->input->post('user_name'))
			{
				$user_id = $this->users->if_exist($this->input->post('user_name'));
				
				if(!$user_id)
				{
					$this->session->set_flashdata('user_name_error',true);
					return redirect('/permissions/admin/add/add_remove_permission', 'refresh');
				}
				$permission_data = array('user_id' => $user_id);
				$log_data = array('user_id' => $user_id);
			}
			elseif($this->input->post('group_id'))
			{
				$permission_data = array('group_id' => $this->input->post('group_id'));
				$log_data = array('group_id' => $this->input->post('group_id'));
			}
			$list_permissions = $this->permission_model->get_permissions_user_group($permission_data);	
			$list_permissions = array_column($list_permissions, 'module_rule_id');
			$new_permissions = $this->input->post('permissions');
			$added_permssions=array_diff($new_permissions,$list_permissions);
			$deleted_permssions=array_diff($list_permissions,$new_permissions);
			
			$this->permission_model->remove_permission($permission_data);	
			
			foreach($this->input->post('permissions') as $key=>$value)
			{
				$permission_data['module_rule_id'] = $value;
				$permission_data['active'] = 1;
				$permission_id = $this->permission_model->add_permission($permission_data);	
				
			}
			if($deleted_permssions)
			{
				$log_data['user_action'] = $this->session->access_user_id;
				$log_data['action_type'] = "delete";
				$log_data['module_rule_ids'] = implode(',',$deleted_permssions);
				$this->permission_model->add_permission_log($log_data);	
			}
			if($added_permssions)
			{
				$log_data['user_action'] = $this->session->access_user_id;
				$log_data['action_type'] = "add";
				$log_data['module_rule_ids'] = implode(',',$added_permssions);
				$this->permission_model->add_permission_log($log_data);	
			}
			$this->session->set_flashdata('success',true);
			redirect('/permissions/admin/add/add_remove_permission', 'refresh');
		}
		else
		{
			$this->session->set_flashdata('error',true);
			redirect('/permissions/admin/add/add_remove_permission', 'refresh');
		}
		
		
	}

}

