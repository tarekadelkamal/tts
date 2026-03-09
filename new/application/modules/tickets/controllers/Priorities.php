<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Priorities extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('priority_model');
	}
	public function _get_all()
	{
		$priorities = $this->priority_model->get_all();
        return $priorities;
	}
}