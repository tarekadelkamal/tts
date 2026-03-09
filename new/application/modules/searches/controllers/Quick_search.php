<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Quick_search extends MY_Controller {

    /*
     * Constructor method
     */

    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
         /* Load form validation library */ 
         $this->load->library('form_validation');
    }
    
    
    public function index(){
        
        $this->form_validation->set_rules('type','Type','required');
        $this->form_validation->set_rules('search','Search','required');
            if($this->form_validation->run() == FALSE)
                {
                 
                }
                else
                {
                  return $this->search();
                }
        
        $this->data['main_content'] = 'quick_search/quick_search_tickets';
        $this->data['title'] = 'Quick Search';
        $this->load->view('layouts/default', $this->data);
    }
    
    public function search(){
   
        if($this->input->post('type') == 'Ticket Number' ){
            $number = $this->input->post('search');
            $condtion_num = "item_id";
        }elseif($this->input->post('type') == 'Acount Number'){
            $number = $this->input->post('search');
            $condtion_num = "custom_field_22";
            $table_name = 'aims_items , aims_closed_items';
        }elseif($this->input->post('type') == 'DSL Phone'){
            $number = $this->input->post('search');
            $condtion_num = "custom_field_25";
        }elseif($this->input->post('type') == 'User Name'){
            $number = $this->input->post('search');
            $condtion_num = "custom_field_45";
        }elseif($this->input->post('type') == 'Domain Name'){
            $number = $this->input->post('search');
            $condtion_num = "custom_field_9";
        }elseif($this->input->post('type') ==  'FCC ID' ){
            $number = $this->input->post('search');
            $condtion_num = "return_id";
        }else{
            
        }

        
        $this->load->model('Quick_search_model');
        $tickets_not_closed = $this->Quick_search_model->get_all_ticket_not_close($number, $condtion_num);
        //$tickets_colsed = $this->Quick_search_model->get_all_ticket_closed($number, $condtion_num);
       
        $this->data['tickets_not_closed'] = $tickets_not_closed ;
       
       
       if(!empty($tickets_not_closed)){
           $this->data['main_content'] = 'quick_search/search_result';
       }else{
           $this->data['main_content'] = 'quick_search/error_page';
       }
        
        $this->data['title'] = 'Search Tickets';
      
	$this->data['js'] = array('platform/js/exchange.js',
           'bower_components/datatables/media/js/jquery.dataTables.min.js',
           'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
           'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
           'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/dataTable.export.js',
            'reports/js/show_report.js',
            );
	    $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            );
                
        $this->load->view('layouts/default', $this->data);
      
    }

}

