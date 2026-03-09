<?php   defined('BASEPATH') OR exit('No direct script access allowed');
 

class Assigned_back_tickets_to_support_pool extends MY_Controller 
{
	
	
    public function __construct()
    {
		 
        parent::__construct();
		
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->model("assign_user_model");
		$this->load->module('groups');
		 $this->load->module('users');
		 $this->load->module('logs/core_log');
    }


    public function index(){
		 $this->data['main_content'] = "assign_user/assigned_back_tickets_to_support_pool";
        $this->load->view('layouts/layout_full', $this->data);
	}
	
	 public function assign_to_support_pool() {
        $this->assign_user_model->setQuerytime(time());
        $this->form_validation->set_rules('users', 'users', 'required');
        if ($this->form_validation->run($this) == FALSE) {
            $this->session->set_flashdata('error_message', validation_errors());
            return redirect(base_url() . 'index.php/assign_user/assigned_back_tickets_to_support_pool');
        }
	 
        $user_name_id = $this->get_users_ids($this->input->post('users'));
          
        if(empty($user_name_id)){
             $this->session->set_flashdata('error_message', 'User ' . $this->input->post('users') . ' Not exist ');
             return redirect(base_url() . 'index.php/assign_user/assigned_back_tickets_to_support_pool', 'refresh');
        }
		 
        $group = array(431, 428,31, 439, 422, 49, 430, 442, 444);
         
      
		$user_ids = array_map (function($value){
			return $value['user_id'];
		} , $user_name_id);
	 
		
        foreach ($user_name_id as $user) {
 
            $group_id_for_user = $this->groups->get_user_group_ids($user['user_id']);
			 
			$user_groups_compare = array_intersect($group_id_for_user, $group);
			if(empty($user_groups_compare))
			{
				$input['columns'] = "user_name";
				$input['condition'] = "user_id = ".$user['user_id'];
				$user_name = $this->users->get_user($input);
				$this->session->set_flashdata('error_message', 'User ' . $user_name[0]->user_name . ' Not Member In  any  sls Groups  ');
				return redirect(base_url() . 'index.php/assign_user/assigned_back_tickets_to_support_pool', 'refresh');
			}
		 
        }
          
		$tickets_assigned_to_users = $this->assign_user_model->get_tickets_assigned_to_users($user_ids);
		$this->add_to_core_logs($tickets_assigned_to_users);
		
		if(empty($tickets_assigned_to_users)){
			$this->session->set_flashdata('error_message', 'User is not has any tickets to transfer to support pool');
			 redirect(base_url() . 'index.php/assign_user/assigned_back_tickets_to_support_pool', 'refresh');
		}
		$result = $this->assign_user_model->assign_ticket_to_support_pool($user_ids);
		if($result)$this->effected_tickets_pool($tickets_assigned_to_users,$user_name_id);
		 
    }
	
	public function get_users_ids($users){
		 $new_line = str_replace(PHP_EOL,',',$users);
		 $users = array_map('trim', explode(',',$new_line));
		 return $this->assign_user_model->get_users_ids($users);
	}
	
	public function add_to_core_logs($tickets){
		foreach($tickets as $value){
			 foreach(explode(",", $value['tickets']) as $add_log_tkt){
				 $input = array('item_id' =>  $add_log_tkt,'security_id' => $this->session->access_user_id,'log_text' => 'Ticket Transferred To Support Pool ', 'item_identifier' => 4, 'supporter_text' =>'support_pool', 'create_date' => time());
				 $this->core_log->add($input);
			 }
		}
	}
	
	public function effected_tickets_pool($effected_ticket_data, $user_name_id)
	{
		 
		$this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js'
        );
    
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
			
		$this->data['data']       = $effected_ticket_data;
		$this->data['user_data']       = $user_name_id;		
        $this->data['main_content'] = "assign_user/effected_tickets_returned_from_users_to_support_pool";
        $this->load->view('layouts/layout_full',$this->data);
	}
	
	
    
}


?>
