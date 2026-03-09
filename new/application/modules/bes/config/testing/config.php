<?php defined('BASEPATH') OR exit('No direct script access allowed'); 


/*
|--------------------------------------------------------------------------
| BES configuration on testing server
|--------------------------------------------------------------------------
|
| 'BES WSDL URL' = Set a WSDL if you need to integrate with BES.
|
| Note: .
|
*/
/*
 * WSDL URLs
 */

$config['bes_wsdl_url']="https://10.20.129.109:17830/services/ManageTicket?wsdl";
$config['bes_wsdl_username']="tts01";
$config['bes_wsdl_password']="Admin123!";
$config['ManageTicketRq_FunctionId']="10801003";
$config['ManageTicketRq_CallerId']="";
$config['ManageTicketRq_ServiceProviderId']="";
