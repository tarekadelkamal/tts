<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Request_responses controller
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Request_responses\Controllers
 */
class Request_responses extends MY_Controller {

    /**
     * Constructor method
     */
    function __construct() {
        parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->lang->load('request_responses');
		$this->load->library('form_validation');
		$this->load->model('request_responses_model');
		$this->lang->load('tickets/tickets');
    }

	public function get_request_response_by_ticket_id()
    {
		$this->data['services'] = $this->request_responses_model->get_service_names('FCC');
		$searchButton = $this->input->post('search');
		$ticket_id = $this->input->post('ticket_id');
		$service_id = $this->input->post('service_name');
		if($searchButton == 'Search')
		{
			$input = array('condition' => array('item_id' => $ticket_id, 'service_id' =>$service_id),'columns'=>'*');
			$this->data['requests_responses'] = $this->request_responses_model->get_request_response_by_item_id_service_id($input);
		}
		$this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/show_report.js');
		$this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'templates/partials/css/template_modal.css');
        $this->data['main_content'] = 'request_responses/get_by_ticket_id';
        $this->data['title']        = lang('Request_respons:get_by_ticket_id');
        $this->load->view('layouts/default',$this->data);
    }
}
