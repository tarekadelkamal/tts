<?php defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Configuration for all web services on Development Environment.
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
$config['matrix_server_ws_wsdl'] = 'http://matrix-test2/webservice/server.php?wsdl';

// User name & password for the function : getconfigurespeed.
$config['get_configure_speed_user_name'] = 'websermatrix';
$config['get_configure_speed_pass'] = 'zdyb1fgk'; 

// Including the following functions : getCustomerPort, getExchange.
$config['matrix_interface_ws_wsdl'] = 'http://matrix-test2/webservice/matrixInterface.php?wsdl';


/**
 * Order Configurations
 *
 * This WS including the following functions : getAutomatiConfigurationDate.
 */
$config['order_interface_ws_wsdl'] = 'http://192.168.128.30/webservices/ordersTTSInterface.php?wsdl';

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
//$config['fcc_ws_wsdl']   = 'http://192.168.128.12:7800/ESB/WSAdapter';
//$config['fcc_ws_wsdl']   = 'http://192.168.128.106:7800/ESB/WSAdapter';
//$config['fcc_user_name'] = 'TTSuser';
//$config['fcc_password']  = 'TTSuser';

// fcc global config
$config['fcc_ws_wsdl']   = 'https://fcc-ticketmanagement-https-dev-cp4i-tedata.apps.tembtst11.cairo.telecomegypt.corp/ESB/WSAdapter';
$config['fcc_user_name'] = 'TTSuser';
$config['fcc_password']  = 'Ran@sugartr357jyw%fungi5';
//$config['fcc_user_name'] = 'ttst';
//$config['fcc_password']  = 'Newprojectrdmy@2611$';
$config['fcc_soap_action'] = 'http://FCCTicketManagement';

// config for create fcc ticket
$config['create_fcc_ws_wsdl']   = 'https://fcc-ticketmanagement-https-dev-cp4i-tedata.apps.tembtst11.cairo.telecomegypt.corp/ESB/WSAdapter';
$config['create_fcc_user_name'] = 'TTSuser';
$config['create_fcc_password']  = 'Ran@sugartr357jyw%fungi5';

// config for close fcc ticket
$config['close_fcc_ws_wsdl']   = 'https://fcc-ticketmanagement-https-dev-cp4i-tedata.apps.tembtst11.cairo.telecomegypt.corp/ESB/WSAdapter';
$config['close_fcc_user_name'] = 'TTSuser';
$config['close_fcc_password']  = 'Ran@sugartr357jyw%fungi5';

// config for reopen fcc ticket
$config['reopen_fcc_ws_wsdl']   = 'https://fcc-ticketmanagement-https-dev-cp4i-tedata.apps.tembtst11.cairo.telecomegypt.corp/ESB/WSAdapter';
$config['reopen_fcc_user_name'] = 'TTSuser';
$config['reopen_fcc_password']  = 'Ran@sugartr357jyw%fungi5';

// config for update fcc ticket
$config['update_fcc_ws_wsdl']   = 'https://fcc-ticketmanagement-https-dev-cp4i-tedata.apps.tembtst11.cairo.telecomegypt.corp/ESB/WSAdapter';
$config['update_fcc_user_name'] = 'TTSuser';
$config['update_fcc_password']  = 'Ran@sugartr357jyw%fungi5';

// config for archive fcc ticket
$config['archive_fcc_ws_wsdl']   = 'https://fcc-ticketmanagement-https-dev-cp4i-tedata.apps.tembtst11.cairo.telecomegypt.corp/ESB/WSAdapter';
$config['archive_fcc_user_name'] = 'TTSuser';
$config['archive_fcc_password']  = 'Ran@sugartr357jyw%fungi5';


// config for archive fcc ticket
$config['detractor_flag_ws_wsdl']   = 'https://cp4i-is-3-https-test-cp4i-tedata.apps.tembtst11.cairo.telecomegypt.corp/ESB/WSAdapter';
$config['detractor_flag_user_name'] = 'TTSuser';
$config['detractor_flag_password']  = 'Ran@sugartr357jyw%fungi5';


/*
  * BES configrations  Added by tareq / 1-11-2018 / cover CR#_27003
  */
$config['bes_ws_wsdl']   = 'http://192.168.128.188:7800/ESB/WSAdapter?wsdl';
$config['bes_user_name'] = 'TTSuser';
$config['bes_password']  = 'TTSuser';
$config['bes_soap_action'] = '';
