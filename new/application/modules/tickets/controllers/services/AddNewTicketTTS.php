<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

class AddNewTicketTTS extends Cronjob_Controller {

    private $server = ""; 

    function __construct() {
        parent::__construct();
        $this->load->library("nusoap_lib"); //load the library here
        $this->server = new soap_server();
        $this->server->configureWSDL('TTSAddTickets', 'urn:TTS');
        $this->server->xml_encoding = 'UTF-8';
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;

        $this->server->register(
           'AddTicket',
		    array(
		        "username" => "xsd:string",
		        "password" => "xsd:string",
		        "channelID" => "xsd:string",
		        "SRType" => "xsd:string",
		        "SRTypeID" => "xsd:int",
		        "CreatorGroup" => "xsd:string",
		        "Platform" => "xsd:string",
		        "AccountNumber" =>"xsd:int",
		        "AreaCode" =>"xsd:int",
		        "ProductPhone" =>"xsd:int",
		        "PopId" =>"xsd:string",
		        "DSLAM" =>"xsd:string",
		        "Frame" =>"xsd:string",
		        "Card" =>"xsd:string",
		        "Port" =>"xsd:string",
		        "ShortDescription" =>"xsd:string",
		        "ItemTitle" =>"xsd:string",
		        "CPE" =>"xsd:string",
		        "Status" =>"xsd:string",
		        "MobileNumber" =>"xsd:string",
		        "SecondMobileNumber"=>"xsd:string",
		        "SupporterGroup" =>"xsd:string",
		        "ProblemType" =>"xsd:string",
		        "Creator" =>"xsd:string",
		        "TicketManager" =>"xsd:string",
		        "IsPremium" =>"xsd:string",
		        "TicketSource" =>"xsd:string",
		        "NTRAComplaintNo" =>"xsd:string",
		        "LastMile" =>"xsd:string",
		        "CustomerType" =>"xsd:string",
		        "EmailUserName" =>"xsd:string",
		        "UserName" =>"xsd:string",
		        "ContactName" =>"xsd:string",
		        "ContactPhoneNo" =>"xsd:string",
		        "LineOwner" =>"xsd:string",
		        "Speed" =>"xsd:string",
		        "ResellerName" =>"xsd:string",
		        "DSLAMTypeName" =>"xsd:string",
		        "Priority" =>"xsd:string",
		        "ADSLActivationDate" =>"xsd:string",
		        "onCall" =>"xsd:string",
		        "CPEVersion" =>"xsd:string",
	            "IsBusiness"			 => "xsd:string",
	            "Organization"           => "xsd:string",
	            "InteractionProblemType" => "xsd:string",
	            "SubscriberStatus"       => "xsd:string",
	            "CorporateGroupID"       => "xsd:string",
	            "CorporateName"          => "xsd:string",
	            "CustomerSegment"        => "xsd:string",
	            "CompoundName"           => "xsd:string",
	            "Redlist"                => "xsd:string",
	            "MainOffer"              => "xsd:string",
	            "FollowUpTime"           => "xsd:string",
	            "ZoneName"               => "xsd:string",
	            "DomainName"             => "xsd:string",
	            "InstallationAddress"    => "xsd:string",
	            "OMID"                   => "xsd:string",
	            "OrderTypeCategory"      => "xsd:string",
	            "PrimaryOffer" 			 => "xsd:string",
	            "TechnologyType"         => "xsd:string",
	            "VillaNumber"            => "xsd:string",
	            "CustomerLevel"          => "xsd:string",
	            "schedule_date_from"     => "xsd:string",
	            "schedule_date_to"       => "xsd:string",
	            "Work_force_order_id"    => "xsd:string",
				"ONT_Serial" 		   => "xsd:string",
	            "msan_hostname"    => "xsd:string",
	            "msan_tedata_ip"    => "xsd:string"
            
	     ), 
		array("showResult" => "xsd:string", "Result" => "xsd:string",
				"CurrentHandlerTTS" => "xsd:string",
		        "CurrentGroupTTS"   => 'xsd:string',
		        "TTSTTStatus"       => "xsd:string",
		        "DateofEscalation"  => "xsd:string",
		        "SLAfromTTS"        => "xsd:string"),
	 "AddTicket", 
	 "urn:TTS#AddTicket", 
	 'rpc', 
	 "encoded",
	  'Add Ticket on TTS through TicketID'  // documentation
        );

    }

