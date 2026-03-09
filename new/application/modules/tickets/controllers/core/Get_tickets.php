<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

class Get_tickets extends MX_Controller {

	function __construct() {

		parent::__construct();
		$this->lang->load('tickets/tickets');
    }

	function _get_tickets_by($fields, $condition, $required_fields, $limit = '1', $source = 'null')
	{
            $fault_code = 1;
            foreach ($required_fields as $input_key => $input_value)
            {
                // Check required values
                if (empty($condition[$input_key]))
                {
                    $result_add['type'] = 'failed';
                    $result_add['fault_code'] = $fault_code;
                    $result_add['fault_string'] = 'Missed Input';
                    $result_add['fault_actor'] = 'Missing '.$input_value;
                    $result_add['detail'] = 'Please enter '.$input_value.' to get Tickets';
                    return $result_add;
                }
                $fault_code ++;			
            }
            $this->load->model('tickets/ticket_model');
            
            $tickets = $this->ticket_model->get_ticket_data($fields ,$condition, $limit, $source);
            if ( ! $tickets)
            {
                $result_add['type'] = 'failed';
                $result_add['fault_code'] = -10;
                $result_add['fault_string'] = 'No data';
                $result_add['fault_actor'] = 'Missing ticket ID';
                $result_add['detail'] = 'Please enter valid data to get tickets';
                return $result_add;
            }
            
            // Flag tickets selected from TTS
            foreach ($tickets as $key => $value)
            {
                $flag_tickets[] = array ('item_id' => $value['item_id'], 'custom_field_65' => '1');
            }
            $this->ticket_model->update_batch_item($flag_tickets, 'item_id');
            
            return $tickets;
	}

}