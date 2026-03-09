<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Code here is run before ALL controllers
 */
class MY_Controller extends MX_Controller
{

	public $data;

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('url');
		$this->load->helper('language');
		$this->load->library('session');
		if ($this->session->logged_in != true && (! isset($this->session->user_id)))
		{
			redirect('/users/login', 'refresh');
		}

		switch (ENVIRONMENT)
		{
			case 'development':
				$this->output->enable_profiler(TRUE);
				$this->benchmark->mark('my_controller_start');
				$this->benchmark->mark('my_controller_end');
			break;
		
			case 'testing':
				$this->output->enable_profiler(TRUE);
				$this->benchmark->mark('my_controller_start');
				$this->benchmark->mark('my_controller_end');
			break;
			case 'production':
		}
	}

	function ci()
	{
		return get_instance();
	}
}