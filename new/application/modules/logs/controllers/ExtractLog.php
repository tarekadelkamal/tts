<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ExtractLog extends MY_Controller
{



    
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');

        $this->load->database();
    }

    // Number Of Transfered Tickets
    public function index()
    {
        $this->load->model('reports/reports_model');
        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('end_date', 'End Date', 'required');
        $this->data['reports'] = $this->reports_model->get_all_reports();

        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'bower_components/datepicker/jquery.datetimepicker.js',
            'logs/js/extract_log.js');
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'bower_components/datepicker/jquery.datetimepicker.css');

        $this->data['main_content'] = 'logs/extract_logs';
        // $this->data['title'] = lang('reports:number_of_transferred_report');
        $this->load->view('layouts/default', $this->data);
    }

    public function ticket_searches()
    {

        $input['start_date'] = strtotime($this->input->post('start_date'));
        $input['end_date'] = strtotime($this->input->post('end_date'));
        $input['user_name'] = trim($this->input->post('user_name'));

        $this->load->model('extract_log_model');

        $data['logs'] = $this->extract_log_model->get_ticket_searches($input);

        $data['js'] =
        array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/dataTable.export.js');
        $data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',

            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $data['main_content'] = 'logs/my_search_tickets_result';
        $data['title'] = 'Search Result';

        $this->load->view('layouts/default', $data);
    }
    public function group_searches()
    {

        $input['start_date'] = strtotime($this->input->post('start_date'));
        $input['end_date'] = strtotime($this->input->post('end_date'));
        $input['user_name'] = trim($this->input->post('user_name'));

        $this->load->model('extract_log_model');

        $data['logs'] = $this->extract_log_model->get_group_searches($input);

        $data['js'] =
        array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/dataTable.export.js');
        $data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',

            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $data['main_content'] = 'logs/group_search_result';
        $data['title'] = 'Search Result';

        $this->load->view('layouts/default', $data);
    }

    public function quick_search()
    {
        $input['start_date'] = strtotime($this->input->post('start_date'));
        $input['end_date'] = strtotime($this->input->post('end_date'));
        $input['user_name'] = trim($this->input->post('user_name'));
        $input['report_url'] = $this->input->post('report_url');

        $this->load->model('Extract_log_model');

        $data['logs'] = $this->Extract_log_model->get_quick_search($input);

        $data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js', 'tickets/js/dataTable.export.js');

        $data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $data['main_content'] = 'logs/quick_search_result';
        $data['title'] = 'Search Result';

        $this->load->view('layouts/default', $data);
    }
    public function mobile_logs()
    {
        $this->load->model('users/users_model');
        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('end_date', 'End Date', 'required');

       // $this->data['users'] = $this->users_model->get_users();

        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'bower_components/datepicker/jquery.datetimepicker.js',
            'logs/js/extract_log.js');
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'bower_components/datepicker/jquery.datetimepicker.css');

        $this->data['main_content'] = 'logs/mobile_logs';
        // $this->data['title'] = lang('reports:number_of_transferred_report');
        $this->load->view('layouts/default', $this->data);
    }
    

    public function log_mobile_result()
    {

        $input['start_date'] = strtotime($this->input->post('start_date'));
        $input['end_date'] = strtotime($this->input->post('end_date'));
        $input['user_name'] = trim($this->input->post('user_name'));

        $this->load->model('extract_log_model');

        $data['logs'] = $this->extract_log_model->get_mobile_log_result($input);

        $data['js'] =
        array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/dataTable.export.js');
        $data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',

            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $data['main_content'] = 'logs/mobile_logs_result';
        $data['title'] = 'Search Result';

        $this->load->view('layouts/default', $data);
    }
}
