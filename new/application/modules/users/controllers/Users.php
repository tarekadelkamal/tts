<?php defined('BASEPATH') OR exit('No direct script access allowed');
   
/**
 * users controller for the Users module
 *
 * @author       OSS Dev Team
 * @package  Modules\Users\Controllers
 */
class Users extends MY_Controller {

    /*
     * Constructor method
     */
    public function __construct()
    {
        parent::__construct();

        // Load the required classes
        $this->load->model('users_model');
        $this->lang->load('users/users');
        $this->load->library('form_validation');
        $this->lang->load('users');
        $this->load->module('files');
         $this->load->module('groups');
       
        $this->load->library('session');
    }

    /**
     *  actvie and deactivate bulk of users by excel sheet
     */
    public function active_deactivate_bulk_of_users()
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
                        $active = htmlspecialchars(trim($row['B']));

                        $resutArray[$key]['user_name'] = $user_name;
                        $resutArray[$key]['active'] = $active;


                        if($active != '0' && $active != '1' )
                        {
                            $resutArray[$key]['result'] = lang('users:failed');
                            $resutArray[$key]['msg'] = lang('users:active_column_value_not_valid');
                            continue;
                        }

                        if(isset($user_name))
                        {
                            $userData = $this->users_model->get_user_data($user_name);
                            if(sizeof($userData) > 0)
                            {
                                $res = $this->users_model->active_deactivate_user($user_name,$active,$modified_by,$modified);
                                if($res)
                                {
                                    $resutArray[$key]['result'] = lang('users:succeed');
                                    $resutArray[$key]['msg'] = '';
                                }else{
                                    $resutArray[$key]['result'] = lang('users:failed');
                                    $resutArray[$key]['msg'] = lang('users:something_wrong');
                                }
                            }else{
                                $resutArray[$key]['result'] = lang('users:failed');
                                $resutArray[$key]['msg'] = lang('users:user_not_found');
                            }

                        }else{
                            $resutArray[$key]['result'] = lang('users:failed');
                            $resutArray[$key]['msg'] = lang('users:user_name_value_not_valid');
                            continue;
                        }


                    }
                }

            }

        }
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $resutArray;
        $this->data['main_content'] = 'users/bulk_users_active_deactivate';
        $this->data['title']        = lang('users:bulk_users_active_deactivate_update');
        $this->load->view('layouts/default',$this->data);
    }

    /**
     * Add bulk of users by excel sheet in specific group
     */
    public function add_bulk_users_to_group()
    {
        $this->load->model('groups/groups_model');
        $uploadButton= $this->input->post('upload_button');
        $time = time();
        $resutArray = array();
        if($uploadButton == 'Upload'):
            $file_name = $this->session->access_user_id."_".date('m-d-Y_h_i_s_a');
            $upload_path = './uploads/users/add';
            $allowed_types = 'csv';
            $field_name = 'users_file';
            $redirect = 'users/add_bulk_users_to_group';
            $upload_res = $this->files->upload_file($file_name,$upload_path,$allowed_types,$field_name,$redirect);

            if($upload_res):
                $file_path = './uploads/users/add/'.$file_name.'.'.$allowed_types;
                $type = '3';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                foreach($sheetData as $key=>$row):
                    if($key > 1):
                        $group_id = '';
                        $user_name= strtolower(htmlspecialchars(trim($row['A'])));
                        $groups = htmlspecialchars(trim($row['B']));
                        $resutArray[$key]['user_name'] = $user_name;
                        $resutArray[$key]['groups'] = $groups;
                        if(! empty($user_name) AND ! empty($groups)):
                            $groups_names = explode(',', $groups);
                            $not_found_groups = "";
                            foreach ($groups_names as $group_key => $value):
                                $res = $this->groups_model->get_group_id($value);
                                if($res > 0):
                                    $group_id[$group_key] = $res;
                                else:
                                    $not_found_groups .= $value.',';
                                endif;
                            endforeach;
                            if(!empty($not_found_groups)):
                                $resutArray[$key]['msg'] = 'this Group Not Found: '. rtrim($not_found_groups,',');
                            endif;
                            if(!empty($group_id)):
                                $groups_id = "}-{".implode('}-{', $group_id)."}-{";
                                $user_id = $this->users_model->get_id_by_name($user_name);
                                if(isset($user_id)):
                                    $this->users_model->update_user_groups($groups_id, $user_id);
                                else://add new user
                                    $users_names = explode('.', $user_name);
                                    $first_name = ucfirst($users_names['0']);
                                    $last_name = ucfirst($users_names['1']);
                                    $user_data = array('first_name' => $first_name, 'last_name'  => $last_name, 'user_name'  => $user_name,
                                        'email' => $user_name.'@tedata.net', 'password' => 'e10adc3949ba59abbe56e057f20f883e',
                                        'theme'=>'oneorzero', 'language'=>'English', 'show_header'=>'Yes', 'show_graphics'=>'Yes',
                                        'home_controller'=>'app_oneorzerohelpdesk_main', 'home_controller_name'=>'OneOrZero Help Desk',
                                        'role'=>'4', 'settings'=>'{SHOW-HIDE=TRUE}', 'created'=>$time,);
                                    $new_user_id = $this->users_model->add($user_data);
                                    $user_groups = array('user_id'=>$new_user_id, 'groups'=>$groups_id);
                                    $this->users_model->add_new_groups_for_new_user($user_groups);
                                endif;
                                $resutArray[$key]['result'] = lang('users:succeed');
                                $resutArray[$key]['msg'] .= '';
                            else://validation on not valid groups
                                $resutArray[$key]['result'] = lang('users:failed');
                                $resutArray[$key]['msg'] = 'Not Valid Groups';
                            endif;
                        else:
                            //validation of empty username or group
                            $resutArray[$key]['result'] = lang('users:failed');
                            $resutArray[$key]['msg'] = 'User Name or Group empty';
                        endif;
                    endif;
                endforeach;
            endif;
        endif;
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $resutArray;
        $this->data['main_content'] = 'users/add_bulk_users';
        $this->data['title']        = 'Add Bulk Users To Specific Group';
        $this->load->view('layouts/default',$this->data);
    }
    public function  store_user(){
      
        if(!$this->if_exist($_POST['user_name'])){
              
        $_POST['password']= '';
        $_POST['created'] = time();
        
        $_POST['created_by'] = $this->session->access_user_id;

        // Home controller
        $controllerArray = explode('}-{', $_POST['home_controller']);
       $_POST['home_controller'] = $controllerArray[0];
        $_POST['home_controller_name'] = $controllerArray[1];
        
                unset($_POST['submit_button'], $_POST['reset'], $_POST['user_id']);
               // print_r($_POST);
                 $_POST['settings'] = ($_POST['show_hide'] == "Yes") ? "{SHOW-HIDE=TRUE}" : "{SHOW-HIDE=FALSE}";
        unset($_POST['show_hide']);
       
        //print_r($_POST); die;
        $this->users_model->add($_POST);
       
      $this->showGroupMembership($_POST['user_name']);
      
       
         
       // echo $this->input->post('user_name');        print_r($this->input->post());
        }
 else {
            $this->data['username1'] =$_POST['user_name'].'is  aleardy exist';
     $this->data['js'] = array('users/js/common.js','users/js/jquery-1.3.2.min.js','users/js/sorttable.js');
        
        $this->data['main_content'] = 'users/create_new_user';
       
            
      
        $this->load->view('layouts/default',$this->data);
 }
        
    }
