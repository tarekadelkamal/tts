<?php defined('BASEPATH') OR exit('No direct script access allowed');
   
/**
 * Get_bulk_last_comment controller for the Get_bulk_last_comment module
 *
 * @author       OSS Dev Team
 * @package  Modules\Get_bulk_last_comment\Controllers
 */
class Get_bulk_last_comment extends MY_Controller {

    /*
     * Constructor method
     */
    public function __construct()
    {
        parent::__construct();

        // Load the required classes
        $this->load->module('users');
        $this->load->model('users_model');
        $this->lang->load('users/users');
        $this->load->library('form_validation');
		$this->lang->load('tickets/tickets');
        $this->lang->load('users');
        $this->load->module('files');
    }

    /**
     *  actvie and deactivate bulk of users by excel sheet
     */
    public function get_last_comment()
    {
        $uploadButton= $this->input->post('upload_button');
        $resutArray = array();
        $modified = time();
        $modified_by = $this->session->access_user_id;
        if($uploadButton == 'Upload')
        {
            $file_name = $this->session->access_user_id."_".date('m-d-Y_h_i_s_a');
            $upload_path = './uploads/tickets/show_bulk_last_comment/';
            $allowed_types = 'csv';
            $field_name = 'users_file';
            $redirect = 'tickets/admin/get_bulk_last_comment/get_last_comment';
            $upload_res = $this->files->upload_file($file_name,$upload_path,$allowed_types,$field_name,$redirect);

            if($upload_res)
            {
                $file_path = './uploads/tickets/show_bulk_last_comment/'.$file_name.'.'.$allowed_types;
                $type = '10';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                
                foreach($sheetData as $key=>$row)
                {
                    if($key > 1)
                    {
                        $ticket_id= htmlspecialchars(trim($row['A']));
                        $user_name = htmlspecialchars(trim($row['B']));

                        $resutArray[$key]['ticket_id'] = $ticket_id;
                        $resutArray[$key]['user_name'] = $user_name;


                        if(isset($ticket_id))
                        {
                        	if(isset($user_name))
                      		{
    	                        $user_id = $this->users_model->get_id_by_name($user_name);
							}
							$this->load->module('logs/core_log');
           					$res = $this->core_log->_get_ticket_last_log($ticket_id, $user_id);
							if($res)
                            {
                                $resutArray[$key]['result'] = $res['log_text'];
                            }
                            
                        }
                    }
                }

            }

        }
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $resutArray;
        $this->data['main_content'] = 'tickets/admin/get_last_comment';
        $this->data['title']        = lang('tickets:get_last_comment');
		$this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/show_report.js');
		$this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'templates/partials/css/template_modal.css');
        $this->load->view('layouts/default',$this->data);
    }

}
