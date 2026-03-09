<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Bes_ws extends Integration_Controller {

	public  $soap_body;

	public function __construct() {

		parent::__construct();
		 $this->load->config('bes/' . ENVIRONMENT . '/config');
	}

	/**
     *
     *
     */
    public function ManageTicketRq($input)
    {
        if (empty($input))
        {
            return FALSE;
        }

        try
        {
			ini_set('default_socket_timeout ', 600);

			$RequestId = time();
			// We will get time from retry script in order to avoid issue in retry script as the same request ID.
			if ($input['RequestId']) {
				$RequestId = $input['RequestId'];
			}
		    $opts = array(
				'ssl' => array(
		        'verify_peer' => false,
				'verify_peer_name' => false
		  )
	    );
	    $context = stream_context_create($opts);
	    $soapClientOptions = array(
		'stream_context' => $context,
		'cache_wsdl' => WSDL_CACHE_NONE,
		'trace' => 1,
		'connection_timeout' => 5000
	    );

	    $wsdl_url = dirname(__FILE__).DIRECTORY_SEPARATOR."wsdl/bes/ManageTicket/ManageTicket/ManageTicket.wsdl";
	    $client = new SoapClient($wsdl_url, $soapClientOptions);
		if($input['status'] =='Closed')
			{
				$FunctionId = $this->config->item('ManageTicketRq_FunctionId_closed');
			}
			else
			{
				$FunctionId = $this->config->item('ManageTicketRq_FunctionId');
			}
			if($input['sla'] == '')
			{
				$input['sla'] = '0';
			}
			if($input['status']!="Closed")
			{
				$input_fun =  array(
	            	'ManageTicketRq'=> array(
	            		'RequestHeader'=> array(
	            			'FunctionId'          =>  $FunctionId,
	            			'RequestId'           =>  $RequestId,
	            			'Timestamp'           =>  time(),
	            			'Caller'=> array(
	            				'CallerId'          =>  $this->config->item('ManageTicketRq_CallerId'),
	                		),
	                		'Security'=> array(
	                			'UsernameToken'=> array(
		            				'Username'          =>  $this->config->item('bes_wsdl_username'),
		            				'Password'          =>  $this->config->item('bes_wsdl_password'),
	                			),
	                		),
	                		'ServiceProvider'=> array(
	            				'ServiceProviderId'          =>  $this->config->item('ManageTicketRq_ServiceProviderId'),
	                		),
	                	),
	                	'RequestBody'=> array(
	                		'TicketInfo'=> array(
	                			'TicketNumber'          =>  $input['item_id'],
	                			'TicketStatus'          =>  $input['status'],
	                			'TicketEscalationDate'  =>  date('Y-m-d H:i:s', $input['date_of_escalation']),
                        			'TicketFollowUpTime'=>date('Y-m-d H:i:s', $input['follow_up_time']),
	                			'SLA'         			=>  $input['sla'],
	                			'SystemUser'=> array(
	            					'CreatorName'       =>  $input['manager'],
	            					'SupporterGroup'    =>  $input['supporter_group'],

	                		),
	                		),
	                	),
	                ),

                );
			}
			else{
				$input_fun =  array(
	            	'ManageTicketRq'=> array(
	            		'RequestHeader'=> array(
	            			'FunctionId'          =>  $FunctionId,
	            			'RequestId'           =>  $RequestId,
	            			'Timestamp'           =>  time(),
	            			'Caller'=> array(
	            				'CallerId'          =>  $this->config->item('ManageTicketRq_CallerId'),
	                		),
	                		'Security'=> array(
	                			'UsernameToken'=> array(
		            				'Username'          =>  $this->config->item('bes_wsdl_username'),
		            				'Password'          =>  $this->config->item('bes_wsdl_password'),
	                			),
	                		),
	                		'ServiceProvider'=> array(
	            				'ServiceProviderId'          =>  $this->config->item('ManageTicketRq_ServiceProviderId'),
	                		),
	                	),
	                	'RequestBody'=> array(
	                		'TicketInfo'=> array(
	                			'TicketNumber'          =>  $input['item_id'],
	                			'TicketEscalationDate'  =>  date('Y-m-d H:i:s', $input['date_of_escalation']),
                        			'TicketFollowUpTime'=>date('Y-m-d H:i:s', $input['follow_up_time']),
	                			'SLA'         			=>  $input['sla'],
	                			'SystemUser'=> array(
	            					'CreatorName'       =>  $input['manager'],
	            					'SupporterGroup'    =>  $input['supporter_group'],

	                		),
	                		),
	                	),
	                ),

                );

			}
			
				
				/*echo "<pre>";
				print_r($input_fun);
				echo "</pre>";
				die('f');*/
            $result = $client->__soapCall('ManageTicket', $input_fun );
			/*echo "<pre>";
				print_r($result);
				echo "</pre>";

		  echo "REQUEST:\n" . $client->__getLastRequest() . "\n";
			die('f');*/
            if ($result)
            {
                return $result;
            }
            else
            {
                return FALSE;
            }
        } catch (SoapFault $fault)
        {
			//echo "Request:\n" . $client->__getLastRequest() . "\n";
			//echo "Response:\n" . $client->__getLastResponse() . "\n";
			//die('Trace');
        return FALSE;
        }
    }

    public function get_adsl_customer_data_BES($input) {

        if (empty($input['customer_no']))
            {
                    return FALSE;
            }
       try
            {

                $wsdl_url = dirname(__FILE__).DIRECTORY_SEPARATOR."FE_GetActionDestinationForCustomer.wsdl";
                $client = new SoapClient($wsdl_url);
                $client->__setSoapHeaders($this->soapClientWSSecurityHeader($this->config->item('bes_user_name'),$this->config->item('bes_password')));

                $array = array('FE_getActionDestinationForCustomerRequest' =>array(
                    'MessageHeader' => array(
                    'globalTransactionID' => '',
                    'transactionID' => '',
                    'messageID' => '',
                    'channelID' => '?',
                    'userID' => '',
                    'timestamp' => '',
                    'operationStatus' => array(
                       'statusCode' => '',
                        'statusSubCode'  => '',
                        'statusMessage' => '',
                        'extensions' => array(
                        'Property' => 'nam',
                        'value' => '',
                        'type' => ''
                        ),
                    ),
                ),
                    'extensions' => array(
                        'Property' => array(
                            'name' => ' ',
                            'value' => ' ',
                            'type' => ' ',
                        )
                    ),
                    'version' => '',
                    'MessageBody' =>  array('referenceSystem' => '0',
                            'customerNumber' => $input['customer_no'] ,
                            'phoneInfo' => array(
                                'areaCode' => '',
                                'phoneNumber' => $input['phone_no']
                            ),
                        )
                    ),

                    );

                $result = $client->__soapCall('FE_getActionDestinationForCustomer', $array );

               // return  $result->MessageBody->actionDestination;
                if(isset($result->MessageBody->actionDestination)){
                    if($result->MessageBody->actionDestination == 0){
                        return FALSE;
                    }elseif($result->MessageBody->actionDestination == 1){
                        return TRUE;
                    }
                }


                }

        catch(SoapFault $fault)
            {
              return  FALSE ;

            }


    }

    /**
    * This function implements a WS-Security authentication for PHP.
    *
    * @access private
    * @param string $user
    * @param string $password
    * @return SoapHeader
    */
    function soapClientWSSecurityHeader($user, $password)
   {
      // Creating date using yyyy-mm-ddThh:mm:ssZ format
      $tm_created = gmdate('Y-m-d\TH:i:s\Z');
      $tm_expires = gmdate('Y-m-d\TH:i:s\Z', gmdate('U') + 180); //only necessary if using the timestamp element

      // Generating and encoding a random number
      $simple_nonce = mt_rand();
      $encoded_nonce = base64_encode($simple_nonce);

      // Compiling WSS string
      $passdigest = base64_encode(sha1($simple_nonce . $tm_created . $password, true));

      // Initializing namespaces
      $ns_wsse = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';
      $ns_wsu = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd';
      $password_type = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText';
      $encoding_type = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary';

      // Creating WSS identification header using SimpleXML
      $root = new SimpleXMLElement('<root/>');

      $security = $root->addChild('wsse:Security', null, $ns_wsse);

      //the timestamp element is not required by all servers
      $timestamp = $security->addChild('wsu:Timestamp', null, $ns_wsu);
      $timestamp->addAttribute('wsu:Id', 'Timestamp-28');
      $timestamp->addChild('wsu:Created', $tm_created, $ns_wsu);
      $timestamp->addChild('wsu:Expires', $tm_expires, $ns_wsu);

      $usernameToken = $security->addChild('wsse:UsernameToken', null, $ns_wsse);
      $usernameToken->addChild('wsse:Username', $user, $ns_wsse);
      $usernameToken->addChild('wsse:Password', $password, $ns_wsse)->addAttribute('Type', $password_type);
      $usernameToken->addChild('wsse:Nonce', $encoded_nonce, $ns_wsse)->addAttribute('EncodingType', $encoding_type);
      $usernameToken->addChild('wsu:Created', $tm_created, $ns_wsu);

      // Recovering XML value from that object
      $root->registerXPathNamespace('wsse', $ns_wsse);
      $full = $root->xpath('/root/wsse:Security');
      $auth = $full[0]->asXML();

      return new SoapHeader($ns_wsse, 'Security', new SoapVar($auth, XSD_ANYXML), true);
   }
}
