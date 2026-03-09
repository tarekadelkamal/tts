<?php

/* 
 * Created by Tarek.
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class search_fcc extends MY_Controller {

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
        $this->form_validation->set_rules('search','Search','numeric|required');
            if($this->form_validation->run() == FALSE)
                {
                 
                }
                else
                {
                  return $this->search();
                }
        
        $this->data['main_content'] = 'static_pages/search/search_fcc';
        $this->data['title'] = 'Search FCC';
        $this->load->view('layouts/default', $this->data);
    }
    
    public function search(){
       
        
        $ticket_num = null;
        $acount_num = null ;
        if( $this->input->post('type') == 'Ticket Number' ){
            $ticket_num = $this->input->post('search');
        }elseif($this->input->post('type') == 'Acount Number'){
            $acount_num = $this->input->post('search');
        }else{
            
        }
        
         $this->load->model('Search_for_ticket_model');
        $arr = $this->Search_for_ticket_model->get_ticket($ticket_num, $acount_num);
       $this->data['ticket'] =  $arr;
       if(!empty($arr)){
           $this->data['main_content'] = 'static_pages/search/search_result';
       }else{
           $this->data['main_content'] = 'static_pages/search/error_page';
       }
        
        $this->data['title'] = 'Search FCC';
        /////////////////
      
	$this->data['js'] = array('platform/js/exchange.js',
            //'platform/js/problem.js',
            //'js/window_open.js',
            'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/show_report.js',
           // 'templates/partials/js/template_modal.js'
            );
	    $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
           // 'templates/partials/css/template_modal.css'
            );
                
        ///////////////
        $this->load->view('layouts/default', $this->data);
        
          
        
    }

}

