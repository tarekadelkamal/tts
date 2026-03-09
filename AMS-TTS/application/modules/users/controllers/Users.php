<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Example Auth controller using Authme
 *
 * @package Authentication
 * @category Libraries
 * @author Gilbert Pellegrom
 * @link http://dev7studios.com
 * @version 1.0
 */
class Users extends MX_Controller {
	
	
	
	public function __construct()
	{
		parent::__construct();

		$this->load->helper('url');
		define("OOZ_SET_LDAP_ADLDAP" , "AD");
		define("OOZ_SET_LDAP_SERVER_NAME" , "ldap://egypt.te-data.core/");
		define("OOZ_SET_LDAP_DOMAIN_NAME", "egypt.te-data.core");
		define("OOZ_SET_LDAP_BASE_DN" , "DC=egypt,DC=te-data, DC=core");
		define("OOZ_SET_LDAP_USERNAME" , "appsauth@te-data.core");
		define("OOZ_SET_LDAP_PASSWORD" ,"systemsldapnogoisa");
		
		
	}
	
	public function index()
	{
		/*if(!logged_in()) redirect('users/login');
		 
		// Redirect to your logged in landing page here
		redirect('auth/dash');*/
	}
	
	/**
	 * Login page
	 */
	public function login()
	{
		// Removing session data
		$session_items = array('user_id' => '', 'user_name' => '', 'TeamLeader' => '', 'logged_in' => '');
		$this->session->unset_userdata($session_items);
		
		$this->load->library('form_validation');
		$this->load->helper('form');
		$this->load->library('session');
		$this->form_validation->set_rules('user_name', 'User Name', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required');
		
		if ($this->form_validation->run()) {
			$username = $this->input->post('user_name', true);
			$access_user_name = $username.'@'.OOZ_SET_LDAP_DOMAIN_NAME; 
			$password = $this->input->post('password', true);
			$ldapConnection = ldap_connect("te-data.core");
			ldap_set_option($ldapConnection, LDAP_OPT_PROTOCOL_VERSION, 3);
			ldap_set_option($ldapConnection, LDAP_OPT_REFERRALS, 0);
			if (@ldap_bind($ldapConnection, constant('OOZ_SET_LDAP_USERNAME'), constant('OOZ_SET_LDAP_PASSWORD'))){
				if (@ldap_bind($ldapConnection,$access_user_name, $password)){
					// Select user data from TTS by web service
					// Load controller users_ws from module "integration"
					$this->load->module('integrations/users_ws');
					$user_id = $this->users_ws->get_user_by_name($username);
					if ($user_id != FALSE)
					{
						// Adding session data
						$newdata = array(
		                	'user_id' => $user_id,
		                	'group_id' => $this->config->item('ams_group_id'),
		                	'user_name' => $username,
		                   	'logged_in' => TRUE
	               		);
						$this->session->set_userdata($newdata);
						$this->session->set_flashdata('message', 'Log in successfully');
						redirect('/tickets/tickets_assigned_group/', 'refresh');
					}
				} else {
					$this->session->set_flashdata('message', 'Your user name and/or password is incorrect.');
				}
			}
		}
		$data['main_content'] = 'users/login';
		$this->load->view('users/login', $data);
	}
}
