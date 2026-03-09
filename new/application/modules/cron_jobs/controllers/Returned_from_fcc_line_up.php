<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 *
 */
class Returned_from_fcc_line_up extends Cronjob_Controller {

    function __construct() {

        parent::__construct();
    }

    /*
     * 
     * transfer Returned From FCC to follow up with status inprogress if line UP
     * */
    public function index() {
        
        if ($this->input->is_cli_request())
        {
                $column_item = array ('item_id', 'custom_field_22');
                $condition_item = "custom_field_3='Returned From FCC' and  (custom_field_19='ADSL' OR custom_field_19='VDSL') and (custom_field_18='Data Down' OR custom_field_18='Data and Voice Down') and group_security='20'";
                $this->load->module('tickets/tickets');
                $this->load->module('tickets/core/Update_tickets');
                $items = $this->tickets->_get_ticket_data($column_item, $condition_item, '300');
                if (! empty($items))
                {
                    foreach($items as $item)
                    {
                        $this->load->config('integrations/' . ENVIRONMENT . '/config');
                        $time_start = microtime(true);
                        $soapClientOptions = array(
                                'cache_wsdl' => WSDL_CACHE_NONE,
                                'trace' => 1,
                            );
                        $client = new SoapClient($this->config->item('matrix_server_ws_wsdl'), $soapClientOptions);
                        $client->response_timeout = $settings['DSLAMTimeOut'];//eah da from dailyUpdate script
                        echo  $item['item_id'].'==='.$item['custom_field_22'].'==='; 
                        //$IUopStatus=$client->call("operational_status",$input);
                        $result = $client->__soapCall('operational_status', array('account' => $item['custom_field_22']));
                        $time_end = microtime(true);//end it on the line you want to end it
                        $time = $time_end - $time_start;
                        echo ' it took '. $time;
                        echo '<br>';
                       
                        if($result == 'up' || $result == 1 || $result == "1")
                        {
                            $time = time();
                            // update_tickets
                            $data = array('item_id' => $item['item_id'],'custom_field_3' => 'In Progress', 'group_security' => '49', 'user_security' => '3', 'close_code_id' => 2 );
                            $data['action_take_by']='returned_from_fcc_line_up';
                            $this->update_tickets->_update_ticket($data);

                           //insert into core_log
                           $this->load->module('logs/core_log');
                           $inputt = array('item_id' => $item['item_id'],'item_identifier' => '0', 'log_text' => 'problem solved line is up now', 'create_date' => $time);
                           $this->core_log->add($inputt);
                           echo " transfer to follow up successfully <br>";
                          
                        }
            }
                }
        }
        exit();
    }

}

