<?php defined('BASEPATH') OR exit('No direct script access allowed');  



class Provisioning_ws extends Integration_Controller {


    public function __construct()
    {
        
        parent::__construct();
        
        $this->load->config('integrations/' . ENVIRONMENT . '/config');
        
    }
    
	public function get_iptv_data($input)
	{
            
                if(empty($input)){
                    
                    return FALSE;
                }
                $account = $input.'@tedata.net.eg';
               
		try
		{
                    $client = new SoapClient($this->config->item('iptv_selfcare_wsdl') ,array('cache_wsdl' => WSDL_CACHE_NONE));
                    $result = $client->__soapCall('getIPTVCustomerDevice',
                            array('getIPTVCustomerDevice' => array( 
                                'subscriberID' => $account ,
                                'wsKey' => $this->config->item('iptv_selfcare_key')
                                ))
                            );
                    
                    return  $result->return->devices;
		}
		catch(SoapFault $fault)
		{
                    return FALSE;
		}
	}
	
}