<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** 
 * Searches controller for 
 *
 * @author		OSS Team TE Data
 * @author		OSS Dev Team
 * @package	 application\Modules\sr\Controllers
 *
 */
 
 
class Sr_controller extends MY_Controller {

    /**
     * Constructor method
     */
    public function __construct() {
        parent::__construct();
        $this->load->model('Sr_model');
        $this->load->helper('form');
        $this->load->module('sr');
        $this->load->library('form_validation');
    }
    
    public function index(){
        
        $this->load->helper(array('url'));
        $this->form_validation->set_rules('sr_id', 'sr_id', 'required|callback_username_check');
        $this->form_validation->set_rules('platform', 'platform', 'required');
        $this->form_validation->set_rules('creator_group', 'creator_group', 'required');
        $this->form_validation->set_rules('supporter_group', 'supporter_group', 'required');
        $this->form_validation->set_rules('status', 'status', 'required');
        $this->form_validation->set_rules('problem', 'problem', 'required');
        
        if ($this->form_validation->run($this) !== FALSE)
        {
            $data =  array(
                'id' => $this->input->post('sr_id'),
                'platform' =>  $this->input->post('platform') ,
                'creator_group' => $this->input->post('creator_group'),
                'supporter_group' => $this->input->post('supporter_group'),
                'status' => $this->input->post('status'),
                'problem' => $this->input->post('problem'),
                'service_type' => $this->input->post('service_type'),
                'matrix_flag' => $this->input->post('matrix_flag'),
                'active' =>  '1' ,
            );

            $this->Sr_model->add_new_sr($data);
            $this->session->set_flashdata('message', 'SR added successfully');
            redirect(base_url().'index.php/sr/Sr_controller', 'refresh');
        }

        $sr_type = $this->Sr_model->list_of_sr();
        $srs = array();
        foreach($sr_type as $srt_ypes){
            if($srt_ypes[matrix_flag] == '1')
                {
                        $srt_ypes[matrix_flag] = 'Set Validation';
                }
                else if($srt_ypes[matrix_flag] == '0')
                {
                        $srt_ypes[matrix_flag] = 'Pass Validation';
                }
            $checked = $this->check_valid_or_unvalid($srt_ypes['id'], $srt_ypes['platform']);
            if($checked == TRUE){
                array_push($srt_ypes, "Valid");
                 $srs[] = $srt_ypes;
            }else{
                array_push($srt_ypes, "Unvalid");
                 $srs[] = $srt_ypes;
            }
        }

        $this->data['sr_types'] = $srs;    
        $this->data['ajax_url'] = base_url() . 'index.php/sr/Sr_controller/ajax_add_sr';
        $this->load->module('groups');
        $this->data['groups'] =   $this->groups->get_all_groups(); 
        $this->load->module('statuses');
        $this->data['statuses'] =   $this->statuses->get_all_statuses();
        $this->load->module('problems');
        $this->data['problems'] =   $this->problems->_get_platform_problems('ADSL');
         
        $this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js'
        );
    
 
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
     
