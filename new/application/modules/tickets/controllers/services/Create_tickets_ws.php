<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Create_tickets_ws extends MX_Controller {

    private $server = "";

    function __construct() {
        parent::__construct();
        $this->load->library("nusoap_lib"); //load the library here
        $this->server = new soap_server();
        $this->server->configureWSDL('TTSCreateTickets', 'urn:TTS');
        $this->server->xml_encoding = 'UTF-8';
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;

        $this->server->register(
            'AddTicket',
            array("username" => "xsd:string",
			 	"password" => "xsd:string",
			 	"ticketSource" =>"xsd:string",
			 	"Platform" => "xsd:string",
			  	"accountNumber" =>"xsd:int",
			  	"areaCode" =>"xsd:int",
			    "productPhone" =>"xsd:int",
			    "problemType" =>"xsd:string",
			  	"ticketTitle" =>"xsd:string",
			  	"Status" =>"xsd:string",
			  	"Creator" =>"xsd:string",
			  	"supporterGroup" =>"xsd:string",
			  	"ticketManager" =>"xsd:string",
			  	"Exchange" =>"xsd:string",
			  	"exchangeID" =>"xsd:string",
			    "Dslam" =>"xsd:string",
			    "Frame" =>"xsd:string",
			    "Card" =>"xsd:string",
			    "Port" =>"xsd:string",
			    "CPE" =>"xsd:string",
			    "shortDescription" =>"xsd:string",

				"Priority" =>"xsd:string",
				"cpeVersion" =>"xsd:string",
			    "attachmentPath" =>"xsd:string",
			    "lineOwner" =>"xsd:string",
			    "Speed" =>"xsd:string",
				"activationDate" =>"xsd:string",
				"contactName" =>"xsd:string",
				"customerMobile" =>"xsd:string",
				"customerMobile2"=>"xsd:string",
				"contactPhoneNo" =>"xsd:string",
				"eMailUserName" =>"xsd:string",
			    "customerType" =>"xsd:string",
                "needFollowUp" =>"xsd:string",
			    "stbMacAddress" =>"xsd:string",
			    "emsOrderID" =>"xsd:string",
			    "onCall" =>"xsd:string",
			    "calledCustomer" =>"xsd:string",
			    "isBusiness" =>"xsd:string",
			    "resellerName" =>"xsd:string",
			    "ntraComplaintNo" =>"xsd:string",
			    "SDM" =>"xsd:string",
			    "VDSL" =>"xsd:string",
				"DSAT" =>"xsd:string",
				"Validation" =>"xsd:string",
			    "SLA" =>"xsd:string",

			    "lastMile" =>"xsd:string",
			    "dslamTypeName" =>"xsd:string",
			    "isPremium" =>"xsd:string",
			    "adslUserName" =>"xsd:string",

			    "ONTserial" =>"xsd:string",
			    "villaNO" =>"xsd:string",
			    "compoundName" =>"xsd:string",
			),

			array("showResult" => "xsd:string", "Result" => "xsd:string"),
			"AddTicket",
			"urn:TTS#AddTicket",
			'rpc', 
			"encoded",
			'Add Ticket on TTS through third party'  // documentation
        );

    }

    function index()
    {
        // CI web service will add new Ticket to TTS.
		function AddTicket($username, $password, $ticketSource, $Platform, $accountNumber, $areaCode, $productPhone, $problemType, $ticketTitle, $Status, $Creator, 
		$supporterGroup, $ticketManager, $Exchange, $exchangeID, $Dslam, $Frame, $Card, $Port, $CPE, $shortDescription,
		$Priority = 'Normal', $customerType = 'Consumer', $cpeVersion, $attachmentPath, $lineOwner, $Speed, $activationDate, $contactName, $customerMobile, $customerMobile2, $contactPhoneNo, 
		$eMailUserName, $needFollowUp, $stbMacAddress, $emsOrderID, $onCall, $calledCustomer, $isBusiness, $resellerName, $ntraComplaintNo, $SDM, $VDSL, $DSAT, $Validation, $SLA,
		$lastMile = 'true', $dslamTypeName, $isPremium, $adslUserName,
		$ONTserial, $villaNO, $compoundName) 
		{
			$CI =& get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');
            
			// Check if user name and password has already been entered
			if ($username != '' && $username != '?' && $password != '' && $password != '?')
			{
				// Check if user name and password are valid
			 	if($CI->config->item('ATUserName') == $username && $CI->config->item('ATPassword') == $password)
			 	{
			 		// Input parameters for create new ticket.
			 		$input = array(
						'custom_field_20' => $ticketSource, 'custom_field_19' => $Platform, 'custom_field_22' => $accountNumber, 'areacode' => $areaCode, 
						'custom_field_25' => $productPhone, 'custom_field_18' => $problemType, 'item_title' => $ticketTitle, 'status' => $Status, 'creator_security' => $Creator, 
						'group_security' => $supporterGroup, 'user_security' => $ticketManager, 'custom_field_31' => $Exchange, 'custom_field_8' => $exchangeID, 'custom_field_38' => $Dslam, 'custom_field_37' => $Frame, 
						'custom_field_39' => $Card, 'custom_field_40' => $Port, 'custom_field_13' => $CPE, 'custom_field_42' => $shortDescription,
						'custom_field_2' => $Priority, 'custom_field_34' => $customerType, 'custom_field_30' => $cpeVersion, 'attachment' => $attachmentPath, 'custom_field_32' => $lineOwner, 'custom_field_33' => $Speed, 
						'custom_field_41' => $activationDate, 'custom_field_27' => $contactName, 'custom_field_28' => $customerMobile, 'custom_field_54' => $customerMobile2, 'custom_field_29' => $contactPhoneNo, 
						'custom_field_26' => $eMailUserName, 'custom_field_35' => $needFollowUp, 'custom_field_53' => $stbMacAddress, 'custom_field_56' => $emsOrderID, 'custom_field_10' => $onCall, 'custom_field_14' => $calledCustomer, 
						'custom_field_5' => $isBusiness, 'custom_field_36' => $resellerName, 'custom_field_21' => $ntraComplaintNo, 'custom_field_52' => $SDM, 'custom_field_55' => $VDSL, 'custom_field_47' => $DSAT, 'custom_field_44' => $Validation, 'custom_field_62' => $SLA,
						'custom_field_43' => $lastMile, 'custom_field_50' => $dslamTypeName, 'custom_field_23' => $isPremium, 'custom_field_45' => $adslUserName,
						'custom_field_49' => $ONTserial, 'custom_field_51' => $villaNO, 'custom_field_15' => $compoundName
					);
					$CI->load->module('tickets/core/create_tickets');
			 		$result_add = $CI->create_tickets->_add_ticket($input);
					if ($result_add['type'] == 'failed')
					{
						// Error .
						$result = new soap_fault($result_add['fault_code'],$result_add['fault_string'], $result_add['fault_actor'], $result_add['detail']);
					}
					else if($result_add['type'] == 'success')
					{
						// The ticket has been added successfully.
						$result['showResult'] = $result_add['detail'];
					}
					else
					{
						// Error if invalid value.
						$result = new soap_fault('-1','Error','Exception not defined');
					}
					
				}
				else
				{
					// Error if Invalid user name or password
					$result = new soap_fault('17','Invalid Authentication','Invalid user name or password','Please enter valid user name and password and try again');
				}
			}
			else
			{
				// Error if User name or Password are empty
				$result = new soap_fault('18','Missed Input','User name and Password is required','Please enter user name and password to be able to access');
			}
			return $result;
		}
		//read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
	}
}