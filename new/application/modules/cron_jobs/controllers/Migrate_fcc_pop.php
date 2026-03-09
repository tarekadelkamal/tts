<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 *
 */
class Migrate_fcc_pop extends Cronjob_Controller {

    function __construct() {
        parent::__construct();

        $this->load->model('migrate_fcc_pop_model');

    }

    /*
     * create fcc ticket for pops that updated to fcc
     * */
    public function migrate_fcc_pop() {
        if ($this->input->is_cli_request())
        {
            $migrate_pops = $this->migrate_fcc_pop_model->get_fcc_pop_migrate();

            if (! empty($migrate_pops))
            {
                // Select all tickets not created on FCC related some exchanges.
                $column_item = array ('areacode', 'custom_field_25', 'item_id', 'custom_field_42', 'custom_field_18', 'custom_field_37', 'custom_field_31', 'custom_field_50', 'custom_field_3', 'group_security', 'custom_field_19', 'custom_field_18', 'custom_field_54','custom_field_28');
                $problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
                $problem_types_fcc_inprogress = array('BLQ', 'Physical Instability', 'Wrong Card and Port');
                $condition_item = " group_security = '20' AND (custom_field_19 = 'ADSL' OR custom_field_19 = 'Wi-Fi') AND ((custom_field_3 = 'Open' AND custom_field_18 IN('".implode("','",$problem_types_fcc_open)."')) OR (custom_field_3 = 'In Progress' AND custom_field_18 IN('".implode("','",$problem_types_fcc_inprogress)."'))) AND custom_field_8 IN('".implode("','",$migrate_pops)."')";
                $this->load->module('tickets/tickets');
                $items = $this->tickets->_get_ticket_data($column_item, $condition_item, '300');

                if (! empty($items))
                {
                    echo "The following tickets have been migrated : </br>";
                    foreach($items as $item)
                    {
                        // Call function create FCC ticket to create ticket on FCC
                        $this->load->module('fcc/fcc');
                        $input = array('item_id' => $item['item_id'], 'areacode' => $item['areacode'], 'adsl_no' => $item['custom_field_25'],
                            'ticket_desc' => $item['custom_field_42'], 'problem_type' => $item['custom_field_18'], 'pop_id' => $item['custom_field_8'],
                            'frame' => $item['custom_field_37'], 'dslam_type' => $item['custom_field_50'], 'secondary_mobile_no' => $item['custom_field_54']);
                        $result = $this->fcc->create_fcc_ticket($input);
                        $input = array();
                        if(! empty($result['group_security']))
                        {
                            $input['group_security'] = $result['group_security'];
                        }
                        if(! empty($result['custom_field_3']))
                        {
                            $input['custom_field_3'] = $result['custom_field_3'];
                        }

                        $this->tickets->update_items($item['item_id'],$input);
                        echo "Ticket id : ".$item['item_id']." Exchange Name : ".$item['custom_field_31'];
                        echo "</br>";
                    }
                }
                else
                {
                    echo  "No tickets still need migrate in these exchanges ('".implode("','",$migrate_pops)."'), all tickets already have been created on FCC ";
                }
                // update these exchanges to be not migrate agian after migrate all tickets.
                $this->migrate_fcc_pop_model->update_fcc_pop_migrate($migrate_pops);
            } else {
                echo  'No exchanges still need migrate tickets, all tickets already have been created on FCC ';
            }
        }
        exit();
    }
    
    

}

