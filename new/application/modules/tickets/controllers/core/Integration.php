<?php 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Integration extends MX_Controller {

    function __construct() {

        parent::__construct();
    } 
    
    /**
     * Get ticket data from simba and matrix and order
     * @Param: Array()
     * @Retrun: Array()
     */
        
    function _get_ticket_integration_data($input_fun) {
        $this->load->module('integrations/matrix_ws');
        $this->load->module('integrations/order_ws');
        $this->load->module('integrations/simba_ws');
        $ticket_info = array();

        $input = array('customer_no' => $input_fun['custom_field_22'],
            'area_code' => $input_fun['areacode'], 'phone_no' => $input_fun['custom_field_25']);
        $simba_data = $this->simba_ws->get_adsl_customer_data($input);

        if (is_array($simba_data)) {
            $ticket_info = array_merge($ticket_info, $simba_data);
        }

        if ($input_fun['custom_field_25'] && $input_fun['areacode']) {
            $input = array('area_code' => $input_fun['areacode'], 'phone_no' => $input_fun['custom_field_25']);
            $matrix_physical_data = $this->matrix_ws->get_customer_port_by_phone($input);
        } else {
            $input = array('customer_no' => $input_fun['custom_field_22']);
            $matrix_physical_data = $this->matrix_ws->get_customer_port($input);
        }

        if (is_array($matrix_physical_data)) {
            $ticket_info = array_merge($ticket_info, $matrix_physical_data);
        }

        $input = array('pop_id' => $matrix_physical_data['custom_field_8']);
        $matrix_last_mile = $this->matrix_ws->get_exchange($input);
        if (is_array($matrix_last_mile)) {
            $ticket_info = array_merge($ticket_info, $matrix_last_mile);
        }

        $input = array('customer_no' => $simba_data['custom_field_22']);
        $matrix_speed = $this->matrix_ws->get_configure_speed($input);
        if (is_array($matrix_speed)) {
            $ticket_info = array_merge($ticket_info, $matrix_speed);
        }

        $input = array('customer_no' => $simba_data['custom_field_22']);
        $order_activation_date = $this->order_ws->get_automatic_configuration_date($input);
        if (is_array($order_activation_date)) {
            $ticket_info = array_merge($ticket_info, $order_activation_date);
        }

        return $ticket_info;
    }
/*     * *** new archive service 9-9-2020**fayrouz******** */

    public function _check_fcc_archive($id,$input_fun) {
		
		//if (($input_fun['custom_field_3'] == "Closed" || ($input_fun['group_security'] != $input_fun['old_group'])) && ($input_fun['old_group'] == '49' && $input_fun['group_security'] != '20' )) {
        if ($input_fun['custom_field_3'] == "Closed") {
			
            $this->load->module('fcc/fcc');
            $result = $this->fcc->archive_fcc_ticket($input_fun);
			$input['column'] = array('newArcFlag' => '1','flag' => '1','updated_at' => time());
			//$input['condition'] = array('item_id' => $input_fun['item_id'], 'newArcFlag' => 0);
			$this->load->model('fcc/fcc_model');
			$input_update_transfer_ticket_date['column'] = array('newArcFlag' => '1','flag' => '1','updated_at' => time());
            $input_update_transfer_ticket_date['condition'] = array('id' => $id);
            $input_update_transfer_ticket_date['limit'] = '1';
            $items = $this->fcc_model->update_transfer_ticket_date($input_update_transfer_ticket_date);
            //$this->fcc_model->update_transfared_tickets($id,$input);

            return $result;
        }
    }

    /*     * *****end archive service***************************** **/
     public function _check_fcc_close($input_fun) {
       
        if (!empty($input_fun)) {
            $ADSL_status = array('Pending FCC', 'Returned From FCC', 'Pending FCC Duplicated');
            $problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
            $problem_types_fcc_inprogress = array('BLQ', 'Physical Instability', 'Wrong Card and Port', 'Change to VDSL');
            /*if ($input_fun['custom_field_19'] == 'FTTH' && $input_fun['old_group'] == '433' && ($input_fun['group_security'] && $input_fun['old_group'] != $input_fun['group_security'])) {

                $interrupt_flag = '0';
                $input = array('item_id' => $input_fun['item_id'], 'interruptFlag' => $interrupt_flag);
                $this->load->module('fcc/fcc');
                $this->fcc->close_fcc_ticket($input);
                
            } else*/
          /* if($_SESSION['access_user_id']  == '3932' ){
                echo "test";
                die(' p3');
            }*/
            if (($input_fun['old_group'] == '20'  && (($input_fun['group_security'] && $input_fun['old_group'] != $input_fun['group_security']) || ($input_fun['custom_field_3'] && $input_fun['old_status'] != $input_fun['custom_field_3'] )))) {
                        
                if((in_array($input_fun['custom_field_18'], $problem_types_fcc_open) && $input_fun['custom_field_3'] != 'Open') OR  (in_array($input_fun['custom_field_18'], $problem_types_fcc_inprogress) && $input_fun['custom_field_3'] != 'In Progress')
                        OR $input_fun['old_group'] != $input_fun['group_security'])
                        {
                $interrupt_flag = '0';
                
                if (! empty($input_fun['interrupt_flag'])){
                    $interrupt_flag = '1';
                } else {
                    $interrupt_flag = '0';
                }
                $input = array('item_id' => $input_fun['item_id'], 'interruptFlag' => $interrupt_flag, 'close_code' => $input_fun['close_code_id']);
                $this->load->module('fcc/fcc');
                $this->fcc->close_fcc_ticket($input);
            }
        }
    }
    }
    public function _check_fcc_create_or_reopen($input_fun) {

        if (!empty($input_fun)) {
        	if(is_numeric($input_fun['custom_field_28']))
					{
						$input_fun['custom_field_28'] = $input_fun['custom_field_28'];
					}
					else{
						$input_fun['custom_field_28'] = $this->encryption->decrypt($input_fun['custom_field_28']);
					}
			if(is_numeric($input_fun['custom_field_54']))
					{
						$input_fun['custom_field_54'] = $input_fun['custom_field_54'];
					}
					else{
						$input_fun['custom_field_54'] = $this->encryption->decrypt($input_fun['custom_field_54']);
					}
           
            if ((($input_fun['group_security'] != $input_fun['old_group'] || $input_fun['old_status'] != $input_fun['custom_field_3']) && $input_fun['group_security'] == 20 )) {

                $problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame','BLQ', 'Physical Instability', 'Wrong Card and Port');
                $problem_types_VDSL_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame','Change to VDSL', 'BLQ', 'Physical Instability', 'Wrong Card and Port');
                $this->load->module('fcc/fcc');
                $last_fcc_last_service_id = $this->fcc->_get_last_service_last_fcc_id($input_fun['item_id']);
                $last_fcc_id = $last_fcc_last_service_id->return_id; 
                $last_service_id = $last_fcc_last_service_id->service_id;
                if(
                    ($input_fun['custom_field_19'] == 'ADSL' && in_array($input_fun['custom_field_18'], $problem_types_fcc_open) && $input_fun['custom_field_3'] == 'Open')
                    OR
                    ($input_fun['custom_field_19'] == 'VDSL'  && in_array($input_fun['custom_field_18'], $problem_types_VDSL_fcc_open)  && $input_fun['custom_field_3'] == 'Open'))
                {
                    /** *  * ********* mobile number*********** */
                    if ($input_fun['custom_field_28'] == Null || $input_fun['custom_field_28'] == "" || $input_fun['custom_field_54'] == Null || $input_fun['custom_field_54'] == "") {
                        $this->load->model('tickets/ticket_model');
                        $ticket_data['item_id'] = $input_fun['item_id'];
                        $ticket_data['columns'] = array('custom_field_28', 'custom_field_54');
                        $mobile_data = $this->ticket_model->get_ticket_data_by_id($ticket_data);
                        if ($input_fun['custom_field_28'] == Null || $input_fun['custom_field_28'] == "") {
                            $input_fun['custom_field_28'] = $mobile_data['custom_field_28'];
                        }
                        if ($input_fun['custom_field_54'] == Null || $input_fun['custom_field_54'] == "") {
                            $input_fun['custom_field_54'] = $mobile_data['custom_field_54'];
                        }
                    }
            
                    /**                        * ****************end ************ */
                    // update new flag = 1 to not close ticket after 5 days as tiket re escalated to IU again
                    $input_update_transfer_ticket_date['column'] = array('newArcFlag' => '1','updated_at' => time());
	    	    $input_update_transfer_ticket_date['condition'] = array('item_id' => $input_fun['item_id'], 'newArcFlag' => '0');
		            $input_update_transfer_ticket_date['limit'] = '1';
		            $this->fcc_model->update_transfer_ticket_date($input_update_transfer_ticket_date);
					
                    $input = array('item_id' => $input_fun['item_id'], 'areacode' => $input_fun['areacode'], 'adsl_no' => $input_fun['custom_field_25'],
                    'ticket_desc' => $input_fun['custom_field_42'], 'problem_type' => $input_fun['custom_field_18'], 'pop_id' => $input_fun['custom_field_8'],
                    'frame' => $input_fun['custom_field_37'], 'dslam_type' => $input_fun['custom_field_50'], 'custom_field_19' => $input_fun['custom_field_19'], 
                    'secondary_mobile_no' => $input_fun['custom_field_54'],
                    "primary_moblie_no"=>$input_fun['custom_field_28'],"LineId"=>$input_fun['custom_field_22'],
					"Customer_Segment"=>$input_fun['customer_segment'],
					"Detractor_Flag"=>$input_fun['custom_field_2'] == 'High' ? 1 : 0,"fcc_retry_flag"=>isset($input_fun['fcc_retry_flag'])?1:0);


                    $column_item = array('created_at', 'updated_at', 'fcc_id','service_id');
                    $item_id = $input_fun['item_id'];
                    $condition_item = "item_id=$item_id";
                    if (isset($last_fcc_id)) {
                        $this->load->model('fcc/fcc_model');
                        $trans_data = $this->fcc_model->get_transfared_tickets_date($column_item, $condition_item, 1);
                         if ($trans_data != FALSE) {
                        $diff_time = ($trans_data->updated_at / (60 * 60))-($trans_data->created_at/ (60 * 60));
                        }
                    }
					//if(isset($diff_time) && $diff_time <= 24 && in_array($last_service_id , array('4')) && ($input_fun['old_group'] == '49' || $input_fun['old_group']==20))
                    if(isset($diff_time) && $diff_time <= 120 && in_array($last_service_id , array('4','14')))
                    {
                        $result = $this->fcc->reopen_fcc_ticket($input);
                        return $result;
                    }
                    else if ( ! in_array($last_service_id , array('6', '3'))  )
                    {
                        $result = $this->fcc->create_fcc_ticket($input);
                        return $result;
                    }    
                }   
            }
        }
    }
    
    
}
