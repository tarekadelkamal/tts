<?php
/* defined('BASEPATH') OR exit('No direct script access allowed');
  ini_set('display_errors', '1'); 
  ini_set('display_startup_errors', '1');
  error_reporting(E_ALL); */


class Fcc_ws extends Integration_Controller {

    public $soap_body;

    public function __construct() {

        parent::__construct();
    }

    public function get_soap_body() {
        return $this->soap_body;
    }

    // Create FCC Ticket

    public function archive_fcc_ticket($input) {

        
        if (empty($input)) {
            return FALSE;
        }

        try {
            ini_set('default_socket_timeout ', 600);

            $RequestId = time();
            // We will get time from retry script in order to avoid issue in retry script as the same request ID.

            $opts = array(
                'ssl' => array(
                    'verify_peer'      => false,
                    'verify_peer_name' => false
                )
            );
            $context = stream_context_create($opts);
            $soapClientOptions = array(
                'stream_context'     => $context,
                'cache_wsdl'         => WSDL_CACHE_NONE,
                'trace'              => 1,
                'connection_timeout' => 5000
            );

            $wsdl_url = dirname(__FILE__) . DIRECTORY_SEPARATOR . "wsdl/fcc/FE_FCCTicketManagement.wsdl";
            $data = array('ws_user_name' => $this->config->item('archive_fcc_user_name'), 'ws_password' => $this->config->item('archive_fcc_password'));

            $client = new SoapClient($wsdl_url, $soapClientOptions);
            $client->__setSoapHeaders($this->soapClientWSSecurityHeader($this->config->item('archive_fcc_user_name'), $this->config->item('archive_fcc_password')));


            $input_fun = array(
                'Archive_FCC_TicketRequestMsg' => array(
                    'msgRqHdr'          => array(
                        'RqUID'     => $input['RqUID'],
                        "ChannelId" => $input['ChannelId'],
                        'ClientDt'  => "?",
                    ),
                    'FCC_Ticket_Number' => $input['fcc_id'],
                )
            );
          
            $result = array();
            $output = $client->__soapCall('Archive_FCC_Ticket', $input_fun);

            if ($output) {

                $response = $client->__getLastResponse();
                $request = $client->__getLastRequest();
                if (strpos($response, "Success") !== false) {
                    $result['status_code'] = '0';
                    $result['response'] = $response;
                    $result['request'] = $request;
                    return $result;
                }
                else {
                    return FALSE;
                }
            }
            else {
                return FALSE;
            }
        }
        catch (SoapFault $fault) {

            $response = $client->__getLastResponse();
            $request = $client->__getLastRequest();
			if($fault->detail->ESBGeneralException->statusCode)
			{
            	$result['status_code'] = $fault->detail->ESBGeneralException->statusCode;
			}
			elseif($fault->detail->fccTicketManagementFault->statusCode) {
				$result['status_code'] = $fault->detail->fccTicketManagementFault->statusCode;
			}
            //$result['status_code'] = $fault->detail->fccTicketManagementFault->statusCode;
    $result['response'] = $response;
            $result['request'] = $request;
	               return $result;
        }
    }

public function change_status_detractor($input) {

        
        if (empty($input)) {
            return FALSE;
        }

        try {
            ini_set('default_socket_timeout ', 600);

            $RequestId = time();
            // We will get time from retry script in order to avoid issue in retry script as the same request ID.

            $opts = array(
                'ssl' => array(
                    'verify_peer'      => false,
                    'verify_peer_name' => false
                )
            );
            $context = stream_context_create($opts);
            $soapClientOptions = array(
                'stream_context'     => $context,
                'cache_wsdl'         => WSDL_CACHE_NONE,
                'trace'              => 1,
                'connection_timeout' => 5000
            );

            $wsdl_url = dirname(__FILE__) . DIRECTORY_SEPARATOR . "wsdl/wfm/UpdateDetractorFlag/FE_UpdateDetractorFlag.wsdl";
            $data = array('user_name' => $this->config->item('detractor_flag_user_name'), 'password' => $this->config->item('detractor_flag_password'));

            $client = new SoapClient($wsdl_url, $soapClientOptions);
           
            $client->__setSoapHeaders($this->soapClientWSSecurityHeader($this->config->item('detractor_flag_user_name'), $this->config->item('detractor_flag_password')));
            
            $input_fun = array(
                'updateDetractorFlagRequest' =>
                array('MessageHeader'=>'',
                    'MessageBody'=>
                    array(
                   
                        'ticketID'     => $input['fcc_id'],
                        "priorityCat" => $input['priorityCat']
                        
                   
                )
                    )
                
            );

            $result = array();
            $output = $client->__soapCall('updateDetractorFlag', $input_fun);
                       

            
            if ($output) {

                   $response = $client->__getLastResponse(); 
                $request = $client->__getLastRequest();
				
                if (strpos($response, "successful") !== false) {
                    $result['status_code'] = '0';
					$result['status_message'] = 'Work order updated successfully';
                    $result['response'] = $response;
                    $result['request'] = $request;
                    return $result;
                }
                else {
                    return FALSE;
                }
            }
            else {
                return FALSE;
            }
        }
        catch (SoapFault $fault) {

            $response = $client->__getLastResponse();
            $request = $client->__getLastRequest();
//echo $response."===".$request;die("popll");
             if($fault->detail->updateDetractorFlagFault->statusCode)
			{
            	$result['status_code'] = $fault->detail->updateDetractorFlagFault->statusCode;//statusMessage
			$result['status_message'] = $fault->detail->updateDetractorFlagFault->statusMessage;
                
                        }
             
            
            $result['response'] = $response;
            $result['request'] = $request;
            
            return $result;
           
        }
    }
    function soapClientWSSecurityHeader($user, $password) {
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

    public function get_adsl_customer_data_BES($input) {


        try {

            $wsdl_url = dirname(__FILE__) . DIRECTORY_SEPARATOR . "FE_GetActionDestinationForCustomer.wsdl";
            $client = new SoapClient($wsdl_url);
            // $client->__setSoapHeaders($this->soapClientWSSecurityHeader($this->config->item('bes_user_name'), $this->config->item('bes_password')));

            $array = array('FE_getActionDestinationForCustomerRequest' => array(
                    'MessageHeader' => array(
                        'globalTransactionID' => '',
                        'transactionID'       => '',
                        'messageID'           => '',
                        'channelID'           => '?',
                        'userID'              => '',
                        'timestamp'           => '',
                        'operationStatus'     => array(
                            'statusCode'    => '',
                            'statusSubCode' => '',
                            'statusMessage' => '',
                            'extensions'    => array(
                                'Property' => 'nam',
                                'value'    => '',
                                'type'     => ''
                            ),
                        ),
                    ),
                    'extensions'    => array(
                        'Property' => array(
                            'name'  => ' ',
                            'value' => ' ',
                            'type'  => ' ',
                        )
                    ),
                    'version'       => '',
                    'MessageBody'   => array('referenceSystem' => '0',
                        'customerNumber'  => $input['customer_no'],
                        'phoneInfo'       => array(
                            'areaCode'    => '',
                            'phoneNumber' => $input['phone_no']
                        ),
                    )
                ),
            );

            $result = $client->__soapCall('FE_getActionDestinationForCustomer', $array);
            return $result;
            exit();
            // return  $result->MessageBody->actionDestination;
            if (isset($result->MessageBody->actionDestination)) {
                if ($result->MessageBody->actionDestination == 0) {
                    return FALSE;
                }
                elseif ($result->MessageBody->actionDestination == 1) {
                    return TRUE;
                }
            }
        }
        catch (SoapFault $fault) {
            return FALSE;
        }









        die("here");
    }

    public function create_fcc_ticket($input_fun) {
        $this->soap_body = $this->load->view('fcc/fcc/create_fcc_ticket', $input_fun, TRUE);
        $input = array('soap_body' => $this->soap_body, 'soap_action' => $this->config->item('fcc_soap_action') . "/createFCCTicket",'type'=> "create");
        return $this->create_wsdl_request($input);
    }

    // Reopen FCC Ticket
    public function reopen_fcc_ticket($input_fun) {
        $this->soap_body = $this->load->view('fcc/fcc/reopen_fcc_ticket.php', $input_fun, TRUE);
        $input = array('soap_body' => $this->soap_body, 'soap_action' => $this->config->item('fcc_soap_action') . "/reopenFCCTicket",'type'=> "reopen");
        return $this->create_wsdl_request($input);
    }

    // Close FCC Ticket
    public function close_fcc_ticket($input_fun) {
        $this->soap_body = $this->load->view('fcc/fcc/close_fcc_ticket', $input_fun, TRUE);
        $input = array('soap_body' => $this->soap_body, 'soap_action' => $this->config->item('fcc_soap_action') . "/closeFCCTicket",'type'=> "close");
        return $this->create_wsdl_request($input);
    }

    // Send FCC note
    public function send_FCC_note($input) {
        // 		
    }

    function create_wsdl_request($input) {
        // CR#32278
        $url = $this->config->item('fcc_ws_wsdl');
		$ws_user_name = $this->config->item('fcc_user_name');
		$ws_password = $this->config->item('fcc_password');

        if(isset($input['type']) && $input['type'] == "create")
		{
			$url = $this->config->item('create_fcc_ws_wsdl');
			$ws_user_name = $this->config->item('create_fcc_user_name');
			$ws_password = $this->config->item('create_fcc_password');	
		}
		elseif(isset($input['type']) && $input['type'] == "close")
		{
			$url = $this->config->item('close_fcc_ws_wsdl');
			$ws_user_name = $this->config->item('close_fcc_user_name');
			$ws_password = $this->config->item('close_fcc_password');	
		}
		elseif(isset($input['type']) && $input['type'] == "reopen")
		{
			$url = $this->config->item('reopen_fcc_ws_wsdl');
			$ws_user_name = $this->config->item('reopen_fcc_user_name');
			$ws_password = $this->config->item('reopen_fcc_password');	
		}

        $soap_envelope = $this->load->view('fcc/fcc/envelope', '', TRUE);
        $data = array('ws_user_name' => $ws_user_name, 'ws_password' => $ws_password);
        $soap_header = $this->load->view('fcc/fcc/header', $data, TRUE);

        $soap_body = '<soapenv:Body>' . $input['soap_body'] . '</soapenv:Body></soapenv:Envelope>';
        $final_soap = $soap_envelope . $soap_header . $soap_body;

        $headers = array(
            'Content-Type: text/xml; charset=utf-8',
            'Content-Length: ' . strlen($final_soap),
            'SOAPAction: "' . $input['soap_action'] . '"'
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $final_soap);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

        if (($result = curl_exec($ch)) === FALSE) {
            $data = 'cURL error: ' . curl_error($ch) . '<br />\n';
        }
        else {
            $data = $result;
        }

        return $data;
    }

}