        $this->data['main_content'] = 'List_sr';
        $this->data['title'] = 'List of SR Type';
        $this->load->view('layouts/default', $this->data);    
    }
    
    //Custom validation methods 'callback_username_check'.
    public function username_check($str)
    {
        $sr_id = $this->input->post('sr_id');
        $platform = $this->input->post('platform');
        $check = $this->Sr_model->get_sr_data($sr_id , $platform);
        
        if (!empty($check->id)) {
            $this->form_validation->set_message(__FUNCTION__, 'platform you are entred already exist with the same SR!');
            return FALSE;
        }
        return TRUE;
                
    }

    public function edit_sr(){
        if($this->input->server('REQUEST_METHOD') == 'POST'){
             $sr_id = $this->input->get('sr_id');
             $paltform = $this->input->get('platform');
            if($sr_id == $this->input->post('sr_id') AND $paltform ==  $this->input->post('platform') ){
                $this->load->helper(array('url'));
                $this->form_validation->set_rules('creator_group', 'creator_group', 'required');
                $this->form_validation->set_rules('supporter_group', 'supporter_group', 'required');
                $this->form_validation->set_rules('status', 'status', 'required');
                $this->form_validation->set_rules('problem', 'problem', 'required');

                if ($this->form_validation->run($this) !== FALSE)
                {

                    $data =  array(
                        'id' => $this->input->post('sr_id'),
                        'platform' =>  $this->input->post('platform') ,
                        'creator_group' => $this->input->post('creator_group'),
                        'supporter_group' => $this->input->post('supporter_group'),
                        'status' => $this->input->post('status'),
                        'problem' => $this->input->post('problem'),
                        'service_type' => $this->input->post('service_type'),
                         'matrix_flag' => $this->input->post('matrix_flag'),
                        'active' =>  '1' ,
                    );
                    $sr_id = $this->input->post('sr_id');
                    $paltform = $this->input->get('platform');
                    $this->Sr_model->update_sr($data,$sr_id, $paltform); 

                    $this->session->set_flashdata('message', 'SR Updated successfully');
                    redirect(base_url().'index.php/sr/Sr_controller', 'refresh');
                }
            }
             $this->load->helper(array('url'));
                $this->form_validation->set_rules('sr_id', 'sr_id', 'required|callback_username_check');
                $this->form_validation->set_rules('platform', 'platform', 'required');
                $this->form_validation->set_rules('creator_group', 'creator_group', 'required');
                $this->form_validation->set_rules('supporter_group', 'supporter_group', 'required');
                $this->form_validation->set_rules('status', 'status', 'required');
                $this->form_validation->set_rules('problem', 'problem', 'required');

                if ($this->form_validation->run($this) !== FALSE)
                {

                    $data =  array(
                        'id' => $this->input->post('sr_id'),
                        'platform' =>  $this->input->post('platform') ,
                        'creator_group' => $this->input->post('creator_group'),
                        'supporter_group' => $this->input->post('supporter_group'),
                        'status' => $this->input->post('status'),
                        'problem' => $this->input->post('problem'),
                        'matrix_flag' => $this->input->post('matrix_flag'),
                        'active' =>  '1' ,
                    );
                    $sr_id = $this->input->post('sr_id');
                    $paltform = $this->input->get('platform');
                    $this->Sr_model->update_sr($data,$sr_id, $paltform); 

                    $this->session->set_flashdata('message', 'SR Updated successfully');
                    redirect(base_url().'index.php/sr/Sr_controller', 'refresh');
                }
                
        }
        $sr_id = $this->input->get('edit_id');
        $paltform = $this->input->get('platform');
        $this->data['sr_data'] = $this->Sr_model->get_sr_data($sr_id, $paltform); 
        $this->data['sr_type'] = $this->input->get('edit_id');
        $this->data['platform'] = $paltform;
        $this->data['sr_id'] = $this->input->get('edit_id');
         $this->load->module('groups');
         $this->data['groups'] =   $this->groups->get_all_groups();
         
         $this->load->module('statuses');
         $this->data['statuses'] =   $this->statuses->get_all_statuses();
        
         $this->load->module('problems');
         $this->data['problems'] =   $this->problems->_get_platform_problems('ADSL');
        
        $this->data['main_content'] = 'edite_sr';
        $this->data['title'] = 'List of SR Type';
        $this->load->view('layouts/default', $this->data);
    }
    
    public function delete_sr(){
         $sr_id = $this->input->get('delete_id');
         $paltform = $this->input->get('platform');
         $this->Sr_model->Delete_sr($sr_id, $paltform);
         $this->session->set_flashdata('message', 'SR Deleted successfully');
        redirect(base_url().'index.php/sr/Sr_controller', 'refresh');
    }
   
    public function check_valid_or_unvalid($sr, $paltform){
        $sr_data =  $this->Sr_model->get_sr_data($sr, $paltform); //get sr data 
        $creatr_group_id = $this->Sr_model->get_group_id($sr_data->creator_group)->group_id; // get from group id by group name 
        $supporter_group_id = $this->Sr_model->get_group_id($sr_data->supporter_group)->group_id;// get to group id by group name 
        $workflows = $this->Sr_model->check_workflow($creatr_group_id, $sr_data->platform);// get workkflow data by from group id and platform 
        $statuses = json_decode($workflows->status , true) ; 
        $problems = json_decode($workflows->problem , true) ;
        
        // check "to group" if exist
        $statuss = array();
        foreach($statuses as $key => $status){
            if($supporter_group_id == $key){
                $statuss[$key] = $status;
            }
        }
        // check "problems" if exist 
        $problemm = array();
        //echo $supporter_group_id;
        foreach($problems as $keys => $problem){
            if($supporter_group_id == $keys){
                $problemm[$keys] = $problem;
            }
        }

        if( empty($problemm) OR in_array($sr_data->problem , $problemm[$supporter_group_id])   ){
            $check_valid = "problem_valid";
        }else{
            $check_valid = "problem_unvali";
        }
  
        if(in_array($sr_data->status, $statuss[$supporter_group_id]) AND ($check_valid == "problem_valid") ){
            return TRUE;
        }else{
           return FALSE;
        }
            
    }
    
}
