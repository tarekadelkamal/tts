<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 *
 */
class Tickets_sla extends MY_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('reports_model');
        $this->lang->load('reports/reports');
        $this->lang->load('tickets/tickets');
        $this->config->load('reports/config');
        $this->load->database();
    }

    public function get_tickets_exceed_sla() 
    {
        $this->form_validation->set_rules('group_security', lang('reports:supporter_group'), 'required');
        if ($this->form_validation->run())
        {
            $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/dataTable.export.js');
            $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
            $group_id = $this->input->post('group_security');
            // Start Set SLA
            $this->load->model('sla/sla_model');
            $condition = array('i.active' => '1', 'i.groupId' => $group_id, 'ai.group_security' => $group_id);
            if ($this->input->post('status')) {
               $condition['i.status'] =  $this->input->post('status');
               $condition['ai.custom_field_3'] =  $this->input->post('status');
            }
            $reportRes = $this->sla_model->get_tickets($condition);
            $this->data['reportRes'] = $reportRes;
        }
        $this->data['controller'] = $this;
        $this->load->module('statuses');
        $this->data['status'] = $this->statuses->get_all_statuses();       
        $this->data['main_content'] = 'reports/ticket_sla';
        $this->data['title'] = 'Report Search Form';
        $this->load->view('layouts/default', $this->data);  
    }

    function dateDiff($date)
        {
        $mydate= date("Y-m-d H:i:s");
        $theDiff="";
        //echo $mydate;//2014-06-06 21:35:55
        $datetime1 = date_create($date);
        $datetime2 = date_create($mydate);
        $interval = date_diff($datetime1, $datetime2);
        $min=$interval->format('%i');
        $sec=$interval->format('%s');
        $hour=$interval->format('%h');
        $mon=$interval->format('%m');
        $day=$interval->format('%d');
        $year=$interval->format('%y');
        $interval_date = $sec.' Sec '.$min.'min : ';
        if ($hour > 0) {
           $interval_date .= $hour.' Hours ';  
        }
        if ($day > 0) {
           $interval_date .= $day.' Day ';  
        }
        if ($mon > 0) {
           $interval_date .= $mon.' Month ';  
        }
        if ($year > 0) {
           $interval_date .= $year.' Year';  
        }
        $interval_date .= ' Ago';
        return $interval_date;
        
    }
    
}
