<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Search_tickets extends MY_Controller {

    /*
     * Constructor method
     */
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
         /* Load form validation library */ 
         $this->load->library('form_validation');
         $this->load->module('users/users');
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
        
        $this->data['main_content'] = 'static_pages/search_tickets/search_tickets';
        $this->data['title'] = 'Quick Search';
        $this->load->view('layouts/default', $this->data);
    }
    
    public function search(){
   
        if($this->input->post('type') == 'Ticket Number' ){
            $number = $this->input->post('search');
            $condtion_num = "item_id";
        }elseif($this->input->post('type') == 'Account Number'){
            $number = $this->input->post('search');
            $condtion_num = "custom_field_22";
            $table_name = 'aims_items , aims_items_close';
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

        
        $this->load->model('Search_model');
        $this->load->module('fcc/fcc');
        
        $tickets_not_closed = $this->Search_model->get_all_ticket_not_close($number, $condtion_num);
        $fcc_id = $this->fcc->_get_last_ticket_fcc($tickets_not_closed[0]->item_id);
        $UserName =  $this->session->access_user_id;
        $input['columns']= 'user_name';
        $input['condition'] = array('user_id' => $UserName);
        $UserName = $this->users->get_user($input);
       
        $input = array(
            'username' => $UserName[0]->user_name,
            'search_type' => $this->input->post('type'),
            'ticket_number' => $tickets_not_closed[0]->item_id,
            'dsl_phone' => $tickets_not_closed[0]->custom_field_25,
            'account_number' => $tickets_not_closed[0]->custom_field_22 ,
            'fcc_id' => $fcc_id
            );
          $res = $this->Search_model->Log_search_action_user($input);
        
       
        $this->data['tickets_not_closed'] = $tickets_not_closed ;       
       if(!empty($tickets_not_closed)){
           $this->data['main_content'] = 'static_pages/search/search_result';
       }else{
           $this->data['main_content'] = 'static_pages/search/error_page';
       }
        
        $this->data['title'] = 'Search Tickets';
      
    $this->data['js'] = array('platform/js/exchange.js',
//            'bower_components/datatables/media/js/jquery.dataTables.min.js',
//            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
//            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
//            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/show_report.js',
            );
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            );
                
        $this->load->view('layouts/default', $this->data);
      
    }


    public function Search_action_user() 
    {
        $this->load->model('permissions/permission_model');
        $data =  array('user_id' => $this->session->access_user_id);
        $user_permission = $this->permission_model->get_permissions_user_group($data); 
        $module_rule_id = $this->permission_model->get_module_rule_id("Quick Search Logs"); 
        $equal = false;
        foreach($user_permission as $item)
        {
            if($item['module_rule_id']  == $module_rule_id)
            {
                $equal =  true;
            }
        }
         
        if( ($_SESSION['access_role_id'] !== 1  AND $equal) or $_SESSION['access_role_id'] == 1 )
        {
            $this->load->helper(array('url'));
            $this->form_validation->set_rules('from_date', 'from_date', 'required');
            $this->form_validation->set_rules('to_date', 'to_date', 'required');
            //$this->form_validation->set_rules('username', 'username', 'callback_username_check');
             $UserName  = $this->input->post('username');
            if ($this->form_validation->run($this) !== FALSE )
            {   
                $this->get_user_action_data();
                return false;
                //redirect(base_url().'index.php/static_pages/Search_tickets/get_user_action_data', 'refresh');
            }
            
            
            $this->data['main_content'] = 'static_pages/search_logs/search_logs_filter_page';
            $this->data['title'] = 'Search Action User Result';
            $this->load->view('layouts/default', $this->data);
        }else{
            echo "You Have No Permission";
        }
        
        
    }
    
    public function get_user_action_data()
    {
        
         $From_Date = $this->input->post('from_date');
         $To_Date   = $this->input->post('to_date');
         $UserName  = $this->input->post('username');
         $Date_Now = date("Y/m/d", now()) ; 
        
            if( ! empty($UserName) && $this->users->if_exist($UserName)  != true )
            {    
                $this->session->set_flashdata('msg', 'User Name Not Exist...');
                redirect(base_url().'index.php/static_pages/Search_tickets/Search_action_user', 'refresh');
            } 
         $inputs = array(
            'from_date' => $From_Date,
            'to_date' => $To_Date,
            'user_name' => $UserName
            );
            
        $this->load->model('Search_model');
        $res = $this->Search_model->log_search_action_user_result($inputs);
        $this->data['logs_results'] = $res;
        $this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js'
        );
        $this->data['main_content'] = 'static_pages/search_logs/search_logs_result';
        $this->data['title'] = 'Search Action User Result';
        $this->load->view('layouts/default', $this->data);
            
    }
    

}

