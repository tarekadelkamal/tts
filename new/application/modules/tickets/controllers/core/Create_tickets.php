<?php 

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Create_tickets extends MX_Controller {

    function __construct() {
        parent::__construct();

        $this->load->model('tickets/ticket_model');
    }
    
    function _add_ticket($input_fun) {
        if ($input_fun) {

            $required_fields = array(
                'Ticket Source' => 'custom_field_20', 'Platform' => 'custom_field_19', 'Account Number' => 'custom_field_22',
                'Area Code' => 'areacode', 'Product Phone' => 'custom_field_25', 'Problem' => 'custom_field_18',
                'Item Title' => 'item_title', 'Status' => 'custom_field_3', 'Creator' => 'creator_security', 'Supporter Group' => 'group_security',
                'Ticket Manager' => 'user_security', 'DSL Exchange' => 'custom_field_31', 'popID' => 'custom_field_8',
                'DSLAM' => 'custom_field_38', 'Frame' => 'custom_field_37', 'Card' => 'custom_field_39', 'Port' => 'custom_field_40',
                'CPE' => 'custom_field_13', 'Short Description' => 'custom_field_42'
            );

            $manager_groups_ids = "";
            $fault_code = 1;
            $create_date = time();

            /* popID custom_field_8 not required when create from interface */
            if (!empty($input_fun['fun_name']) && $input_fun['fun_name'] == 'create_ticket_view') {
                unset($required_fields['popID']);
            }

            /* no required parameters for special platforms start */
            if ($input_fun['custom_field_19'] == "Domain and Hosting" || $input_fun['custom_field_19'] == 'Wi-Fi') {
                unset($required_fields['Area Code']);
                unset($required_fields['DSL Exchange']);
                unset($required_fields['popID']);
                unset($required_fields['CPE']);
            }

            if ($input_fun['custom_field_19'] == "EVDO") {
                unset($required_fields['DSL Exchange']);
                unset($required_fields['popID']);
                unset($required_fields['CPE']);
            }
	    
	    //CR#24489 (FTTH CR)
            if ($input_fun['custom_field_19'] == "FTTH") {
                //parameters come from EMatrix system not required in FTTH
                unset($required_fields['DSL Exchange']);
                unset($required_fields['popID']);
                unset($required_fields['DSLAM']);
                unset($required_fields['Card']);
                unset($required_fields['Port']);
                unset($required_fields['Frame']);
            }
	    
            /* no required parameters for special platforms end */
            
            /*required parameer for NOC group*/
			if ($input_fun['group_security'] == "4") {
                $required_fields['NOC Category']= 'custom_field_66';
            }
			
			if($input_fun['custom_field_8'] == '0' OR $input_fun['custom_field_8'] == 'NULL' OR $input_fun['custom_field_8'] == '')
                {
                 
                    //get pop Name
                    $this->load->module('pops/pops');
                    $input = array('columns' => 'POPId', 'conditions' => array('POPName' => $input_fun['custom_field_31']));
                    $pop_res = $this->pops->_get_pop_info($input);
                    //$this->columns_updated['custom_field_8'] = 1;
                    $input_fun['custom_field_8'] = $pop_res['POPId'];
                   
                }
		
			
            foreach ($required_fields as $required_field_key => $required_field) {
                // Check required values
                if (array_key_exists($required_field, $input_fun)) {
                    if ($input_fun[$required_field] == '' OR $input_fun[$required_field] == '?') {
                        $result_add['type'] = 'failed';
                        $result_add['fault_code'] = $fault_code;
                        $result_add['fault_string'] = 'Missed Input';
                        $result_add['fault_actor'] = 'Missing ' . $required_field_key;
                        $result_add['detail'] = 'Please enter ' . $required_field_key . ' to add new Ticket';
                        return $result_add;
                    }

                    if ($required_field == 'custom_field_22') {
                        if ($return_id = $this->ticket_model->check_opened_tickets($input_fun[$required_field], $input_fun['custom_field_19'])) {
                            if (isset($input['fun_name']) && $input['fun_name'] == 'bulk_create') {
                                $columns = array('group_security');
                                $condition = array('item_id' => $return_id);
                                $ticket_supporter_group = $this->ticket_model->get_ticket_data($columns, $condition);
                                $groups = array('IU Maintenance' => '20', 'CC-Follow up' => '49', 'CC-Service Activation' => '403', 'CC-Xceed Technical' => '405',
                                    'CC-XceedBasic' => '401', 'I Care' => '34', 'Prime Care' => '411', 'Business Technical Support' => '33');
                                if (is_numeric($input_fun['group_security'])) {
                                    $group_security_id = $input_fun['group_security'];
                                } else {
                                    $this->load->module('groups');
                                    $group_security_id = $this->groups->if_exist($input_fun['group_security']);
                                }

                                if (in_array($ticket_supporter_group[0]['group_security'], $groups) && $ticket_supporter_group[0]['custom_field_3'] != 'Closed' && $group_security_id == '426') {
                                    $this->load->module('tickets/core/update_tickets');
                                    $input = array('item_id' => $return_id, 'group_security' => $group_security_id, 'custom_field_3' => 'Open', 'comment' => $input_fun['comment']);
                                    $res = $this->update_tickets->_update_ticket($input);
                                    if ($res['type'] == 'success') {
                                        $result_update['type'] = 'success';
                                        $result_update['detail'] = 'Ticket has been Transfer to  (Pro-Active Project) with status (Open) ticket#' . $return_id . ".";
                                        return $result_update;
                                    }
                                }
                            }
                            $result_add['type'] = 'failed';
                            $result_add['fault_code'] = $fault_code;
                            $result_add['fault_string'] = 'Existing data';
                            $result_add['fault_actor'] = 'Existing data for this account number';
                            $result_add['detail'] = 'There is ticket already opened with ID <a href="' . base_url('index.php/tickets/edit_ticket?ticket_id=' . $return_id) . '" target="_blank">' . $return_id . '</a>';
                            return $result_add;
                        }
                    }

                    if ($required_field === 'custom_field_13') {
                        $this->load->module('custom_fields');
                        $cpe_id = $this->custom_fields->if_exist('13', $input_fun[$required_field]);
                        if (empty($cpe_id)) {
                            $result_add['type'] = 'failed';
                            $result_add['fault_code'] = $fault_code;
                            $result_add['fault_string'] = 'Not valid data';
                            $result_add['fault_actor'] = 'CPE is not exist';
                            $result_add['detail'] = 'CPE Not Valid';
                            return $result_add;
                        }
                    }

                    if ($required_field === 'creator_security') {
                        $this->load->module('users');
                        $input = array('columns' => '*', 'condition' => array('user_id' => $input_fun[$required_field]));
                        $user_res = $this->users->get_user($input);
                        if (empty($user_res[0]->user_id)) {
                            $result_add['type'] = 'failed';
                            $result_add['fault_code'] = $fault_code;
                            $result_add['fault_string'] = 'Not valid data';
                            $result_add['fault_actor'] = 'Creator is not exist';
                            $result_add['detail'] = 'Invalid Creator';
                            return $result_add;
                        }
                    }

                    if ($required_field === 'user_security') {
                        $this->load->module('users');
                        $input = array('columns' => '*', 'condition' => array('user_id' => $input_fun[$required_field]));
                        $user_res = $this->users->get_user($input);
                        $manager_groups_ids = $this->users->get_user_group($input_fun[$required_field]);
                        if (empty($user_res[0]->user_id)) {
                            $result_add['type'] = 'failed';
                            $result_add['fault_code'] = $fault_code;
                            $result_add['fault_string'] = 'Not valid data';
                            $result_add['fault_actor'] = 'Ticket Manager is not exist';
                            $result_add['detail'] = 'Invalid Ticket Manager';
                            return $result_add;
                        }
                    }

                    if ($required_field === 'group_security') {
                        $this->load->module('groups');
                        $group_name = $this->groups->get_group_name_by_id($input_fun[$required_field]);
                        if (empty($group_name)) {
                            $result_add['type'] = 'failed';
                            $result_add['fault_code'] = $fault_code;
                            $result_add['fault_string'] = 'Not valid data';
                            $result_add['fault_actor'] = 'Supporter Group is not exist';
                            $result_add['detail'] = 'Invalid Supporter Group';
                            return $result_add;
                        }
                    }

                    if ($required_field === 'custom_field_18') {
                        $this->load->module('problems');
                        $problems = $this->problems->if_exist($input_fun[$required_field], $input_fun['custom_field_19']);
                        if (empty($problems)) {
                            $result_add['type'] = 'failed';
                            $result_add['fault_code'] = $fault_code;
                            $result_add['fault_string'] = 'Not valid data';
                            $result_add['fault_actor'] = 'Problem is not exist';
                            $result_add['detail'] = 'Invalid Problem OR Problem not Exist in mentioned Platform';
                            return $result_add;
                        }
                    }

                    if ($required_field === 'custom_field_3') {
                        $this->load->module('custom_fields');
                        $status_id = $this->custom_fields->if_exist('3', $input_fun[$required_field]);
                        if (empty($status_id)) {
                            $result_add['type'] = 'failed';
                            $result_add['fault_code'] = $fault_code;
                            $result_add['fault_string'] = 'Not valid data';
                            $result_add['fault_actor'] = 'Status is not exist';
                            $result_add['detail'] = 'Invalid Status';
                            return $result_add;
                        }
                    }
                } else {
                    $result_add['type'] = 'failed';
                    $result_add['fault_code'] = $fault_code + 1;
                    $result_add['fault_string'] = 'Not exist';
                    $result_add['fault_actor'] = ' Not exist';
                    $result_add['detail'] = 'please add value for ' . $required_field_key;
                    return $result_add;
                }

                $fault_code++;
            }


            // check if ticket manager (user_security) belong to ticket group
            if (!in_array($input_fun['group_security'], $manager_groups_ids)) {
                $result_add['type'] = 'failed';
                $result_add['fault_code'] = $fault_code + 1;
                $result_add['fault_string'] = 'Not valid data';
                $result_add['fault_actor'] = 'Ticket manager not exist in Supporter Group';
                $result_add['detail'] = 'Ticket manager must be in Supporter Group';
                return $result_add;
            }

            $user_groups_id = $this->users->get_user_group($this->session->access_user_id);
            //just Maintenance Visits can add and edit scheduled date
            if (!in_array(40, $user_groups_id)) {
                unset($input_fun['custom_field_64']);
            } else {
                $scheduled_date = $input_fun['custom_field_64'];
                $input_fun['custom_field_64'] = strtotime($scheduled_date);
            }
            //need follow up date
//            if (!empty($input_fun['custom_field_35'])) {
//                $input_fun['custom_field_35'] = strtotime($input_fun['custom_field_35']);
//            }
            //change char_set and database collection to latin1
            $this->db->char_set = 'latin1';
            $this->db->dbcollat = 'latin1_swedish_ci';
            $this->db->close();
            $this->db->initialize();

            //insert into aims_items
            $input_fun['create_date'] = $create_date;
            $input_fun['core_log_updated'] = $create_date;
            //form type => (1)
            $input_fun['item_type_id'] = '1';
            /**** insert ***/
            $input_fun['custom_field_7']=$create_date;

            $comment = $input_fun['comment'];
            unset($input_fun['comment']);
			//unset fcc_id field to not insert in aims items its value come from aims_services_items table
			unset($input_fun['custom_field_67']);
            unset($input_fun['csrf_test_name']);
            //remove function name from fun_input
            unset($input_fun['fun_name']);
			unset($input_fun['custom_field_80']);
			
            $this->load->model('ticket_model');
            $item_id = $this->ticket_model->add($input_fun);
			 
            if ($item_id) {
                //insert into core_log
                $this->load->module('logs/core_log');
                $group_security_name = $this->groups->get_group_name_by_id($input_fun['group_security']);
                $input = array('item_id' => $item_id, 'item_identifier' => 3, 'support_group' => $group_security_name, 'security_id' => $input_fun['creator_security'], 'create_date' => $create_date);
                $this->core_log->add($input);
                $input = array('item_id' => $item_id, 'item_identifier' => 1, 'status_text' => $input_fun['custom_field_3'], 'security_id' => $input_fun['creator_security'], 'create_date' => $create_date);
                $this->core_log->add($input);
                $input = array('columns' => '*', 'condition' => array('user_id' => $input_fun['user_security']));
                $user_res = $this->users->get_user($input);
                $input = array('item_id' => $item_id, 'item_identifier' => 4, 'supporter_text' => $user_res[0]->user_name, 'security_id' => $input_fun['creator_security'], 'create_date' => $create_date);
                $this->core_log->add($input);

                //ticket title log
                $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => "Ticket Title is ".$input_fun['item_title'], 'security_id' => $input_fun['creator_security'], 'create_date' => $create_date);
                $this->core_log->add($input);

                if (!empty($comment)) {
                    $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => $comment, 'security_id' => $input_fun['creator_security'], 'create_date' => $create_date);
                    $this->core_log->add($input);
                }
                if (!empty($input_fun['custom_field_64'])) {
                    $input = array('item_id' => $item_id, 'item_identifier' => 0, 'log_text' => "Scheduled Date: " . $scheduled_date, 'security_id' => $input_fun['creator_security'], 'create_date' => $create_date);
                    $this->core_log->add($input);
                }
                //SLA log
                if (!empty($input_fun['custom_field_62'])) {
                    $log_text = "IU SLA is " . $input_fun['custom_field_62'] . " Days";
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $create_date);
                    $this->core_log->add($input);
                }
                //CPE log
                if (!empty($input_fun['custom_field_13'])) {
                    $log_text = "New CPE: " . $input_fun['custom_field_13'] . ", Version: " . $input_fun['custom_field_30'];
                    $input = array('item_id' => $item_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => $create_date);
                    $this->core_log->add($input);
                }

                //insert into aims_item_group_transfare
                // log transfer ticket actions CR#29808
                $creator_group_id = $this->groups->if_exist($input_fun['creator_group']);
                $input = array('item_id' => $item_id, 'transfareDate' => $input_fun['create_date'], 'status' => $input_fun['custom_field_3'],
                    'user_id' => $input_fun['creator_security'], 'fromGroupId' => $creator_group_id, 'toGroupId' => $input_fun['group_security'],'creator_group'=>$creator_group_id,'type'=>'add');
                $this->load->module('group_transfers/group_transfers');
                $this->group_transfers->add($input);

                $this->load->module('tickets/tickets');
                $this->load->module('tickets/core/integration');
				$new_customer_segment_name = "";
				if (!empty($input_fun['customer_segment'])) {
					$input_new_customer_segment = array('columns' =>array('customer_segment_name'), 'condition'=>array('active' => '1', 'customer_segment_id' => $input_fun['customer_segment']));
					$new_customer_segment_name = $this->ticket_model->get_customer_segment($input_new_customer_segment);
					if(isset($new_customer_segment_name) && isset($new_customer_segment_name[0]))
					{
						$new_customer_segment_name = $new_customer_segment_name[0]['customer_segment_name'];
					}
				}
                $input = array('item_id' => $item_id, 'old_group' => '', 'old_status' => '',
                    'custom_field_19' => $input_fun['custom_field_19'], 'custom_field_18' => $input_fun['custom_field_18'], 'custom_field_8' => $input_fun['custom_field_8'],
                    'areacode' => $input_fun['areacode'], 'custom_field_25' => $input_fun['custom_field_25'], 'custom_field_42' => $input_fun['custom_field_42'],
                    'custom_field_37' => $input_fun['custom_field_37'], 'custom_field_50' => $input_fun['custom_field_50'], 'group_security' => $input_fun['group_security'],
                    'custom_field_3' => $input_fun['custom_field_3'], 'custom_field_54' => $input_fun['custom_field_54'],'custom_field_28' => $input_fun['custom_field_28'],
					'custom_field_22' => $input_fun['custom_field_22'], 
					'customer_segment' => $new_customer_segment_name, 
					'custom_field_2' => $input_fun['custom_field_2']
					);
                $res = $this->integration->_check_fcc_create_or_reopen($input);
                if (!empty($res)) {
                    $this->ticket_model->update_item($item_id, $res);
                }
                $this->tickets->set_sla_time($item_id, $input_fun['custom_field_19'], $input_fun['group_security'], $input_fun['custom_field_3'], $input_fun['custom_field_31']);

                //upload attached file
                if (!empty($_FILES['users_file']['name'])) 
                {
                      $this->load->module('tickets/attach_file');
                      $this->attach_file->upload($item_id);
                }

                $result_add['type'] = 'success';
                $result_add['detail'] = 'Ticket has been Create successfully with No# ' . $item_id;
                $result_add['item_id'] = $item_id;
                return $result_add;
            } else {
			
                $result_add['type'] = 'failed';
                $result_add['fault_code'] = $fault_code + 1;
                $result_add['fault_string'] = 'Not valid data';
                $result_add['fault_actor'] = 'Something wrong';
                $result_add['detail'] = 'Invalid Data';
                return $result_add;
            }
        } else {
		
            $result_add['type'] = 'failed';
            $result_add['fault_code'] = 0;
            $result_add['fault_string'] = 'Not valid data';
            $result_add['fault_actor'] = 'Something wrong';
            $result_add['detail'] = 'Invalid Data';
            return $result_add;
        }
    }
    

}
