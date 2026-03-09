<?php defined('BASEPATH') OR exit('No direct script access allowed');
 
/**
 * Code here is run before Integration controllers
 */
class Integration_Controller extends MX_Controller {

	private $wsdl_url;
	private $ws_user_name;
	private $ws_password;

    public function __construct()
    {
        parent::__construct(); 
		$this->load->config('integrations/' . ENVIRONMENT . '/config');
    }

	public function set_wsdl_url($value='')
	{
		$this->wsdl_url = $value;
	}
	
	public function get_wsdl_url()
	{
		return $this->wsdl_url;
	}
	public function set_ws_user_name($value='')
	{
		$this->ws_user_name = $value;
	}
	
	public function get_ws_user_name()
	{
		return $this->ws_user_name;
	}
	public function set_ws_password($value='')
	{
		$this->ws_password = $value;
	}
	
	public function get_ws_password()
	{
		return $this->ws_password;
	}

}