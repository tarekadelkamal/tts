<?php   defined('BASEPATH') OR exit('No direct script access allowed');
 

class Assign_to_support_pool extends MY_Controller 
{
	
	
    public function __construct()
    {
		 
        parent::__construct();
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->model("assign_user_model");
		$this->load->module('groups');
		 $this->load->module('logs/core_log');
    }


    public function index()
    {
		
		$group_ids = array(431,428,31,439,422,49,430,442,444);
        
        $this->data['groups'] =   $this->groups->get_groups_by_id($group_ids); 
        $this->load->module('statuses');
        $stat =  $this->statuses->get_all_statuses();
		 if($stat[5]->menu_value == "Closed" ) unset($stat[5]);
        $this->data['statuses'] =   $stat;
        
        $this->data['main_content'] = "assign_user/assign_to_support_pool";
        $this->load->view('layouts/layout_full',$this->data);
    }
	
	
	public function assign()
	{
		$this->assign_user_model->setQuerytime(time());
		// validation 
        $this->form_validation->set_rules('creator_group[]', 'creator_group', 'required');
      
		if ($this->form_validation->run($this) !== FALSE)
        {
			 $group = $this->input->post('creator_group');
			 
			$status = $this->input->post('status');
			$ticket_data = array("group" => $group, "status" => $status);
			
			$tickets_number = $this->assign_user_model->get_assigned_tickets_for_group_or_more($ticket_data);
			$ticket_data = array("group" => $group, "status" => $status,"tickets_number" => $tickets_number);
			if(!empty($tickets_number)){
				$this->assign_user_model->assign_user_to_support_pool($ticket_data);
				foreach($tickets_number as $item_id){
					$input = array('item_id' => $item_id, 'item_identifier' => 4,'log_text' => "Ticket Assigned to Support Pool By Admin",'security_id' => $this->session->access_user_id , 'supporter_text' =>  'support_pool', 'create_date' =>  time());
					$this->core_log->add($input);
				}
				$this->session->set_flashdata('success_message', $ticket_count. count($tickets_number).' Tickets Assined successfully To Support Pool');
				redirect(base_url().'index.php/assign_user/assign_to_support_pool', 'refresh');
			}
				$this->session->set_flashdata('error_message', $ticket_count.' No Tickets To Assign ');
				redirect(base_url().'index.php/assign_user/assign_to_support_pool', 'refresh');
			 
        } else{
			$this->session->set_flashdata('error_message',  'Please Select at least one Group');
				redirect(base_url().'index.php/assign_user/assign_to_support_pool', 'refresh');
		}
		
	}
	
	
    
}


?>
