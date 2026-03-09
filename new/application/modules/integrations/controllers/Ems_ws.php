<?php
 
defined('BASEPATH') OR exit('No direct script access allowed');

class Ems_ws extends Integration_Controller {

    public function __construct() {

        parent::__construct();
    }

    /**
     * Get data from EMS application
     *
     * @param array $input ('phone_no', 'customer_no')
     * @return string Ems Order ID.
     *
     */
    function get_ems_order_id($input) {
        
        if (empty($input['phone_no']) && empty($input['customer_no'])) {
            return FALSE;
        }

        $SOAPEnvelope = '<soapenv:Envelope xmlns:lis="http://webservices.tedata.net/ListADSLOrder"
					xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
					xmlns:ted="http://webservices.tedata.net/V3/TEDATACommonTypes">';

        $SOAPHeader = '<soapenv:Header>
              <wsse:Security soapenv:mustUnderstand="1" xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd" xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd">
                 <wsse:UsernameToken wsu:Id="UsernameToken-4">
                    <wsse:Username>' . $this->config->item('ECRM_EMS_ESB_username') . '</wsse:Username>
                    <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">' . $this->config->item('ECRM_EMS_ESB_password') . '</wsse:Password>
                 </wsse:UsernameToken>
              </wsse:Security>
           </soapenv:Header>';

        $listADSLOrderRequest = '<lis:listADSLOrderRequest>
                            <MessageHeader></MessageHeader>
                            <MessageBody>
                                <_SimbaAccountNo>' . $input['customer_no'] . '</_SimbaAccountNo>
                                <_ADSLPhoneNo>' . $input['phone_no'] . '</_ADSLPhoneNo>
                            </MessageBody>
                        </lis:listADSLOrderRequest>';

        $SOAPBody = '<soapenv:Body>' . $listADSLOrderRequest . '</soapenv:Body></soapenv:Envelope>';
        $finalSOAP = $SOAPEnvelope . $SOAPHeader . $SOAPBody;
        $headers = array(
            'Content-Type: text/xml; charset=utf-8',
            'Content-Length: ' . strlen($finalSOAP),
            'SOAPAction: "http://ListADSLOrder/listADSLOrder'
        );

        $url = $this->config->item('ECRM_EMS_WSDL_url');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $finalSOAP);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        try {
            $result = curl_exec($ch);

            if ($result == FALSE) {
                $result = 'cURL error: ' . curl_error($ch) . '<br />\n';
                return FALSE;
            } else {
                // returned xml data
                $this->load->library('fcc/xml');
                $res = $this->xml->XMLtoArray($result);
                $ems_order_id = $res['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:LISTADSLORDERRESPONSE']['MESSAGEBODY']
                        ['LISTADSLORDERRESULT']['DIFFGRAM']['DOCUMENTELEMENT']['SEARCH']['ORDERID'];
                return $ems_order_id;
            }
        } catch (SoapFault $fault) {
            return FALSE;
        }
    }

}
