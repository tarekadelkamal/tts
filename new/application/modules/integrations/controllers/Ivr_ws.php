<?php defined('BASEPATH') OR exit('No direct script access allowed');


class Ivr_ws extends Integration_Controller {

    public function __construct()
    {
       
        
        parent::__construct();
        
        $this->load->config('ivr/' . ENVIRONMENT . '/config');
        
    }

    /**
     * 
     *
     */
    public function Ivr_request($input)
    {
       
        if (empty($input))
        {
            return FALSE;
        }

        try
        {
             if($input[0]['custom_field_9']  == NULL  ){
                 $input[0]['custom_field_9'] = '';
             }
			 if($input[0]['creator_group']  == NULL  ){
                 $input[0]['creator_group'] = '';
             }
            $client = new SoapClient($this->config->item('IVR_WSDL_url'),
                    array('trace' => 1, 'cache_wsdl' => WSDL_CACHE_NONE )  );

           $array =  array(
                'TTSPushTicket'=> array(
                    'userName' => $this->config->item('IVR_WSDL_username'),
                    'password' => $this->config->item('IVR_WSDL_password'),
                    'ticketObj' => array(
                        'ticket_data' => array(
                            'item_id'          =>  $input[0]['item_id'], 
                            'account_no'       =>  $input[0]['custom_field_22'],
                            'supporter_group'   =>  $input[0]['group_security'],
                            'problem_type'      =>  $input[0]['custom_field_18'],
                            'status'            =>  $input[0]['custom_field_3'],
                            'product_phone'     =>  $input[0]['areacode'].'-'.$input[0]['custom_field_25'],
                            'domain_name'       =>  $input[0]['custom_field_9'],
                            'mobile'            =>  $input[0]['custom_field_28'],
                            'secondary_mobile'  =>  $input[0]['custom_field_54'],
                            'ticket_source'     =>  $input[0]['custom_field_20'],
                            'is_platinum'       =>  $input[0]['custom_field_23'],
                            'emil_user_name'    =>  $input[0]['custom_field_26'],
                            'dsl_exchange'      =>  $input[0]['custom_field_31'],
                            'customer_type'     =>  $input[0]['custom_field_34'],
                            'dslam'             =>  $input[0]['custom_field_38'],
                            'card'              =>  $input[0]['custom_field_39'],
                            'port'              =>  $input[0]['custom_field_40'],
                            'frame'             =>  $input[0]['custom_field_37'],
                            'priority'          =>  $input[0]['custom_field_2'],
                            'cpe'               =>  $input[0]['custom_field_13'],
                            'is_business'       =>  $input[0]['custom_field_5'],
                            'on_call'           =>  $input[0]['custom_field_10'],
                            'creator_supporter_group' => $input[0]['creator_group']
                            
                        ),
                        
                    ),
                ),
                
                );
             
            
            $result = $client->__soapCall('TTSPushTicket', $array);

           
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
            return FALSE;
        }
    }

    
}