<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
class Custom_field_groups extends MY_Controller {

    /**
     * Constructor method
     */
    public function __construct() {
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

    public function partial_custom_field() {
        $group_id = $this->input->post('group_id');
        $platform_id = $this->input->post('platform_id');
        $validations = $this->search_model->all_validations_names();
$this->data['group_id']= $group_id;
 $this->data['platform_id']=$platform_id;
        $this->data['validations'] = $validations;

        $fields = $this->search_model->retrieve_all_custom($group_id, $platform_id);
        $this->data['custom_fields'] = $this->search_model->get_all_custom();
        $this->data['fields'] = $fields;
        $this->data["check"] = true;
        $this->data["groupes"] = $this->groups->get_all_groups();

        $this->load->view('searches/admin/Custom_field_groups/partial/index', $this->data);
    }

    public function custom() {


        $this->data['reports'] = $this->search_model->all_reports();
        $this->data['groups'] = $this->groups->get_all_groups();
        $this->data['custom_fields'] = $this->search_model->get_all_custom_fields();
        $this->data['all_validation'] = $this->search_model->all_validations();

        $this->data['ajax_url'] = site_url('workflows/index');
        $this->data['js'] = array('report-parameter/report-parameters.js');
        $this->data['main_content'] = 'searches/admin/Custom_field_groups/report_groups';
        $this->data['title'] = 'Custom Field Groups';
        $this->load->view('layouts/default', $this->data);
    }

    public function add_custom_filed_in_group() {
        //  die('walid');
//        ini_set('display_errors', 1); 
//error_reporting(E_ALL);
        $this->load->module('platforms/platforms');
        $platforms = $this->platforms->all_platforms();





        $this->data["group_names"] = $this->Custom_field_groups_result_model->get_all_group();
        $this->data["groupes"] = $this->groups->get_all_groups();

        $this->data['group_id'] = $this->Custom_field_groups_result_model->get_group($this->input->post("report"));
        if ($this->input->is_ajax_request()) {

            if ($this->input->post('group_id') && $this->input->post('platform_id')) {
                //die('ddtt');


                echo $this->load->view('searches/admin/custom_field_groups/add_custom_filed_in_group', $this->data);
                //die('sstrt'); 
            }
//            } else{
//                 $this->load->helper('url');
//             $this->session->set_flashdata('message', '<div class="alert alert-danger">there is no platform selected</div>');
//
//            redirect('searches/admin/Custom_field_groups/add_custom_filed_in_group');
//            }
            exit;
        }
        $this->data['ajax_url'] = site_url('searches/admin/Custom_field_groups/partial_custom_field');

        $this->data['js'] = array('custom_field_groups/custom_field_groups.js');
        //ini_set('display_errors', 1);
        $this->data['main_content'] = 'searches/admin/Custom_field_groups/add_custom_filed_in_group';
        $this->data['title'] = 'add custom fileds in group';
        $this->data['platforms'] = $platforms;
        $this->load->view('layouts/default', $this->data);
    }

    public function add_custom_filed_in_group1() {
//      echo '<pre>';
//      print_r($this->input->post());
//      echo '</pre>';

        $custom_fields = $this->input->post('fields');
        $platforms = $this->input->post('platform_id');
//        echo '<pre>';
//        print_r($platforms);
//        echo '</pre>'; die;
        $group_id = $this->input->post('group_id');
        if (!empty($custom_fields) && !empty($platforms)) {




            foreach ($platforms as $key => $platform) {

                foreach ($custom_fields as $key => $field) {
                    $this->search_model->check_if_exist_filed($platform, $field, $group_id);

                    $required = $this->input->post('required[' . $key . ']');
                    $read_only = $this->input->post('read_only[' . $key . ']');
                    $display = $this->input->post('display[' . $key . ']');
                    $active = $this->input->post('active[' . $key . ']');
                    $order = $this->input->post('sort[' . $key . ']');
                    $validation_type_id = $this->input->post('validation[' . $key . ']');
                    //$enabled= $this->input->post('enabled[' . $key . ']');


                    $data_value = array(
                        'custom_field_id' => $field,
                        'group_id' => $group_id,
                        'platform_id' => $platform,
                        'order' => $order,
                        'required' => $required,
                        'readonly' => $read_only,
                        'display' => $display,
                        'active' => $active,
                        'validation_type_id' => $validation_type_id,
                        //'enabled'=>$enabled,
                        'create_at' => now(),
                        'create_by' => $this->session->access_user_id
                    );


                    //echo $order.'<br>';
                    $this->Custom_field_groups_result_model->add_custom_fields($data_value);
                    $this->session->set_flashdata('message', '<div class="alert alert-success">fields  have been added to group successfully. </div>');
                    $this->load->helper('url');
                }
            }
            redirect('searches/admin/Custom_field_groups/add_custom_filed_in_group');
        } else {
            $this->load->helper('url');
            $this->session->set_flashdata('message', '<div class="alert alert-danger">there is no fields selected</div>');

            redirect('searches/admin/Custom_field_groups/add_custom_filed_in_group');
        }
    }

    public function view_reports() {
        $data['reports_group'] = $this->search_model->group_of_report($this->input->post("report"));
        $data['custom_fields'] = $this->search_model->get_all_custom_fields();
        $data['all_validation'] = $this->search_model->all_validations();
        $data['all_groups'] = $this->Custom_field_groups_result_model->get_all_group();
        $data['report'] = $this->input->post("report");
        $report = $this->input->post("report");
        $group = $this->input->post("from_group");
        $data['custom'] = $this->search_model->custom_field_groups($report);

        echo $this->load->view('searches/admin/Custom_field_groups/show', $data, true);
    }

    // save all records in custom_fields_groups
    public function save() {

        $check = $this->input->post("check");
        $custome_rows = array();
        foreach ($check as $checked) {
            $custome_rows[] = array(
                'created_at' => time(),
                'created_by' => $this->session->access_user_id,
                'report_parameter_id' => $this->input->post("report"),
                'form_type' => '2',
                'group_id' => $this->input->post("from_group"),
                'custom_field_id' => $checked,
                'validation_type_id' => $this->input->post("validate[$checked]"),
                'sort' => $this->input->post("sort[$checked]"),
            );
        }

        $this->search_model->custom_field_update_insert($custome_rows, $this->input->post("from_group"));

        redirect($this->config->item('base_url') . 'searches/admin/Custom_field_groups/custom', 'refresh');
    }

}
