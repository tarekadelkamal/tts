<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

class Main_tickets_ws extends MX_Controller {

    private $server = ""; 

    function __construct() {
        parent::__construct();
    }

    function index()
    {
    	$this->load->module('tickets/services/create_tickets_ws');
		$this->create_tickets_ws->index();
	}

    function get_tickets()
    {
        $this->load->module('tickets/services/get_tickets_ws');
        $this->get_tickets_ws->index();
    }

    function update_tickets()
    {
        $this->load->module('tickets/services/update_tickets_ws');
        $this->get_tickets_ws->index();
    }
}