public function  showGroupMembership($userName = ''){
    
 $user_id=$this->if_exist($userName);
 $groups_user=$this->get_user_group($user_id);
  $this->load->model('groups/Groups_model');
 $all_groups=$this->Groups_model->get_all_groups();
         
$this->data['js'] = array('users/js/common.js','users/js/jquery-1.3.2.min.js','users/js/sorttable.js');
$this->data['main_content'] = 'users/groups_user';
        $this->data['title']  = 'Group Membership: '.$userName.'';
        $this->data['all_groups']=$all_groups;
        $this->data['user_id']=$user_id;
        $this->load->view('layouts/default',$this->data);
 
}
public function  updateGroupMembership($userID=''){
  
    if(!empty($userID)){
     $groups = '}-{';
    
    foreach ($_POST['groups'] as $fieldValue) {
        $groups .= $fieldValue . '}-{';
    }
    $columnArray['groups'] = $groups;
    $columnArray['user_id'] = $userID;
    $this->users_model->add_new_groups_for_new_user($columnArray);
    $this->data['js'] = array('users/js/common.js','users/js/jquery-1.3.2.min.js','users/js/sorttable.js');

        $this->data['title']  = 'information';
        $this->data['main_content'] = 'users/GroupMembership';
        
        $this->load->view('layouts/default',$this->data);
    }
   
}


