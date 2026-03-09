<?php defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Configuration for all web services on Production Environment.
|--------------------------------------------------------------------------
|
| 'Matrix WSDL URL'   = Set a WSDL if you need to integrate with Matrix application.
| 'Order WSDL URL'   = Set a WSDL if you need to integrate with Orderapplication.
| 'EMS WSDL URL'   = Set a WSDL if you need to integrate with EMS application.
|
| Note: These configurations depend on Environment..
|
*/
/*
 * Matrix Configurations
 * Including the following functions : getCustomerPortByPhone, getconfigurespeed.
 */
$config['matrix_server_ws_wsdl'] = 'http://matrix/webservice/server.php?wsdl';

// User name & password for the function : getconfigurespeed.
$config['get_configure_speed_user_name'] = 'websermatrix';
$config['get_configure_speed_pass'] = 'zdyb1fgk'; 

// Including the following functions : getCustomerPort, getExchange.
$config['matrix_interface_ws_wsdl'] = 'http://matrix/webservice/matrixInterface.php?wsdl';


/**
 * Order Configurations
 *
 * This WS including the following functions : getAutomatiConfigurationDate.
 */
$config['order_interface_ws_wsdl'] = 'http://orders/webservices/ordersTTSInterface.php?wsdl';

// User name & password for the function : getAutomatiConfigurationDate.
$config['get_automatic_configuration_date_user_name'] = 'ttsWS';
$config['get_automatic_configuration_date_pass'] = 's02cl2o4'; 


/*
 * EMS Configurations
 * This WS including the following functions : getCustomerPortByPhone, getconfigurespeed.
 */
$config['ems_surveillance_ws_wsdl'] = 'http://emswebservice/EnterpriseSurveillanceWebService.asmx?wsdl';


/*
 * Simba Configurations
 */
 $config['using_simba_db'] = TRUE;
 
 /*
  * FCC configrations
  */
$config['fcc_ws_wsdl']   = 'http://iib-lb.te-data.core:7800/ESB/WSAdapter';
$config['fcc_soap_action'] = 'http://FCCTicketManagement';
$config['fcc_user_name'] = 'TTSuser';
$config['fcc_password']  = 'TT$BrKRProd';

$config['wifi_ws_wsdl']='http://webservice.tedata.net/WIFI.asmx?WSDL';
$config['ematrix_ws_wsdl']="http://ematrix/webservice/ftth_ws.asmx?wsdl";

$config['ECRM_EMS_WSDL_url']="http://10.11.254.25:7800/ESB/WSAdapter";
$config['ECRM_EMS_ESB_username']="TTSuser";
$config['ECRM_EMS_ESB_password']="TTSuser";

/*
  * BES configrations  Added by tareq / 1-11-2018 / cover CR#_27003
  */
$config['bes_ws_wsdl']   = 'http://192.168.128.188:7800/ESB/WSAdapter?wsdl';
$config['bes_user_name'] = 'TTSuser';
$config['bes_password']  = 'TTSuser';
$config['bes_soap_action'] = '';
