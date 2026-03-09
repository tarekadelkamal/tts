<?php
defined('BASEPATH') OR exit('No direct script access allowed');



/**
 * Searches controller for 
 *
 * @author		OSS Team TE Data
 * @author		OSS Dev Team
 * @package	 application\Modules\Searches\Controllers
 *
 */
class Searches extends MY_Controller {

    /**
     * Constructor method
     */
    public function __construct() {
        parent::__construct();
        $this->load->model('search_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
        $this->load->model('custom_fields/custom_field_model');
        $this->load->module('users');
    }

    /**
     * Show Search criteria
     */
    public function index($report_parameter_id) {
        // Redirect URL after submit
        $this->session->set_userdata('referred_from', current_url());
        $data['report_id'] = $report_parameter_id;
        $this->load->module('reports');
        ////////
        $report_parameters = $this->search_model->get_report_parameters($report_parameter_id);
        $sdm = $report_parameters['SDM'];
        $data['report_id'] = $report_parameters['id'];
        ///////
        $report_templates = json_decode($report_parameters['template_id'], TRUE);
        $group_id = $report_parameters['group_id'];
        $data['report_group_id'] = $group_id;
        $data['selected_platform'] = $this->input->post('custom_field_19');
        $form_type = '2';
        $get_access_fields = $this->custom_field_model->get_access_fields($form_type, $report_parameter_id);
        $this->load->module('groups/groups');
        $group_name = $this->groups->get_group_name_by_id($group_id);
        $data['groups'] = $this->groups->get_report_groups();
        $this->load->module('custom_fields');
        $data['NOC_categories'] = $this->custom_fields->_get_all_menu_values('66');
        foreach ($get_access_fields as $values) {
            if (isset($values['validation_type_id'])) {
                $this->form_validation->set_rules($values['name'], $values['label'], $values['validation_type_name']);
                $validation = TRUE;
            }
        }
        if ($this->form_validation->run() OR ( $this->input->post() && $validation != TRUE)) {
            $search_result_name = $this->custom_field_model->get_result_fields($report_parameter_id);

            $data_search = array();
            foreach ($get_access_fields as $data_access_field) {
                if ($this->input->post($data_access_field['name'])) {
                    $data_search[$related_table . $data_access_field['name']] = $this->input->post($data_access_field['name']);
                }
            }
            if (isset($data_search[custom_field_31])) {
                $data_search[custom_field_8] = $data_search[custom_field_31];
                unset($data_search[custom_field_31]);
            }
             if (isset ($data_search[zones]))
            {
                            $this->load->module('zones');
                            $zone_areacodes = $this->zones->get_area_codes_by_zone($data_search[zones]);
                            $data_search[areacode] = $zone_areacodes;
                            unset($data_search[zones]);
            }   
            $data_search['aims_items.group_security'] = $group_id;
            $data_search_columns = array();
            // Select data from tables
            foreach ($search_result_name as $key => $value) {
                if ( ! property_exists(json_decode($value['user_id']), $this->session->access_user_id) && $value['type'] == 'hidden')
                {
                    continue;
                }
                else
                {   
                    if ($value['type'] == 'aggregate_function') {
                        $data_search_columns[] = $value['name'];
                    } else {
                        $counter = array();
                            if(empty($value['related_table'])){
                                $counter[$value['name']] = 1 ;
                                unset($value['name']);                                        
                            }else{
                                $data_search_columns[] = $value['related_table'].'.'.$value['name'];
                            }
                    }
                     $data['counter'] = $counter;
                }
            }
            $this->load->module('templates/templates');
            unset($input);
            $input['columns'][] = '*';
            $input['condition'] = "template_id in (" . implode(",", $report_templates) . ")";
            $data['report_templates'] = $this->templates->_get_template($input);
            $user_roles = array('2' => 'Administrator', '3' => 'Manager', '4' => 'User', '5' => 'Viewer');
            $data['user_roles'] = $user_roles;
            $data['get_template_url'] = base_url() . "/index.php/templates/ajax_get_template";
            $data['ticket_apply_template_url'] = base_url() . "/index.php/templates/ajax_ticket_apply_template";
            $other_data['group_name'] = $group_name;
            $other_data['group_id'] = $group_id;
            $data_searchs = array('data_search' => $data_search, 'data_search_columns' => $data_search_columns, 'other_data' => $other_data);
            $ticket_by_search_res = $this->search_model->get_ticket_quick_search($data_searchs);
            // unset($search_result_name['custom_field_28']);
            // unset($search_result_name['custom_field_54']);
            $data['search_result_name'] = $search_result_name;
            $data['search_tickets'] = $ticket_by_search_res;
            $data['data_search_columns'] = $data_search_columns;
        }

        $cmp = function($a, $b) {
            return $a['sort'] - $b['sort'];
        };
        usort($get_access_fields, $cmp);
        $data['get_access_fields'] = $get_access_fields;

        foreach ($get_access_fields as $value_access_field) {
            if ($value_access_field['type'] == 'dropdown') {
                switch ($value_access_field['name']) {
                    case 'user_security':
                        $this->load->module('users');
                        $data[$value_access_field['name']] = $this->users->get_group_users($group_id);
                        break;
                    case 'custom_field_3':
                      $status = array();
                            $i =1;
                            if(!empty($report_parameters['status'])){ // check if report have all status or specify status 
                                $statuses =  (array) json_decode($report_parameters['status']);
                                foreach ($statuses as $key => $value) {
                                        $status[$i]->id = $value;
                                        $status[$i]->name = $value;
                                        $i++;
                                }
                            }else{
                        $this->load->module('statuses');
                        $statuses = $this->statuses->get_all_statuses();
                        $status = array();
                        $i = 1;
                        foreach ($statuses as $key => $value) {
                            $status[$i]->id = $value->menu_value;
                            $status[$i]->name = $value->menu_value;
                            $i++;
                        }
                    }
                        $data[$value_access_field['name']] = $status;
                        break;
                    case 'custom_field_19':
                        $this->load->module('platforms');
                        $data[$value_access_field['name']] = $this->platforms->_get_all();
                        break;
                    case 'custom_field_10':
                        $on_call[] = (object) array('id' => 'Yes', 'name' => 'Yes');
                        $on_call[] = (object) array('id' => 'No', 'name' => 'No');
                        $data[$value_access_field['name']] = $on_call;
                        break;
                    case 'custom_field_2':
                        $this->load->module('tickets/priorities');
                        $priorities = $this->priorities->_get_all();
                        $priority = array();
                        $i = 1;
                        foreach ($priorities as $key => $value) {
                            $priority[$i]->id = $value->menu_value;
                            $priority[$i]->name = $value->menu_value;
                            $i++;
                        }
                        $data[$value_access_field['name']] = $priority;
                        break;
                    case 'zones':
                        $this->load->module('zones');
                        $zones = $this->zones->_get_all_zones($sdm);
                        $zone = array();
                        $i = 1;
                        foreach ($zones as $key => $value) {
                            $zone[$i]->id = $value->Id;
                            $zone[$i]->name = $value->zone;
                            $i++;
                        }
                        $data[$value_access_field['name']] = $zone;
                        break;
                    case 'areacode':
                        $areaCodeArray = array('2' => '02 - Cairo', '3' => '03 - Alexandria', '13' => '013 - Qaliobia', '15' => '015 - El3sher Men Ramadan', '18' => '018 - Badrasheen'
                            , '40' => '040 - Gharbia', '45' => '045 - Behira', '46' => '046 - Marsa Matrouh', '47' => '047 - Kafr El-Sheikh', '48' => '048 - Menoufia', '50' => '050 - Daqahlia'
                            , '55' => '055 - Sharkia', '57' => '057 - Damietta', '62' => '062 - Suez', '64' => '064 - Ismalia', '65' => '065 - Red Sea', '66' => '066 - Port Said'
                            , '68' => '068 - North Sinai', '69' => '069 - South Sinai', '82' => '082 - Beni Souif', '84' => '084 - Fayoum', '86' => '086 - Menia', '88' => '088 - Assiut'
                            , '92' => '092 - El Wady El Gedied', '93' => '093 - souhag', '95' => '095 - Luxor', '96' => '096 - Quina', '97' => '097 - Aswan');
                        $areaCode = array();
                        $i = 1;
                        foreach ($areaCodeArray as $key => $value) {
                            $areaCode[$i]->id = $key;
                            $areaCode[$i]->name = $value;
                            $i++;
                        }
                        $data[$value_access_field['name']] = $areaCode;
                        break;
                    case 'custom_field_66':
                        $this->load->module('custom_fields');
                        $NOC_categories = $this->custom_fields->_get_all_menu_values('66');
                        $NOC_category = array();
                        $i = 1;
                        foreach ($NOC_categories as $key => $value) {
                            $NOC_category[$i]->id = $value->menu_value;
                            $NOC_category[$i]->name = $value->menu_value;
                            $i++;
                        }
                        $data[$value_access_field['name']] = $NOC_category;
                        break;
                         case 'custom_field_68':
                        $this->load->module('custom_fields');
                        $sources = $this->custom_fields->_get_all_menu_values('68');
                        $source = array();
                        $i =1;
                        foreach ($sources as $key => $value) {
                            $source[$i]->id = $value->menu_value;
                            $source[$i]->name = $value->menu_value;
                            $i++;
                        }
                        $data[$value_access_field['name']] = $source;
                        break;
                    default:
                        break;
                }
            }
        }
        $this->data['view_all_last_update'] = 1;
        if ($report_id == 5 || sizeof($exchange_id) == 1) {
            $this->data['view_all_last_update'] = 1;
        }
        $this->data['get_ticket_last_log_url'] = base_url() . "/index.php/searches/ajax_get_ticket_last_log";
        $data['ajax_pops_url'] = site_url('pops/api/pops/get_pop_by_platform');
        $data['ajax_problems_url'] = site_url('problems/api/problems/get_problem_by_platform');
        $data['main_content'] = 'searches/index';
        $data['title'] = 'Search Tickets - Trouble ticketing System';
        $data['get_group_supporters_url'] = base_url() . "/index.php/reports/ajax_get_group_supporters";
        $data['get_group_statuses_url'] = base_url() . "/index.php/reports/ajax_get_group_statuses";
        $data['js'] = array('platform/js/exchange.js', 'platform/js/problem.js', 'js/window_open.js', 'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/show_report.js',
            'templates/partials/js/template_modal.js',
            'searches/js/get_report_search_form.js',
            'searches/js/show_report.js');
        $this->data['get_exchange_url'] = base_url()."index.php/searches/ajax_get_zone_exchanges";
        $data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'templates/partials/css/template_modal.css');
        $data = array_merge($data, $this->data);
        $this->load->view('layouts/default', $data);
    }

