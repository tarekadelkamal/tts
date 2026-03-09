<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tickets_ws extends MY_Controller {

	private $wsdl_url;
	
	public function __construct() {
		
		parent::__construct();
	}
	
	public function set_wsdl_url ($value='')
	{
		$this->wsdl_url = $value;
	}
	
	public function get_wsdl_url()
	{
		return $this->wsdl_url;
	}
	
	// List all tickets that assigned to the group from TTS application
	public function list_ticket_by_group($group_id)
	{
		try
		{
			$client = new SoapClient($this->wsdl_url ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('listTicketsByGroup', array('username' => 'username', 'password' => 'password', 'groupID' => $group_id));
	    	if ($result['result'] == 1)
			{
		    	// Display the result
		    	$res = $result['showResult'];
				return $res;
			}
		}
		catch(SoapFault $fault)
		{
			return FALSE;
		}
	}
	
	// Get logs for the ticket ID from TTS application
	public function get_ticket_comments($ticket_id, $type)
	{
        try
		{
			$client = new SoapClient($this->wsdl_url ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('getTicketCommentsByID', array('username' => 'username', 'password' => 'password', 'ticketID' => $ticket_id, 'type' => $type));
	    	if ($result['result'] == 1)
			{
		    	// Display the result
		    	$res = $result['showResult'];
				return $res;
			}
			else 
			{
				return FALSE;
			}
		}
		catch(SoapFault $fault)
		{
			return FALSE;
		}
	}
	
	// Get ticket data from TTS application
	public function get_ticket_by_id($ticket_id)
	{
		try
		{
			$client = new SoapClient($this->wsdl_url ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('getTicketDataByID', array('username' => 'username', 'password' => 'password', 'ticketID' => $ticket_id));
	    	if ($result['result'] == 1)
			{
		    	// Display the result
		    	$res = $result['showResult'];
				return $res;
			}
			else 
			{
				return FALSE;
			}
		}
		catch(SoapFault $fault)
		{
			return FALSE;
		}
	}
	
	// List all tickets that assigned to the user from TTS application
	public function list_tickets_by_user($user_id)
	{
		try
		{
			$client = new SoapClient($this->wsdl_url ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('listTicketsByUser', array('username' => 'username', 'password' => 'password', 'userID' => $user_id));
	    	if ($result['result'] == 1)
			{
		    	// Display the result
		    	$res = $result['showResult'];
				return $res;
			}
		}
		catch(SoapFault $fault)
		{
			return FALSE;
		}
	}
	
	// Update ticket on TTS application
	public function update_ticket($ticket_id, $UserAction, $UserName, $group, $Status)
	{
		try
		{
			$client = new SoapClient($this->wsdl_url ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('UpdateTicket', array('username' => 'username', 'password' => 'password', 'ticketID' => $ticket_id, 
					'Status' => $Status, 'closingreason' => '', 'Problem' => '', 'CPE' => '', 'Group' => $group, 'UserName' => $UserName, 'UserAction' => $UserAction));
		    // Display the result
		    $res = $result['showResult'];
			return $res;
		}
		catch(SoapFault $fault)
		{
			return FALSE;
		}
	}

	// Update ticket log on TTS application
	public function update_ticket_log($ticket_id, $user_action, $text)
	{
		try
		{
			$client = new SoapClient($this->wsdl_url ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('UpdateLogEntry', array('username' => 'username', 'password' => 'password', 'UserName' => $user_action, 'ticketID' => $ticket_id, 
					'addLogEntry' => $text));
		    // Display the result
		    $res = $result['showResult'];
			return $res;
		}
		catch(SoapFault $fault)
		{
			return FALSE;
		}
	}

	// Update ticket comment on TTS application
	public function update_ticket_comment($ticket_id, $user_action, $text)
	{
		try
		{
			$client = new SoapClient($this->wsdl_url ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('AddTicketComment', array('username' => 'username', 'password' => 'password', 'UserName' => $user_action, 'ticketID' => $ticket_id, 
					'comment' => $text));
		    // Display the result
		    $res = $result['showResult'];
			return $res;
		}
		catch(SoapFault $fault)
		{
			return FALSE;
		}
	}

}
