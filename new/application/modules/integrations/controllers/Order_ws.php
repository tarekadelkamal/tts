<?php defined('BASEPATH') OR exit('No direct script access allowed');  



class Order_ws extends Integration_Controller {




	/**
	 * Get data from Order application
	 * 
	 * @param array $input ('customer_no') 
	 * @return string ADSL Activation Date.
	 * 
	 */ 
	public function get_automatic_configuration_date($input)
	{
		if (empty($input['customer_no']))
		{
			return FALSE;
		}

		try
		{
			$client = new SoapClient($this->config->item('order_interface_ws_wsdl') ,array('cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->__soapCall('getAutomatiConfigurationDate', array('customerNo' => $input['customer_no']));
	    	if ($result OR $result == 0)
			{
				$custom_res = array(
					'custom_field_41' => htmlspecialchars(date('d/m/Y', $result),ENT_QUOTES,'UTF-8'),
				);
				return $custom_res;		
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

	
	 public function get_ftth_address($account_nu){
           
 
        try
        {
            $client = new SoapClient($this->config->item('order_get_ftth_address_ws_wsdl') ,array('cache_wsdl' => WSDL_CACHE_NONE));
            $result = $client->__soapCall('GetFTTHAddress', array('customerNo' =>  $account_nu ));
            return $result = array('compoundName' => $result->enc_value->compoundName, 'VillaNumber' => $result->enc_value->VillaNumber);
        }
        catch(SoapFault $fault)
        {
            return   '' ;
        }
    }



	
}