<?php if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/** 
 *
 */
class Reports extends MY_Controller
{

    public $file_path;

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('reports_model');
        $this->load->model('tickets/Ticket_model');
        $this->load->model('user_actions/user_actions_model');
        $this->load->model('user_make_export/user_make_export_model');
        $this->lang->load('reports/reports');
        $this->load->module('zones');
        $this->load->module('platforms');
        $this->load->module('users');

        $this->config->load('reports/config');
        $this->load->database();

    }
    public function ajax()
    {

        $user_make_export_attribute['url'] = current_url();

        $user_make_export_attribute['user_name'] = $this->permission_model->get_username($this->session->access_user_id);

        $user_make_export_attribute['criteria'] = $this->session->userdata('last_query');

        //die('ds');
        $this->user_make_export_model->add($user_make_export_attribute);
        //   echo $this->db->last_query();

    }
    public function get_report_search_form($report_id)
    {
        if (in_array($report_id, array('2', '3',  '5', '6', '7', '8', '9', '13', '21')) or !$report_id) {
            $this->session->set_flashdata('message', 'You are not allawed to access this URL.');
            redirect($this->config->item('tts_url') . 'new/index.php/quick_launch', 'refresh');
        }

        if (isset($_GET['type'])) {
            $this->exportReport();
            exit;
        }

        $this->form_validation->set_data($this->input->get());
        $this->form_validation->set_rules('platform[]', 'platform', 'required');
        $this->form_validation->set_rules('drpFilter', 'Zone', 'required');

        if (isset($_GET['search']) && $this->form_validation->run() == true) {
            $this->show_report();
        } elseif ($report_id > 0) {
            // Redirect URL after submit
            $this->session->set_userdata('referred_from', current_url());
            $report_parameters = $this->reports_model->get_report_parameters($report_id);
            if ($report_parameters) {

                $zones = $this->zones->_get_all_zones($report_parameters['SDM']);
                /* show platforms list for maintenance visit report only
                 * below ids refer to id column in report_parameters table
                 */
//                if (in_array($report_id, array('1', '2', '3', '4', '5', '6', '7', '8'))) {
                $this->data['platforms'] = $this->platforms->get_platform(array('ADSL', 'FTTH', 'Wi-Fi', 'VDSL'));
//                }

                if (empty($report_parameters['status'])) {
                    $this->load->module('statuses');
                    $report_status = $this->statuses->get_all_statuses();
                    $this->data['status'] = $report_status;
                } else {
                    $report_status = $this->reports_model->get_report_status($report_id);
                    $this->data['status'] = (array) json_decode($report_status['status']);
                }

                $this->data['report_id'] = $report_parameters['id'];
                $this->data['zones'] = $zones;
                $this->data['report_parameters'] = $report_parameters;
                $this->data['js'] = array('reports/js/get_report_search_form.js');
                $this->data['main_content'] = 'reports/report_search_form';
                $this->data['get_exchange_url'] = base_url() . "/index.php/reports/ajax_get_zone_exchanges";
                $this->data['title'] = 'Report Search Form';
                $this->load->view('layouts/default', $this->data);
            }
        }
        return false;
    }

    public function ajax_get_group_supporters()
    {
        if ($this->input->is_ajax_request()) {
            $group_id = trim($this->input->get('groupId'));

            if ($group_id > 0) {
                $this->load->module('groups/groups');
                $supporters = $this->groups->_get_group_supporters($group_id);
                exit(json_encode($supporters));
            }
        }
        return false;
    }

    public function ajax_get_group_statuses()
    {
        if ($this->input->is_ajax_request()) {
            $report_group_id = trim($this->input->get('report_group_id'));
            $transfer_group = trim($this->input->get('transfer_group'));
            $platform = trim($this->input->get('platform'));

            if ($report_group_id > 0 && $transfer_group > 0) {
                $this->load->module('groups/groups');
                $group_status = $this->groups->get_group_transfer_statuses($report_group_id, $transfer_group, $platform);
                exit(json_encode($group_status));
            }
        }
        return false;
    }

    public function ajax_get_zone_exchanges()
    {
        if ($this->input->is_ajax_request()) {
            $zoneId = $this->input->get('zoneId');
            $report_id = $this->input->get('report_id');
            $platform = $this->input->get('platform');
            $report_parameters = $this->reports_model->get_report_parameters($report_id);
            $SDM = $report_parameters['SDM'];
            $FCC = $report_parameters['FCC'];
            if ($platform == "") {
                return false;
            }
            if ($zoneId > '0') {
                $this->load->module('pops/pops');
                $res = $this->pops->_get_zone_exchanges($zoneId, $SDM, $FCC, $platform);
                exit(json_encode($res));
            }
        }
        return false;
    }

    public function ajax_get_ticket_last_log()
    {
        if ($this->input->is_ajax_request()) {
            $ticket_id = $this->input->get('ticket_id');
            $this->load->module('logs/core_log');
            $res = $this->core_log->_get_ticket_last_log($ticket_id);
            exit(json_encode($res));
        }
        return false;
    }

    public function exportReport()
    {
        $zone_id = $this->input->get('drpFilter');
        $exchange_id = $this->input->get('drpExch');
        $platform = $this->input->get('platform');
        $report_id = $this->input->get('hidden_report_id');
        if (in_array($report_id, array('2', '3',  '5', '6', '7', '8', '9', '13', '21')) or !$report_id) {
            $this->session->set_flashdata('message', 'You are not allawed to take this action.');
            redirect($this->config->item('tts_url') . 'new/index.php/quick_launch', 'refresh');
        }

        if ($exchange_id[0] == 'Please Select' or $exchange_id[0] == '' or $exchange_id[0] == '0') {
            unset($exchange_id[0]);
        }
        $report_parameters = $this->reports_model->get_report_parameters($report_id);
        $group_id = $report_parameters['group_id'];
        $SDM = $report_parameters['SDM'];
        $FCC = $report_parameters['FCC'];

        $status_array = $this->input->get('status');

        //clear statues from please select
        if (!empty($status_array) && $status_array[0] == '0') {
            unset($status_array[0]);
        }
        if (empty($status_array)) {
            $status = $report_parameters['status'];
            $status_array = json_decode($status, true);
        }
        $old_report_id = array('1' => '4', '2' => '4014', '3' => '6214', '4' => '14567', '5' => '145671', '6' => '5', '7' => '66', '8' => '6');

        $reportRes = $this->reports_model->get_report(0, 0, $group_id, $status_array, $zone_id, $exchange_id, $platform, $SDM, $FCC);
        $_currentTickets = array_map(function ($value) {
            return $value['Ticket'];
        }, $reportRes);
        $AllFCCIds = $this->reports_model->get_ticket_fcc_id_bulk($_currentTickets);

        $fileName = 'ReportData-' . time() . '.csv';
        // load excel library
        $this->load->library('lib/excel');
        $objPHPExcel = new PHPExcel();

        $objPHPExcel->setActiveSheetIndex(0);

        $objPHPExcel->getActiveSheet()->SetCellValue('A1', lang('reports:account_number'));
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', lang('reports:transfer_date'));
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', lang('reports:dsl'));
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', lang('reports:area_code'));
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', lang('reports:exchange'));
        //$objPHPExcel->getActiveSheet()->SetCellValue('F1', lang('reports:mobile'));
        //$objPHPExcel->getActiveSheet()->SetCellValue('G1', lang('reports:secondary_mobile'));
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', lang('reports:f'));
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', lang('reports:d'));
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', lang('reports:c'));
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', lang('reports:p'));
        $objPHPExcel->getActiveSheet()->SetCellValue('L1', lang('reports:category'));
        $objPHPExcel->getActiveSheet()->SetCellValue('M1', lang('reports:tckt'));
        $objPHPExcel->getActiveSheet()->SetCellValue('N1', lang('reports:ticket_count'));
        $objPHPExcel->getActiveSheet()->SetCellValue('O1', lang('reports:activation_date'));
        $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Universal');
        $objPHPExcel->getActiveSheet()->SetCellValue('Q1', lang('reports:platform'));
        $objPHPExcel->getActiveSheet()->SetCellValue('R1', lang('reports:priority'));
        $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Last mile');
        $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'FCC');
        if ($group_id == '20') {
            $objPHPExcel->getActiveSheet()->SetCellValue('U1', lang('reports:dead_line'));
        }
        if ($report_id == '1' or $report_id == '2' or $report_id == '4' or $report_id == '5') {
            $objPHPExcel->getActiveSheet()->SetCellValue('U1', lang('reports:fcc_ticket_id'));
        }
        if ($report_id == '7' or $report_id == '8' or $report_id == '11') {
            $objPHPExcel->getActiveSheet()->SetCellValue('U1', lang('reports:scheduled_date'));
        }

        $rowCount = 2;
        $mv_reports_ids = array('6', '7', '8');
        foreach ($reportRes as $ticket) {

            $keys = null;
            $keys = array_search($ticket["Ticket"], array_column($AllFCCIds, 'item_id'));
            $fcc_return_id = ($keys || $keys === 0) ? $AllFCCIds[$keys]['return_id'] : "";
            if ($ticket["FCC"] == '1') {
                $fcc = "True";
            } elseif ($ticket["FCC"] == '0') {
                $fcc = "FALSE";
            }
            $date = "";
            if (!empty($ticket["transfer_date"])) {
                $date = date('Y-m-d h:i A', $ticket["transfer_date"]);
            }
            if (in_array($report_parameters['id'], $mv_reports_ids)) {
                $count = $ticket["mv_count"];
            } else {
                $count = $ticket["IU Count"];
            }
            if ($ticket["universal"] == 0) {
                $flag = "NO";
            } elseif ($ticket["universal"] == 1) {
                $flag = "Yes";
            }
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $ticket["Account Number"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $date);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $ticket["DSL"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $ticket["Area Code"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $ticket['Exchange']);
            //$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $ticket["Mobile"]);
            //$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $ticket["secondary_mobile"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $ticket["Frame"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $ticket["Dslam"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $ticket["Card"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $ticket["Port"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $ticket["Category"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $ticket["Ticket"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $count);
            $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $ticket["Activation Date"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $flag);
            $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $ticket["platform"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $ticket["Priority"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $ticket["custom_field_43"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $fcc);
            $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $fcc_return_id);
            $rowCount++;
        }

        $object_writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $fileName);
        $object_writer->save('php://output');

    }

    public function show_report()
    {

        // load Pagination library
        $this->load->library('pagination');

        // load URL helper
        $this->load->helper('url');

        $params = array();
        $limit_per_page = 50;
        $current_page = $this->input->get('page', 0);
        $zone_id = null;
        $exchange_id = null;

        $zone_id = $this->input->get('drpFilter');
        $exchange_id = $this->input->get('drpExch');

        if ($exchange_id[0] == 'Please Select' or $exchange_id[0] == '' or $exchange_id[0] == '0') {
            unset($exchange_id[0]);
        }

        $platform = $this->input->get('platform');

        $report_id = $this->input->get('hidden_report_id');
        if (in_array($report_id, array( '2', '3', '5', '6', '7', '8', '9', '13', '21')) or !$report_id) {
            $this->session->set_flashdata('message', 'You are not allawed to take this action.');
            redirect($this->config->item('tts_url') . 'new/index.php/quick_launch', 'refresh');
        }
        $report_parameters = $this->reports_model->get_report_parameters($report_id);
        $group_id = $report_parameters['group_id'];
        $SDM = $report_parameters['SDM'];
        $FCC = $report_parameters['FCC'];
        $report_templates = json_decode($report_parameters['template_id'], true);
        $status_array = $this->input->get('status');
        //clear statues from please select
        if (!empty($status_array) && $status_array[0] == '0') {
            unset($status_array[0]);
        }
        if (empty($status_array)) {
            $status = $report_parameters['status'];
            $status_array = json_decode($status, true);
        }
        $old_report_id = array('1' => '4', '2' => '4014', '3' => '6214', '4' => '14567', '5' => '145671', '6' => '5', '7' => '66', '8' => '6');

        $this->session->tickets_report_query = "";

        $total_records = $this->reports_model->get_report_total($group_id, $status_array, $zone_id, $exchange_id, $platform, $SDM, $FCC);

        $reportRes = $this->reports_model->get_report($limit_per_page, $current_page, $group_id, $status_array, $zone_id, $exchange_id, $platform, $SDM, $FCC);

        $config['base_url'] = base_url() . "/index.php/reports/get_report_search_form/" . $report_id;
        $config['total_rows'] = $total_records;
        $config['per_page'] = $limit_per_page;
        $config['enable_query_strings'] = true;
        $config['page_query_string'] = true;
        $config['use_page_numbers'] = true;
        $config['reuse_query_string'] = true;
        $config['query_string_segment'] = 'page';
        //$config['first_url'] = base_url() . "/index.php/reports/get_report_search_form/".$report_id."?page=1";
        $first_link = preg_replace("/\&page=[0-9]+/i", "", http_build_query($_GET));
        $config['first_url'] = $config['base_url'] . '?' . $first_link . "&page=1";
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

        $user_actions_attributes['url'] = current_url();
        $inputs['columns'] = 'user_name';
        $inputs['condition'] = "user_id = " . $this->session->access_user_id;
        $user = $this->users->get_user($inputs);
        $user_actions_attributes['user_name'] = $user[0]->user_name; //$this->permission_model->get_username($this->session->access_user_id);

        $user_actions_attributes['criteria'] = $this->session->userdata('last_query');

        $this->user_actions_model->add($user_actions_attributes);
        //$d = array();
        //$this->user_actions_model->add('user_make_export',$d);
        //echo $this->db->last_query();
        //die('df');

        $zones = $this->zones->_get_all_zones($SDM);
        /* show platforms list for maintenance visit report only
         * below ids refer to id column in report_parameters table
         */
        $this->data['selected_platform'] = "";
//        if (in_array($report_id, array('1', '2', '3', '4', '5', '6', '7', '8'))) {
        $this->data['platforms'] = $this->platforms->get_platform(array('ADSL', 'FTTH', 'Wi-Fi', 'VDSL'));
        $this->data['selected_platform'] = $platform;
//        }

        $this->data['zones'] = $zones;
        $this->data['selected_zone'] = $zone_id;
        if ($zone_id > 0) {
            $this->load->module('pops/pops');
            $exchanges = $this->pops->_get_zone_exchanges($zone_id, $SDM, $FCC, $platform);
            $this->data['exchanges'] = $exchanges;
        }

        if (empty($report_parameters['status'])) {
            $this->load->module('statuses');
            $this->data['status'] = $this->statuses->get_all_statuses();
        } else {
            $report_status = $this->reports_model->get_report_status($report_id);
            $this->data['status'] = (array) json_decode($report_status['status']);
        }

        $this->data['view_all_last_update'] = 0;
        if ($report_id == 5 || sizeof($exchange_id) == 1) {
            $this->data['view_all_last_update'] = 1;
        }
        $this->data['selected_exchanges'] = $exchange_id;
        $this->data['selected_statuses'] = $status_array;
        $this->data['report_parameters'] = array('group_id' => $group_id, 'status' => $status, 'SDM' => $SDM, 'FCC' => $FCC, 'id' => $report_id);
        $this->data['report_group_id'] = $group_id;

        $this->load->module('templates/templates');
        unset($input);
        $input['columns'][] = '*';
        $input['condition'] = "template_id in (" . implode(",", $report_templates) . ")";
        $this->data['report_templates'] = $this->templates->_get_template($input);
        $user_roles = array('2' => 'Administrator', '3' => 'Manager', '4' => 'User', '5' => 'Viewer');
        $this->data['user_roles'] = $user_roles;
        $this->data['get_template_url'] = base_url() . "/index.php/templates/ajax_get_template";
        $this->data['ticket_apply_template_url'] = base_url() . "/index.php/templates/ajax_ticket_apply_template";
        $this->data['mv_reports_ids'] = array('6', '7', '8');

        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/get_report_search_form.js',
            'reports/js/show_report.js',
            'templates/partials/js/template_modal.js');
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'templates/partials/css/template_modal.css');

        $this->load->module('groups/groups');
        $this->data['groups'] = $this->groups->get_report_groups();
        /*         * * **************close code********** */
        if ($report_id == 4 || $report_id == 5) {
            $inputs_coose_code['columns'] = array('close_code_id', 'close_code_name');
            $close_codes = $this->Ticket_model->get_fcc_close_code($inputs_coose_code);
            $this->data['close_codes'] = $close_codes;
        } else {
            $this->data['close_codes'] = "";
        }

        /*         * ****************** */

        $this->data['report_id'] = $report_id;
        if (isset($old_report_id[$report_id])) {
            $this->data['old_report_id'] = $old_report_id[$report_id];
        }
        // build paging links
        $_currentTickets = array_map(function ($value) {
            return $value['Ticket'];
        }, $reportRes);
        $AllFCCIds = $this->reports_model->get_ticket_fcc_id_bulk($_currentTickets);
        $this->data["links"] = $this->pagination->create_links();
        $this->data['reportRes'] = $reportRes;
        $this->data['AllFCCIds'] = $AllFCCIds;
        $this->data['main_content'] = 'reports/show_report';
        $this->data['title'] = 'Report Search';
        $this->data['get_exchange_url'] = base_url() . "/index.php/reports/ajax_get_zone_exchanges";
        $this->data['get_group_supporters_url'] = base_url() . "/index.php/reports/ajax_get_group_supporters";
        $this->data['get_ticket_last_log_url'] = base_url() . "/index.php/reports/ajax_get_ticket_last_log";
        $this->data['get_ticket_last_log_url'] = base_url() . "/index.php/reports/ajax_get_ticket_last_log";
        $this->data['get_group_statuses_url'] = base_url() . "/index.php/reports/ajax_get_group_statuses";
        $this->load->view('layouts/default', $this->data);
    }

    public function get_report_parameters($report_id)
    {
        $res = $this->reports_model->get_report_parameters($report_id);
        return $res;
    }

}