    function index()
    {
        // CI web service will get Tickets from TTS.
	function AddTicket($username, $password, $channelID, $SRType, $SRTypeID, $CreatorGroup, $Platform, $AccountNumber, $AreaCode, $ProductPhone, $PopId, $DSLAM, $Frame, $Card, $Port, $ShortDescription,
	$ItemTitle, $CPE, $Status, $MobileNumber,$SecondMobileNumber, $SupporterGroup, $ProblemType, $Creator, $TicketManager, $IsPremium = 'No', $TicketSource = 'Telephone',
	$NTRAComplaintNo = '', $LastMile = 'true', $CustomerType = 'Consumer', $EmailUserName = '', $UserName = '', $ContactName = '', $ContactPhoneNo = '',
	$LineOwner = '', $Speed = '', $ResellerName = '', $DSLAMTypeName = '', $Priority = 'Normal', $ADSLActivationDate = '', $onCall = 'No', $CPEVersion = '', $IsBusiness = 'No',
        $Organization = '', $InteractionProblemType = '', $SubscriberStatus = '', $CorporateGroupID = '', $CorporateName = '', $CustomerSegment = '', $CompoundName = '', $Redlist = ''
        , $MainOffer = '', $FollowUpTime = '', $ZoneName, $DomainName, $InstallationAddress, $OMID, $OrderTypeCategory, $TechnologyType, $PrimaryOffer, $VillaNumber, $CustomerLevel, 
        $schedule_date_from, $schedule_date_to, $Work_force_order_id, $ONT_Serial, $msan_hostname, $msan_tedata_ip)
		{
			
//ini_set('error_reporting', E_ALL);
  $CI = & get_instance();
   $CI->load->model('api_log_model');
    $CI->load->helper('xml');
			$request_xml_string = $CI->input->raw_input_stream;
			$xml = $request_xml_string;
			$xml = preg_replace("/(<\/?)(\w+):([^>]*>)/", '$1$2$3', $xml);
			$xml = simplexml_load_string($xml);
			$json = json_encode($xml);
			$responseArray = json_decode($json, true); // true to have an array, false for an object
			if(isset($responseArray) && isset($responseArray['soapenvBody']))
			{
				foreach($responseArray['soapenvBody'] as $key => $request_arr) {
					if(isset($request_arr))	
					{
						$username = $request_arr['username'];
						$password = $request_arr['password'];
						$channelID = $request_arr['channelID'];
						$SRType = $request_arr['SRType'];
						$SRTypeID = $request_arr['SRTypeID'];
						$CreatorGroup = $request_arr['CreatorGroup'];
						$Platform = $request_arr['Platform'] ? $request_arr['Platform'] : "ADSL";
						$AccountNumber = $request_arr['AccountNumber'];
						$AreaCode = $request_arr['AreaCode'];
						$ProductPhone = $request_arr['ProductPhone'];
						$PopId = $request_arr['PopId'];
						$DSLAM = $request_arr['DSLAM'];
						$Frame = $request_arr['Frame'];
						$Card = $request_arr['Card'];
						$Port = $request_arr['Port'];
						$ShortDescription = $request_arr['ShortDescription'];
						$ItemTitle = $request_arr['ItemTitle'];
						$CPE = $request_arr['CPE'];
						$Status = $request_arr['Status'];
						$MobileNumber = $request_arr['MobileNumber'];
						$SecondMobileNumber = $request_arr['SecondMobileNumber'];
						$SupporterGroup = $request_arr['SupporterGroup'];
						$ProblemType = $request_arr['ProblemType'];
						$Creator = $request_arr['Creator'];
						$TicketManager = $request_arr['TicketManager'];
						$IsPremium  = $request_arr['IsPremium']; //'No'
						$TicketSource  = $request_arr['TicketSource']; //'Telephone'
						$NTRAComplaintNo  = '';
						if($request_arr['NTRAComplaintNo'] && !is_array($request_arr['NTRAComplaintNo']))
						{
							$NTRAComplaintNo  = $request_arr['NTRAComplaintNo'];
						}	
						$LastMile  = 'true';
						if($request_arr['LastMile'] && !is_array($request_arr['LastMile']))
						{
							$LastMile  = $request_arr['LastMile'];
						}
						$CustomerType  = 'Consumer';
						if($request_arr['CustomerType'] && !is_array($request_arr['CustomerType']))
						{
							$CustomerType  = $request_arr['CustomerType'];
						}
						$EmailUserName  = '';
						if($request_arr['EmailUserName'] && !is_array($request_arr['EmailUserName']))
						{
							$EmailUserName  = $request_arr['EmailUserName'];
						}
						
						$UserName  = '';
						if($request_arr['UserName'] && !is_array($request_arr['UserName']))
						{
							$UserName  = $request_arr['UserName'];
						}
						$ContactName  = '';
						if($request_arr['ContactName'] && !is_array($request_arr['ContactName']))
						{
							$ContactName  = $request_arr['ContactName'];
						}
						
						$ContactPhoneNo  = '';
						if($request_arr['ContactPhoneNo'] && !is_array($request_arr['ContactPhoneNo']))
						{
							$ContactPhoneNo  = $request_arr['ContactPhoneNo'];
						}
						
						$LineOwner  = '';
						if($request_arr['LineOwner'] && !is_array($request_arr['LineOwner']))
						{
							$LineOwner  = $request_arr['LineOwner'];
						}
						
						$Speed  = '';
						if($request_arr['Speed'] && !is_array($request_arr['Speed']))
						{
							$Speed  = $request_arr['Speed'];
						}
						
						$ResellerName  = '';
						if($request_arr['ResellerName'] && !is_array($request_arr['ResellerName']))
						{
							$ResellerName  = $request_arr['ResellerName'];
						}
						
						$DSLAMTypeName  = '';
						if($request_arr['DSLAMTypeName'] && !is_array($request_arr['DSLAMTypeName']))
						{
							$DSLAMTypeName  = $request_arr['DSLAMTypeName'];
						}
						
						$Priority  = 'Normal';
						if($request_arr['Priority'] && !is_array($request_arr['Priority']))
						{
							$Priority  = $request_arr['Priority'];
						}
						
						$ADSLActivationDate  = '';
						if($request_arr['ADSLActivationDate'] && !is_array($request_arr['ADSLActivationDate']))
						{
							$ADSLActivationDate  = $request_arr['ADSLActivationDate'];
						}
						
						$onCall  = 'No';
						if($request_arr['onCall'] && !is_array($request_arr['onCall']))
						{
							$onCall  = $request_arr['onCall'];
						}
						
						$CPEVersion  = '';
						if($request_arr['CPEVersion'] && !is_array($request_arr['CPEVersion']))
						{
							$CPEVersion  = $request_arr['CPEVersion'];
						}
						
						$IsBusiness  = 'No';
						if($request_arr['IsBusiness'] && !is_array($request_arr['IsBusiness']))
						{
							$IsBusiness  = $request_arr['IsBusiness'];
						}
						
						$Organization  = '';
						if($request_arr['Organization'] && !is_array($request_arr['Organization']))
						{
							$Organization  = $request_arr['Organization'];
						}
						
						$InteractionProblemType  = '';
						if($request_arr['InteractionProblemType'] && !is_array($request_arr['InteractionProblemType']))
						{
							$InteractionProblemType  = $request_arr['InteractionProblemType'];
						}
						
						
						$SubscriberStatus  = '';
						if($request_arr['SubscriberStatus'] && !is_array($request_arr['SubscriberStatus']))
						{
							$SubscriberStatus  = $request_arr['SubscriberStatus'];
						}
						
						$CorporateGroupID  = '';
						if($request_arr['CorporateGroupID'] && !is_array($request_arr['CorporateGroupID']))
						{
							$CorporateGroupID  = $request_arr['CorporateGroupID'];
						}
						
						$CorporateName  = '';
						if($request_arr['CorporateName'] && !is_array($request_arr['CorporateName']))
						{
							$CorporateName  = $request_arr['CorporateName'];
						}
						
						$CustomerSegment  = '';
						if($request_arr['CustomerSegment'] && !is_array($request_arr['CustomerSegment']))
						{
							$CustomerSegment  = $request_arr['CustomerSegment'];
						}
						
						$CompoundName  = '';
						if($request_arr['CompoundName'] && !is_array($request_arr['CompoundName']))
						{
							$CompoundName  = $request_arr['CompoundName'];
						}
						$Redlist  = '';
						if($request_arr['Redlist'] && !is_array($request_arr['Redlist']))
						{
							$Redlist  = $request_arr['Redlist'];
						}
						
						$MainOffer  = '';
						if($request_arr['MainOffer'] && !is_array($request_arr['MainOffer']))
						{
							$MainOffer  = $request_arr['MainOffer'];
						}
						
						$FollowUpTime  = '';
						if($request_arr['FollowUpTime'] && !is_array($request_arr['FollowUpTime']))
						{
							$FollowUpTime  = $request_arr['FollowUpTime'];
						}
						
						$ZoneName  = '';
						if($request_arr['ZoneName'] && !is_array($request_arr['ZoneName']))
						{
							$ZoneName  = $request_arr['ZoneName'];
						}
						$DomainName  = '';
						if($request_arr['DomainName'] && !is_array($request_arr['DomainName']))
						{
							$DomainName  = $request_arr['DomainName'];
						}
						$InstallationAddress  = '';
						if($request_arr['InstallationAddress'] && !is_array($request_arr['InstallationAddress']))
						{
							$InstallationAddress  = $request_arr['InstallationAddress'];
						}
						$OMID  = '';
						if($request_arr['OMID'] && !is_array($request_arr['OMID']))
						{
							$OMID  = $request_arr['OMID'];
						}
						$OrderTypeCategory  = '';
						if($request_arr['OrderTypeCategory'] && !is_array($request_arr['OrderTypeCategory']))
						{
							$OrderTypeCategory  = $request_arr['OrderTypeCategory'];
						}
						
						$TechnologyType  = '';
						if($request_arr['TechnologyType'] && !is_array($request_arr['TechnologyType']))
						{
							$TechnologyType  = $request_arr['TechnologyType'];
						}
						$PrimaryOffer  = '';
						if($request_arr['PrimaryOffer'] && !is_array($request_arr['PrimaryOffer']))
						{
							$PrimaryOffer  = $request_arr['PrimaryOffer'];
						}
						
						$VillaNumber  = '';
						if($request_arr['VillaNumber'] && !is_array($request_arr['VillaNumber']))
						{
							$VillaNumber  = $request_arr['VillaNumber'];
						}
						
						$CustomerLevel  = '';
						if($request_arr['CustomerLevel'] && !is_array($request_arr['CustomerLevel']))
						{
							$CustomerLevel  = $request_arr['CustomerLevel'];
						}
						$schedule_date_from  = '';
						if($request_arr['schedule_date_from'] && !is_array($request_arr['schedule_date_from']))
						{
							$schedule_date_from  = $request_arr['schedule_date_from'];
						}
						
						$schedule_date_to  = '';
						if($request_arr['schedule_date_to'] && !is_array($request_arr['schedule_date_to']))
						{
							$schedule_date_to  = $request_arr['schedule_date_to'];
						}
						$Work_force_order_id  = '';
						if($request_arr['Work_force_order_id'] && !is_array($request_arr['Work_force_order_id']))
						{
							$Work_force_order_id  = $request_arr['Work_force_order_id'];
						}
						$ONT_Serial  = '';
						if($request_arr['ONT_Serial'] && !is_array($request_arr['ONT_Serial']))
						{
							$ONT_Serial  = $request_arr['ONT_Serial'];
						}
						$msan_hostname  = '';
						if($request_arr['msan_hostname'] && !is_array($request_arr['msan_hostname']))
						{
							$msan_hostname  = $request_arr['msan_hostname'];
						}
						
						$msan_tedata_ip  = '';
						if($request_arr['msan_tedata_ip'] && !is_array($request_arr['msan_tedata_ip']))
						{
							$msan_tedata_ip  = $request_arr['msan_tedata_ip'];
						}
					}
				}
			}

            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');
			$Platform= $Platform ?:'ADSL';

            // Check if user name and password has already been entered
            if ($username != '' && $username !='?' && $password != '' && $password !='?') {
                // Check if user name and password are valid
                if($CI->config->item('ATUserName') == $username && $CI->config->item('ATPassword') == $password)
                {

                	$follow_up_time = strtotime($follow_up_time);
                	if($CI->config->item('mapping_config') == '1') 
                    {
                        $CI->load->module('bes/mapping');
                        $mapping_data = $CI->mapping->_get_sr_type_id_mapping($SRTypeID);
                        $CreatorGroup = $mapping_data['creator_group'];
                        $SupporterGroup = $mapping_data['supporter_group'];
                        $Status = $mapping_data['status'];
                        $ProblemType = $mapping_data['problem'];
                        $iptv   = $mapping_data['service_type'];
						$matrix_flag   = $mapping_data['matrix_flag'];
                    }
				     /****************AR To EN  */
                      $MobileNumber =FARTOEN($MobileNumber);
                      $SecondMobileNumber=FARTOEN($SecondMobileNumber);
					   /*************************en */

					if($matrix_flag == '0')
					{
						if($DSLAM == '' OR $DSLAM == '?')
						{
							$DSLAM = '0';
						}
						if($Frame == '' OR $Frame == '?')
						{
							$Frame = '0';
						}
						if($Card == '' OR $Card == '?')
						{
							$Card = '0';
						}
						if($Port == '' OR $Port == '?')
						{
							$Port = '0';
						}
					}
					
                	// Error if Ticket ID is empty
		            if($channelID != '' && $channelID != '?' && $SRType != '' && $SRType != '?' && $SRTypeID != '' && $SRTypeID != '?' && $CreatorGroup != '' && $CreatorGroup != '?' && $AccountNumber != '' && $AccountNumber != '?' && $ProductPhone != '' && $ProductPhone != '?' && $PopId != '' && $PopId != '?'  && $DSLAM != '' && $DSLAM != '?'
		                && $Frame != '' && $Frame != '?'&& $Card != '' && $Card != '?'&& $Port != '' && $Port != '?'&& $ShortDescription != '' && $ShortDescription != '?'
		                && $ItemTitle != '' && $ItemTitle != '?'&& $CPE != '' && $CPE != '?'&& $Status != '' && $Status != '?'&& $SupporterGroup != '' && $SupporterGroup != '?'
		                && $ProblemType != '' && $ProblemType != '?'&& $Creator != '' && $Creator != '?'&& $TicketManager != '' && $TicketManager != '?') //&& $PopName != '' && $PopName != '?'
		            {
                                 
		            	if($channelID == 'BES')
						{
                                                        $CI->load->module('custom_fields');
                                                        $CI->load->module('groups');
							$CI->load->module('problems');
							$CI->load->module('users');
							$CI->load->module('pops');
							$CI->load->model('ticket_model');
	                         
	                           if($iptv  == "IPTV" ){
	                                $CI->load->module('tickets');
                                               $iptv_data_result = $CI->tickets->get_iptv_bes($AccountNumber);
	                                
                                                if(count($iptv_data_result)  == 1 ){
                                                    $stb_serial_1 = $iptv_data_result->serial  ;
                                                    $stb_mac_1 = $iptv_data_result->mac;
	                                }elseif(count($iptv_data_result)  > 1 ){
	                                    $stb_serial_1 = $iptv_data_result[0]->serial ;
	                                    $stb_mac_1 = $iptv_data_result[0]->mac;
	                                    
	                                    $stb_serial_2 = $iptv_data_result[1]->serial ;
	                                    $stb_mac_2 = $iptv_data_result[1]->mac ;
	                                    
	                                    $stb_serial_3 = $iptv_data_result[2]->serial;
	                                    $stb_mac_3 = $iptv_data_result[2]->mac;
	                                    
	                                    $stb_serial_4 = $iptv_data_result[3]->serial;
	                                    $stb_mac_4 = $iptv_data_result[3]->mac;
	                                    
	                                    $stb_serial_5 = $iptv_data_result[4]->serial;
	                                    $stb_mac_5 = $iptv_data_result[4]->mac;
	                                }else{
	                                    $stb_empty = 'empty';
	                                }
	          
	                            }
	
	                           if ( ! $CI->mapping->_get_sr_type_id_mapping($SRTypeID) && $CI->config->item('mapping_config') == '1'){
			                    $result = new soap_fault('31','Invalid SR Type ID','Please enter Right SR Type ID to Add');
			                }elseif ( ! $CI->custom_fields->if_exist('13',$CPE )){
			                    $result = new soap_fault('19','Invalid CPE','Please enter Right CPE to Add');
			                }elseif ( ! $CI->custom_fields->if_exist('3',$Status )){
			                    $result = new soap_fault('20','Invalid Status','Please enter Right Status to Add');
			                }elseif ($CI->groups->if_exist($SupporterGroup) == false){
			                    $result = new soap_fault('22','Invalid Supporter Group','Please enter Right Supporter Group to Add');
			                }elseif ($CI->problems->if_exist($ProblemType, $Platform) == false){  
			                    $result = new soap_fault('21','Invalid Problem','Please enter Right Problem to Add');
			                }elseif ($CI->users->if_exist($Creator) == false && $channelID != 'BES'){
			                    $result = new soap_fault('23','Invalid Creator Name','Please enter Right Creator Name to Add');
			                }elseif ($CI->pops->if_exist($PopId,$Platform) == false){
			                    $result = new soap_fault('24','Invalid Pop Id','Please enter Right Pop Id to Add');
			                }elseif($opend_ticket = $CI->ticket_model->check_opened_tickets($AccountNumber)){
			                   $result = new soap_fault('25','Invalid Creation Ticket','This Ticket already exist with the same Account number ticket#  '. $opend_ticket);
	                        }
			                else
			                {
			                	$creator_group_id = $CI->groups->if_exist($CreatorGroup);
			                	$group_id = $CI->groups->if_exist($SupporterGroup);
			                	$group_statuses = $CI->groups->get_group_transfer_statuses($creator_group_id, $group_id, $Platform);
                                $CI->load->model('workflows/group_statuses_model');
                                $_post['group_id'] = $SupporterGroup;
                                $problems_res = $CI->group_statuses_model->get_problems($creator_group_id, $Platform);
								if ($problems_res != FALSE )
							        {
							            $problems_res = json_decode($problems_res->problem);
							            if ($problems_res->$group_id)
							            {
							            	$group_problems= $problems_res->$group_id;
							            }
							        }
									$group_problems = (array)$group_problems;
                                if( ! in_array($Status, $group_statuses) OR ( ! in_array($ProblemType, $group_problems) && ! empty($group_problems)))
                                {
                                        $result = new soap_fault('31','Invalid SR Type ID','Please enter Right SR Type ID to Add');
	                        }
			                else
			                {
			                	if ($Platform == '' OR $Platform == '?' )
			                    {
			                        $Platform = 'ADSL';
			                    }
	                            if ($IsPremium == '' OR $IsPremium == '?' )
			                    {
			                        $IsPremium = 'No';
			                    }
			                    if ($TicketSource == '' OR $TicketSource == '?' )
			                    {
			                        $TicketSource = 'Telephone';
			                    }
			                    if ($LastMile == '' OR $LastMile == '?' )
			                    {
			                        $LastMile = 'true';
			                    }
			                    if ($CustomerType == '' OR $CustomerType == '?' )
			                    {
			                        $CustomerType = 'Consumer';
			                    }
			                    if ($Priority == '' OR $Priority == '?' )
			                    {
			                        $Priority = 'Normal';
			                    }
			                    if ($onCall == '' OR $onCall == '?' )
			                    {
			                        $onCall = 'No';
			                    }
			                    if ($IsBusiness == '' OR $IsBusiness == '?' )
			                    {
			                        $IsBusiness = 'No';
			                    }
			                    if ($NTRAComplaintNo ==  '?' )
			                    {
			                        $NTRAComplaintNo = '';
			                    }
			                    if ($EmailUserName ==  '?' )
			                    {
			                        $EmailUserName = '';
			                    }
			                    if ($UserName ==  '?' )
			                    {
			                        $UserName = '';
			                    }
			                    if ($MobileNumber ==  '?' )
			                    {
			                        $MobileNumber = '';
			                    }
			                    if ($SecondMobileNumber ==  '?' )
			                    {
			                        $SecondMobileNumber = '';
			                    }
			                    if ($ContactName ==  '?' )
			                    {
			                        $ContactName = '';
			                    }
			                    if ($ContactPhoneNo ==  '?' )
			                    {
			                        $ContactPhoneNo = '';
			                    }
			                    if ($LineOwner ==  '?' )
			                    {
			                        $LineOwner = '';
			                    }
			                    if ($Speed ==  '?' )
			                    {
			                        $Speed = '';
			                    }
			                    if ($ResellerName ==  '?' )
			                    {
			                        $ResellerName = '';
			                    }
			                    if ($DSLAMTypeName ==  '?' )
			                    {
			                        $DSLAMTypeName = '';
			                    }
			                    if ($ADSLActivationDate ==  '?' )
			                    {
			                        $ADSLActivationDate = '';
			                    }
			                    if ($CPEVersion ==  '?' )
			                    {
			                        $CPEVersion = '';
			                    }
                                            if ($FollowUpTime ==  '?' )
			                    {
			                        $FollowUpTime = '';
			                    }
                                            if ($OMID ==  '?' )
			                    {
			                        $OMID = '';
			                    }
                                            if ($OrderTypeCategory ==  '?' )
			                    {
			                        $OrderTypeCategory = '';
			                    }
								
								if($channelID == 'BES')
								{
									$input_fun['bes_creator'] = $Creator;
									$UserId = '5';
									$input_fun['user_security'] = '3';
									$current_handler = 'support_pool';
								}
								elseif ($channelID != 'BES')
								{
									$UserId = $CI->users->if_exist($Creator);
									$current_handler = $Creator;
									$input_fun['user_security'] = $CI->users->if_exist($TicketManager);
								}
									
								if($group_id == '4')
								{
									$input_fun['custom_field_66'] = 'Home Business';
								}
								$pop_name = $CI->pops->if_exist($PopId, $Platform);
								$currentTime = time();
                                // Add 0 to SecondMobileNumber && MobileNumber if 10 digit.
                                if(strlen($SecondMobileNumber) == 10  && substr($SecondMobileNumber,0 ,1) !== '0'  ){
                                     $SecondMobileNumber = 0 . $SecondMobileNumber;
                                }
                                if(strlen($MobileNumber) == 10  && substr($MobileNumber,0 ,1) !== '0'  ){
                                     $MobileNumber = 0 . $MobileNumber;
                                }
			                    $item_type_id = '1';
			                    $custom_field_44 = '';  // Validation
			                    $aims_IUgroup_update_count = '0';
			                    $aims_MVgroup_update_count = '0';
								$pop_sla = '0';
			                    // check group security if IU or MV
			                    if ($group_id == '20')
			                    {
			                        $aims_IUgroup_update_count = '1';
									$pop_sla = $CI->ticket_model->get_pop_sla($pop_name);
			                    }
			                    else if ($group_id == '40')
			                    {
			                        $aims_MVgroup_update_count = '1';
			                    }
								if($CompoundName == '?')
								{
									$CompoundName = '';
								}
								if($VillaNumber == '?')
								{
									$VillaNumber = '';
								}
								if($ONT_Serial == '?')
								{
									$ONT_Serial = '';
								}
								$input_fun['custom_field_68'] = $channelID;
								$input_fun['SRType'] = $SRType;
								$input_fun['SRTypeID'] = $SRTypeID;
								$input_fun['creator_group'] = $CreatorGroup;
								$input_fun['item_title'] = $ItemTitle;
								$input_fun['custom_field_3'] = $Status;
								$input_fun['custom_field_13'] = $CPE;
								$input_fun['custom_field_18'] = $ProblemType;
								$input_fun['custom_field_22'] = $AccountNumber;
								$input_fun['areacode'] = $AreaCode;
								$input_fun['custom_field_25'] = $ProductPhone;
								$input_fun['custom_field_37'] = $Frame;
								$input_fun['custom_field_38'] = $DSLAM;
								$input_fun['custom_field_39'] = $Card;
								$input_fun['custom_field_40'] = $Port;
								$input_fun['custom_field_42'] = $ShortDescription;
								$input_fun['group_security'] = $group_id;
								$input_fun['creator_security'] = $UserId;
								$input_fun['create_date'] = $currentTime;
								$input_fun['custom_field_19'] = $Platform; 
								$input_fun['custom_field_23'] = $IsPremium;
								$input_fun['custom_field_20'] = $TicketSource;
								$input_fun['custom_field_21'] = $NTRAComplaintNo;
								$input_fun['custom_field_43'] = $LastMile;
								$input_fun['custom_field_44'] = $custom_field_44;
								$input_fun['custom_field_34'] = $CustomerType;
								$input_fun['custom_field_26'] = $EmailUserName;
								$input_fun['custom_field_45'] = $UserName;
								$input_fun['custom_field_27'] = $ContactName;
								$input_fun['custom_field_29'] = $ContactPhoneNo;
								$input_fun['custom_field_32'] = $LineOwner;
								$input_fun['custom_field_33'] = $Speed;
								$input_fun['custom_field_36'] = $ResellerName;
								$input_fun['custom_field_50'] = $DSLAMTypeName;
								$input_fun['custom_field_2'] = $Priority;
								$input_fun['custom_field_41'] = $ADSLActivationDate;
								$input_fun['custom_field_10'] = $onCall;
								$input_fun['custom_field_30'] = $CPEVersion;
								$input_fun['custom_field_5'] = $IsBusiness;
								$input_fun['item_type_id'] = $item_type_id;
								$input_fun['core_log_updated'] = $currentTime;
								$input_fun['aims_IUgroup_update_count'] = $aims_IUgroup_update_count;
								$input_fun['aims_MVgroup_update_count'] = $aims_MVgroup_update_count;
								$input_fun['custom_field_31'] = $pop_name;
								$input_fun['custom_field_28'] = $MobileNumber;
								$input_fun['custom_field_54'] = $SecondMobileNumber;
								$input_fun['custom_field_8'] = $PopId;
								$input_fun['custom_field_62'] = $pop_sla;
                                $input_fun['custom_field_69'] = $stb_serial_1;
                                $input_fun['custom_field_70'] = $stb_mac_1;
                                $input_fun['custom_field_71'] = $stb_serial_2;
                                $input_fun['custom_field_72'] = $stb_mac_2;
                                $input_fun['custom_field_73'] = $stb_serial_3;
                                $input_fun['custom_field_74'] = $stb_mac_3;
                                $input_fun['custom_field_75'] = $stb_serial_4;
                                $input_fun['custom_field_76'] = $stb_mac_4;
                                $input_fun['custom_field_78'] = $stb_serial_5;
                                $input_fun['custom_field_79'] = $stb_mac_5;
                                $input_fun['custom_field_77'] = $iptv ;
								$input_fun['custom_field_15'] = $CompoundName ;
                                $input_fun['custom_field_51'] = $VillaNumber ;
                                $input_fun['custom_field_49'] = $ONT_Serial ;
								$input_fun['follow_up_time'] =strtotime($FollowUpTime) ;
								$input_fun['om_order_id'] = $OMID ;
								$input_fun['om_order_category'] =  $OrderTypeCategory;
								$input_fun['customer_segment'] =  $CustomerSegment;
								$input_fun['custom_field_7']=time();
								$input_fun['msan_hostname'] = $msan_hostname ;
								$input_fun['msan_tedata_ip'] = $msan_tedata_ip ;
								
				$CI->load->module('tickets/core/create_tickets');
	                        $result_add = $CI->create_tickets->_add_ticket($input_fun);							
				$result['showResult'] = $result_add['detail'];
                                $result['CurrentHandlerTTS'] = $current_handler;
                                $result['CurrentGroupTTS'] = $SupporterGroup;
                                $result['TTSTTStatus'] = $Status;
                                $result['DateofEscalation'] = $currentTime;
                                $result['SLAfromTTS'] = $pop_sla;
								$CI->load->module('logs/core_log');
                                if($stb_empty == 'empty' ){
                                    echo $result_add['item_id'];
                                    $log_text  = 'IPTV: failed to retrieve data' ;
                                    $input = array('item_id' => $result_add['item_id'], 'item_identifier' => 1, 'log_text' => $log_text);
                                    $CI->core_log->add($input);
                                }
								$input_log = array('item_id' => $result_add['item_id'], 'item_identifier' => 0, 'log_text' => $Creator."(".$CreatorGroup.")", 'security_id' => $UserId, 'create_date' => $currentTime);
                				$CI->core_log->add($input_log);	
								
				                }
			                }
		                }
						else{
							// Error if Channel ID must be BES Only
		                $result = new soap_fault('30','Invalid Channel ID','Invalid Channel ID','channel ID must be BES only');
						}
		            }
					
					elseif($channelID == '' OR $channelID == '?')
		            {
		                // Error if Channel ID is empty
		                $result = new soap_fault('26','Missed Input','Missing Channel ID','Please enter Channel ID to add new Ticket');
		            }
					elseif($SRType == '' OR $SRType == '?')
		            {
		                // Error if SR Type is empty
		                $result = new soap_fault('27','Missed Input','Missing SR Type','Please enter SR Type to add new Ticket');
		            }
					elseif($SRTypeID == '' OR $SRTypeID == '?')
		            {
		                // Error if SR Type ID is empty
		                $result = new soap_fault('28','Missed Input','Missing SR Type ID','Please enter SR Type ID to add new Ticket');
		            }
					elseif($CreatorGroup == '' OR $CreatorGroup == '?')
		            {
		                // Error if bes Creator Group is empty
		                $result = new soap_fault('29','Missed Input','Missing Creator Group','Please enter Creator Group to add new Ticket');
		            }
		            elseif($AccountNumber == '' OR $AccountNumber == '?')
		            {
		                // Error if Account Number is empty
		                $result = new soap_fault('1','Missed Input','Missing Account Number','Please enter Account Number to add new Ticket');
		            }
		            elseif($AreaCode == '' OR $AreaCode == '?')
		            {
		                // Error if Area Code is empty
		                $result = new soap_fault('2','Missed Input','Missing Area Code','Please enter Area Code to add new Ticket');
		            }
		            elseif($ProductPhone == '' OR $ProductPhone == '?')
		            {
		                // Error if Product Phone is empty
		                $result = new soap_fault('4','Missed Input','Missing Product Phone','Please enter Product Phone to add new Ticket');
		            }
					elseif($PopId == '' OR $PopId == '?')
		            {
		                // Error if Pop Name is empty
		                $result = new soap_fault('3','Missed Input','Missing Pop Id','Please enter Pop Id to add new Ticket');
		            }
		            elseif($DSLAM == '' OR $DSLAM == '?')
		            {
		                // Error if DSLAM is empty
		                $result = new soap_fault('5','Missed Input','Missing DSLAM','Please enter DSLAM to add new Ticket');
		            }
		            elseif($Frame == '' OR $Frame == '?')
		            {
		                // Error if Frame is empty
		                $result = new soap_fault('6','Missed Input','Missing Frame','Please enter Frame to add new Ticket');
		            }
		            elseif($Card == '' OR $Card == '?')
		            {
		                // Error if Card is empty
		                $result = new soap_fault('7','Missed Input','Missing Card','Please Card code to add new Ticket');
		            }
		            elseif($Port == '' OR $Port == '?')
		            {
		                // Error if Port is empty
		                $result = new soap_fault('8','Missed Input','Missing Port','Please enter Port to add new Ticket');
		            }
		            elseif($ShortDescription == '' OR $ShortDescription == '?')
		            {
		                // Error if Short Description is empty
		                $result = new soap_fault('9','Missed Input','Missing Short Description','Please enter Short Description to add new Ticket');
		            }
		            elseif($ItemTitle == '' OR $ItemTitle == '?')
		            {
		                // Error if Item Title is empty
		                $result = new soap_fault('10','Missed Input','Missing Item Title','Please enter Item Title to add new Ticket');
		            }
		            elseif($CPE == '' OR $CPE == '?' )
		            {
		                // Error if CPE is empty
		                $result = new soap_fault('11','Missed Input','Missing CPE','Please enter CPE to add new Ticket');
		            }
		            elseif($Status == '' OR $Status == '?')
		            {
		                // Error if Status is empty
		                $result = new soap_fault('12','Missed Input','Missing Status','Please enter Status to add new Ticket');
		            }
		            else if($SupporterGroup == '' OR $SupporterGroup == '?')
		            {
		                // Error if Supporter Group is empty
		                $result = new soap_fault('13','Missed Input','Missing Supporter Group','Please enter Supporter Group to add new Ticket');
		            }
		            elseif($ProblemType == '' OR $ProblemType == '?')
		            {
		                // Error if Problem Type is empty
		                $result = new soap_fault('14','Missed Input','Missing Problem Type','Please enter Problem Type to add new Ticket');
		            }
		            elseif($Creator == '' OR $Creator == '?')
		            {
		                // Error if Creator is empty
		                $result = new soap_fault('15','Missed Input','Missing Creator','Please enter Creator to add new Ticket');
		            }
		            elseif($TicketManager == '' OR $TicketManager == '?')
		            {
		                // Error if Ticket Manager is empty
		                $result = new soap_fault('16','Missed Input','Missing Ticket Manager','Please enter Ticket Manager to add new Ticket');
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
			// Convert response data to XML
				$response_xml = new SimpleXMLElement('<response/>');
				array_to_xml($result, $response_xml);
				$response_xml_string = $response_xml->asXML();

				// Log request and response
				$CI->api_log_model->log_request_response($result_add['item_id'],$request_xml_string, $response_xml_string);
 
				
					
		    return $result;
		}
                   
        // CI web service will get Ticket By ID from TTS.
        function getTicketByID($username, $password, $source, $ticketID)
        {
            $CI =& get_instance();
            $CI->config->load('tickets/'.ENVIRONMENT.'/services/config');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?')
            {
                // Check if user name and password are valid
                if($CI->config->item('get_ticket_by_id_ws_un') == $username && $CI->config->item('get_ticket_by_id_ws_pass') == $password)
                {
                    $CI->load->module('tickets/core/get_tickets');
                    // Fields must be retrieved
                    $fields = array(
                        'group_security supporter_group', 'custom_field_3 status'
                    );
                    // Condition for get tickets.
                    $condition = array(
                        'item_id' => $ticketID
                    );
                    $required_fields = array(
                        'item_id' => 'Ticket ID'
                    );
                    foreach ($condition as $con_key => $con_value)
                    {
                        if(empty($con_value) OR $con_value == '?')
                        {
                            unset($condition[$con_key]);
                        }
                    }
                    $limit = 1;
                    $result_add = $CI->get_tickets->_get_tickets_by($fields, $condition, $required_fields, $limit);
                    if ($result_add['type'] == 'failed')
                    {
                        // Error.
                        $result = new soap_fault($result_add['fault_code'],$result_add['fault_string'], $result_add['fault_actor'], $result_add['detail']);
                    }
                    else
                    {
                        // The tickets have been selected successfully.
                        $result['showResult'] = true;
                        $result['result'] = $result_add[0];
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
		function FARTOEN($string) {
			return strtr($string, array('۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4', '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9', '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4', '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9'));
		}
        //read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
    }
	
}




