<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Tickets_assigned extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');
		$this->lang->load('tickets/tickets');
		$this->load->model('ticket_assigned_model');
		$this->config->load('tickets/config');
		$this->load->module('groups/groups');
	}
	
    public function index($type)
    {
    	if ($this->input->is_ajax_request())
		{
			$type = $this->input->post('type');
			$selected_ticket = array('i.item_id', 'i.item_title', 'i.create_date', 'MAX(igt.transfareDate) transfareDate', 'i.custom_field_19', 'i.custom_field_18',
	    	'i.custom_field_3', 'i.custom_field_25', 'i.custom_field_31', 'i.group_security', 'i.sla_date', 'i.custom_field_35');
			if ($type == 'group')
			{
				$res_tickets = $this->ticket_assigned_model->get_tickets_by_groups($this->groups_id, $selected_ticket);	
			}
			else
			{
				$res_tickets = $this->ticket_assigned_model->get_tickets_by_user($this->user_id, $selected_ticket);
			}
			// Start Set SLA
			$this->load->model('sla/sla_model');
			// Load log module
			$this->load->module('logs/core_log');
			foreach ($res_tickets as $res_ticket)
			{
				if ($res_ticket->sla_date < time() && $res_ticket->sla_date != 0)
				{
					// Where conditions itemSLA when get data.
					$conditions_itemSLA = array(
									'itemId' => $res_ticket->item_id,
									'groupId' => $res_ticket->group_security,
									'status' => $res_ticket->custom_field_3
					);
					$res_itemSLA = $this->sla_model->get($conditions_itemSLA);
	
					// Data add to Log SLA
					$sla_text="this ticket has broken SLA rule in group : ".$res_ticket->group_security." and status : ".$res_ticket->custom_field_3;
					$data_log = array('item_id' => $res_ticket->item_id, 
									'create_date' => time(),
									'sla_text' => $sla_text,
									'security_id' => $this->user_id
					);
					// Data to insert into itemSLA
					$data_itemSLA = array(
									'itemId' => $res_ticket->item_id,
									'groupId' => $res_ticket->group_security,
									'status' => $res_ticket->custom_field_3,
									'slaTime' => time(),
									'active' => '0'
					);
					if ($res_itemSLA == FALSE)
					{
						// Insert into itemSLA
						$res_ins_itemSLA = $this->sla_model->insert($data_itemSLA);
						// Add SLA to log table
						$this->core_log->add($data_log);					
					}
					else if($res_itemSLA->active == '1')
					{
						// Add SLA to log table.
						$this->core_log->add($data_log);
						// Update itemSLA to be inactive
						$data_upd_itemSLA = array(
										'active' => '0'
						);
						$res_upd_itemSLA = $this->sla_model->update($res_itemSLA->id, $data_upd_itemSLA);
					}
				} 
			} // End SLA
			$user_groups = $this->groups->get_user_group_ids($this->session->access_user_id);
			if(in_array('49',$user_groups) OR in_array('31',$user_groups)) {
				$this->data['follow_up'] = TRUE;
			}
			else {
				$this->data['follow_up'] = FALSE;
			}
			$this->data['results'] = $res_tickets;
			$this->data['main_content_ajax'] = 'tickets/partials/list_tickets_assigned';
			$this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
								 'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
			$ajax_view = $this->load->view('layouts/default_ajax',$this->data, TRUE);
			$ajax_js =
			'<script type="text/javascript" src="'.base_url().'assets/bower_components/datatables/media/js/jquery.dataTables.min.js'.'"></script>
			<script type="text/javascript" src="'.base_url().'assets/bower_components/datatables/media/js/dataTables.bootstrap.min.js'.'"></script>
			<script type="text/javascript" src="'.base_url().'assets/bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js'.'"></script>
			<script type="text/javascript" src="'.base_url().'assets/bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js'.'"></script>
			<script type="text/javascript" src="'.base_url().'assets/tickets/js/dataTable.export.js'.'"></script>';
			$ajax_res = array('ajax_view' => $ajax_view, 'ajax_js' => $ajax_js);
			echo json_encode($ajax_res);
			exit();
		}
		else
		{
			$this->data['type'] = ($type == 'group') ? 'group' : 'user';
			$this->data['js'] = array('loader/js/loader.js');
			$this->data['css'] = array('loader/css/loader.css');
			$this->data['main_content'] = 'tickets/tickets_assigned';
	 		$this->data['title']        = ($type == 'group') ? lang('tickets:assigned_group') : lang('tickets:assigned_user');
			$this->data['popup_atts'] = array(
										'width' => 1000, 'height' => 800, 'scrollbars' => 'yes', 'status' => 'yes', 'resizable' => 'yes',
					        			'screenx' => 0, 'screeny' => 0, 'window_name' => '_blank'
										);
	 		$this->load->view('layouts/default',$this->data);	
		}
		
    }
}