/**
     * Add bulk groups to users by excel sheet in specific group
     */
    public function bulk_add_groups_to_users()
    {
        
        $this->load->model('groups/groups_model');
        $uploadButton= $this->input->post('upload_button');
        $resutArray = array();
        if($uploadButton == 'Upload')
        {
            $file_name = $this->session->access_user_id."_".date('m-d-Y_h_i_s_a');
            $upload_path = './uploads/users/add_group_to_user';
            $allowed_types = 'csv';
            $field_name = 'users_file';
            $redirect = 'users/bulk_add_groups_to_users';
            $upload_res = $this->files->upload_file($file_name,$upload_path,$allowed_types,$field_name,$redirect);
           
            if($upload_res)
            {
                $file_path = './uploads/users/add_group_to_user/'.$file_name.'.'.$allowed_types;
                $type = '4';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                foreach($sheetData as $key=>$row)
                {
                    if($key > 1)
                    {
                        $group_id = '';
                        $user_name= strtolower(htmlspecialchars(trim($row['A'])));
                        $groups = htmlspecialchars(trim($row['B']));
                        $user_id = $this->users_model->get_id_by_name($user_name);
                        $user_groups = $this->users_model->get_user_group($user_id);
                        $resutArray[$key]['user_name'] = $user_name;
                        $resutArray[$key]['groups'] = $groups;
                        if(! empty($user_name) AND ! empty($groups))
                        {
                            if(isset($user_id))
                            {
                                $groups_names = explode(',', $groups);
                                $not_found_groups = "";
                                $exist_groups = "";
                                $added_groups = "";
                                foreach ($groups_names as $group_key => $value)
                                {
                                    $res = $this->groups_model->get_group_id(trim($value));
                                    if( ! empty($res))
                                    {
                                        $group_id[$group_key] = $res;
                                        if(in_array($group_id[$group_key], $user_groups))
                                        {
                                            $exist_groups .= $value.', ';
                                        }
                                        else
                                        {
                                            $add_groups[$group_key] = $group_id[$group_key];
                                            $added_groups .= $value.', ';
                                        }
                                    }
                                    else
                                    {
                                        $not_found_groups .= $value.',';
                                    }
                                }
                                $resutArray[$key]['msg'] = '';
                                if(!empty($added_groups))
                                {
                                    $resutArray[$key]['msg'] .= 'this User added in Group :'.rtrim($added_groups,',');
                                }
                                if(!empty($exist_groups))
                                {
                                    $resutArray[$key]['msg'] .= 'this User already in Group :'.rtrim($exist_groups,',');
                                }
                                if(!empty($not_found_groups))
                                {
                                    $resutArray[$key]['msg'] .= 'this Group Not Found: '. rtrim($not_found_groups,',');
                                }
                                if(!empty($add_groups))
                                {
                                    $groups_id = implode('}-{', $add_groups)."}-{";
                                    $this->users_model->add_group_to_user($groups_id, $user_id);
                                    $resutArray[$key]['result'] = lang('users:succeed');
                                    $resutArray[$key]['msg'] .= '';


                                }
                                else
                                {//validation on not valid groups
                                    $resutArray[$key]['result'] = lang('users:failed');
                                    $resutArray[$key]['msg'] .= '';
                                }
                            }
                            else
                            {
                                $resutArray[$key]['result'] = lang('users:failed');
                                $resutArray[$key]['msg'] = 'User Not Found';
                            }
                        }
                        else
                        {
                            //validation of empty username or group
                            $resutArray[$key]['result'] = lang('users:failed');
                            $resutArray[$key]['msg'] = 'User Name or Group empty';
                        }
                    }
                }
            }

        }
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $resutArray;
        $this->data['main_content'] = 'users/add_group_to_bulk_users';
        $this->data['title']        = 'Add Groups To Bulk Users';
        $this->load->view('layouts/default',$this->data);
    }

    /**
     * Remove specific group from bulk users
     */
    public function bulk_remove_user_from_groups()
    {
        $this->load->module('groups');
        //$this->load->model('groups/groups_model');
        $uploadButton= $this->input->post('upload_button');
        $resutArray = array();
        if($uploadButton == 'Upload')
        {
            $file_name = $this->session->access_user_id."_".date('m-d-Y_h_i_s_a');
            $upload_path = './uploads/users/remove_groups_from_users';
            $allowed_types = 'csv';
            $field_name = 'users_file';
            $redirect = 'users/bulk_remove_user_from_groups';
            $upload_res = $this->files->upload_file($file_name,$upload_path,$allowed_types,$field_name,$redirect);
            if($upload_res)
            {
                $file_path = './uploads/users/remove_groups_from_users/'.$file_name.'.'.$allowed_types;
                $type = '6';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                foreach($sheetData as $key=>$row)
                {
                    if($key > 1)
                    {
                        $group_id = '';
                        $user_name= strtolower(htmlspecialchars(trim($row['A'])));
                        $groups = htmlspecialchars(trim($row['B']));
                        $user_id = $this->users_model->get_id_by_name($user_name);
                        $resutArray[$key]['user_name'] = $user_name;
                        $resutArray[$key]['groups'] = $groups;
                        $user_current_groups = $this->groups->get_user_group_ids($user_id);
                        if(! empty($user_name) AND ! empty($groups))
                        {
                            if(isset($user_id))
                            {
                                $groups_names_to_delete = explode(',', $groups);
                                $res_to_delete = "";
                                $not_found_groups = "";
                                $deleted_groups = "";
                                $already_not_in_user_groups = "";
                                foreach ($groups_names_to_delete as $group_key => $value)
                                {
                                    $res = $this->groups_model->get_group_id(trim($value));

                                    if( ! empty($res))
                                    {
                                        $res_to_deletee[$group_key] = $res;
                                        if(in_array($res_to_deletee[$group_key], $user_current_groups))
                                        {
                                            $res_to_delete[$group_key] = $res;
                                            $deleted_groups .= $value.', ';
                                        }
                                        else
                                        {
                                            $already_not_in_user_groups .= $value.', ';
                                        }
                                    }
                                    else
                                    {
                                        $not_found_groups .= $value.',';
                                    }
                                }
                                $resutArray[$key]['msg'] = '';
                                if(!empty($deleted_groups))
                                {
                                    $resutArray[$key]['msg'] .= 'this User deleted from Group :'.rtrim($deleted_groups,',');
                                }
                                if(!empty($already_not_in_user_groups))
                                {
                                    $resutArray[$key]['msg'] .= 'this User already was not in Group :'.rtrim($already_not_in_user_groups,',');
                                }
                                if(!empty($not_found_groups))
                                {
                                    $resutArray[$key]['msg'] .= 'this Group Not Found: '. rtrim($not_found_groups,',');
                                }
                                if( ! empty($res_to_delete))
                                {

                                    $user_final_groups = array_diff($user_current_groups,$res_to_delete);
                                    if(! empty($user_final_groups))
                                    {
                                        $user_final_groups_str = "}-{".implode('}-{', $user_final_groups)."}-{";
                                    }else{
                                        $user_final_groups_str = "}-{";
                                    }
                                    $this->users_model->update_user_groups($user_final_groups_str, $user_id);
                                    $resutArray[$key]['result'] = lang('users:succeed');
                                    $resutArray[$key]['msg'] .= '';
                                }
                                else
                                {//validation on not valid groups
                                    $resutArray[$key]['result'] = lang('users:failed');
                                    $resutArray[$key]['msg'] .= '';
                                }

                            }
                            else
                            {
                                $resutArray[$key]['result'] = lang('users:failed');
                                $resutArray[$key]['msg'] = 'User Not Found';
                            }
                        }
                        else
                        {
                            //validation of empty username or group
                            $resutArray[$key]['result'] = lang('users:failed');
                            $resutArray[$key]['msg'] = 'User Name or Group empty';
                        }
                    }
                }
            }

        }
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $resutArray;
        $this->data['main_content'] = 'users/remove_user_from_groups';
        $this->data['title']        = 'Remove User From Groups';
        $this->load->view('layouts/default',$this->data);
    }

    public function get_user_group($user_id)
    {
        if(empty($user_id))
        {
            return FALSE;
        }
        $user_groups = $this->users_model->get_user_group($user_id);
        if( ! empty($user_groups))
        {
            return $user_groups;
        }
        return FALSE;
    }

    public function if_exist($user_name)
    {
        if(empty($user_name))
        {
            return FALSE;
        }
        $user_id = $this->users_model->get_id_by_name($user_name);
        if($user_id != '')
        {
            return $user_id;
        }
        return FALSE;
    }

    public function get_user($input)
    {
        if(empty($input))
        {
            return FALSE;
        }
        return $this->users_model->get_user($input);
    }

    /**
     *  show user status upload excel sheet
     */
    public function show_user_status()
    {
        $uploadButton= $this->input->post('upload_button');
        $user_name= $this->input->post('user_name');
        $resutArray = array();
        $modified = time();
        $modified_by = $this->session->access_user_id;

        if($uploadButton == 'Upload')
        {
            //file should (csv)
            $file_type = array('application/vnd.ms-excel','text/plain','text/csv','text/tsv');
            if (!in_array($_FILES['users_file']['type'],$file_type))
            {
                $this->session->set_flashdata('warning', 'The file type you are attempting to upload is not allowed.');
                $redirect = 'users/show_user_status';
                redirect($redirect);
            }
                $file_path = $_FILES['users_file']['tmp_name'];
                $sheetData = $this->files->read_excel_sheet($file_path);
                foreach($sheetData as $key=>$row)
                {
                    if($key > 1)
                    {
                        $user_name= htmlspecialchars(trim($row['A']));

                        $resutArray[$key]['user_name'] = $user_name;

                        if(isset($user_name))
                        {
                            $userData = $this->users_model->get_user_data($user_name);

                            if(sizeof($userData) > 0)
                            {
                                if($userData[0]->active == '1')
                                {
                                    $resutArray[$key]['result'] = lang('users:active');
                                }else{
                                    $resutArray[$key]['result'] = lang('users:not_active');
                                }
                            }else{
                                $resutArray[$key]['result'] = lang('users:user_not_found');
                            }

                        }else{
                            $resutArray[$key]['result'] = lang('users:user_name_value_not_valid');
                            continue;
                        }


                    }
                }
            $this->data['file_name'] = $_FILES['users_file']['name'];
            $this->data['excel_result'] = $resutArray;
            $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
                'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
                'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
                'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
                'users/js/show_user_status.js');
            $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        }
        elseif(isset($user_name))
        {
            $user_data = $this->users_model->get_user_data($user_name);
            $this->data['user_name'] = $user_name;
            if(sizeof($user_data) > 0)
            {
                if($user_data[0]->active == '1')
                {
                    $this->data['user_status'] = lang('users:active');
                }else{
                    $this->data['user_status'] = lang('users:not_active');
                }
            }else{
                $this->data['user_status'] = lang('users:user_not_found');
            }

        }
        $this->data['main_content'] = 'users/show_user_status';
        $this->data['title']        = lang('users:show_user_status');
        $this->load->view('layouts/default',$this->data);
    }
    public function  create_new_user(){
       
        
        $this->data['js'] = array('users/js/common.js','users/js/jquery-1.3.2.min.js','users/js/sorttable.js');
        
        $this->data['main_content'] = 'users/create_new_user';
       
            
      
        $this->load->view('layouts/default',$this->data);
    }
   
    /*update user info*/
    public function update_user_info($input_fun)
    {
    
    
    
        return $this->users_model->update_user_info($input_fun);
    }

   
   
   
    public function update_user(){
       
       $vlues['user_name']            = trim($_POST['user_name']);
        $controllerArray               = explode('}-{', $_POST['home_controller']);
        $vlues['home_controller']      = $controllerArray[0];
        $vlues['home_controller_name'] = $controllerArray[1];
        $user_id                       = $_POST['user_id'];
        if ($_SESSION['access_role_id'] != 1) {
            unset($_POST['role']); //Anti hack
            $user_id = $_SESSION['access_user_id'];
        }
        else {
            $vlues['role'] = $_POST['role'];
        }

        $row = $this->users_model->get_user_specific_data('settings', $user_id);
        if (strpos($row['settings'], "{SHOW-HIDE=TRUE}")) {
            if ($_POST['show_hide'] != "Yes") {
                $vlues['settings'] = str_replace("{SHOW-HIDE=TRUE}", "{SHOW-HIDE=FALSE}", $row['settings']);
            }
        }
        elseif (strpos($row['settings'], "{SHOW-HIDE=FALSE}")) {
            if ($_POST['show_hide'] == "Yes") {
                $vlues['settings'] = str_replace("{SHOW-HIDE=FALSE}", "{SHOW-HIDE=TRUE}", $row['settings']);
            }
        }
        else {
            $vlues['settings'] = ($_POST['show_hide'] == "Yes") ? "{SHOW-HIDE=TRUE}" : "{SHOW-HIDE=FALSE}";
        }
        unset($_POST['show_hide']);
        if ($_POST['first_name'] != '') {
            $vlues['first_name'] = $_POST['first_name'];
        }
        if ($_POST['last_name'] != '') {
            $vlues['last_name'] = $_POST['last_name'];
        }
        $vlues['modified']    = time();
        $vlues['modified_by'] = $_SESSION['access_user_id'];
        if ($_POST['password_ftype'] != '') {
            $vlues['password'] = md5($_POST['password_ftype']);
            unset($_POST['password_ftype'], $_POST['submit_button'], $_POST['reset'], $_POST['user_id'], $_POST['home_controller'], $_POST['password_confirm']); // CR# 12201
        }
        else {
            unset($_POST['submit_button'], $_POST['reset'], $_POST['user_id'], $_POST['home_controller'], $_POST['password_ftype'], $_POST['password_confirm']);
        }
        //print_r($vlues); die;
        /*         * * ** by fayrouz****** */
        $vlues['theme']         = $_POST['theme'];
        $vlues['language']      = $_POST['language'];
        $vlues['TeamLeader']    = $_POST['TeamLeader'];
        $vlues['show_header']   = $_POST['show_header'];
        $vlues['show_graphics'] = $_POST['show_graphics'];
        /*         * ****end****** */






        $this->users_model->update_user_data($vlues, $user_id);
        $this->data['js'] = array('users/js/common.js', 'users/js/jquery-1.3.2.min.js', 'users/js/sorttable.js');

        $this->data['title']        = 'update user';
        $this->data['main_content'] = 'users/update_user';
        $this->data['user_name']    = $vlues['user_name'];
        $this->load->view('layouts/default', $this->data);
    }
    public function edit_user($id=null){
       
        if(!is_numeric($id)){
           return false; 
        }
       
        $this->data['user']=$this->users_model->get_user_information($id);//get_user_specific_data
         $this->data['js'] = array('users/js/common.js','users/js/jquery-1.3.2.min.js','users/js/sorttable.js');
        
        $this->data['main_content'] = 'users/edit_user';
         $this->load->view('layouts/default',$this->data);
        
    }
                    public function get_group_users($group_id)
                {
                                return $this->users_model->get_group_users($group_id);
                }
  	 public function modification_bulk_users (){
                       
                $uploadButton= $this->input->post('upload_button');
                $time = time();
                $resutArray = array();
                if($uploadButton == 'Upload'):
                    $file_name = $this->session->access_user_id."_".date('m-d-Y_h_i_s_a');
                    $upload_path = './uploads/users/add';
                    $allowed_types = 'csv';
                    $field_name = 'users_file';
                    $redirect = 'users/add_bulk_users_to_group';
                    
                    $upload_res = $this->files->upload_file($file_name,$upload_path,$allowed_types,$field_name,$redirect);
                    
                    if($upload_res):
                         
                        $file_path = './uploads/users/add/'.$file_name.'.'.$allowed_types;
                        $type = '3';
                        
                        $sheetData = $this->files->read_excel_sheet($file_path, $type);

                        foreach($sheetData as $key=>$row):
                            if($key > 1):
                                $group_id = '';
                                  $old_user_name= strtolower(htmlspecialchars(trim($row['A'])))  ;
                                  $new_user_name = htmlspecialchars(trim($row['B']));

                                
                              $input['columns'] = "user_id";
                              $input['condition'] =   "user_name='$old_user_name'" ;
                              $user_id = $this->users_model->get_user($input);
                              $id = $user_id[0]->user_id;
                              
                              $input_fun['column'] =    array("user_name" => $new_user_name);// "user_name => redahishams"  ;
                              $input_fun['condition'] =  "user_id='$id'";
                              $this->users_model->update_user_info($input_fun);
                                 
                            endif;
                        endforeach;
                    endif;
                endif;

                $this->data['main_content'] = 'users/modification_bulk_users';
                $this->data['title']        =   'Modification Bulk Users' ;
                $this->load->view('layouts/default',$this->data);
        
        }              
public function show_users_for_groups(){
     
      $all_groups = $this->groups->get_all_groups();
       $this->load->model('groups/groups_model');
       if(!empty($_POST)){
         $groups=$_POST['group'];
         
    $r=$this->groups_model->get_groups($groups);
    
  
       
         
    $this->data['data']=$r;
    $this->data['grouped_selected']= $groups;
       }
      $this->data['groups'] = $all_groups;
      $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/dataTable.export.js');
    $this->data['main_content'] = 'users/show_users_for_groups';
        $this->data['title']        ='show users for groups';
        $this->load->view('layouts/default',$this->data);
}
//public function store_users_for_groups(){
//   
//     $this->data['groups'] = $all_groups;
//    $this->data['main_content'] = 'users/show_users_for_groups';
//        $this->data['title']        ='show users for groups';
//        $this->load->view('layouts/default',$this->data);
//    
//}
	
}
