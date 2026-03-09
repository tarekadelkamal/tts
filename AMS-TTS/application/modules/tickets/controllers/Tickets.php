<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tickets extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->lang->load('tickets/tickets');
	}
	
	public function tickets_assigned_user($user_id = '')
	{
		if ($user_id == '')
		{
			$user_id = $this->session->user_id;
		}
		// Load controller tickets_ws from module "integration"
		$this->load->module('integrations/tickets_ws');
		$this->tickets_ws->set_wsdl_url($this->config->item('ticket_ws_wsdl'));
		$data['tickets_by_user'] = $this->tickets_ws->list_tickets_by_user($user_id);
		$data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js', 'bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js');
		$data['css'] = array('bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css', 'bower_components/datatables-responsive/css/dataTables.responsive.css');
		$data['main_content'] = 'tickets/tickets_assigned_user';
 		$data['title']        = 'Tickets assigned To User';
		
 		$this->load->view('layouts/default',$data);
	}
	
	// List all tickets that assigned to this group
	public function tickets_assigned_group($group_id = '')
	{
		if ($group_id == '')
		{
			$group_id = $this->session->group_id;
		}
		// Load controller tickets_ws from module "integration"
		$this->load->module('integrations/tickets_ws');
		$this->tickets_ws->set_wsdl_url($this->config->item('ticket_ws_wsdl'));
		$data['tickets_by_group'] = $this->tickets_ws->list_ticket_by_group($group_id);
		$data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js', 'bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js');
		$data['css'] = array('bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css', 'bower_components/datatables-responsive/css/dataTables.responsive.css');
		$data['main_content'] = 'tickets/tickets_assigned_group';
 		$data['title']        = 'Tickets Assigned To Group';

 		$this->load->view('layouts/default',$data);
	}

	public function edit($ticket_id)
	{
		$this->config->item('ticket_ws_wsdl');
		$user_name = $this->session->user_name;
		$this->load->helper('form');
		// Load controller tickets_ws from module "integration"
		$this->load->module('integrations/tickets_ws');
		$this->tickets_ws->set_wsdl_url($this->config->item('ticket_ws_wsdl'));
		$data_ticket_by_id = $this->tickets_ws->get_ticket_by_id($ticket_id);
		if ($data_ticket_by_id == FALSE)
		{
			redirect('/tickets/tickets_assigned_group/', 'refresh');
		}
		// Get all comments for this ticket
		$data['comments_by_ticket'] = $this->tickets_ws->get_ticket_comments($ticket_id, '1');
		//print_r($data['comments_by_ticket']);
		$data['main_content'] = 'tickets/edit';
 		$data['title']        = 'Update Ticket - Trouble ticketing System';	
		$data['ticket_id']    = $data_ticket_by_id->ticket_id;
		//validation area
		$this->form_validation->set_rules('supporter_group','Supporter group','required');
		$this->form_validation->set_rules('comment','Comment','required');
		// Data form in View
		$data['data_supporter_group'] = array('type'  => '', 'name'  => 'supporter_group', 'id'    => 'supporter_group', 'value' => $this->form_validation->set_value('supporter_group'), 'class' => 'form-control');
		$data['data_ticket_number']   = array('type'  => '', 'name'  => 'ticket_number', 'id'    => 'ticket_number', 'value' => $data_ticket_by_id->ticket_id, 'class' => 'form-control', 'readonly' => 'readonly');
		$data['data_comment']         = array('name'  => 'comment', 'id' => 'comment', 'value'  => $this->form_validation->set_value('comment'), 'class'  => 'form-control');
		$data['data_customer_name']   = array('name'  => 'customer_name', 'id'    => 'customer_name', 'value' => $data_ticket_by_id->customer_name, 'class' => 'form-control', 'readonly' => 'readonly');
		$data['data_compound_name']   = array('name'  => 'compound_name', 'id'    => 'compound_name', 'value' => $data_ticket_by_id->compound_name, 'class' => 'form-control', 'readonly' => 'readonly');
		$data['data_villa_number'] 	  = array('name'  => 'villa_number', 'id'    => 'villa_number', 'value' => $data_ticket_by_id->villa_no, 'class' => 'form-control', 'readonly' => 'readonly');
		$data['data_stb_mac_address'] = array('name'  => 'stb_mac_address', 'id'    => 'stb_mac_address', 'value' => $data_ticket_by_id->villa_no, 'class' => 'form-control', 'readonly' => 'readonly');
		$data['supporter_group']      = array(' ' => 'AMS Supporter Group', 'Business Technical Support' => 'Business Technical Support', 'NOC' => 'NOC', 'MCU Field Support' => 'MCU Field Support', 'Billing' => 'Billing');
		$data['data_ticket_status']   = array('name'  => 'TicketStatus', 'id'    => 'TicketStatus', 'value' => $data_ticket_by_id->TicketStatus, 'class' => 'form-control', 'readonly' => 'readonly');
		$data['data_problem_type'] 	  = array('name'  => 'ProblemType', 'id'    => 'ProblemType', 'value' => $data_ticket_by_id->ProblemType, 'class' => 'form-control', 'readonly' => 'readonly');
		$data['data_creation_date']   = array('name'  => 'CreationDate', 'id'    => 'CreationDate', 'value' => date($this->config->item('log_date_format'), $data_ticket_by_id->CreationDate), 'class' => 'form-control', 'readonly' => 'readonly');
		if($this->form_validation->run())
		{
			$support_group = $this->input->post('supporter_group');
			switch ($support_group) {

				case 'Business Technical Support':
					$ticket_status = 'Open';
					break;
				
				case 'NOC':
					$ticket_status = 'Waiting for response';
					break;
				
				case 'MCU Field Support':
					$ticket_status = 'Waiting for response';
					break;

				case 'Billing':
					$ticket_status = 'Waiting for response';
					break;

				default:
					redirect('/tickets/tickets_assigned_group/', 'refresh');
					break;
			}
			// Load controller tickets_ws from module "integration"
			$this->tickets_ws->set_wsdl_url($this->config->item('update_ticket_ws_wsdl'));
			// Update ticket on TTS
			if ($this->input->post('supporter_group'))
			{
				$data_update_ticket = $this->tickets_ws->update_ticket($ticket_id, $user_name, 'support_pool', $this->input->post('supporter_group'), $ticket_status);
				$this->session->set_flashdata('message', $data_update_ticket);
			}
			if ($this->input->post('comment'))
			{
				$data_update_ticket_log = $this->tickets_ws->update_ticket_log($ticket_id, $user_name, $this->input->post('comment'));
			}
			redirect('/tickets/tickets_assigned_group/', 'refresh');
		}
			$this->load->view('layouts/default',$data);
	}
}
