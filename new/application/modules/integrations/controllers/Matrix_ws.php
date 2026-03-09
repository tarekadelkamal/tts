<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Matrix_ws extends Integration_Controller {

    public function __construct()
    {
        parent::__construct();
		$this->load->config('integrations/' . ENVIRONMENT . '/config');
		$this->load->model('matrix_model');
    }

    /**
     * Get customer data from Matrix application by ADSL no
     * 
     * @param array ('area_code' => '0', 'phone_no' => '000000'); 
     * @return array ('dslamNo', 'frame', 'cardNo', 'portNo', 'dslamType', 'popId')
     * 
     */
    public function get_customer_port_by_phone($input)
    {
        if (empty($input['area_code']) OR empty($input['phone_no']))
        {
            return FALSE;
        }
        try
        {
        	$soapClientOptions = array(
				'cache_wsdl' => WSDL_CACHE_NONE,
				'trace' => 1,
			    );
            $client = new SoapClient($this->config->item('matrix_server_ws_wsdl'), $soapClientOptions);
            $result = $client->__soapCall('getCustomerPortByPhone', array('cityCode' => $input['area_code'], 'phone' => $input['phone_no']));
            if($this->config->item('log_request_response_customer_port_by_phone') == '1')
			{
	            $data['key_number'] = $input['phone_no'];
				$data['service_id'] = '10';
				$this->log_request_response($client, $data);
			}
            if ($result)
            {
                $custom_res = array(
                    'custom_field_8' => $result['popId'],
                    'custom_field_38' => $result['dslamNo'],
                    'custom_field_39' => $result['cardNo'],
                    'custom_field_40' => $result['portNo'],
                    'custom_field_37' => $result['frame'],
                    'custom_field_50' => $result['dslamType'],
                );
                return $custom_res;
            }
            else
            {
                return FALSE;
            }
        } catch (SoapFault $fault)
        {
            return FALSE;
        }
    }

    /**
     * Get customer data from Matrix application by customer no
     * 
     * @param array $input ('customer_no' => '000000') 
     * @return array ('dslamNo', 'frame', 'cardNo', 'portNo', 'dslamType', 'popId')
     * 
     */
    public function get_customer_port($input)
    {
        if (empty($input['customer_no']))
        {
            return FALSE;
        }
        try
        {
        	$soapClientOptions = array(
				'cache_wsdl' => WSDL_CACHE_NONE,
				'trace' => 1,
			    );
            $client = new SoapClient($this->config->item('matrix_server_ws_wsdl'), $soapClientOptions);
            $result = $client->__soapCall('getCustomerPort', array('customerno' => $input['customer_no']));
			
			if($this->config->item('log_request_response_customer_port') == '1')
			{
	            $data['key_number'] = $input['customer_no'];
				$data['service_id'] = '11';
				$this->log_request_response($client, $data);
			}
            if ($result)
            {
                $custom_res = array(
                    'custom_field_8' => $result['popId'],
                    'custom_field_38' => $result['dslamNo'],
                    'custom_field_39' => $result['cardNo'],
                    'custom_field_40' => $result['portNo'],
                    'custom_field_37' => $result['frame'],
                    'custom_field_50' => $result['dslamType'],
                );
                return $custom_res;
            }
            else
            {
                return FALSE;
            }
        } catch (SoapFault $fault)
        {
            return FALSE;
        }
    }

    /**
     * Get Exchange & last mile from Matrix application by pop ID
     * 
     * @param array $input ('pop_id' => '0') 
     * @return array ('exchangeName', 'lastMile')
     * 
     */
    public function get_exchange($input)
    {
        if (empty($input['pop_id']))
        {
            return FALSE;
        }

        try
        {
        	$soapClientOptions = array(
				'cache_wsdl' => WSDL_CACHE_NONE,
				'trace' => 1,
			    );
            $client = new SoapClient($this->config->item('matrix_interface_ws_wsdl'), $soapClientOptions);
            $result = $client->__soapCall('getExchange', array('exchangeId' => $input['pop_id']));
            if($this->config->item('log_request_response_exchange') == '1')
			{
	            $data['key_number'] = $input['pop_id'];
				$data['service_id'] = '12';
				$this->log_request_response($client, $data);
			}
            if ($result)
            {
                $custom_res = array(
                    'custom_field_31' => $result['exchangeName'],
                    'custom_field_43' => $result['lastMile'],
                );
                return $custom_res;
            }
            else
            {
                return FALSE;
            }
        } catch (SoapFault $fault)
        {
            return FALSE;
        }
    }

    /**
     * Get configuration spead from Matrix application by customer no
     * 
     * @param array $input ('customer_no') 
     * @return array ('line speed')
     * 
     */
    public function get_configure_speed($input)
    {
        if (empty($input['customer_no']))
        {
            return FALSE;
        }

        try
        {
        	$soapClientOptions = array(
				'cache_wsdl' => WSDL_CACHE_NONE,
				'trace' => 1,
			    );
            $client = new SoapClient($this->config->item('matrix_server_ws_wsdl'), $soapClientOptions);
            $result = $client->__soapCall('getconfigurespeed', array('wsusername' => $this->config->item('get_configure_speed_user_name'),
                'wspassword' => $this->config->item('get_configure_speed_pass'), 'customerno' => $input['customer_no']));
             if($this->config->item('log_request_response_configure_speed') == '1')
			{
	            $data['key_number'] = $input['customer_no'];
				$data['service_id'] = '13';
				$this->log_request_response($client, $data);
			}
            if ($result)
            {
                $custom_res = array(
                    'custom_field_33' => $result,
                );
                return $custom_res;
            }
            else
            {
                return FALSE;
            }
        } catch (SoapFault $fault)
        {
            return FALSE;
        }
    }
	
	public function log_request_response($client, $data)
    {
    	
    	$data['service_request']  = $client->__getLastRequest();
		$data['service_response'] = $client->__getLastResponse();
		$data['created_at'] = time();
		$this->matrix_model->insert_general_services_request_response($data);
	}

}