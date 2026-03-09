<?php  defined('BASEPATH') OR exit('No direct script access allowed');

/**
*
*
*
*
*
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 5/29/2018
 * Time: 10:6 AM
 */




class Custom_field_groups extends MY_Controller{
    /**
     * Constructor method
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('search_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));

        // load the group module
        $this->load->module("groups");
        // load the statues module
        $this->load->module('statuses');
        // load custom field module
        $this->load->module("custom_fields/Custom_fields");
        // load group_model 
        $this->load->model('groups_report');
        
        $this->load->model('Custom_field_groups_result_model');
        
    }


    public function custom(){

       
        $this->data['reports']        = $this->search_model->all_reports();
        $this->data['groups']         = $this->groups->get_all_groups();
        $this->data['custom_fields']  = $this->search_model->get_all_custom_fields();
        $this->data['all_validation'] = $this->search_model->all_validations();
        
        $this->data['ajax_url']       = site_url('workflows/index');
        $this->data['js'] 	      = array('report-parameter/report-parameters.js');
        $this->data['main_content']   = 'searches/admin/Custom_field_groups/report_groups';
        $this->data['title']          = 'Custom Field Groups';
        $this->load->view('layouts/default',$this->data);

    }


    public function view_reports()
    {
        $data['reports_group']  = $this->search_model->group_of_report($this->input->post("report"));
        $data['custom_fields']  = $this->search_model->get_all_custom_fields();
        $data['all_validation'] = $this->search_model->all_validations();
        $data['all_field_types']= $this->search_model->get_all_field_types();
        $data['all_groups']     = $this->Custom_field_groups_result_model->get_all_group();
        $data['report']         = $this->input->post("report");
        $report                 = $this->input->post("report");
        $group                  = $this->input->post("from_group");
        $data['custom']         = $this->search_model->custom_field_groups($report);
        
        echo  $this->load->view('searches/admin/Custom_field_groups/show',$data, true);
    }

    // save all records in custom_fields_groups
    public function save()
    {
        
        $check = $this->input->post("check");
        $custome_rows = array();
       foreach($check as $checked){
           $custome_rows[] = array(
               'created_at'             => time() ,
               'created_by'             => $this->session->access_user_id ,
               'report_parameter_id'    => $this->input->post("report") ,
               'form_type'              =>  '2'  ,
               'group_id'               => $this->input->post("from_group") ,
               'custom_field_id'        => $checked ,
               'validation_type_id'     => $this->input->post("validate[$checked]"),
               'sort'                   => $this->input->post("sort[$checked]"),
                'field_type'             => $this->input->post("field_type[$checked]"),
           );
       }

        $this->search_model->custom_field_update_insert($custome_rows,$this->input->post("from_group"));
        
        redirect($this->config->item('base_url').'searches/admin/Custom_field_groups/custom', 'refresh');
    }

}