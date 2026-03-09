<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Update_list_zone_pops extends MX_Controller {

    private $server = "";

    function __construct() {

        parent::__construct();

        $this->load->library("nusoap_lib"); //load the library here

        error_reporting(-1);
        $this->server = new soap_server();
        $this->server->configureWSDL('TTSAddAndUpdateAndDeleteAndListPops', 'urn:TTS');
        
        $this->server->xml_encoding = 'UTF-8';
        $this->server->soap_defencoding = 'UTF-8';
        $this->server->decode_utf8 = false;
        //start list pops data
            // Complex Type "pops_data":
                    $this->server->wsdl->addComplexType(
                        'pops_data',
                        'complexType',
                        'struct',
                        'all',
                        '',
                       array(
                           "POPId" => array("name" => "id", "type" => "xsd:int"),
                           "Zone" => array("name" => "Zone", "type" => "xsd:int"),
                           "POPName" => array("name" => "POPName", "type" => "xsd:string"),
                           "Platform" => array("name" => "Platform", "type" => "xsd:string"),
                           "SDM" => array("name" => "SDM", "type" => "xsd:int"),
                           "FCC" => array("name" => "FCC", "type" => "xsd:int"),
                           "Universal" => array("name" => "Universal", "type" => "xsd:int"),
                           "Areacode" => array("name" => "Areacode", "type" => "xsd:int")
                          
                               )
                            );
                                 

        // Complex Type "ticket_data_array":
        $this->server->wsdl->addComplexType(
            'pops_data_array',
            'complexType',
            'array',
            '',
            'SOAP-ENC:Array',
            array(),
            array(
                array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:pops_data[]')
            ),
            'tns:pops_data'
        );

        $this->server->register(
            'listpops',
            array("username" => "xsd:string",
                "password" => "xsd:string",
               
            ),

            array("result" => "tns:pops_data_array"),
            "listpops",
            "urn:TTS#listpops",
            'rpc',
            "encoded",
            'Get tickets from TTS through third party'  // documentation
        );

        //end list pops data
        
         $this->server->wsdl->addComplexType(
			"pop_id",
			"complexType",
			"struct",
			"all",
			"",
                 
                   array(
                       
                       
                           "POPId" => array("name" => "POPId", "type" => "xsd:int"),
                           "Zone" => array("name" => "Zone", "type" => "xsd:int"),
                           "POPName" => array("name" => "POPName", "type" => "xsd:string"),
                           "Platform" => array("name" => "Platform", "type" => "xsd:string"),
                           "SDM" => array("name" => "SDM", "type" => "xsd:int"),
                           "FCC" => array("name" => "FCC", "type" => "xsd:int"),
                           "Universal" => array("name" => "Universal", "type" => "xsd:int"),
                           "Areacode" => array("name" => "Areacode", "type" => "xsd:string")
                          
                               )
                       );
          $this->server->wsdl->addComplexType(
            'pops_data_array-id',
            'complexType',
            'array',
            '',
            'SOAP-ENC:Array',
            array(),
            array(
                array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:pop_id[]')
            ),
            'tns:pop_id'
        );

                 $this->server->register(
			"getPopByid",
			array(
			"username" => "xsd:string",
       			"password" => "xsd:string",
                        "popid"=>"xsd:string","platform"=>"xsd:string"   
		),
                         array("result" => "tns:pops_data_array-id"),
                            "getpopbyid",
                            "urn:TTS#getpopbyid",
                            'rpc',
                            "encoded",
                            'Returns List Pops Through Matrix'  // documentation
		);
              

        $this->server->register(
                'addNewPOP', array("username" => "xsd:string", "password" => "xsd:string", "areaCode" => "xsd:string", "popID" => "xsd:string",
               "popName" => "xsd:string","Platform"=>"xsd:string", "SDM" => "xsd:string", "FCC" => "xsd:string","universal"=>"xsd:string"),
                array("showResult" => "xsd:string", "Result" => "xsd:string"),
                "addNewPOP",
                "urn:TTS#addNewPOP",
                'rpc', "encoded",
                'Add new pop on TTS through Matrix'  // documentation
        );

        $this->server->register(
                'UpdatePOP', array("username" => "xsd:string", "password" => "xsd:string", "popID" => "xsd:string", "Platform" => "xsd:string","areaCode" => "xsd:string", "popName" => "xsd:string", "SDM" => "xsd:string", "FCC" => "xsd:string", "universal" => "xsd:string"),
                array("showResult" => "xsd:string", "Result" => "xsd:string"),
                "UpdatePOP",
                "urn:TTS#UpdatePOP",
                'rpc',
                "encoded",
                'Update pop on TTS through Matrix'  // documentation
        );
        /////////
        $this->server->register(
     'deletePOP',
    array("username" => "xsd:string", "password" => "xsd:string", "popID" => "xsd:string","Platform"=>"xsd:string"),
     array("showResult" => "xsd:string", "Result" => "xsd:string"),
    "deletePOP",
    "urn:TTS#deletePOP",
    'rpc',
    "encoded",
    'Delete pop on TTS through Matrix'  // documentation
    );
       }

    function index() {

        // This web service will add new POP to TTS DB.
        function addNewPOP($username, $password, $areaCode, $popID, $popName,$Platform, $SDM, $FCC, $universal) {
            $CI = & get_instance();
            $CI->config->load('pops/' . ENVIRONMENT . '/services/config');
            $CI->load->model('pops/pops_model');
           
            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?') {
               
                // Check if user name and password are valid
                if ($CI->config->item('UZPUserName') == $username && $CI->config->item('UZPPassword') == $password) {
                    $result = array();
                    // Check if area code, pop ID and pop name have already been entered
                    $Platform_type = $Platform;
                    if ($areaCode != '' && $areaCode != '?' && $popID != '' && $popID != '?' && $popName != '' && $popName != '?' && $Platform != '' && $Platform != '?' && (strcasecmp($Platform ,'ADSL')==0 ||strcasecmp($Platform,'VDSL')==0 || strcasecmp($Platform,'FTTH'==0)) && $universal != '' && $universal != '?') {
 
                        if (strcasecmp($Platform,'FTTH')==0) {
                            $Platform = 2;
                        } else {
                            $Platform = 1;
                        }


                        if (!$CI->pops_model->check_pop_id_and_poptype_exist($popID, $Platform)) {

                            ($SDM == '' OR $SDM == '?') ? $SDM = '0' : '';
                            ($FCC == '' OR $FCC == '?') ? $FCC = '0' : '';

                            if (($SDM == '0' OR $SDM == '1') && ($FCC == '0' OR $FCC == '1')) {
                                $currentTime = time();
                                // Convert area code to zone id
                                $zoneID = convert_areacode_to_zone($areaCode);

                                $input = array('Zone' => $zoneID, 'POPId' => $popID, 'POPName' => $popName, 'SDM' => $SDM, 'FCC' => $FCC, 'pop_type' => $Platform, 'universal' => $universal, 'area_code' => $areaCode, 'created' => $currentTime);
                                $add_res = $CI->pops_model->add_pop($input);
                                if ($add_res) {
                                    $result['showResult'] = 'The exchange has been added successfully';
                                }
                            } else {
                                $result = new soap_fault('8', 'Missed Input', 'FCC or SDM are not valid', 'Please enter 0 or 1 in FCC and SDM');
                            }
                        } else {

                            $result = new soap_fault('7', 'Missed Input', 'popID is duplicated', 'Please enter valid popID');
                        }
                    }
                    // Check if area code has already been entered
                    else if ($areaCode == '' OR $areaCode == '?') {
                        // Error if area code is empty
                        $result = new soap_fault('1', 'Missed Input', 'area code is required', 'Please enter area code to add new exchange');
                    }
                    // Check if pop ID has already been entered
                    else if ($popID == '' OR $popID == '?') {
                        // Error if pop ID is empty
                        $result = new soap_fault('2', 'Missed Input', 'pop ID is required', 'Please enter pop ID to add new exchange');
                    }
                    // Check if pop name has already been entered
                    else if ($popName == '' OR $popName == '?') {
                        // Error if pop name is empty
                        $result = new soap_fault('3', 'Missed Input', 'pop name is required', 'Please enter pop name to add new exchange');
                    } else if ($Platform == '' OR $Platform == '?') {
                        // Error if pop name is empty
                        $result = new soap_fault('6', 'Missed Input', 'platform is required', 'Please enter platform to add new exchange');
                    } elseif (strcasecmp($Platform,'ADSL')!=0  && strcasecmp($Platform,'VDSL')!=0  && strcasecmp($Platform,'ADSL')!="FTTH") {

                        $result = new soap_fault('8', 'Invalid Platform Name Input', 'Please enter ADSL or VDSL or FTTH in Platform');
                    } else if ($universal == '' OR $universal == '?') {
                        // Error if pop name is empty
                        $result = new soap_fault('6', 'Missed Input', 'universal is required', 'Please enter universal to add new exchange');
                    }
                } else {
                    // Error if Invalid user name or password
                    $result = new soap_fault('4', 'Invalid Authentication', 'Invalid user name or password', 'Please enter valid user name and password and try again');
                }
            } else {
                // Error if User name or Password are empty
                $result = new soap_fault('5', 'Missed Input', 'User name and Password is required', 'Please enter user name and password to be able to access');
            }
            return $result;
        }

        // This web service will update already exists POP on TTS DB.
        function UpdatePOP($username, $password, $popID,$Platform, $areaCode = '', $popName = '', $SDM = '', $FCC = '', $universal = '') {
            $CI = & get_instance();
            $CI->config->load('pops/' . ENVIRONMENT . '/services/config');
            $CI->load->model('pops/pops_model');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?') {
                // Check if user name and password are valid
                if ($CI->config->item('UZPUserName') == $username && $CI->config->item('UZPPassword') == $password) {
                    // Check if this pop exist or not, and added it if not exist
                    if ($popID != '' && $popID != '?' && $Platform!=''&& $Platform!='?'&& (strcasecmp($Platform,'ADSL')==0 ||strcasecmp($Platform,'VDSL')==0 || strcasecmp($Platform,'FTTH')==0) ) {
                    
                        if(strcasecmp($Platform,'FTTH' )==0)
                        {
                            $poptype=2;
                        }
                        else
                        {
                            $poptype=1;
                        }
                        
                        if (!$CI->pops_model->check_pop_id_and_poptype_exist($popID,$poptype)) {
                           $result= addNewPOP($username, $password, $areaCode, $popID, $popName,$Platform, $SDM, $FCC, $universal);
                         
                      }
                 
                     else {
                        // Check if area code, pop ID and pop name have already been entered
                        
                            $result = array();
                            $currentTime = time();
                            $input = array('pop_id' => $popID,'pop_type'=>$poptype, 'data' => array('modified' => $currentTime));

                            // Check if pop name has already been entered
                            if ($popName != '' && $popName != '?') {
                                $input['data']['POPName'] = $popName;
                                
                            }

                            //Check if SDM has already been entered
                            if ($areaCode != '' && $areaCode != '?') {
                                // Convert area code to zone id
                                $zoneID = convert_areacode_to_zone($areaCode);
                                if ($zoneID) {
                                    $input['data']['Zone'] = $zoneID;
                                }
                            }
                              if ($areaCode != '' && $areaCode != '?') {
                                $input['data']['area_code'] = $areaCode;
                            }
                            // Check if SDM has already been entered
                            if ($SDM != '' && $SDM != '?') {
                                $input['data']['SDM'] = $SDM;
                            }
                            // Check if FCC has already been entered
                            if ($FCC != '' && $FCC != '?') {
                                $input['data']['FCC'] = $FCC;
                                if ($FCC == 1) {
                                    $input['data']['fcc_migrate'] = '1';
                                }
                            }
                             if ($universal != '' && $universal != '?') {
                                $input['data']['universal'] = $universal;
                            }
                           
                           
                            $query_res = $CI->pops_model->update_bypopid_poptype($input);
                           
                            if ($query_res) {
                                $result['showResult'] = 'The exchange has been updated successfully';
                            } else {
                                // Error if pop ID is not valid
                                $result = new soap_fault('6', 'Missed Input', 'pop ID not valid', 'Please enter valid pop ID');
                                
                            }
                        }
                       
                          }
                           elseif($popID=='' || $popID=='?') {
                            // Error if pop ID is empty
                            $result = new soap_fault('2', 'Missed Input', 'pop ID is required', 'Please enter pop ID to update exchange');
                            
                        }
                        elseif ($Platform=='' || $Platform=='?') {
                           $result = new soap_fault('3', 'Missed Input', 'platform is required', 'Please enter Platform to update exchange');

                        
                           }
                           elseif (strcasecmp($Platform,'ADSL')!=0 && strcasecmp($Platform,'VDSL')!=0 && strcasecmp($Platform,'FTTH')!=0 ) {
                                 $result = new soap_fault('6', 'Invalid Platform Name Input',  'Please enter ADSL or FTTH in Platform');

                        
                           }
                } else {
                    // Error if Invalid user name or password
                    $result = new soap_fault('4', 'Invalid Authentication', 'Invalid user name or password', 'Please enter valid user name and password and try again');
                    
                }
            } else {
                // Error if User name or Password are empty
                $result = new soap_fault('5', 'Missed Input', 'User name and Password is required', 'Please enter user name and password to be able to access');
               
            }
            return $result;
        }

