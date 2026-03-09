<?php  defined('BASEPATH') OR exit('No direct script access allowed');
/**
*
*
*
*
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 6/4/2018
 * Time: 10:06 AM
 */

class Custom_field_groups_result extends MY_Controller{

    /**
     * Constructor method
     */

    
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Custom_field_groups_result_model");
        $this->load->model("search_model");
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));

        // load the group module
        $this->load->module("groups");
        // load custom field module
        $this->load->module("custom_fields");
    }
    
    

    public function index()
    {
       
        $this->data['reports']       = $this->search_model->all_reports();
         
        $this->data['groups']        = $this->groups->get_all_groups();
        $this->data['custom_fields'] = $this->search_model->get_all_custom_fields();
        $this->data['ajax_url']      = site_url('workflows/index');
        $this->data['js'] 	     = array('report-parameter/custom_field_result.js');
        $this->data['main_content']  = 'searches/admin/custom_field_result/custom_field_groups_result';
        $this->data['title']         = 'Custom Field Groups Result';
      
        $this->load->view('layouts/default',$this->data);

    }
    
    public function show_result()
    {
        
        $this->data["group_names"]     = $this->Custom_field_groups_result_model->get_all_group();
        $this->data["group"]           = $this->search_model->get_groups($this->input->post("report"));
        $this->data['custom_fields']   = $this->search_model->get_all_custom_fields();
        $this->data['group_id']        = $this->Custom_field_groups_result_model->get_group($this->input->post("report"));
        $this->data['ajax_url']        = site_url('workflows/index');
        $this->load->view('searches/admin/custom_field_result/result',$this->data);
    }   
    
    
    public function save(){
       
        $id =  $this->input->post("field_id"); 
        $check = $this->input->post("check") ;
        $$fields_checkedter = array();
        foreach($check as $checked){
          $fields_checked[] =  array(
               'created_at'          =>  time(),
               'created_by'          =>  $this->session->access_user_id ,
               'custom_field_id'     =>  $checked,
               'active'              =>  1,
               'name'                =>  $this->input->post("name[$checked]") ,
               'report_parameter_id' =>  $this->input->post("report") ,
               'group_security'      =>  $this->input->post("group_security") ,
               'label'               =>  $this->input->post("label[$checked]"),
               'related_table'       =>  $this->input->post("related[$checked]"),
               'sort'                =>  $this->input->post("sort[$checked]"),
            );
        }
        $this->Custom_field_groups_result_model->custom_field_update_insert($fields_checked,$id,$this->input->post("group_security"),$this->input->post("report"));
        redirect($this->config->item('base_url').'searches/admin/Custom_field_groups_result', 'refresh');
    }

}