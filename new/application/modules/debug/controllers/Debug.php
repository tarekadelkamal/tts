<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Debug controller for the Debug module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Debug\Controllers
 */
class Debug extends MY_Controller {
	
	/**
	 * Constructor method
	 */
	function __construct() 
	{
		parent::__construct();
		$this->load->model('debug/debug_model');	
	}
        
    public function php_info ()
	{
		$bechmark_users = $this->debug_model->get_benchmark_users();
		foreach ($bechmark_users as $key => $bechmark_user)
		{
			if (in_array($_SESSION['access_user_id'], $bechmark_user))
			{
				echo phpinfo();
			}
		}
	}
	
	public function get_data_info ()
	{
		$bechmark_users = $this->debug_model->get_benchmark_users();
		foreach ($bechmark_users as $key => $bechmark_user)
		{
			if (in_array($_SESSION['access_user_id'], $bechmark_user))
			{
				$submit_button = $this->input->post('submit');
        		if (!empty($submit_button)) 
				{
					$this->data['result'] = $this->debug_model->get_result($_POST['data_info']);
					echo "<pre>";
					print_r($this->data['result'] );
					echo "</pre>";
				}
				$this->data['main_content'] = 'debug/show';
       			$this->data['title'] = 'Get Data Info';
        		$this->load->view('layouts/default', $this->data);
			}
		}
	}
}
