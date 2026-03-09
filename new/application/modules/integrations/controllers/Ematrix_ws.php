<?php defined('BASEPATH') OR exit('No direct script access allowed');  



class Ematrix_ws extends Integration_Controller {




	/**
	 * Get data from E-matrix application
	 * 
	 * @param array $input ('customer_no') 
	 * @return int ONT S.N.
	 * 
	 */ 
	
        
        public function get_ftth_ontsn($account_nu){
           
		try
		{
                    $params = array(
                        "GetPortLocationByCustomerNumber" =>  array(
                            '_customerno' => $account_nu
                        ) ,
                      );
                    $client = new SoapClient($this->config->item('order_get_ftth_ontsn_ws_wsdl'), array(
                        'classmap'=>array('LogInInfo'=>'LogInInfo'),
                        'debug'=>true,
                        'trace'=>true
                    )); 
                        $result = $client->__soapCall('GetPortLocationByCustomerNumber',$params);
                    
                     return $result->GetPortLocationByCustomerNumberResult->string[7];
		}
		catch (Exception $e) {
                    echo "<h2>Exception Error!</h2>";
                    echo $e->getMessage();
                }

        }
        
        
}