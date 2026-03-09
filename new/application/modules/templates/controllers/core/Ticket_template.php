<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

class Ticket_template extends MX_Controller
{
    
    /**
     * apply specific template for specific ticket
     * @param Array('template_id' => '', 'item_id' => '', 'message' => '', 'role_id' => '')
     * @return Array
     */
    public function _ticket_apply_template($input_fun)
    {
        $required_fields = array(
            'Template ID' => 'template_id', 'Item ID' => 'item_id'
        );
        $fault_code = 1;

        foreach ($required_fields as $required_field_key => $required_field) {

            if (array_key_exists($required_field, $input_fun)) {
                if ($input_fun[$required_field] == '' OR $input_fun[$required_field] == '?') {
                    $result['type'] = 'failed';
                    $result['fault_code'] = $fault_code;
                    $result['fault_string'] = 'Missed Input';
                    $result['fault_actor'] = 'Missing ' . $required_field_key;
                    $result['detail'] = 'Missing ' . $required_field_key;
                    return $result;
                }
            }
            else
            {
                $result['type'] = 'failed';
                $result['fault_code'] = $fault_code;
                $result['fault_string'] = 'Not exist';
                $result['fault_actor'] = ' Not exist';
                $result['detail'] =  $required_field_key." Not exist";
                return $result;
            }
            $fault_code++;
        }
        $fault_code = 2;
        //get template details
        $input['columns'] = array("*");
        $input['condition'] = array("sms_id" => $input_fun['template_id']);
        $template_res = $this->templates_model->get_templates($input);

        unset($input);
        $input['item_id']  = $input_fun['item_id'];
        $input['group_security']  = $template_res[0]->groupTO;
        $input['custom_field_3']  = $template_res[0]->menu_value;
        if(! empty($template_res[0]->problemType)) {
            $input['custom_field_18'] = $template_res[0]->problemType;
        }
        $input['close_code_id']=$input_fun['close_code_id'];
      
        //update ticket to template params
        $this->load->module('tickets/core/update_tickets');
        $input['action_take_by']='template' ;
        $res = $this->update_tickets->_update_ticket($input);
        if($res['type'] == 'failed')
        {
            $result['type'] = 'failed';
            $result['fault_code'] = $fault_code + 1;
            $result['fault_string'] = $res['fault_string'];
            $result['fault_actor'] = $res['fault_actor'];
            $result['detail'] =  $res['detail'];
            return $result;
        }

        //add template message for log
        if(! empty($input_fun['message']))
        {
            //insert into core_log
            $this->load->module('logs/core_log');
            $input_fun['role_id'] = (isset($input_fun['role_id'])? $input_fun['role_id'] : null);
           
            $input = array('item_id' => $input_fun['item_id'], 'item_identifier' => 0, 'log_text' => " ( template )".$input_fun['message'], 'role_id' => $input_fun['role_id']);
            $this->core_log->add($input);
        }

        $result['type'] = 'success';
        $result['detail'] = 'template has been applied for ticket.';
        return $result;
    }
}