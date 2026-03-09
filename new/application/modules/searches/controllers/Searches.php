<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Searches controller for 
 *
 * @author      OSS Team TE Data
 * @author      OSS Dev Team
 * @package  application\Modules\Searches\Controllers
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
                        $this->load->model('user_actions/user_actions_model');
$this->load->module('statuses');
        
        $this->load->module('users');
    }
    
        
     public function custom(){
        
           $error = array();
        if($this->input->post()){
          
             $from = strtotime($this->input->post('date_from'));
            
              $plus_month =  strtotime("+1 month", $from);
              $mini_hour_from =  strtotime("-1 hour", now());
           
            $to =  strtotime($this->input->post('date_to'));
             $mini_hour_to =  strtotime("-1 hour", now());
            $selected_from = date("Y-m-d", $from);
            $selected_to = date("Y-m-d", $to);
            
            if($to  >  $plus_month){
              $error[] = "You selected To $selected_to And the   maximum duration [1 Month] After $selected_from ";
            }elseif(empty($from)) {
                $error[] = "Please Enter From Date";
            }elseif(empty($to)){
                 $error[] = "Please Enter To Date";
            }elseif($mini_hour_from <=  $from ){
                 $error[] = "minimum search (From) Time is one hour Before now";
            }
            else
            {
                $data_report =  $this->search_model->custom_report($from, $to);
                $data['data_report'] = $data_report; 
            }
           
        }
        $data['error'] =  $error;
        $data['main_content'] = 'searches/custom_search';
        $data['title'] = 'IU-Installation';
  $data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'templates/partials/css/template_modal.css','bower_components/datepicker/jquery.datetimepicker.css');
  
  
        $data['js'] = array('templates/partials/js/template_modal.js','bower_components/datepicker/jquery.datetimepicker.js','platform/js/exchange.js', 'platform/js/problem.js', 'js/window_open.js', 'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/show_report.js',
            );
        
       

        $data = array_merge($data, $this->data);
        $this->load->view('layouts/default', $data);
    }
    // export function 
    public function exportReport($report_parameter_id)
    {

        $this->session->set_userdata('referred_from', current_url());
        $data['report_id'] = $report_parameter_id;
        $this->load->module('reports');
        $report_parameters = $this->reports->get_report_parameters($report_parameter_id);
        $report_templates = json_decode($report_parameters['template_id'], TRUE);
        $group_id = $report_parameters['group_id'];
        $data['report_group_id'] = $group_id;
        $data['selected_platform'] = $this->input->get('custom_field_19');
        $form_type = '2';
        $get_access_fields = $this->custom_field_model->get_access_fields($form_type, $report_parameter_id);
        $this->load->module('groups/groups');
        $group_name = $this->groups->get_group_name_by_id($group_id);
        $data['groups'] = $this->groups->get_report_groups();
        $this->load->module('custom_fields');
        $data['NOC_categories'] = $this->custom_fields->_get_all_menu_values('66');
        $search_result_name = $this->custom_field_model->get_result_fields($report_parameter_id);

            $data_search = array();
            foreach ($get_access_fields as $data_access_field) {
                if ($this->input->get($data_access_field['name'])) {
                    $data_search[$related_table . $data_access_field['name']] = $this->input->get($data_access_field['name']);
                }
            }
            if (isset($data_search[custom_field_31])) {
                $data_search[custom_field_8] = $data_search[custom_field_31];
                unset($data_search[custom_field_31]);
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
                        $data_search_columns[] = $value['related_table'] . '.' . $value['name'];
                    }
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
            $ticket_by_search_res = $this->search_model->get_ticket_quick_search_all_records($data_searchs);
            if($report_parameter_id == '17')
            {
                $fileName = 'output'.'.csv'; 
            }
            else {
                $fileName = 'ReportData-'.time().'.csv'; 
            }
            // load excel library
            $this->load->library('lib/excel');
            $objPHPExcel = new PHPExcel();
            
            $objPHPExcel->setActiveSheetIndex(0);
            $col = 0;
            foreach($search_result_name as $key=>$val)
            {
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, 1, $val['label']);
                $col++;
            }
            if($report_parameter_id == '17')
            {
                $service_active_array = array("MSAN Code");
                
                for($z=0;$z<1;$z++)
                {
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, 1, $service_active_array[$z]);
                    $col++;
                }
            }
            
            
            
            $rowCount = 2;
            $columnsNames = null;
            if(count($ticket_by_search_res) > 0) $columnsNames = array_keys($ticket_by_search_res[0]);
            //print_r($ticket_by_search_res);die;
            foreach ($ticket_by_search_res as $search_ticket)
            {
                $col = 0;
                foreach($columnsNames as $key=>$value)
                {
                    if ($value == 'custom_field_7' OR $value == 'transfareDate' OR $value == 'create_date' OR ( $value == 'custom_field_64' && $search_ticket["custom_field_64"] != '0' )) 
                    {
                        $cell_value = htmlspecialchars(date($this->config->item('log_date_format'), $search_ticket[$value]), ENT_QUOTES, 'UTF-8');
                    }
                    elseif ($value == 'ClosedByTeamLead') 
                    {
                        if($search_ticket[$value] == '2')
                            {
                                $cell_value ='N';
                            }
                            elseif ($search_ticket["ClosedByTeamLead"]=='1'){
                                $cell_value = 'Y';
                            }
                            else {
                                $cell_value = '';
                            }
                    }
                    else
                    {
                        $cell_value = $search_ticket[$value];
                    }
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $rowCount, $cell_value);
                    $col++;
                }
                if($report_parameter_id == '17')
                {
                    if(isset($search_ticket['custom_field_38'])){
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $rowCount, $search_ticket['custom_field_38']);
                    }
                    $col++;
                }
                $rowCount++;
                
            }
            
            $object_writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename='.$fileName);
            ob_end_clean();
            $object_writer->save('php://output'); 
                    
    }

    /**
     * Show Search criteria
     */
    public function index($report_parameter_id) {
       //ini_set("memory_limit","256M");
        if(isset($_GET['type']))
        {
            $this->exportReport($report_parameter_id);
            exit;
        }
        // Redirect URL after submit
        $this->session->set_userdata('referred_from', current_url());
        $data['report_id'] = $report_parameter_id;
        $this->load->module('reports');
        $report_parameters = $this->reports->get_report_parameters($report_parameter_id);
        $report_templates = json_decode($report_parameters['template_id'], TRUE);
        $group_id = $report_parameters['group_id'];
        $data['report_group_id'] = $group_id;
        $data['selected_platform'] = $this->input->get('custom_field_19');
        $form_type = '2';
        $get_access_fields = $this->custom_field_model->get_access_fields($form_type, $report_parameter_id);
        $this->load->module('groups/groups');
        $group_name = $this->groups->get_group_name_by_id($group_id);
        $data['groups'] = $this->groups->get_report_groups();
        $this->load->module('custom_fields');
        $data['NOC_categories'] = $this->custom_fields->_get_all_menu_values('66');

        $this->form_validation->set_data($this->input->get());
        foreach ($get_access_fields as $values) {
            if (isset($values['validation_type_id'])) {
                $this->form_validation->set_rules($values['name'], $values['label'], $values['validation_type_name']);
                $validation = TRUE;
            }
        }
        if (($this->form_validation->run() OR ( $this->input->get() && $validation != TRUE)) OR $report_parameter_id == 17) {
            //pagination
            $this->load->library('pagination');
            // load URL helper
            $this->load->helper('url');
            $params = array();
            $limit_per_page = 50;
            if($report_parameter_id == 14 || $report_parameter_id == 19 || $report_parameter_id == 16 || $report_parameter_id == 44 || $report_parameter_id == 46 || $report_parameter_id == 47 || $report_parameter_id == 15 || $report_parameter_id == 18 || $report_parameter_id == 45)
            {
                $limit_per_page = 0;
            }
            $current_page = $this->input->get('page',0);
            
            $search_result_name = $this->custom_field_model->get_result_fields($report_parameter_id);

            $data_search = array();
            foreach ($get_access_fields as $data_access_field) {
                if ($this->input->get($data_access_field['name'])) {
                    $data_search[$related_table . $data_access_field['name']] = $this->input->get($data_access_field['name']);
                }
            }
            if (isset($data_search[custom_field_31])) {
                $data_search[custom_field_8] = $data_search[custom_field_31];
                unset($data_search[custom_field_31]);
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
                        $data_search_columns[] = $value['related_table'] . '.' . $value['name'];
                    }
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
            /*if($report_parameter_id == '17'){
                $data_search_columns[] = "msan_hostname";
                $data_search_columns[] = "msan_tedata_ip";
            }*/
             $data_searchs = array('data_search' => $data_search, 'data_search_columns' => $data_search_columns, 'other_data' => $other_data);
            if($report_parameter_id == '17')
            {
                $ticket_by_search_res = $this->search_model->get_ticket_quick_search_for_noc($limit_per_page, $current_page,$data_searchs);
                $total_records = $this->search_model->get_ticket_quick_search_total_for_noc($data_searchs); 
            }else{
                $ticket_by_search_res = $this->search_model->get_ticket_quick_search($limit_per_page, $current_page,$data_searchs);
                $total_records = $this->search_model->get_ticket_quick_search_total($data_searchs);
            }
            
            $first_link  = preg_replace("/\&page=[0-9]+/i","",http_build_query($_GET));
            $config['base_url'] =$config['base_url'].'?'.$first_link;
            $all_statuses = $this->statuses->get_all_statuses();
            foreach($all_statuses as $item)
            {
                $arr[] = $item->menu_value;
            }
            $data['all_status'] = $arr;
            $config['total_rows'] = $total_records;
            $config['per_page'] = $limit_per_page;
            $config['enable_query_strings'] = TRUE;
            $config['page_query_string'] = TRUE;
            $config['use_page_numbers'] = TRUE;
            $config['reuse_query_string'] = TRUE;
            $config['query_string_segment'] = 'page';
            //$config['first_url'] = base_url() . "/index.php/reports/get_report_search_form/".$report_id."?page=1";
            
            $config['first_url'] = $config['base_url'].'?'.$first_link."&page=1";       
            $config["uri_segment"] = 4;
            $config['full_tag_open'] = "<ul class='pagination'>";
            $config['full_tag_close'] = '</ul>';
            $config['num_tag_open'] = '<li>';
            $config['num_tag_close'] = '</li>';
            $config['cur_tag_open'] = '<li class="active"><a href="#">';
            $config['cur_tag_close'] = '</a></li>';
            $config['prev_tag_open'] = '<li>';
            $config['prev_tag_close'] = '</li>';
            $config['first_tag_open'] = '<li>';
            $config['first_tag_close'] = '</li>';
            $config['last_tag_open'] = '<li>';
            $config['last_tag_close'] = '</li>';



            $config['prev_link'] = '<i class="fa fa-long-arrow-left"></i>  Previous Page';
            $config['prev_tag_open'] = '<li>';
            $config['prev_tag_close'] = '</li>';


            $config['next_link'] = 'Next Page  <i class="fa fa-long-arrow-right"></i>';
            $config['next_tag_open'] = '<li>';
            $config['next_tag_close'] = '</li>';
            
            $this->pagination->initialize($config);
             $user_actions_attributes['url']=current_url();
             $inputs['columns'] = 'user_name';
            $inputs['condition'] = "user_id = ".$this->session->access_user_id;
            $user = $this->users->get_user($inputs);
            $user_actions_attributes['user_name']=$user[0]->user_name;//$this->permission_model->get_username($this->session->access_user_id); 
          // $d['criteria']=$this->session->userdata('last_query');
           $user_actions_attributes['criteria']=$this->session->userdata('last_query');
        
        //$old_report_id = array('1' => '4', '2' => '4014', '3' => '6214', '4' => '14567', '5' => '145671', '6' => '5', '7' => '66', '8' => '6');

        //$this->session->tickets_report_query = "";

        //$reportRes = $this->reports_model->get_report($group_id, $status_array, $zone_id, $exchange_id, $platform, $SDM, $FCC);
      
         
          
          
           $this->user_actions_model->add($user_actions_attributes);
         
            
             
            unset($search_result_name['custom_field_28']);
            unset($search_result_name['custom_field_54']);
            $data['search_result_name'] = $search_result_name;
            $data['search_tickets'] = $ticket_by_search_res;
            $data['data_search_columns'] = $data_search_columns;
            $data["links"] = $this->pagination->create_links();
        }

        $cmp = function($a, $b) {
            return $a['sort'] - $b['sort'];
        };
        usort($get_access_fields, $cmp);
        $data['get_access_fields'] = $get_access_fields;
    
    /*echo "<pre>";
    print_r($this->users->get_group_users($group_id));
    echo "</pre>";
    die('oki');*/
    
        foreach ($get_access_fields as $value_access_field) {
            if ($value_access_field['type'] == 'dropdown') {
                switch ($value_access_field['name']) {
                    case 'user_security':
                        if($report_parameter_id == 17)
                         {
                            $this->load->model('Users_model');
                            $data[$value_access_field['name']] = $this->Users_model->get_group_users_Noc($group_id);
                         }
                         else
                         {
                            $this->load->module('users');
                            $data[$value_access_field['name']] = $this->users->get_group_users($group_id);
                         }
                        break;
                    case 'custom_field_3':
                        $this->load->module('statuses');
                        $statuses = $this->statuses->get_all_statuses();
                        $status = array();
                        $i = 1;
                        foreach ($statuses as $key => $value) {
                            $status[$i]->id = $value->menu_value;
                            $status[$i]->name = $value->menu_value;
                            $i++;
                        }
                        $data[$value_access_field['name']] = $status;
                        break;
                    case 'custom_field_31':
                        $this->load->model('pops/Pops_model');
                        $exchanges = $this->Pops_model->list_pops();
                        $all_echange = array();
                        $i = 1;
                        foreach ($exchanges as $key => $value) {
                             
                            $all_echange[$i]->id = $value['POPId'];
                            $all_echange[$i]->name = $value['POPName'];
                            $i++;
                        }
                        $data[$value_access_field['name']] = $all_echange;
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
                        $zones = $this->zones->_get_all_zones();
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
                    default:
                        break;
                }
            }
        }

        $data['ajax_pops_url'] = site_url('pops/api/pops/get_pop_by_platform');
        $data['ajax_problems_url'] = site_url('problems/api/problems/get_problem_by_platform');
        if($report_parameter_id == 17)
        {
            $data['main_content'] = 'searches/Noc_bulk_report_view';
        }
        else
        {
            $data['main_content'] = 'searches/index';
        }
         $this->data['get_ticket_last_log_url'] = base_url() . "/index.php/searches/ajax_get_ticket_last_log";
        if($report_parameter_id == 17)
         {
             $data['title'] = '';
         }
         else
         {
             $data['title'] = 'Search Tickets - Trouble ticketing System';
         }
        $data['get_group_supporters_url'] = base_url() . "/index.php/reports/ajax_get_group_supporters";
        $data['get_group_statuses_url'] = base_url() . "/index.php/reports/ajax_get_group_statuses";
        $data['js'] = array('platform/js/exchange.js', 'platform/js/problem.js', 'js/window_open.js', 'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/show_report.js',
            'templates/partials/js/template_modal.js');
        $data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'templates/partials/css/template_modal.css');
        $data = array_merge($data, $this->data);
        $this->load->view('layouts/default', $data);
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

}
