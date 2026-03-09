<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Simba_ws extends Integration_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('simba_model');
    }

    /**
     * Get ADSL customer data from Simba application
     * @param (area_code & phone_no) OR (customer_no)
     * @return array
     */
    public function get_adsl_customer_data($input) {
        if (empty($input)) {
            return FALSE;
        }
        try {
            $result = $this->simba_model->get_customer_data($input);
            if ($result) {
                $result['mobile1'] = str_replace('-', '', $result['mobile1']);
                $result['dslphone'] = explode("-", $result['dslphone']);
                ($result['vdsl_flag'] == 't') ? $result['vdsl_flag'] = '1' : $result['vdsl_flag'] = '0';
                ($result['segmentation_category'] == '3202') ? $result['segmentation_category'] = 'YES' : $result['segmentation_category'] = 'NO';
                $custom_res = array(
                    'custom_field_22' => $result['customerid'],
                    'areacode' => $result['dslphone']['0'],
                    'custom_field_25' => $result['dslphone']['1'],
                    'custom_field_28' => $result['mobile1'],
                    'custom_field_45' => $result['emailusername'],
                    'custom_field_26' => $result['emailusername'] . '@tedata.net.eg',
                    'custom_field_27' => $result['name'],
                    'custom_field_32' => $result['lineowner'],
                    'custom_field_29' => $result['phonenumber'],
                    'custom_field_55' => $result['vdsl_flag'],
                    'custom_field_23' => $result['segmentation_category'],
                    'custom_field_36' => $result['reseller_name'],
                );
                return $custom_res;
            } else {
                return FALSE;
            }
        } catch (SoapFault $fault) {
            return FALSE;
        }
    }

    /**
     * Get Domain customer data from Simba application
     * @param (domain_name) OR (account_number)
     * @return array
     */
    public function get_domain_customer_data($input) {
        if (empty($input)) {
            return FALSE;
        }
        try {
            $result = $this->simba_model->get_domain_customer_data($input);
            if ($result) {
                $custom_res = array(
                    'custom_field_22' => $result['customerid'], // Account Number
                    'custom_field_27' => $result['name'], // Customer Name
                    'custom_field_29' => $result['homephone'], //contact phone
                    'custom_field_25' => '00000000', //product phone no
                    'custom_field_28' => $result['mobile1'], //mobile
                    'custom_field_9' => $result['domainname'], //Domain
                    'custom_field_45' => 0, //user name
                    'custom_field_38' => 0, //DSLAM
                    'custom_field_37' => 0, //FRAME
                    'custom_field_39' => 0, //CRAD
                    'custom_field_40' => 0, //PORT
                );
                if ($result['vdsl_flag'] == 't') {
                    $custom_res['custom_field_55'] = 1; //VDSL Value
                }
                return $custom_res;
            } else {
                return FALSE;
            }
        } catch (SoapFault $fault) {
            return FALSE;
        }
    }

    /**
     * Get EVDO customer data from Simba application
     * @param (phone_no) OR (phone_no, area_code) OR (account_number)
     * @return array
     */
    public function get_evdo_customer_data($input) {
        if (empty($input)) {
            return FALSE;
        }
        try {
            $result = $this->simba_model->get_evdo_customer_data($input);
            $result = array_values($result);
            if ($result) {
                $custom_res = array(
                    'custom_field_22' => $result[0], // customer Number
                    'custom_field_27' => $result[1], // customer Name
                    'custom_field_29' => $result[4], // home phone
                    'custom_field_28' => $result[6], // Mobile
                    'custom_field_32' => $result[12], // Line Owner
                    'custom_field_31' => $result[14], // EVDO Exchange
                    'custom_field_33' => $result[15], // Speed
                );

                $evdo_phone = explode('-', $result[9]);
                if (is_array($evdo_phone)) {
                    $custom_res['areacode'] = $evdo_phone[0]; // Area Code
                    $custom_res['custom_field_25'] = $evdo_phone[1]; // EVDO Phone
                } else {
                    $custom_res['custom_field_25'] = $result[9]; // EVDO Phone
                }

                $custom_res['custom_field_38'] = 0; // DSLAM
                $custom_res['custom_field_37'] = 0; // Frame
                $custom_res['custom_field_39'] = 0; // Crad
                $custom_res['custom_field_40'] = 0; // Port
                return $custom_res;
            }


            return false;
        } catch (SoapFault $fault) {
            return FALSE;
        }
    }

    /**
     * Get WIFI customer data
     * @param (user_name) OR (mobile)
     * @return array
     */
    public function get_wifi_Customer_data($input) {
        if (empty($input)) {
            return FALSE;
        }
        try {

            $this->load->library("nusoap_lib"); //load the library here
            $client = new nusoap_client($this->config->item('wifi_ws_wsdl'), true);
            $result = $client->call("GetWIFIUserInfo", array('UserName' => $input['user_name'], 'UserMobile' => $input['mobile'], "StuffUN" => 'TEDATAOPSDEPT', "StuffPass" => '$ConfUSInfo@WIFI$'));

            if ($result) {
                $wifidataarray = split(',', $result['GetWIFIUserInfoResult']);
                for ($i = 0; $i < count($wifidataarray); $i++) {
                    $wifidataarray[$i] = split('=', $wifidataarray[$i]);
                }

                $custom_res = array(
                    'custom_field_22' => $wifidataarray[0][1], // customer Number
                    'custom_field_45' => $wifidataarray[1][1],
                    'custom_field_28' => $wifidataarray[2][1], // Mobile
                    'custom_field_26' => $wifidataarray[3][1],
                    'custom_field_27' => $wifidataarray[4][1] . ' ' . $wifidataarray[5][1],
                );
            }
             $custom_res['custom_field_38'] = '0'; // DSLAM
             $custom_res['custom_field_37'] = '0'; // Frame
             $custom_res['custom_field_39'] = '0'; // Crad
             $custom_res['custom_field_40'] = '0'; // Port
             $custom_res['custom_field_50'] = '0';
             $custom_res['custom_field_8'] = '0';
             $custom_res['custom_field_25'] = '0';
            return $custom_res;
        } catch (SoapFault $fault) {
            return FALSE;
        }
    }

    /**
     * Get FTTH customer data from Simba application
     * @param (phone_no, area_code) OR (account_number)
     * @return array
     */
    public function get_ftth_customer_data($input) {
        if (empty($input)) {
            return FALSE;
        }
        try {
            $result = $this->simba_model->get_ftth_customer_data($input);

            if ($result) {
                $result = array_values($result);
                $custom_res = array(
                    'custom_field_22' => $result[0],
                    'areacode' => $result[10], //areacode
                    'custom_field_45' => '', //username
                    'custom_field_26' => '', //mail
                    'custom_field_27' => $result[1], //contact name
                    'custom_field_33' => $result[15], //DSL speed
                    'custom_field_51' => $result[16],
                    'custom_field_15' => $result[18],
                    'custom_field_15' => $result[18]
                );

                $contPhone = explode("-", $result[4]);
                if (sizeof($contPhone) == "2") {
                    $custom_res['custom_field_29'] = $contPhone[1];   //contact phone
                } else {
                    $custom_res['custom_field_29'] = $contPhone[0];   //contact phone
                }

                $ftthPhone = explode("-", $result[9]);
                if (sizeof($ftthPhone) == "2") {
                    $custom_res['custom_field_25'] = $ftthPhone[1];   //contact phone
                } else {
                    $custom_res['custom_field_25'] = $ftthPhone[0];   //contact phone
                }


                $mobile = str_replace('-', '', $result[6]);
                $custom_res['custom_field_28'] = $mobile;    //mobile
                $custom_res['custom_field_32'] = $result[12];   //line owner
                //Get ONT S.N. from EMatrix
                $this->load->library("nusoap_lib"); //load the library here
                $client = new nusoap_client($this->config->item('ematrix_ws_wsdl'), true);
                $ematrix_result = $client->call("GetPortLocationByCustomerNumber", array("_customerno" => $input['account_number']));
                if (!empty($ematrix_result)) {
                    $ematrix_result = $ematrix_result["GetPortLocationByCustomerNumberResult"]["string"];
                    $custom_res['custom_field_8'] = $ematrix_result[0];
                    $custom_res['custom_field_31'] = $ematrix_result[1];
                    $custom_res['custom_field_38'] = $ematrix_result[3];
                    $custom_res['custom_field_39'] = $ematrix_result[5];
                    $custom_res['custom_field_40'] = $ematrix_result[6];
                    $custom_res['custom_field_49'] = $ematrix_result[7];
                }
                $custom_res['custom_field_37'] = '0';
                $custom_res['custom_field_50'] = '0';
                return $custom_res;
            } else {
                return FALSE;
            }
        } catch (SoapFault $fault) {
            return FALSE;
        }
    }

}
