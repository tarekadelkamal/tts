<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 *
 */
class Matrix extends Cronjob_Controller {

    function __construct() {
        parent::__construct();
        
    }

// Get data from Matrix application
    public function get_matrix_data() {
        if ($this->input->is_cli_request()) {
            // Load controller tickets_ws from module "integration"
            $this->load->module('integrations/matrix_ws');

            $columns = array('item_id', 'custom_field_25', 'areacode', 'custom_field_38', 'custom_field_37', 'custom_field_39', 'custom_field_40');
            $condition = "aims_IUgroup_update_count > 0 and (custom_field_3='Open' or custom_field_3='In Progress') and ( group_security='20' or group_security='40' )";
            $this->load->module('tickets');

            $tickets = $this->tickets->_get_ticket_data($columns, $condition);

            foreach ($tickets as $ticket) {
                $input = array('area_code' => $ticket['areacode'], 'phone_no' => $ticket['custom_field_25']);
                $res = $this->matrix_ws->get_customer_port_by_phone($input);
                if ($res) {
                    if ($res['custom_field_38'] != '' && $res['custom_field_37'] != '' && $res['custom_field_40'] != '' && $res['custom_field_39'] != '' && $res['custom_field_37'] != $ticket['custom_field_37']) {
                        $input = array('custom_field_38' => $res['custom_field_38'], 'custom_field_37' => $res['custom_field_37'], 'custom_field_39' => $res['custom_field_39'], 'custom_field_40' => $res['custom_field_40']);
                        $this->ticket_model->update_item($ticket['item_id'], $input);
                    }
                }
            }
        }
        exit();
    }

}

