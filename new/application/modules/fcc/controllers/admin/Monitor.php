<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * FCC controller
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Fcc\Controllers
 */
class Monitor extends MY_Controller {

   
    /**
     * Constructor method
     */
    function __construct() {
        parent::__construct();
        $this->load->model('Fcc_admin_model');
    }
    
    // this function get count of tickets has been faild for specific function
    public function get_count_tickets_failure(){
        if ($this->input->method(TRUE) == 'POST') { 
           
            $func = $this->input->post('function_name');
            $from_date = $this->input->post('from_date');
            strtotime($from_date) ;
            $timestamp = strtotime($from_date);
            $from_date = $timestamp - ( 60 * 60 ) ;
            $to_date = $this->input->post('to_date');
            strtotime($to_date) ;
            $timestamp = strtotime($to_date);
            $to_date = $timestamp - ( 60 * 60 ) ;
  
            if($this->input->post('status_ticket')  == 'success' ){
                $result = $this->Fcc_admin_model->get_count_tickets_success($func, $from_date, $to_date);
              $this->data['tickets'] = $result;
            }elseif($this->input->post('status_ticket')  == 'failure'){
                $result = $this->Fcc_admin_model->get_count_tickets_failure($func, $from_date, $to_date);
              $this->data['tickets'] = $result;
            }
            
        }
        
         $this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js'
        );
    
 
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $this->data['main_content'] = 'admin/get_count_tickets';
        $this->data['title'] = 'Get Count Tickets Failure';
        $this->load->view('layouts/default', $this->data);
    }
    
    
    

}

