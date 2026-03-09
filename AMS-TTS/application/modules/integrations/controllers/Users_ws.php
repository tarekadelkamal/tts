<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_ws extends Mx_Controller {
	
	private $wsdl_url;

	public function __construct() {
		parent::__construct();
        $this->wsdl_url = $this->config->item('user_ws_wsdl');
    }

	public function get_user_by_name($user_name)
	{
		try
		{
			$client = new SoapClient($this->wsdl_url ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('getUserDataByName', array('username' => 'username', 'password' => 'password', 'UserName' => $user_name));
	    	if ($result['result'] == 1)
			{
		    	// Display the result
		    	$res = $result['showResult']-> user_id;
				return $res;
			}
		}
		catch(SoapFault $fault)
		{
			//$fault->faultcode;
			return false;
		}
        
	}
}