<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 *
 */
class Reports_info extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Reports_model');
        $this->lang->load('reports/reports');
        $this->load->module('zones');
        $this->load->module('platforms');
        $this->config->load('reports/config');
        $this->load->database();
        if($this->session->TeamLeader != 1)
        {
            $this->data['error_message'] = lang('reports:sorry_you_are_not_authorized_to_view_this_page');
            $this->data['main_content'] = 'reports/error_message';
            $this->data['title'] = lang('reports:number_of_transferred_report');
            $this->load->view('layouts/default', $this->data);
            return FALSE;
        }
    }

    // Number Of Transfered Tickets
    public function no_of_transferred_tickets() {

        $user_id = $this->session->access_user_id;
        $this->load->module('groups/groups');
        $this->load->module('statuses/statuses');
        $this->load->module('zones/zones');
        $this->load->module('platforms/platforms');
        $this->load->library('pagination');
        $this->load->library('table');
        $this->load->helper('date');

        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('end_date', 'End Date', 'required');
        $this->form_validation->set_rules('search_type', 'Search Type', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->data['records'] = array();
        } else {

            $input = array();

            $search_type   = $this->input->post('search_type');
            switch ($search_type) {
                case 'to_all_group':
                    $to_all_group = $this->groups->get_user_group_ids($user_id);
                    $input['condition']['to_all_group'] = $to_all_group;
                    break;
                case 'to_my_group':
                    $to_my_group = $this->groups->get_user_group_ids($user_id);
                    $input['condition']['to_my_group'] = $to_my_group;
                    break;
                case 'one_to_one':
                    $from_group_id = $this->input->post('from_group_id');
                    $to_group_id   = $this->input->post('to_group_id');
                    $input['condition']['from_group_id'] = $from_group_id;
                    $input['condition']['to_group_id']   = $to_group_id;
                    break;
                case 'all_to_one':
                    $all_to_one_group_id = $this->input->post('all_to_one_group_id');
                    $input['condition']['all_to_one_group_id']   = $all_to_one_group_id;
                    break;
                case 'one_to_all':
                    $from_group_id_to_all = $this->input->post('from_group_id_to_all');
                    $input['condition']['from_group_id_to_all']   = $from_group_id_to_all;
                    break;
            }

            //public parameter
            $start_date = strtotime($this->input->post('start_date'));
            $end_date 	= strtotime($this->input->post('end_date'));
            $input['condition']['start_date'] = $start_date;
            $input['condition']['end_date']   = $end_date;

            if ($this->input->post('status')) {
                $status = $this->input->post('status');
                $input['condition']['status'] = $status;
            }

            if ($this->input->post('zone')) {
                $zone = $this->input->post('zone');
                $input['condition']['zone'] = $zone;
            }

            if ($this->input->post('platform')) {
                $platform = $this->input->post('platform');
                $input['condition']['platform'] = $platform;
            }

            if ($this->input->post('problem')) {
                $problem = $this->input->post('problem');
                if($problem != 'Please Select')
                {
                    $input['condition']['problem'] = $problem;
                }
            }

            // Check group by parameters
            if ($this->input->post('group_by_group')) {
                $input['group_by']['group_by_group'] = $this->input->post('group_by_group');
            }
            if ($this->input->post('group_by_status')) {
                $input['group_by']['igt.status'] = 'igt.status';
            }
            if ($this->input->post('group_by_agent')) {
                $input['group_by']['igt.user_id'] = 'igt.user_id';
            }
            if ($this->input->post('group_by_date')) {
                $input['group_by']['transfareDate'] = 'DATE(FROM_UNIXTIME(transfareDate))';
            }
            if ($this->input->post('group_by_zone')) {
                $input['group_by']['z.zone'] = 'z.zone';
            }
            if ($this->input->post('group_by_platform')) {
                $input['group_by']['i.custom_field_19'] = 'i.custom_field_19';
            }
            if ($this->input->post('group_by_problem')) {
                $input['group_by']['i.custom_field_18'] = 'i.custom_field_18';
            }
            if ($this->input->post('group_by_ticket_number')) {
                $input['group_by']['igt.item_id'] = 'igt.item_id';
            }

            if ($this->_check_date_interval($start_date, $end_date, 1)) {
                $results = $this->Reports_model->no_of_transferred_tickets($input);
                if ($results->num_rows() > 0) {
                    $tmpl = array ( 'table_open'  => '<table border="0" id="no_of_transferred_tickets_table" cellpadding="1" cellspacing="40" class="table table-striped">' );
                    $this->table->set_template($tmpl);
                    $this->data['table'] = $this->table->generate($results);
                    $this->table->clear();
                }
            } else {
                $this->data['interval'] = lang("reports:select_interval_date");
            }
        }

        $this->data['js']  = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'bower_components/datepicker/jquery.datetimepicker.js',
            'reports/js/no_of_transferred_tickets.js');
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'bower_components/datepicker/jquery.datetimepicker.css');

        //post values
        $this->data['start_date']             = $this->input->post('start_date');
        $this->data['end_date']               = $this->input->post('end_date');
        $this->data['status']              = $this->input->post('status');
        $this->data['platform']            = $this->input->post('platform');
        $this->data['problem']               = $this->input->post('problem');
        $this->data['zone']                   = $this->input->post('zone');
        $this->data['from_group_id']          = $this->input->post('from_group_id');
        $this->data['to_group_id']            = $this->input->post('to_group_id');
        $this->data['all_to_one_group_id']    = $this->input->post('all_to_one_group_id');
        $this->data['from_group_id_to_all']   = $this->input->post('from_group_id_to_all');
        $this->data['group_by_group']         = $this->input->post('group_by_group');
        $this->data['group_by_status']        = $this->input->post('group_by_status');
        $this->data['group_by_agent']         = $this->input->post('group_by_agent');
        $this->data['group_by_date']          = $this->input->post('group_by_date');
        $this->data['group_by_zone']          = $this->input->post('group_by_zone');
        $this->data['group_by_platform']      = $this->input->post('group_by_platform');
        $this->data['group_by_problem']       = $this->input->post('group_by_problem');
        $this->data['group_by_ticket_number'] = $this->input->post('group_by_ticket_number');
        $this->data['search_type'] = $search_type;

        //end of post values

        $this->data['platforms']    = $this->platforms->get_platform();
        $this->data['all_groups']   = $this->groups->get_all_groups();
        $this->data['all_status']   = $this->statuses->get_all_statuses();
        $this->data['zones']  = $this->zones->_get_all_zones();
        $this->data['get_platform_problem_url'] = base_url() . "/index.php/reports/reports_info/ajax_get_platform_problem";
        $this->data['main_content'] = 'reports/no_of_transferred_tickets';
        $this->data['title'] = lang('reports:number_of_transferred_report');
        $this->load->view('layouts/default', $this->data);
    }

    public function ajax_get_platform_problem()
    {
        if ($this->input->is_ajax_request()) {
            $platform = $this->input->get('platform');
            $this->load->module('problems/problems');
            $res = $this->problems->_get_platform_problems($platform);
            exit(json_encode($res));
        }
        return false;
    }

    public function _check_date_interval($start_date, $end_date, $interval)
    {
        $year1  = date('Y', $start_date);
        $year2  = date('Y', $end_date);
        $month1 = date('m', $start_date);
        $month2 = date('m', $end_date);
        $day1   = date('d', $start_date);
        $day2   = date('d', $end_date);
        $diff   = (($year2 - $year1) * 12) + ($month2 - $month1);
        if ($day2 > $day1) {
            $diff  += (($day2 - $day1) / 30);
        }
        if ($end_date >= $start_date && $diff <= $interval)
        {
            return true;
        } else {
            return false;
        }
    }

}
