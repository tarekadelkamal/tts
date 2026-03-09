<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Change_priority_users extends MY_Controller
{
	public function __construct()
    {
        parent::__construct();
		// Load the required classes
		$this->load->library('form_validation');
		$this->lang->load('permissions/permissions');
		$this->load->module('files');
		$this->load->module('users');
	}
        
    public function add_remove_users_to_change_priority()
	{
		$this->load->model('groups/groups_model');
        $uploadButton= $this->input->post('upload_button');
		$list_users= $this->input->post('list_users');
        $time = time();
		$session_user = $this->session->access_user_id;
        $resutArray = array();
        if($uploadButton == 'Upload'):
            $file_name = $session_user."_".date('m-d-Y_h_i_s_a')."_".$_FILES['users_file']['name'];
            $upload_path = './uploads/permissions/add_remove_users_to_change_priority';
            $allowed_types = 'csv';
            $field_name = 'users_file';
            $redirect = 'permissions/admin/Change_priority_users/add_remove_users_to_change_priority';
            $upload_res = $this->files->upload_file($file_name,$upload_path,$allowed_types,$field_name,$redirect);

            if($upload_res):
                $file_path = './uploads/permissions/add_remove_users_to_change_priority/'.$file_name;
                $type = '11';//differentiate types in aims_files DB
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                foreach($sheetData as $key=>$row):
                    if($key > 1):
                        $user_name= strtolower(htmlspecialchars(trim($row['A'])));
                        $active = htmlspecialchars(trim($row['B']));
						$access_user_type_id ='2';//change priority
                        $resutArray[$key]['user_name'] = $user_name;
                        $resutArray[$key]['active'] = $active;
						
                        if(! empty($user_name) AND ($active == '1' OR $active == '0'))://($active != '1' or $active != '0')
						$user_id = $this->users_model->get_id_by_name($user_name);
                            
                            if(!empty($user_id)):
								$input_if_exist_access_users_data = array('columns' => 'id', 'conditions' => array('user_id' => $user_id,'access_user_type_id'=>'2'));
								$id_access_users_data = $this->permission_model->if_exist_access_users_data($input_if_exist_access_users_data);
                                if(isset($id_access_users_data))://update existing user
									$update_access_users_data = array('columns' => array('active' => $active, 'updated_at'=>$time, 'updated_by'=>$session_user), 'conditions' => array('id'=>$id_access_users_data,'user_id' => $user_id,'access_user_type_id'=>'2'));
                                    $this->permission_model->update_access_users_data($update_access_users_data);
	                                $resutArray[$key]['result'] = lang('permissions:succeed');
	                                $resutArray[$key]['msg'] .= 'User Updated Successfully';
                                else://add new user
                               		$update_access_users_data = array('user_id' => $user_id, 'access_user_type_id'  => $access_user_type_id, 'active'  => $active,
                                        'created_at' => $time, 'created_by' => $session_user);
                                	$this->permission_model->add_access_users_data($update_access_users_data);
									$resutArray[$key]['result'] = lang('permissions:succeed');
                                	$resutArray[$key]['msg'] .= 'User Added Successfully';
                                  
                                endif;
                                
                            else://validation on not valid groups
                                $resutArray[$key]['result'] = lang('permissions:failed');
                                $resutArray[$key]['msg'] = 'this User Not Found';
                            endif;
                        else:
                            //validation of empty username or group
                            $resutArray[$key]['result'] = lang('permissions:failed');
                            $resutArray[$key]['msg'] = 'User Name or Active Status empty';
                        endif;
                    endif;
                endforeach;
            endif;
        endif;
		if($list_users == 'List Users'):
			$users = $this->permission_model->get_all_access_users();
		endif;
        $this->data['file_name'] = $_FILES['users_file']['name'];
		$this->data['list_users'] = $users;
        $this->data['excel_result'] = $resutArray;
        $this->data['main_content'] = 'permissions/admin/add_remove_users_to_change_priority';
        $this->data['title']        = 'Add Or Remove Users To Change Priority';
        $this->load->view('layouts/default',$this->data);
	}
    
}