//list all pops *********14-4-2019************************fayrouz*******************************
        
      function listpops($username, $password) {
            $CI = & get_instance();
            $CI->config->load('pops/' . ENVIRONMENT . '/services/config');
            $CI->load->model('pops/pops_model');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?') {
                // Check if user name and password are valid
                if ($CI->config->item('UZPUserName') == $username && $CI->config->item('UZPPassword') == $password) {
                    
                    $all_pops = $CI->pops_model->list_pops();
                    
                    //var_dump($all_pops);
                    $result = $all_pops;
                    
               
                } 
				else {
                
		 $result = new soap_fault('4', 'Invalid Authentication', 'Invalid user name or password', 'Please enter valid user name and password and try again');
            }
			
            } 
			else{
            $result = new soap_fault('5', 'Missed Input', 'User name and Password is required', 'Please enter user name and password to be able to access');
			}
            return $result ;
        }
        function getPopByid($username,$password,$popid,$Platform)
        {
          $CI = & get_instance();
            $CI->config->load('pops/' . ENVIRONMENT . '/services/config');
            $CI->load->model('pops/pops_model');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?') {
                // Check if user name and password are valid
                if ($CI->config->item('UZPUserName') == $username && $CI->config->item('UZPPassword') == $password) {
                    //$result = array();
                    if ($popid != "" && $popid != '?' && $Platform != "" && $Platform != '?' && (strcasecmp($Platform ,'ADSL' )==0 || strcasecmp($Platform ,'VDSL')==0  || strcasecmp($Platform,'FTTH')==0)) {
                        if (strcasecmp($Platform ,'FTTH')==0) {
                            $poptype = 2;
                        } else {
                            $poptype = 1;
                        }
                        $pop = $CI->pops_model->get_pop_byid_platform($popid, $poptype);
                        
                        if (count($pop) > 0) {
                          
                       
                          $result=$pop;
                        
                        
                           
                            } else {
                            $result['result'] = array('6','please try again there is no pop');
                        }
                    } else {
                        $result = new soap_fault('5', 'Missed Input', 'Popid and Platform is required', 'Please enter popid and poptype to be able to access');
                    }
                } else {
                    $result = new soap_fault('4', 'Invalid Authentication', 'Invalid user name or password', 'Please enter valid user name and password and try again');
                }
            } else {
                $result = new soap_fault('5', 'Missed Input', 'User name and Password is required', 'Please enter user name and password to be able to access');
            }
            return $result;
        }

        function deletePOP($username,$password,$popid,$Platform)
        {
            
            
           $CI = & get_instance();
            $CI->config->load('pops/' . ENVIRONMENT . '/services/config');
            $CI->load->model('pops/pops_model');

            // Check if user name and password has already been entered
            if ($username != '' && $username != '?' && $password != '' && $password != '?') {
                // Check if user name and password are valid
                if ($CI->config->item('UZPUserName') == $username && $CI->config->item('UZPPassword') == $password) {
                    //$result = array();
                    if ($popid != "" && $popid != '?' && $Platform != "" && $Platform != '?' && ( strcasecmp($Platform ,'ADSL')==0 || strcasecmp($Platform,('VDSL'))==0 || strcasecmp($Platform ,'FTTH')==0)) {
                      
                        if (strcasecmp($Platform ,'FTTH')==0) {
                            $Platform = 2;
                        } else {
                            $Platform = 1;
                        }
                    $pop = $CI->pops_model->delete_pop($popid, $Platform);
                   
                        if ($pop == true) {
                    $result['showResult'] = "The exchange has been deleted successfully";
                        }
                        elseif($pop==false)
                        {
                             $result = new soap_fault('2', 'pop not found'); 
                        }
                    } elseif ($popid == '' || $popid == '?') {
                        $result = new soap_fault('3', 'Missed Input', 'Popid  is required', 'Please enter popid to be able to access');
                    } elseif ($Platform == '' || $Platform == '?') {
                        $result = new soap_fault('4', 'Missed Input', 'platform  is required', 'Please enter FTTH OR ASDL to be able to access');
                    } elseif (strcasecmp($Platform ,'ADSL')!=0 && strcasecmp($Platform ,'FTTH')!=0 && strcasecmp($Platform,'VDSL')!=0) {
                        $result = new soap_fault('6', 'Invalid Platform Name Input', 'Please enter ADSL or VDSL or FTTH in Platform');
                   
                        
                    }
                } else {
                    $result = new soap_fault('4', 'Invalid Authentication', 'Invalid user name or password', 'Please enter valid user name and password and try again');
                   
                }
                
            } else {
                $result = new soap_fault('5', 'Missed Input', 'User name and Password is required', 'Please enter user name and password to be able to access');
         
                }
            return $result;
        }

        // Convert area code to zone id
        function convert_areacode_to_zone($areaCode) {
            $zoneAlex = array(3, 45, 46, 47); // Zone 1
            $zoneCairo = array(2); // Zone 2
            $zoneDaqahlia = array(50, 57,55); // Zone 3
            $zoneUpper = array(65, 88, 92, 93, 95, 96, 97); // Zone 4
            $zoneGovernorates = array(13, 15, 40, 48,62, 64, 66, 68, 69, 82, 84, 86); // Zone 5
            if (in_array($areaCode, $zoneAlex)) {
                return '1';
            } else if (in_array($areaCode, $zoneCairo)) {
                return '2';
            } else if (in_array($areaCode, $zoneDaqahlia)) {
                return '3';
            } else if (in_array($areaCode, $zoneUpper)) {
                return '4';
            } else if (in_array($areaCode, $zoneGovernorates)) {
                return '5';
            } else {
                return false;
            }
        }

        //read raw data from request body
        $this->server->service(file_get_contents("php://input"));
        exit();
    }

}
