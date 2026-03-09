<?php   if (!defined('BASEPATH')) 
    exit('No direct script access allowed');
 class Update_tickets extends Cronjob_Controller {

    public $columns_updated = array();
    
    function __construct() {
        parent::__construct();
    }

    public function set_columns_updated($input_fun) {
        if (!empty($input_fun)) {
           
            foreach ($input_fun as $key => $value) {
                $this->columns_updated[$key] = $value;
               
            } 
        }
    }


    public function get_columns_updated() {
        return $this->columns_updated;
    }

    function _update_ticket($input_fun) {
        if ($input_fun) {
           
            $item_id = $input_fun['item_id'];

            if (!empty($item_id)) {

                $this->load->module('tickets/tickets');
                $this->load->model('tickets/ticket_model');

                $this->load->module('users/users');

                //change char_set and database collection to latin1
                $this->db->char_set = 'latin1';
                $this->db->dbcollat = 'latin1_swedish_ci';
                $this->db->close();
                $this->db->initialize();

                $ticket_data['item_id'] = $item_id;
                $ticket_data['columns'] = '*';
                $old_ticket_data = $this->ticket_model->get_ticket_data_by_id($ticket_data);
               // print_r($old_ticket_data);
                if($old_ticket_data['custom_field_8'] == '0'  OR $old_ticket_data['custom_field_8'] == 'NULL' OR $old_ticket_data['custom_field_8'] == '')
                {
                    //get pop Name
                    $this->load->module('pops/pops');
                    $input = array('columns' => 'POPId', 'conditions' => array('POPName' => $old_ticket_data['custom_field_31']));
                    $pop_res = $this->pops->_get_pop_info($input);
                    $this->columns_updated['custom_field_8'] = 1;
                    $input_fun['custom_field_8'] = $pop_res['POPId'];
                }

                $new_item_data = array();
                $update_date = time();
                $this->load->module('logs/core_log');

                if($old_ticket_data['custom_field_69']   !=  $input_fun['custom_field_69']){
                    $this->columns_updated['custom_field_69'] =  $input_fun['custom_field_69'];
                    $log_text = " Old STB Serials 1 =  ( " .$old_ticket_data['custom_field_69'] . " ) New: STB Serials 1 = ( ". $input_fun['custom_field_69'] . " )" ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
               
                if($old_ticket_data['custom_field_70']   !=  $input_fun['custom_field_70']){
                    $this->columns_updated['custom_field_70'] =  $input_fun['custom_field_70'];
                    $log_text = " Old STB MAC 1 =  ( " .$old_ticket_data['custom_field_70'] . " ) New: STB MAC 1 = ( ". $input_fun['custom_field_70']. " ) " ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                
                if($old_ticket_data['custom_field_71']   !=  $input_fun['custom_field_71']){
                    $this->columns_updated['custom_field_71'] =  $input_fun['custom_field_71'];
                    $log_text = " Old STB Serials 2 =  ( " .$old_ticket_data['custom_field_71'] . " ) New: STB Serials 2 = ( ". $input_fun['custom_field_71']. " ) " ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                
                if($old_ticket_data['custom_field_72']   !=  $input_fun['custom_field_72']){
                    $this->columns_updated['custom_field_72'] =  $input_fun['custom_field_72'];
                    $log_text = " Old STB MAC 2 =  ( " .$old_ticket_data['custom_field_72'] . " ) New: STB MAC 2 = ( ". $input_fun['custom_field_72']. " ) " ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                if($old_ticket_data['custom_field_73']   !=  $input_fun['custom_field_73']){
                    $this->columns_updated['custom_field_73'] =  $input_fun['custom_field_73'];
                    $log_text = " Old STB Serials 3 =  ( " .$old_ticket_data['custom_field_73'] . " ) New: STB Serials 3 = ( ". $input_fun['custom_field_73']. " ) " ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
 
                if($old_ticket_data['custom_field_74']   !=  $input_fun['custom_field_74']){
                    $this->columns_updated['custom_field_74'] =  $input_fun['custom_field_74'];
                    $log_text = " Old STB MAC 3 =  ( " .$old_ticket_data['custom_field_74'] . " ) New: STB MAC 3 = ( ". $input_fun['custom_field_74']. " ) " ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                
     if($old_ticket_data['custom_field_75']   !=  $input_fun['custom_field_75']){
                    $this->columns_updated['custom_field_75'] =  $input_fun['custom_field_75'];
                    $log_text = " Old STB Serials 4 = (  " .$old_ticket_data['custom_field_75'] . " ) New: STB Serials 4 = ( ". $input_fun['custom_field_75'] . " ) ";
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }

                if($old_ticket_data['custom_field_76']   !=  $input_fun['custom_field_76']){
                    $this->columns_updated['custom_field_76'] =  $input_fun['custom_field_76'];
                    $log_text = " Old STB MAC 4 =  ( " .$old_ticket_data['custom_field_76'] . " ) New: STB MAC 4 = ( ". $input_fun['custom_field_76']. " ) " ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                if($old_ticket_data['custom_field_78']   !=  $input_fun['custom_field_78']){
                    $this->columns_updated['custom_field_78'] =  $input_fun['custom_field_78'];
                    $log_text = " Old STB Serials 5 = (  " .$old_ticket_data['custom_field_78'] . " ) New: STB Serials 5 = ( ". $input_fun['custom_field_78']. " ) " ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                if($old_ticket_data['custom_field_79']   !=  $input_fun['custom_field_79']){
                    $this->columns_updated['custom_field_79'] =  $input_fun['custom_field_79'];
                    $log_text = " Old STB MAC 5 =  ( " .$old_ticket_data['custom_field_79'] . " ) New: STB MAC 5 = ( ". $input_fun['custom_field_79']. " ) " ;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
			//Priority update
                if (!empty($input_fun['custom_field_2']) && $old_ticket_data['custom_field_2'] != $input_fun['custom_field_2']) {
					$this->columns_updated['custom_field_2'] = 1;
					if($input_fun['custom_field_2']=='High'){
						if(!empty($input_fun['fcc_id']))
						{ 
							$this->load->module('fcc/fcc');
							$input_change_status_detractor['priorityCat']='Detractor';
							$input_change_status_detractor['ticketID']=$item_id;
							$input_change_status_detractor['fcc_id']=$input_fun['fcc_id'];
							$this->fcc->change_status_detractor($input_change_status_detractor);
						}
						else{
							$log_text = "There Is no FCC ID to call WFM " ;
							$input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
							$this->core_log->add($input);
						}
					}
                    $input = array('item_id' => $item_id, 'item_identifier' => 2, 'priority_text' => $input_fun['custom_field_2'], 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                if($old_ticket_data['custom_field_15']   !=  $input_fun['custom_field_15']){
                    $this->columns_updated['custom_field_15'] =  $input_fun['custom_field_15'];
                }
                if($old_ticket_data['custom_field_51']   !=  $input_fun['custom_field_51']){
                    $this->columns_updated['custom_field_51'] =  $input_fun['custom_field_51'];
                }
                if($old_ticket_data['custom_field_49']   !=  $input_fun['custom_field_49']){
                    $this->columns_updated['custom_field_49'] =  $input_fun['custom_field_49'];
                }
   //group update
   
                $res = $this->ticket_model->get_rpa_closuer_code();
                foreach($res as $item)
                {  
                   $arr[] =  $item['close_code_id'];
                }
                if($old_ticket_data['group_security'] == 20 && $input_fun['group_security'] == 49 && in_array($input_fun['close_code_id'], $arr) && $input_fun['custom_field_3'] == "In Progress" )
                {
                    $input_fun['group_security'] = 2;
                    $input_fun['custom_field_3'] = "Waiting for customer";
                }
                 
                if (!empty($input_fun['group_security']) && $old_ticket_data['group_security'] != $input_fun['group_security']) {

                     //*19-1-2022**start update group transfare date
                    $this->columns_updated['custom_field_7'] = 1;
                    $input_fun['custom_field_7']=time();
                    //end update group transfare date

                    $status = $old_ticket_data['custom_field_3'];
                    if ($old_ticket_data['custom_field_3'] != $input_fun['custom_field_3']) {
                        $status = $input_fun['custom_field_3'];
                    }
                     
                    //strict problem transfer to IU
                    if ($input_fun['group_security'] == 20) {
                        $input_fun['custom_field_3'] = 'Open';
                        $problem_transfer = $input_fun['custom_field_18'];
                        if (empty($problem_transfer)) {
                            $problem_transfer = $old_ticket_data['custom_field_18'];
                        }

                        $IU_transfer_problem = array('Data Down', 'Voice Down', 'Data and Voice Down', 'Wrong Card and Port', 'BLQ', 'Physical Instability', 'Voice Overlapping');
                        $IU_transfer_problem_VDSL = array('Change to VDSL','Data Down', 'Voice Down', 'Data and Voice Down', 'Wrong Card and Port', 'BLQ', 'Physical Instability', 'Voice Overlapping');
                        $problem_error_messages = 'Problem must be one of the follows:(Data Down, Voice Down, Data and Voice Down, Wrong Card and Port, BLQ, Physical Instability, Voice Overlapping) And Change to VDSL in case platform VDSL ';
                        if ($old_ticket_data['group_security'] == 40) {
                            $IU_transfer_problem[] = 'Change Frame';
                            $problem_error_messages .= ', Change Frame';
                        }

                        $problem_error_messages .= ').';

             
                        //if (!in_array($problem_transfer, $IU_transfer_problem)) {
                        if(($input_fun['custom_field_19'] == 'ADSL'  && !in_array($problem_transfer, $IU_transfer_problem)) OR ($input_fun['custom_field_19'] == 'VDSL'  && !in_array($problem_transfer, $IU_transfer_problem_VDSL))  ){
                            $result_update['type'] = 'failed';
                            $result_update['detail'] = $problem_error_messages;
                            return $result_update;
                        }
                    }

                    //transfer ticket
                    $transfare_data = array('item_id' => $item_id, 'user_id' => $this->session->access_user_id, 'fromGroupId' => $old_ticket_data['group_security'],
                        'toGroupId' => $input_fun['group_security'], 'transfareDate' => $update_date, 'status' => $status);
                    $this->load->module('group_transfers/group_transfers');
                    $this->group_transfers->add($transfare_data);

                    $this->columns_updated['group_security'] = 1;
                    //group log
                    $this->load->module('groups/groups');
            
                    $group_name = $this->groups->get_group_name_by_id($input_fun['group_security']);
                    
if(isset($input_fun['auto_integration_id']))
{
    $input = array('item_id' => $item_id,
     'item_identifier' => 3, 'support_group' => $group_name, 
     'create_date' => $update_date,'security_id'=>$input_fun['auto_integration_id']);

}
else
{    $input = array('item_id' => $item_id, 'item_identifier' => 3, 'support_group' => $group_name, 'create_date' => $update_date);


}
                
                	$third_lvl_for_sls = array('4','23','440','39','29','3');
					$third_lvl_for_sls_ftth = array('433','434');
					if($old_ticket_data['custom_field_2'] == 'High' && ((in_array($old_ticket_data['group_security'], $third_lvl_for_sls) && $input_fun['group_security'] == '31') OR (in_array($old_ticket_data['group_security'], $third_lvl_for_sls_ftth) && $input_fun['group_security'] == '444')))
					{
						$input_fun['custom_field_3'] = 'Detractor';
					}
                    $this->core_log->add($input);
                }
                //status update
                if (!empty($input_fun['custom_field_3']) && $old_ticket_data['custom_field_3'] != $input_fun['custom_field_3']) {
                    $this->columns_updated['custom_field_3'] = 1;
                    if(isset($input_fun['auto_integration_id']))
                    {
                        $input = array('item_id' => $item_id, 'item_identifier' => 1, 'status_text' => $input_fun['custom_field_3'], 'create_date' => $update_date,'security_id'=>$input_fun['auto_integration_id']);
  
                    }
                    else
                    {
                        $input = array('item_id' => $item_id, 'item_identifier' => 1, 'status_text' => $input_fun['custom_field_3'], 'create_date' => $update_date);

                    }
                    $this->core_log->add($input);
                    //check if status is (Closed)
                    if ($input_fun['custom_field_3'] == 'Closed') {
                        //reduce user ticket assign
                        $input['column'] = array('assignCounter' => 'assignCounter-1');
                        $input['condition'] = array('user_id' => $input_fun['user_security']);
                        $this->users->update_user_info($input);

                        //check if closing reason is set
                        if (!empty($input_fun['custom_field_48'])) {
                            $this->columns_updated['custom_field_48'] = 1;
                            $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => $input_fun['custom_field_48'], 'create_date' => $update_date);
                            $this->core_log->add($input);
                        }

                        //check if sub closing reason is set
                        if (!empty($input_fun['custom_field_63'])) {
                            $this->columns_updated['custom_field_63'] = 1;
                            $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => $input_fun['custom_field_63'], 'create_date' => $update_date);
                            $this->core_log->add($input);
                        }
                    }
                            // log transfer ticket actions CR#29808
                            $this->load->module('ticket_transfers/ticket_transfers');
                            $transfer_update_data['status'] = $input_fun['custom_field_3'];
                            $this->ticket_transfers->update_row($item_id,$transfer_update_data);
                       }
                               

                //support update
                if ($input_fun['user_security'] != '' && $old_ticket_data['user_security'] != $input_fun['user_security']) {
                    // CR# 2349
                    if ($old_ticket_data['user_security'] != 3) {
                        //reduce user ticket assign
                        $input['column'] = array('assignCounter' => 'assignCounter-1');
                        $input['condition'] = array('user_id' => $input_fun['user_security']);
                        $this->users->update_user_info($input);
                    }

                    if ($input_fun['user_security'] != 3) {
                        //add user ticket assign
                        $input['column'] = array('assignCounter' => 'assignCounter+1');
                        $input['condition'] = array('user_id' => $input_fun['user_security']);
                        $this->users->update_user_info($input);
                    }

                    $this->columns_updated['user_security'] = 1;
                    $supporter_name = $this->ticket_model->get_supporter_name($input_fun['user_security']);
                    $input = array('item_id' => $item_id, 'item_identifier' => 4, 'supporter_text' => $supporter_name, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //problem update
                if (!empty($input_fun['custom_field_18']) && $old_ticket_data['custom_field_18'] != $input_fun['custom_field_18']) {
                    $this->columns_updated['custom_field_18'] = 1;
                    $log_text = "Problem has changed from " . $old_ticket_data['custom_field_18'] . " To " . $input_fun['custom_field_18'];
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
					if(isset($input_fun['auto_integration_id']))
					{
						$input['security_id'] = $input_fun['auto_integration_id'];

					}
                    $this->core_log->add($input);
                }
                //ticket title update
                if (!empty($input_fun['item_title']) && $old_ticket_data['item_title'] != $input_fun['item_title']) {
                    $this->columns_updated['item_title'] = 1;
                    $log_text = "Title has changed from " . $old_ticket_data['item_title'] . " to " . $input_fun['item_title'];
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //Is business update
                if (!empty($input_fun['custom_field_5']) && $old_ticket_data['custom_field_5'] != $input_fun['custom_field_5']) {
                    $this->columns_updated['custom_field_5'] = 1;
                    $log_text = "Ticket is business? " . $input_fun['custom_field_5'];
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //ON Call update
                if (!empty($input_fun['custom_field_10']) && $old_ticket_data['custom_field_10'] != $input_fun['custom_field_10']) {
                    $this->columns_updated['custom_field_10'] = 1;
                    $log_text = "Ticket On Call? " . $input_fun['custom_field_10'];
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_dates);
                    $this->core_log->add($input);
                }
                //Called Customer update
                if (!empty($input_fun['custom_field_14']) && $old_ticket_data['custom_field_14'] != $input_fun['custom_field_14']) {
                    $log_text = "Ticket Called Customer? " . $input_fun['custom_field_14'];
                    $this->columns_updated['custom_field_14'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //SLS-SMS sent update
                if (!empty($input_fun['custom_field_12']) && $old_ticket_data['custom_field_12'] != $input_fun['custom_field_12']) {
                    $log_text = "Ticket Called Customer? ";
                    if ($input_fun['custom_field_12'] == '0') {
                        $log_text .= 'No';
                    } else {
                        $log_text .= 'Yes';
                    }
                    $this->columns_updated['custom_field_12'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }

                //need follow up update
                if ($old_ticket_data['custom_field_35'] != $input_fun['custom_field_35']) {
                    $log_text = "Ticket Need follow up ? " . $input_fun['custom_field_35'];
//                    $input_fun['custom_field_35'] = strtotime($input_fun['custom_field_35']);
                    $this->columns_updated['custom_field_35'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }

                //customer type
                if (!empty($input_fun['custom_field_34']) && $old_ticket_data['custom_field_34'] != $input_fun['custom_field_34']) {
                    $log_text = "Customer Type has changed from " . $old_ticket_data['custom_field_34'] . " To " . $input_fun['custom_field_34'];
                    $this->columns_updated['custom_field_34'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }

                if ((!empty($input_fun['custom_field_35']) && $old_ticket_data['custom_field_35'] != $input_fun['custom_field_35'])) {
                    $input = array(
                        'ticket_id' => $old_ticket_data['item_id'],
                        'group_id' => $input_fun['group_security'],
                        'planned_date' => strtotime($input_fun['custom_field_35']),
                        'created_by' => $this->session->access_user_id,
                        'created_at' => $update_date
                    );
                    $this->ticket_model->addNewFollowUp($input);
                } elseif (empty($input_fun['need_follow_up']) && !empty($old_ticket_data['custom_field_35'])) {
                    $age_date = $old_ticket_data['custom_field_35'] - $update_date;
                    $input['column'] = array(
                        'actual_date' => $update_date,
                        'age_date' => $age_date,
                        'active' => '0',
                        'updated_by' => $this->session->access_user_id,
                        'updated_at' => $update_date
                    );
                    if ($age_date > 0) {
                        $input['column']['exceed_sla'] = '0';
                        $log_text = "Ticket Follow up Actual Date : " . date('Y-m-d H:i:s', $update_date);
                    } else {
                        $input['column']['exceed_sla'] = '1';
                        $log_text = "Ticket Follow up Actual Date : " . date('Y-m-d H:i:s', $update_date) . ' And Ticket Exceeded Follow up Time ';
                    }
                    $input['condition'] = array('ticket_id' => $old_ticket_data['item_id'], 'active' => 1);
                    $this->ticket_model->updateTicketFollowUp($input);

                    $input_fun['custom_field_35'] = '';
                    //adding log
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //CPE update
                if (!empty($input_fun['custom_field_13']) && $old_ticket_data['custom_field_13'] != $input_fun['custom_field_13']) {
                    $log_text = "New CPE: " . $input_fun['custom_field_13'] . ", Version: " . $input_fun['custom_field_30'];
                    $this->columns_updated['custom_field_13'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_dates);
                    $this->core_log->add($input);
                }
                //domain name  update
                if (isset($input_fun['custom_field_9']) && $old_ticket_data['custom_field_9'] != $input_fun['custom_field_9']) {
                    $log_text = "Domain name changed from " . $old_ticket_data['custom_field_9'] . " to " . $input_fun['custom_field_9'];
                    $this->columns_updated['custom_field_9'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_dates);
                    $this->core_log->add($input);
                }
                //ticket source update
                if (!empty($input_fun['custom_field_20']) && $old_ticket_data['custom_field_20'] != $input_fun['custom_field_20']) {
                    $log_text = "New Ticket Source: " . $input_fun['custom_field_20'];
                    $this->columns_updated['custom_field_20'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //DSAT update
                if (!empty($input_fun['custom_field_47']) && $old_ticket_data['custom_field_47'] != $input_fun['custom_field_47']) {
                    if ($input_fun['custom_field_47'] == '0') {
                        $log_text = "Ticket DSAT? " . 'No';
                    } else {
                        $log_text = "Ticket DSAT? " . 'Yes';
                    }
                    $this->columns_updated['custom_field_47'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //second mobile update
                if(is_numeric($input_fun['custom_field_54']))
				{
					$second_mobile = $input_fun['custom_field_54'];
				}
				else{
					$second_mobile = $this->encryption->decrypt($input_fun['custom_field_54']);
				}
                if (!empty($input_fun['custom_field_54']) && $old_ticket_data['custom_field_54'] != $second_mobile && $input_fun['custom_field_54'] != 0) {
                    $log_text = "New Secondary Mobile: " . $input_fun['custom_field_54'];
                    $this->columns_updated['custom_field_54'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //SLA update
                if (!empty($input_fun['custom_field_62']) && $old_ticket_data['custom_field_62'] != $input_fun['custom_field_62']) {
                    $log_text = "IU SLA is " . $input_fun['custom_field_62'] . " Days";
                    $this->columns_updated['custom_field_62'] = 1;
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }

                //SDM update
                if (!empty($input_fun['custom_field_52']) && $old_ticket_data['custom_field_52'] != $input_fun['custom_field_52']) {
                    $this->columns_updated['custom_field_52'] = 1;
                }

                //Validation update
                if (!empty($input_fun['custom_field_44']) && $old_ticket_data['custom_field_44'] != $input_fun['custom_field_44']) {
                    $this->columns_updated['custom_field_44'] = 1;
                }

                
                //scheduled date update
                if (!empty($input_fun['custom_field_64']) && $old_ticket_data['custom_field_64'] != strtotime($input_fun['custom_field_64'])) {
                    $user_groups_id = $this->users->get_user_group($this->session->access_user_id);
                    //just Maintenance Visits can add and edit scheduled date
                    if (in_array(40, $user_groups_id)) {
                        $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => "Scheduled Date: " . $input_fun['custom_field_64'], 'create_date' => $update_date);
                        $this->core_log->add($input);
                        $input_fun['custom_field_64'] = strtotime($input_fun['custom_field_64']);
                        $this->columns_updated['custom_field_64'] = 1;
                    }
                }
                //comment update
                if (!empty($input_fun['comment'])) {
                    $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => $input_fun['comment'], 'create_date' => $update_date);
                    $this->core_log->add($input);
                    $new_item_data['core_log_updated'] = $update_date;
                }
                //comment entry update for (SSP Group)
                if (!empty($input_fun['comment_entry'])) {
                    $input = array('item_id' => $old_ticket_data['item_id'], 'user_id' => $this->session->access_user_id, 'time' => $update_date, 'comment' => $input_fun['comment_entry']);
                    $this->ticket_model->addNewComment($input);
                    $new_item_data['core_log_updated'] = $update_date;
                }
                //log entry update
                if (!empty($input_fun['log_entry'])) {
                    $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => $input_fun['log_entry'], 'create_date' => $update_dates);
                    $this->core_log->add($input);
                    $new_item_data['core_log_updated'] = $update_date;
                }
                //NOC category update
                if (!empty($input_fun['custom_field_66']) && $old_ticket_data['custom_field_66'] != $input_fun['custom_field_66']) {
                    $this->columns_updated['custom_field_66'] = 1;
                    $log_text = "NOC Category has changed from " . $old_ticket_data['custom_field_66'] . " to " . $input_fun['custom_field_66'];
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                if (isset($input_fun['follow_up_time']) && !empty($input_fun['follow_up_time']) && $old_ticket_data['follow_up_time'] != $input_fun['follow_up_time']) {
                   $input_fun['follow_up_time'] =  strtotime($input_fun['follow_up_time']);
                    $this->columns_updated['follow_up_time'] = 1;
                }
                
                //FCC close code update
                if (!empty($input_fun['close_code_id']) && $old_ticket_data['close_code_id'] != $input_fun['close_code_id']  ) {
                  
                    $this->columns_updated['close_code_id'] = 1;
                    $close_code_data['columns']= 'close_code_name';
                    $close_code_data['condition'] = array('close_code_id' => $input_fun['close_code_id']);
                    $new_close_code_name = $this->ticket_model->get_fcc_close_code_by_id($close_code_data);
                    $log_text = "Close Code (" . $input_fun['close_code_id'] . "):" .$new_close_code_name['close_code_name'];
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                //Custome Segment update
                if (!empty($input_fun['customer_segment']) && $old_ticket_data['customer_segment'] != $input_fun['customer_segment']) {
                   // $this->columns_updated['customer_segment'] = 1;
                    $input_old_customer_segment = array('columns' =>array('customer_segment_name'), 'condition'=>array('active' => '1', 'customer_segment_id' => $old_ticket_data['customer_segment']));
                    $old_customer_segment_name = $this->ticket_model->get_customer_segment($input_old_customer_segment);
                    //print_r($old_customer_segment_name[]);die;
                    $input_new_customer_segment = array('columns' =>array('customer_segment_name'), 'condition'=>array('active' => '1', 'customer_segment_id' => $input_fun['customer_segment']));
                    $new_customer_segment_name = $this->ticket_model->get_customer_segment($input_new_customer_segment);
                    $log_text = "Custome Segment has changed from " . $input_old_customer_segment['customer_segment_name'] . " to " . $new_customer_segment_name['customer_segment_name'];
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
                }
                $this->load->module('tickets/tickets');
                $this->load->module('tickets/core/integration');
                // call bes WS when update status group or problem
                if (($input_fun['custom_field_68'] == 'BES') AND ((!empty($input_fun['group_security']) && $old_ticket_data['group_security'] != $input_fun['group_security']) OR (!empty($input_fun['custom_field_3']) && $old_ticket_data['custom_field_3'] != $input_fun['custom_field_3']) OR (!empty($input_fun['custom_field_18']) && $old_ticket_data['custom_field_18'] != $input_fun['custom_field_18'])OR (!empty($input_fun['follow_up_time']) && $old_ticket_data['follow_up_time'] != $input_fun['follow_up_time']) ))
                {

            $bes_ticket_data = array('item_id' => $item_id, 'status' => '0', 'attempt' => '0');
                    $this->load->module('bes');
                    $this->load->module('groups/groups');
                    $bes_ticket_data['supporter_group'] = $this->groups->get_group_name_by_id($input_fun['group_security']);
                    $bes_ticket_data['ticket_staus'] = $input_fun['custom_field_3'];

                    $input['columns']= 'user_name';
                    $input['condition'] = array('user_id' => $input_fun['user_security']);
                    $user_name = $this->users->get_user($input);
                    $bes_ticket_data['manager'] = $user_name['0']->user_name;
                    if($input_fun['custom_field_62'] == '')
                    {
                        $input_fun['custom_field_62'] = '0';
                    }
                    $bes_ticket_data['sla'] = $input_fun['custom_field_62'];
                    $bes_ticket_data['follow_up_time']=$input_fun['follow_up_time'];
                    $ManageTicketRq_result = $this->bes->ManageTicketRq($bes_ticket_data);
                }

                    $ticket_problem = $old_ticket_data['custom_field_18'];
                    if($input_fun['custom_field_18'])
                    {
                        $ticket_problem = $input_fun['custom_field_18'];
                    }
                //fcc closed FCC ticket
                   $input = array('item_id' => $item_id, 'old_group' => $old_ticket_data['group_security'], 'old_status' => $old_ticket_data['custom_field_3'],
                                'custom_field_3' => $input_fun['custom_field_3'], 'group_security' => $input_fun['group_security'], 'custom_field_19' => $old_ticket_data['custom_field_19'], 'custom_field_18' => $ticket_problem);
               
                  // $this->integration->_check_fcc_close($input);
                    
                   // when ticket in IU Pool and transfare to SLS Team 
                    $input = array('item_id' => $item_id, 'old_group' => $old_ticket_data['group_security'], 'old_status' => $old_ticket_data['custom_field_3'],
                                'custom_field_3' => $input_fun['custom_field_3'],
                            'group_security' => $input_fun['group_security'],
                            'custom_field_19' => $old_ticket_data['custom_field_19'],
                            'custom_field_18' => $ticket_problem,'close_code_id' => $input_fun['close_code_id']
                            );
                    if($old_ticket_data['group_security']  == '20' && ! empty($input_fun['group_security']) ){
                       
                         
                        $this->load->module('fcc/fcc');
                        $last_fcc_last_service_id = $this->fcc->_get_last_service_last_fcc_id($item_id);
                        $transfer_ticket_date['fcc_id'] = $last_fcc_last_service_id->return_id; 
                        $last_service_id = $last_fcc_last_service_id->service_id;
                        // Call CloseFCCTicket.
                        // This condintion in order to avoid problem when create more than one FCC ticket on the same TTS ticket
                        if(isset($transfer_ticket_date['fcc_id']) AND ( ! in_array($last_service_id,array('5','9'))))
                        {
                            if ($input_fun['group_security'] == '49' ) 
                            {
                                
                                $input_var = array('item_id' => $item_id, 'fcc_id' =>  $transfer_ticket_date['fcc_id'], 'created_at' => time(),'service_id'=>'4' );
                                
                                $this->load->model('fcc/fcc_model');
                                $this->fcc_model->insert_transfer_ticket_date($input_var);
                                $this->integration->_check_fcc_close($input);
                            }

                            //call interrupt_fcc when ticket in IU and transsfared to any pool rather than SLS  or Closed in IU
                            else if(($input_fun['group_security'] != '20' && $input_fun['group_security'] != '49' ) OR ($input_fun['custom_field_3'] == "Closed"  ) )
                            {
                                $input['interrupt_flag'] = 1 ;
								$new_item_data['ClosedByTeamLead'] = '1';
                                $this->integration->_check_fcc_close($input);
                            }  
                        }
                    }

                    
                    /* ***** change from our side fayrouz************ */
                      $this->load->model('reports/reports_model');
                      $input = array('item_id' => $item_id);
                       $res = $this->reports_model->get_ticket_fcc_id($input);
                    
                        $fcc_id = $res->return_id;
                        
                   $input = array('item_id'         => $item_id, 'old_group'       => $old_ticket_data['group_security'], 'old_status'      => $old_ticket_data['custom_field_3'],
                    'custom_field_3'  => $input_fun['custom_field_3'], 'group_security'  => $input_fun['group_security'], 'custom_field_19' => $old_ticket_data['custom_field_19'], 'custom_field_18' => $ticket_problem,'fcc_id'=>$fcc_id);

               
                    if(isset($input_fun['service_id']))
                    {
                        $no_call_138 = '1';
                   //no action means already ticket archived
                    }
                  else 
                  {
					//die("eeee"); 
                    if (isset($input_fun['transfer_ticket_date_id'])){
                        $transfer_ticket_date_id = $input_fun['transfer_ticket_date_id'];
                    }
                    else {
						$this->load->model('fcc/fcc_model');
                        $transfer_ticket_date_id = $this->fcc_model->new_get_transfer_ticket_date_id($input['item_id']);
                        $input_fun['transfer_ticket_date_id'] = $transfer_ticket_date_id;
                    }
                    
                   
					//die("e5eee"); 
					$archive = $this->integration->_check_fcc_archive($transfer_ticket_date_id,$input);
                   }

               
                
                /** *********** end change***************** */
                
                /*****update flag of transfared ticket****/
                $new_customer_segment_name = "";
				if (!empty($input_fun['customer_segment'])) {
					$input_new_customer_segment = array('columns' =>array('customer_segment_name'), 'condition'=>array('active' => '1', 'customer_segment_id' => $input_fun['customer_segment']));
					$new_customer_segment_name = $this->ticket_model->get_customer_segment($input_new_customer_segment);
					if(isset($new_customer_segment_name) && isset($new_customer_segment_name[0]))
					{
						$new_customer_segment_name = $new_customer_segment_name[0]['customer_segment_name'];
					}
				}
				
                $input = array('item_id' => $item_id, 'old_group' => $old_ticket_data['group_security'], 'old_status' => $old_ticket_data['custom_field_3'],
                    'custom_field_19' => $old_ticket_data['custom_field_19'], 'custom_field_18' => $ticket_problem, 'custom_field_8' => $old_ticket_data['custom_field_8'],
                    'areacode' => $old_ticket_data['areacode'], 'custom_field_25' => $old_ticket_data['custom_field_25'], 'custom_field_42' => $old_ticket_data['custom_field_42'],
                    'custom_field_37' => $old_ticket_data['custom_field_37'], 'custom_field_50' => $old_ticket_data['custom_field_50'], 'custom_field_3' => $input_fun['custom_field_3'],
                    'group_security' => $input_fun['group_security'],'custom_field_28' => $input_fun['custom_field_28'], 'custom_field_54' => $input_fun['custom_field_54'],
					'custom_field_22' => $old_ticket_data['custom_field_22'], 
					'customer_segment' => $new_customer_segment_name, 
					'custom_field_2' => $input_fun['custom_field_2']
					);
                
                if ($input['old_group'] == '49' && (($input['group_security'] != $input['old_group']))) {
                    
                    $this->load->model('fcc/fcc_model');
                    $input_data['flag'] = '1';
                    $input_data['updated_at'] = time();
                    $update_transfared_tickets_arr['column'] = array('flag' => '1','updated_at' => time());
					if($input['custom_field_3'] == "Closed" || ($input['group_security'] =='20'))
					{
						$update_transfared_tickets_arr['column']['newArcFlag']='1';
					}
                    if(isset($input_fun['service_id']))
                    {
                        
                        $update_transfared_tickets_arr['column']['service_id']=$input_fun['service_id'];
                    }
                    if (isset($input_fun['transfer_ticket_date_id'])){
                        $transfer_ticket_date_id = $input_fun['transfer_ticket_date_id'];
                    }
                    else {
                        $transfer_ticket_date_id = $this->fcc_model->new_get_transfer_ticket_date_id($input['item_id']);
                    }
                    $items = $this->fcc_model->update_transfared_tickets($transfer_ticket_date_id, $update_transfared_tickets_arr);
					if($input['custom_field_3'] != "Closed" && $input['group_security'] != '20' && $no_call_138 != '1')
					{
						$interrupt_flag = 2; 
						//134 is new status on FCC after close 135
						$input_134 = array('item_id' => $input['item_id'], 'interruptFlag' => $interrupt_flag, 'ClosedByTeamLead' => '1');
						$this->load->module('fcc/fcc');
                		$this->fcc->close_fcc_ticket($input_134);
					}
                   
                }
                
                $fcc_result = $this->integration->_check_fcc_create_or_reopen($input);
             
                /****** end update flag***********/
                 
                if ($this->columns_updated['group_security'] == '1') {
                    if ($old_ticket_data['group_security'] == 20) {
                        $new_item_data['aims_IUgroup_update_count'] = $old_ticket_data['IU_count'] + 1;
                    } elseif ($old_ticket_data['group_security'] == 40) {
                        $new_item_data['aims_MVgroup_update_count'] = $old_ticket_data['MV_count'] + 1;
                    }
                }
                                   


                //get value if FCC change it
                if (!empty($fcc_result['group_security'])) {
                    $input_fun['group_security'] = $fcc_result['group_security'];
                    $input_fun['custom_field_7'] = time();
                }

                if (!empty($fcc_result['custom_field_3'])) {
                    $input_fun['custom_field_3'] = $fcc_result['custom_field_3'];
                }
                if (!empty($fcc_result['close_code_id'])) {
                    $input_fun['close_code_id'] = $fcc_result['close_code_id'];
                }
                if (!empty($fcc_result['custom_field_7'])) {
                    $input_fun['custom_field_7'] = $fcc_result['custom_field_7'];
                }
                foreach ($this->columns_updated as $key => $value) {
                    $new_item_data[$key] = $input_fun[$key];
                }
				
				//ftth sub status update
                if (!empty($input_fun['ftth_sub_status']) && $old_ticket_data['ftth_sub_status'] != $input_fun['ftth_sub_status']) {
                    $this->columns_updated['ftth_sub_status'] = 1;
					if($old_ticket_data['ftth_sub_status'])
					{
							$log_text = "FTTH sub status has changed from " . $old_ticket_data['ftth_sub_status'] . " to " . $input_fun['ftth_sub_status'];
					}
					else
					{
						$log_text = "FTTH sub status has changed to " . $input_fun['ftth_sub_status'];
					}
                    
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $update_date);
                    $this->core_log->add($input);
					$new_item_data['ftth_sub_status'] = $input_fun['ftth_sub_status'];
                }

                if (sizeof($new_item_data) > 0     ) {

                    $new_item_data['core_log_updated'] = $update_date;
                    $this->ticket_model->update_item($item_id, $new_item_data);

                    //set item sla
                    $this->tickets->set_sla_time($item_id, $old_ticket_data['custom_field_19'], $input_fun['group_security'], $input_fun['custom_field_3'], $old_ticket_data['custom_field_31']);
                }
               ///// check from ivr_configuaration (  platform, group_id, status , problem)
               $this->load->module("ivr");
                if(!$input_fun['custom_field_19'])
                 {
                    $input_fun['custom_field_19']= $old_ticket_data['custom_field_19'];
                 }
                 if(!$input_fun['custom_field_18'])
                 {
                    $input_fun['custom_field_18']= $old_ticket_data['custom_field_18'];
                 }
                $this->load->model('Ticket_model');
                if((!empty($input_fun['custom_field_18']) && $old_ticket_data['custom_field_18'] != $input_fun['custom_field_18']) OR
                (!empty($input_fun['custom_field_3']) && $old_ticket_data['custom_field_3'] != $input_fun['custom_field_3']) OR
                (!empty($input_fun['group_security']) && $old_ticket_data['group_security'] != $input_fun['group_security']))
                {
                    $ivr_config_data['columns']= array('id');
                    $ivr_config_data['condition'] = array('platform' => $input_fun['custom_field_19'],'group_id' => $input_fun['group_security'],
                    'status' => $input_fun['custom_field_3'],'problem' => $input_fun['custom_field_18'], 'active' => '1');
                    $call_ivr = $this->Ticket_model->check_ivr_config($ivr_config_data);
                    if($call_ivr)
                    {
                        $this->ivr->ivr_controller($item_id);
                    }
                    
                }
               // end of function  ivr
                $result_update['type'] = 'success';
                $result_update['detail'] = 'Ticket has been update successfully.';
                return $result_update;
            }
        }

        $result_update['type'] = 'failed';
        $result_update['fault_code'] = 0;
        $result_update['fault_string'] = 'Not valid data';
        $result_update['fault_actor'] = 'Something wrong';
        $result_update['detail'] = 'Invalid Data';
        return $result_update;
    }

    public function _update_ticket_ws($fields, $condition, $required_fields) {
        
        $fault_code = 1;
        foreach ($required_fields as $input_key => $input_value) {
            // Check required values
            if (empty($condition[$input_key]) OR $condition[$input_key] == '?') {
                $result_add['type'] = 'failed';
                $result_add['fault_code'] = $fault_code;
                $result_add['fault_string'] = 'Missed Input';
                $result_add['fault_actor'] = 'Missing ' . $input_value;
                $result_add['detail'] = 'Please enter ' . $input_value . ' to update ticket';
                return $result_add;
            }
            $fault_code ++;
        }
        if (empty($fields)) {
            $result_add['type'] = 'failed';
            $result_add['fault_code'] = $fault_code;
            $result_add['fault_string'] = 'Missed Input';
            $result_add['fault_actor'] = 'Missing Updated value';
            $result_add['detail'] = 'Please enter at least one value to update it';
            return $result_add;
        }
        $this->load->model('tickets/ticket_model');
        // Check ticket id exists or not
        $ticket_data['item_id'] = $condition['item_id'];
        $ticket_data['columns'] = array('group_security as old_group', 'custom_field_3 old_Status', 'aims_IUgroup_update_count as IU_count', 'aims_MVgroup_update_count as MV_count','custom_field_68','custom_field_19','user_security');
        $old_ticket_data = $this->ticket_model->get_ticket_data_by_id($ticket_data);
if($old_ticket_data['old_Status']=="Closed"){
    $result_add['type'] = 'failed';
    $result_add['fault_code'] = -12;
    $result_add['fault_string'] = 'No data';
    $result_add['fault_actor'] = 'ticket closed in TTS';
    $result_add['detail'] = 'Please enter  ticket   not closed to get data';
    return $result_add;
}

      
        if ($old_ticket_data == FALSE) {
            $result_add['type'] = 'failed';
            $result_add['fault_code'] = -8;
            $result_add['fault_string'] = 'No data';
            $result_add['fault_actor'] = 'Missing ticket ID';
            $result_add['detail'] = 'Please enter valid ticket ID to get data';
            return $result_add;
        }
        unset($condition['custom_field_48']);

        /**** new validation */
        
        if(isset($fields['group_security']))
        {
             $this->load->module('groups/groups');
                $group_name = $this->groups->get_group_name_by_id($fields['group_security']);
           
           if (! $this->groups->if_exist($group_name)){
                
            $result_add['type'] = 'failed';
            $result_add['fault_code'] = 9;
            $result_add['fault_string'] = 'Invalid data';
            $result_add['fault_actor'] = 'Invalid Group Value';
            $result_add['detail'] = 'Please enter valid Group to update';
            return $result_add;
            }
           
    }
        if(isset($fields['custom_field_3']))
        {
            $this->load->module('custom_fields');
           if(! $this->custom_fields->if_exist('3',$fields['custom_field_3'] )){
                
            $result_add['type'] = 'failed';
            $result_add['fault_code'] = 3;
            $result_add['fault_string'] = 'Invalid data';
            $result_add['fault_actor'] = 'Invalid Status Value';
            $result_add['detail'] = 'Please enter valid Status to update';
            return $result_add;
            }
           
    }
    if(isset($fields['custom_field_18']))
    {
        $this->load->module('problems');
        
        if($this->problems->if_exist($fields['custom_field_18'], $old_ticket_data['custom_field_19']) == false){
            
        $result_add['type'] = 'failed';
        $result_add['fault_code'] = 3;
        $result_add['fault_string'] = 'Invalid data';
        $result_add['fault_actor'] = 'Invalid Problem Value';
        $result_add['detail'] = 'Please enter valid Problem to update';
        return $result_add;
        }
       
}
if(isset($fields['source']))
{
    $input['condition'] = array('integration_source' => $fields['source']);
}
   else
 {
    $input['condition'] = array('integration_source' => "all");

 }
  $input['column'] = array('user_action','integration_source');
  $this->load->model('integrations/Source_integration_model');
  $source_integration_result=$this->Source_integration_model->select_user_action($input);

  if(empty($source_integration_result->user_action))
{
    $result_add['type'] = 'failed';
    $result_add['fault_code'] = 16;
    $result_add['fault_string'] = 'Invalid data';
    $result_add['fault_actor'] = 'Invalid Source Value';
    $result_add['detail'] = 'Please enter valid Source to update';
    return $result_add;
}
 /*** integration_sourece_data */

$user_action=$source_integration_result->user_action;
$source_integration=$source_integration_result->integration_source;
 /** end data */
        $comments = $fields['comment'];
       // $ivr_user = '20660';
        $this->load->module('logs/core_log');
        if (!empty($fields['comment'])) {
            // Insert into Core Log table

            $input = array('item_id' => $condition['item_id'], 'item_identifier' => 0,
                'security_id' => $user_action, 'log_text' => 'By '.$source_integration.' ' . $comments
            );
            $this->core_log->add($input);
        }
        unset($fields['comment']);
        $input_fun = $fields;
        $input_fun['item_id'] = $condition['item_id'];
        $input_fun['custom_field_68']=$old_ticket_data['custom_field_68'];
        /*** add ticcket manager */
        $input_fun['user_security']=$old_ticket_data['user_security'];
        /*** end change 18-7-2023 */
        
        
            $input_fun['auto_integration_id']=$user_action;

   
        $tickets = $this->_update_ticket($input_fun);
        // unset($fields['comment']);
        // if (!empty($fields)) {
        //     $tickets = $this->ticket_model->update_item($condition, $fields);
        // }
        if (!$tickets && empty($comments)) {
            $result_add['type'] = 'failed';
            $result_add['fault_code'] = -10;
            $result_add['fault_string'] = 'No change';
            $result_add['fault_actor'] = 'data not changed';
            $result_add['detail'] = 'Please update data as the data still with the same value';
            return $result_add;
        } else if ($tickets) {
            //group update
            if (!empty($fields['group_security']) && $fields['group_security'] != $old_ticket_data['old_group']) {
                $status = $old_ticket_data['old_Status'];
                if (!empty($fields['custom_field_3'])) {
                    
                    $status = $fields['custom_field_3'];
                }
                

                //transfer ticket
                $transfare_data = array('item_id' => $condition['item_id'], 'user_id' => $user_action, 'fromGroupId' => $old_ticket_data['old_group'],
                    'toGroupId' => $fields['group_security'], 'transfareDate' => time(), 'status' => $status);
                $this->load->module('group_transfers/group_transfers');
                //$this->group_transfers->add($transfare_data);
				

                //group log
               
               
            }
           
          
        }

        $result_add['type'] = 'success';
        $result_add['detail'] = 'The ticket has been updated successfully';
        return $result_add;
    }

}