    public function ajax_get_sub_location_id() {
        $location_id = $this->input->post('location_id');
        $this->load->model('ticket_model');
        $sub_location_id = array();
        $sub_location_id = $this->ticket_model->ajax_get_sub_location_id($location_id);
        if ($sub_location_id != 0) {
            echo json_encode($sub_location_id);
        }
        exit();
    }

    /**
     * Show Search criteria
     */
    public function search_ticket_te() {
        $search_button = $this->input->post('search_button');
        $data_search['area_code'] = $this->input->post('area_code');
        $data_search['dsl_phone'] = $this->input->post('dsl_phone');
        if ($search_button == 'search') {
            $serach_result = $this->search_model->get_ticket_search($data_search);
            $this->data['serach_results'] = $serach_result;
            //print_r($serach_result);die("con");
        }
        $this->data['main_content'] = 'searches/search_te';
        $this->data['title'] = 'search TE';
        $this->load->view('layouts/default', $this->data);
    }

     public function ajax_get_zone_exchanges() {
        if ($this->input->is_ajax_request()) {
            $zoneId = $this->input->get('zoneId');
            $report_id = $this->input->get('report_id');
            $platform = $this->input->get('platform');
            $report_parameters = $this->search_model->get_report_parameters($report_id);
            $SDM = $report_parameters['SDM'];
            $FCC = $report_parameters['FCC'];
            if ($zoneId > '0') {
                $this->load->module('pops/pops');
                $res = $this->pops->_get_zone_exchanges($zoneId, $SDM, $FCC, $platform);
                exit(json_encode($res));
                
            }
        }
        return false;
    }
    
    public function ajax_get_ticket_last_log() {

        if ($this->input->is_ajax_request()) {
            $ticket_id = $this->input->get('ticket_id');
            $this->load->module('logs/core_log');
            $res = $this->core_log->_get_ticket_last_log($ticket_id);
            exit(json_encode($res));
        }
        return false;
    }


}
