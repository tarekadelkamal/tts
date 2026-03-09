<?php



 

defined('BASEPATH') or exit('No direct script access allowed');

class Tickets extends MY_Controller
{

    public function __construct()
    {

        parent::__construct();
        $this->lang->load('tickets/tickets');
        $this->load->model('ticket_model');
        $this->load->library('form_validation');
        $this->config->load('tickets/config');
        $this->load->module('files');
        $this->load->library('user_agent');
        $this->load->module('groups/groups');
    }

    public function get_iptv_url()
    {
        $account = $this->input->get('account');

        $this->load->module('integrations/Provisioning_ws');
        $iptv_data_result = $this->provisioning_ws->get_iptv_data($account);

        if ($iptv_data_result) {
            exit(json_encode($iptv_data_result));
        } else {
            $error = 'error';
            exit(json_encode($error));
        }
    }

    public function get_iptv_bes($account_number)
    {

        $this->load->module('integrations/Provisioning_ws');
        return $iptv_data_result = $this->provisioning_ws->get_iptv_data($account_number);
    }

    public function getFTTHaddress()
    {
        $all_data = array();
        $account_nu = $this->input->get('account_nu');
        $this->load->module('integrations/Order_ws');
        $FTTHaddress = $this->order_ws->get_ftth_address($account_nu);
        $this->load->module('integrations/Ematrix_ws');
        $ftth_ontsn = array('ont' => $this->ematrix_ws->get_ftth_ontsn($account_nu));

        if (empty($FTTHaddress)) {
            array_push($ftth_ontsn, $FTTHaddress);
            if (isset($ftth_ontsn)) {
                exit(json_encode($ftth_ontsn));
            }
        } else {
            array_push($FTTHaddress, $ftth_ontsn);
            if (isset($FTTHaddress)) {
                exit(json_encode($FTTHaddress));
            }
        }
    }

    public function bulk_update_ticket()
    {
        
        $item_ids = $this->input->post('action');
        $this->load->module('users/users');
        $input = array('columns' => '*', 'condition' => array('user_id' => $this->session->access_user_id));
        $user_info = $this->users->get_user($input);

        //group info
        $this->load->module('groups/groups');
        $user_groups = $this->groups->get_user_group_ids($this->session->access_user_id);
        $report_id = htmlspecialchars(trim($this->input->post('hidden_report_id')));

    if (in_array($report_id, array( '2', '3', '5', '6', '7', '8', '9', '13', '21')) or !$report_id or array_intersect($user_groups, array( '40', '426', '433', '416'))) {
            $this->session->set_flashdata('message', 'You are not allawed to take this action.');
            redirect($this->config->item('tts_url') . 'new/index.php/quick_launch', 'refresh');
        }
        if ($_POST['sms_button'] == 'Send Bulk SMS') {
            $this->load->module('sms');
            $this->sms->send_bulk_sms_form();
        } else {
            if (sizeof($item_ids) > 0) {
                $post_group_security = $this->input->post('group_security');
                $post_status = $this->input->post('custom_field_3');
                $post_user_security = $this->input->post('user_security');
                $post_comment = $this->input->post('comment');
                $post_noc_category = $this->input->post('noc_category');
                $post_close_code = $this->input->post('close_code_id');
                if (!empty($post_group_security) and !empty($post_status)) {
                    $this->load->module('tickets/core/update_tickets');
                    foreach ($item_ids as $item_id) {
                        $input = array('item_id' => $item_id, 'group_security' => $post_group_security,
                            'custom_field_3' => $post_status, 'user_security' => $post_user_security,
                            'comment' => $post_comment, 'custom_field_66' => $post_noc_category, 'close_code_id' => $post_close_code);
                        $this->update_tickets->_update_ticket($input);
                    }
                    $this->session->set_flashdata('message', lang('tickets:the_tickets_has_been_updated'));
                    $referred_from = $this->session->userdata('referred_from');
                    redirect($referred_from, 'refresh');
                    //redirect($_SERVER['HTTP_REFERER']);
                    //redirect('reports/get_report_search_form/' . $report_id);
                } else if (!empty($post_noc_category)) {
                    $this->load->module('tickets/core/update_tickets');
                    foreach ($item_ids as $item_id) {
                        $input = array('item_id' => $item_id, 'custom_field_66' => $post_noc_category);
                        $this->update_tickets->_update_ticket($input);
                    }
                    $this->session->set_flashdata('message', lang('tickets:the_tickets_has_been_updated'));
                    $referred_from = $this->session->userdata('referred_from');
                    redirect($referred_from, 'refresh');
                } else {
                    $this->session->set_flashdata('warning', lang('tickets:please_select_group_and_status'));
                    $referred_from = $this->session->userdata('referred_from');
                    redirect($referred_from, 'refresh');
                    //redirect($_SERVER['HTTP_REFERER']);
                    //redirect('reports/get_report_search_form/' . $report_id);
                }
            }
            $this->session->set_flashdata('warning', lang('tickets:please_select_ticket_to_update'));
            $referred_from = $this->session->userdata('referred_from');
            redirect($referred_from, 'refresh');
            //redirect($_SERVER['HTTP_REFERER']);
            //redirect('reports/get_report_search_form/' . $report_id);
        }
    }

    public function update_items($item_id, $data)
    {
        $data['core_log_updated'] = time();
        $this->ticket_model->update_item($item_id, $data);
    }

    public function set_sla_time($item_id, $platform, $group, $status, $exchange)
    {
        if ($group == '20') {
            $res = $this->ticket_model->get_pop_sla($exchange);

            if ($res) {
                $sla = $res;
                $sla_date = time() + ($sla * 24 * 60 * 60);
                $sla_data['sla_date'] = $sla_date;
                $this->ticket_model->update_item($item_id, $sla_data);
            } else {
                $sla_data['sla_date'] = '0';
                $this->ticket_model->update_item($item_id, $sla_data);
            }
        } else {
            $data = array('platform' => $platform, 'status' => $status, 'group' => $group);
            //select SLA rule
            $res = $this->ticket_model->get_group_sla($data);
            if ($res) {

                $sla = $res;
                //update sla date
                $sla_data['sla_date'] = time() + ($sla * 60);
                $this->ticket_model->update_item($item_id, $sla_data);
            } else {
                $sla_data['sla_date'] = '0';
                $this->ticket_model->update_item($item_id, $sla_data);
            }
        }
    }

    //get ticket logs
    public function get_ticket_logs($item_id)
    {
        $this->data['group_filter'] = "";

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $item_id = $this->input->post('item_id');
            $this->data['group_filter'] = $this->input->post('drpGroup');
        }

        $res = $this->ticket_model->get_ticket_logs($item_id);
        $this->data['ticket_logs'] = $res;
        $this->data['item_id'] = $item_id;
        $this->load->view('tickets/ticket_logs', $this->data);
    }

    public function _get_ticket_data($columns, $condition, $limit = '1')
    {
        $res = $this->ticket_model->get_ticket_data($columns, $condition, $limit);
        return $res;
    }
    public function _get_ticket_data_by_id($data)
    {
        $res = $this->ticket_model->get_ticket_data_by_id($data);
        return $res;
    }

    public function check_opened_tickets($customer_no, $platform = "")
    {
        if (empty($customer_no)) {
            return false;
        }
        $item_id = $this->ticket_model->check_opened_tickets($customer_no, $platform);
        if ($item_id != '') {
            return $item_id;
        }
        return false;
    }

    public function close_fcc_ticket()
    {
        $close_ticket = $this->input->post('close_ticket');
        $item_id = $this->input->post('item_id');
        $this->load->helper('form');
        if (isset($close_ticket) && !empty($item_id)) {
            $input['columns'] = "item_id";
            $input['item_id'] = $item_id;
            $res = $this->ticket_model->get_ticket_data_by_id($input);
            if (!empty($res)) {
                $input = array('item_id' => $item_id, '0');
                $this->load->module('fcc/fcc');
                $this->fcc->close_fcc_ticket($input);
                $this->data['item_id'] = $item_id;
            } else {
                $this->data['error_message'] = lang('tickets:ticket_number_not_exist');
            }
        }

        $this->data['main_content'] = 'tickets/close_fcc_ticket';
        $this->data['title'] = 'Close Ticket At FCC';
        $this->load->view('layouts/default', $this->data);
    }

    /**
     * Create TTS ticket
     * create ticket
     */
    public function create_ticket()
    {

        $submit_button = $this->input->post('add_ticket');
        if (!empty($submit_button)) {
            unset($_POST['add_ticket']);
            $this->add_ticket();
        } else {

            //check if platform set
            $default_platform = $this->input->post('custom_field_19');
            $default_group = $this->input->post('group_security');
            if (empty($default_platform)) {
                //default platform
                $default_platform = 'ADSL';
            }

            //platforms
            $this->load->module('platforms/platforms');
            $platforms = $this->platforms->get_platform();
            $input = array('condition' => array('platform' => $default_platform));
            $platform_info = $this->platforms->_get_platform_by_name($input);

            if (!empty($platform_info)) {
                $platform_id = $platform_info->id;

                //users info
                $this->load->module('users/users');
                $input = array('columns' => '*', 'condition' => array('user_id' => $this->session->access_user_id));
                $user_info = $this->users->get_user($input);

                //group info
                $this->load->module('groups/groups');
                $user_groups = $this->groups->get_user_group_ids($this->session->access_user_id);

                $my_groups = $this->groups->get_user_group_names($user_groups);
                $supporters = $this->groups->_get_group_supporters($user_groups[1]);
                $group_status_res = $this->groups->get_group_transfer_statuses($user_groups, $user_groups[1], $default_platform);
                $group_status = array();
                if (!empty($group_status_res['transfer_statuses'])) {
                    $group_status = $group_status_res['transfer_statuses'];
                }

                if (empty($default_group)) {
                    //default group
                    $default_group = $user_groups[1];
                }

                //custom fields
                $this->load->module('custom_fields/custom_fields');
                $input = array('cfp.platform_id' => $platform_id, 'cfp.group_id' => $default_group);
                $custom_fields = $this->custom_fields->get_custom_fields($input);

                //problems
                $this->load->model('workflows/group_statuses_model');
                $problems_res = $this->group_statuses_model->get_problems($default_group, $default_platform);
                if ($problems_res != false) {
                    $problems_res = json_decode($problems_res->problem);
                    if ($problems_res->$default_group) {
                        $problems = (array) $problems_res->$default_group;
                    } else {
                        // Get all problems for this platform
                        $this->load->module('problems/problems');
                        $problems = $this->problems->_get_platform_problems($default_platform);
                    }
                } else {
                    // Get all problems for this platform
                    $this->load->module('problems/problems');
                    $problems = $this->problems->_get_platform_problems($default_platform);
                }

                //tansfer groups
                $transfer_groups = array();
                if (!empty($group_status_res['transfer_groups'])) {
                    $transfer_groups = $this->groups->get_all_groups($group_status_res['transfer_groups']);
                }
                $input_customer_segments = array('columns' => array('customer_segment_id', 'customer_segment_name'), 'condition' => array('active' => '1'));
                $customer_segments = $this->ticket_model->get_customer_segment($input_customer_segments);
                $this->data['get_group_statuses_url'] = base_url() . "/index.php/tickets/ajax_get_group_statuses";
                $this->data['get_group_supporters_url'] = base_url() . "/index.php/tickets/ajax_get_group_supporters";
                $this->data['get_closing_reasons_url'] = base_url() . "/index.php/tickets/ajax_get_closing_reasons";
                $this->data['get_closing_reasons_url'] = base_url() . "/index.php/tickets/ajax_get_closing_reasons";
                $this->data['ajax_problem_url'] = site_url('workflows/ajax/Group_statuses/ajax_get_problems');
                $this->data['default_platform'] = $default_platform;
                $this->data['platform_id'] = $platform_id;
                $this->data['group_statuses'] = $group_status;
                $this->data['supporters'] = $supporters;
                $this->data['user_info'] = $user_info[0];
                $this->data['default_group'] = $user_groups[1];
                $this->data['user_groups'] = $user_groups;
                $this->data['my_groups'] = $my_groups;
                $this->data['groups'] = $transfer_groups;
                $this->data['platforms'] = $platforms;
                $this->data['problems'] = $problems;
                $this->data['custom_fields'] = $custom_fields;
                $this->data['customer_segments'] = $customer_segments;
            }
            $this->data['error_message'] = $_POST['error_message'];
            unset($_POST);
            $this->data['js'] = array('bower_components/datepicker/jquery.datetimepicker.js', 'tickets/js/custom_fields.js', 'workflows/js/group_statuses/get_problems.js');
            $this->data['css'] = array('bower_components/datepicker/jquery.datetimepicker.css');
            $this->data['main_content'] = 'tickets/custom_fields';
            $this->data['title'] = 'Create Item - Trouble ticketing System';
            $this->load->view('layouts/create_update', $this->data);
        }
    }

    /**
     * edit TTS ticket
     * edit ticket
     */
    public function edit_ticket()
    {

        $ticket_id = $this->input->get('ticket_id');
        //check if ticket_id set
        $ticket_id = (!empty($ticket_id)) ? $ticket_id : $this->input->post('ticket_id');

        if (empty($ticket_id) or !is_numeric($ticket_id)) {
            return false;
        }

        //change database charset
        $this->db->char_set = 'latin1';
        $this->db->dbcollat = 'latin1_swedish_ci';
        $this->db->close();
        $this->db->initialize();

        //get ticket data
        // $columns = array('*');
        //$condition = array('item_id' => $ticket_id);
        $data_ticket['columns'] = '*';
        $data_ticket['item_id'] = $ticket_id;
        $ticket_data = $this->ticket_model->get_ticket_data_by_id($data_ticket);
        // $ticket_data = $ticket_data[0];
        if (empty($ticket_data)) {
            echo "Not found ticket#<strong style='color:red'>" . $ticket_id . "<strong>";
            return false;
        }

        $ticket_platform = $ticket_data['custom_field_19'];
        $ticket_group_id = $ticket_data['group_security'];
        $manager_user_id = $ticket_data['user_security'];
        $creator_user_id = $ticket_data['creator_security'];
        
        $ftth_sub_status= $this->ticket_model->getTicketFtthSubStatusByValue($ticket_data['ftth_sub_status']);
        // FCC ticket ID
        $this->load->model('reports/reports_model');
        $input = array('item_id' => $ticket_id);
        $res = $this->reports_model->get_ticket_fcc_id($input);
        $ticket_data['fcc_id'] = $res->return_id;

        //platforms
        $this->load->module('platforms/platforms');
        //$platforms = $this->platforms->get_platform();
        $input = array('condition' => array('platform' => $ticket_platform));
        $platform_info = $this->platforms->_get_platform_by_name($input);
        $platform_id = $platform_info->id;

        //custom fields
        $this->load->module('custom_fields/custom_fields');
        $input = array('cfp.platform_id' => $platform_id, 'cfp.group_id' => $ticket_group_id);
        $custom_fields = $this->custom_fields->get_custom_fields($input);

        //users info
        $this->load->module('users/users');
        $input = array('columns' => '*', 'condition' => array('user_id' => $creator_user_id));
        $ticket_creator_user_info = $this->users->get_user($input);
        $input = array('columns' => '*', 'condition' => array('user_id' => $manager_user_id));
        $ticket_manager_user_info = $this->users->get_user($input);

        
      $user_login_id=$this->session->access_user_id;
     $conditions=array('user_id'=>$user_login_id,'access_user_type_id'=>'2','active'=>'1');
     $modify=$this->ticket_model->check_access_user($conditions);
/****access mobile16-8-23-fayrooooouz***********************/
     $user_conditions=array('user_id'=>$user_login_id,'access_user_type_id'=>'1','active'=>'1');
     $mobile_user_access=$this->ticket_model->check_access_user($user_conditions);
    


/**end**/
        //group info
        $this->load->module('groups/groups');
        $user_groups = $this->groups->get_user_group_ids($this->session->access_user_id);
        $my_groups = $this->groups->get_user_group_names($user_groups);
        $supporters = $this->groups->_get_group_supporters($ticket_group_id);
        $current_group = $this->groups->get_groups_by_id($ticket_group_id);
        $group_status_res = $this->groups->get_group_transfer_statuses($user_groups, $ticket_group_id, $ticket_platform);
        $group_status = array();
        if (!empty($group_status_res['transfer_statuses'])) {
            $group_status = $group_status_res['transfer_statuses'];
        }

        if (!in_array($ticket_data['custom_field_3'], $group_status)) {
            $group_status[] = $ticket_data['custom_field_3'];
        }

        $this->load->model('workflows/group_statuses_model');
        $problems_res = $this->group_statuses_model->get_problems($ticket_group_id, $ticket_platform);
        $restrict_grops = $this->group_statuses_model->get_restricted_groups($ticket_group_id, $ticket_platform)->restricted_groups;
        $restrict_grop = (Array) json_decode($restrict_grops);
        $tkt_group_restricted = $this->group_statuses_model->is_restricted_groups($ticket_group_id, $ticket_platform);
        if ($tkt_group_restricted == true) {
            $this->load->module('groups/Groups');
            $user_id = $this->session->access_user_id;
            $group_id = $this->groups->get_user_group_ids($user_id);
            $result = array_intersect($group_id, $restrict_grop);
            if (empty($result)) {

                $this->data['restricted_groups'] = 'YES';
            }
        }

        $problems_res = $this->group_statuses_model->get_problems($ticket_group_id, $ticket_platform);
        if ($problems_res != false) {
            $problems_res = json_decode($problems_res->problem);
            if ($problems_res->$ticket_group_id) {
                $problems = (array) $problems_res->$ticket_group_id;
            } else {
                // Get all problems for this platform
                $this->load->module('problems/problems');
                $problems = $this->problems->_get_platform_problems($ticket_platform);
            }
        } else {
            // Get all problems for this platform
            $this->load->module('problems/problems');
            $problems = $this->problems->_get_platform_problems($ticket_platform);
        }

        $ticket_data['custom_field_62'] = ($ticket_data['custom_field_62'] == 0) ? "" : $ticket_data['custom_field_62'];

        //IU SLA
        if ($ticket_group_id == '20') {
            $pop_sla = $ticket_data['custom_field_62'];
        } else {
            $pop_sla = $this->ticket_model->get_pop_sla($ticket_data['custom_field_31']);
        }

        //tansfer groups
        $transfer_groups = array();
        if (!empty($group_status_res['transfer_groups'])) {
            $transfer_groups = $this->groups->get_all_groups($group_status_res['transfer_groups']);
        }
        //if ticket group not exist in ticket
        $find_group = false;
        foreach ($transfer_groups as $trans_group) {
            if ($ticket_data['group_security'] == $trans_group->group_id) {
                $find_group = true;
                break;
            }
        }
        if (!$find_group) {
            $group_obj = new stdClass();
            $group_obj->group_id = $ticket_data['group_security'];
            $group_obj->group_name = $this->groups->get_group_name_by_id($ticket_data['group_security']);
            $transfer_groups[] = $group_obj;
        }
//        if (!in_array($ticket_data['group_security'], $user_groups)) {
        //            $new_transfer_groups[$ticket_data['group_security']] = $transfer_groups[$ticket_data['group_security']];
        //            foreach ($user_groups as $group) {
        //                $new_transfer_groups[$group] = $transfer_groups[$group];
        //            }
        //            //repleace all groups with limition ones
        //            $transfer_groups = $new_transfer_groups;
        //        }
        $input_close_code = array('columns' => array('close_code_id', 'close_code_name'));
        $close_codes = $this->ticket_model->get_fcc_close_code($input_close_code);
        $input_customer_segments = array('columns' => array('customer_segment_id', 'customer_segment_name'), 'condition' => array('active' => '1'));
        $customer_segments = $this->ticket_model->get_customer_segment($input_customer_segments);
       // $view_2ndmobile_closetkt = array('4849', '6020', '3354', '39026', '30210', '24472', '2169', '16759', '19735', '13076', '13633', '26130', '27483', '16936', '50171', '42710', '30208', '19750', '21429', '6575', '13903', '5407', '32597', '44227', '25946', '24983', '5062', '19667', '9273', '3867', '30078', '47483', '3464', '19746', '26455', '3688', '29712', '36283', '10153', '33052', '1629', '7752', '14661', '1260', '700', '4230', '3183', '5757', '19445', '49300', '44500', '40123', '23437', '4767', '287', '21210', '10482', '37898', '29788', '22210', '16180', '4760', '4102', '22533', '8254', '20927', '50172', '25325', '29200', '24981', '12563', '8267', '11829', '10126', '25687', '10142', '31344', '3966', '26555', '26424', '2461', '1487', '12944', '10158', '15094', '6540', '58365', '7939', '3380', '35871', '11025', '32594', '58381', '58376', '58383', '58382', '59189', '59171', '58384', '58373', '58378', '49131', '59388', '58371', '60264', '58385', '58372', '65181', '58368', '44711', '48755', '48757', '53614', '58366', '50413', '44710', '44715', '58370', '44712', '45525', '57052', '46661', '49116', '48758', '44720', '44717', '48294', '50414', '44707', '44718', '44713', '58369', '44716', '44719', '42707', '45526', '48759', '46269', '44708', '58375', '57389', '44709', '55629', '45524', '48756', '43267', '44714', '45527', '27489', '36994', '4097', '21686', '7681');
        $this->load->model('attach_model');
        $this->data['modify'] = $modify;
        $this->data['mobile_user_access'] = $mobile_user_access;
        $this->data['attached_files_files'] = $this->attach_model->get_ticket_attach_by_id($ticket_id);
        $this->data['old_attached_files_files'] = $this->attach_model->get_ticket_attach_by_id_old($ticket_id);
        
        /* $this->data['get_ftth_address_ajax'] = base_url() . '/index.php/tickets/getFTTHaddress';
        $this->data['get_iptv_url'] = base_url() . '/index.php/tickets/get_iptv_url';
        $this->data['get_group_statuses_url'] = base_url() . "/index.php/tickets/ajax_get_group_statuses";
        $this->data['get_group_supporters_url'] = base_url() . "/index.php/tickets/ajax_get_group_supporters";
        $this->data['get_closing_reasons_url'] = base_url() . "/index.php/tickets/ajax_get_closing_reasons"; */
        
        $this->data['get_ftth_address_ajax'] = site_url('tickets/getFTTHaddress');
        $this->data['get_iptv_url'] = site_url('tickets/get_iptv_url');
        $this->data['get_group_statuses_url'] = site_url('tickets/ajax_get_group_statuses');
        $this->data['get_group_supporters_url'] = site_url('tickets/ajax_get_group_supporters');
        $this->data['get_closing_reasons_url'] = site_url('tickets/ajax_get_closing_reasons');
        
        $this->data['get_ftth_sub_status_url'] = site_url("tickets/ajax_get_ftth_sub_status");
        $this->data['ajax_problem_url'] = site_url('workflows/ajax/Group_statuses/ajax_get_problems');
        $this->data['default_platform'] = $ticket_platform;
        $this->data['platform_id'] = $platform_id;
        $this->data['group_statuses'] = $group_status;
        $this->data['supporters'] = $supporters;
        $this->data['user_groups'] = $user_groups;
        $this->data['my_groups'] = $my_groups;
        $this->data['ticket_creator_user_info'] = $ticket_creator_user_info[0];
        $this->data['ticket_manager_user_info'] = $ticket_manager_user_info[0];
        $this->data['ticket_group'] = $ticket_group_id;
        $this->data['groups'] = $transfer_groups;
        $this->data['ticket_data'] = $ticket_data;
        $this->data['close_codes'] = $close_codes;
        $this->data['problems'] = $problems;
        $this->data['customer_segments'] = $customer_segments;
        $this->data['custom_fields'] = $custom_fields;
        $this->data['current_group'] = $current_group;
        $this->data['ftth_sub_status'] = $ftth_sub_status;
        
        
         $schedualing_info = $this->ticket_model->last_schedualing_data($ticket_id);
        $this->data['schedualing_info'] = $schedualing_info;
        $this->data['get_all_schedualing_data'] = site_url("tickets/get_all_schedualing_data");
        
        //$this->data['ticket_close_code_data']=$ticket_close_code_data;
        $this->data['pop_sla'] = $pop_sla;
        $this->data['js'] = array('bower_components/datepicker/jquery.datetimepicker.js',
        'tickets/js/edit_ticket.js', 'workflows/js/group_statuses/get_problems.js',
        'tickets/js/get_ftth_address.js', 'tickets/js/get_iptv_data.js',
        'tickets/js/display_mobile_data.js','tickets/js/get_all_schedual_info.js');
        $this->data['css'] = array('bower_components/datepicker/jquery.datetimepicker.css');
        $this->data['main_content'] = 'tickets/edit_ticket';
        $this->data['title'] = 'ID: ' . $ticket_id . ' - Trouble ticketing System';
        $this->load->view('layouts/create_update', $this->data);
    }

    public function get_all_schedualing_data()
    {
         
        if ($this->input->is_ajax_request()) 
        {
             $ticket_id = $this->input->get('ticket_no');
             $all_schedualing_info = $this->ticket_model->all_schedualing_data($ticket_id);
             
              exit(json_encode($all_schedualing_info));
        }
         exist("FALSE");
    }
    
    public function ajax_get_group_statuses()
    {
        if ($this->input->is_ajax_request()) {
//            $report_group_id = trim($this->input->get('user_group_id'));
            $transfer_group = trim($this->input->get('transfer_group'));

            $platform = trim($this->input->get('platform'));
            if ($transfer_group > 0) {
                $this->load->module('groups/groups');
                $user_groups = $this->groups->get_user_group_ids($this->session->access_user_id);
                $group_status_res = $this->groups->get_group_transfer_statuses($user_groups, $transfer_group, $platform);
                if (isset($group_status_res['transfer_statuses'])) {

                    exit(json_encode($group_status_res['transfer_statuses']));
                }
            }
        }
        exist("FALSE");
    }

    public function ajax_get_group_supporters()
    {
        if ($this->input->is_ajax_request()) {
            $group_id = trim($this->input->get('group_id'));

            if (!empty($group_id)) {
                $this->load->module('groups/groups');
                $supporters = $this->groups->_get_group_supporters($group_id);
                exit(json_encode($supporters));
            }
        }
        exist("FALSE");
    }

    /**
     * search_for_customer adsl
     * get customer info.
     */
    public function ajax_get_customer_data_adsl()
    {
        if ($this->input->is_ajax_request()) {
            $phone_no = $this->input->post('phone_no');
            $area_code = $this->input->post('area_code');
            $account_number = $this->input->post('account_number');
            $customer_data_res = array();

            $input['columns'] = "*";
            $conditions = array();

            if ($account_number) {
                $input['conditions']['customerid'] = $account_number;
            } elseif ($phone_no) {
                $phone_number = explode("-", $phone_no);
                if (sizeof($phone_number) == "2") {
                    $input['conditions']['dslphone'] = $phone_no = $phone_number[1];
                    $input['conditions']['areacode'] = $area_code = $phone_number[0];
                } else {
                    $input['conditions']['dslphone'] = $phone_no;
                }
            } else {
                return false;
            }
            //change database charset
            $this->db->char_set = 'latin1';
            $this->db->dbcollat = 'latin1_swedish_ci';
            $this->db->close();
            $this->db->initialize();
            $simba_db_res = $this->ticket_model->get_simba_adsl_data($input);
            if (!empty($simba_db_res)) {

                //offline search
                $customer_data_res['custom_field_22'] = $simba_db_res->customerid;
                if ($simba_db_res->dslphone == 'Local Loop') {
                    $dslPhone[0] = '2';
                    $dslPhone[1] = '0';
                } else {
                    $dslPhone = explode("-", $simba_db_res->dslphone);
                }
                $customer_data_res['areacode'] = $dslPhone[0]; //areacode
                $customer_data_res['custom_field_25'] = $dslPhone[1]; //dslphone
                $customer_data_res['custom_field_45'] = $simba_db_res->emailusername; //username
                $customer_data_res['custom_field_26'] = $simba_db_res->emailusername . "@tedata.net.eg"; //mail
                $customer_data_res['custom_field_27'] = $simba_db_res->name;
                $customer_data_res['custom_field_36'] = $simba_db_res->reseller_name; // reseller name
                if ($simba_db_res->vdsl == '1') {
                    $customer_data_res['custom_field_55'] = 1; //VDSL Value
                }

                if ($simba_db_res->segmentation_category) {
                    $customer_data_res['custom_field_23'] = 'YES';
                }
                //contact name
                $contPhone = explode("-", $simba_db_res->homephone);
                if (sizeof($contPhone) == "2") {
                    $customer_data_res['custom_field_29'] = $contPhone[1]; //contact phone
                } else {
                    $customer_data_res['custom_field_29'] = $contPhone[0]; //contact phone
                }
                $mobile = str_replace('-', '', $simba_db_res->mobile1);
                $customer_data_res['custom_field_28'] = $mobile; //mobile
                $customer_data_res['custom_field_32'] = $simba_db_res->lineowner; //line owner
                $customer_data_res['num_9'] = $simba_db_res->model; //model
                $customer_data_res['num_10'] = $simba_db_res->adslexchangeid;
            } else {
                //SIMBA data
                $this->load->module('integrations/simba_ws');
                $input = array('customer_no' => $account_number, 'phone_no' => $phone_no, 'area_code' => $area_code);
                $customer_data_res = $this->simba_ws->get_adsl_customer_data($input);
                if ($customer_data_res === false) {
                    //BES data
                    $this->load->module('integrations/bes_ws');
                    $customer_data_res = $this->bes_ws->get_adsl_customer_data_BES($input);
                    if ($customer_data_res === false) {
                        exit(json_encode(array('res' => '0', 'sys_type' => 'bes', 'msg' => 'No customer found')));
                    } else {
                        exit(json_encode(array('res' => '1', 'sys_type' => 'bes', 'msg' => 'its not allowed to create TT for this Account from TTS GUI')));
                    }
                }
            }
            //EMS data
            $this->load->module('integrations/ems_ws');
            $input = array('customer_no' => $account_number, 'phone_no' => $phone_no);
            $ems_order_id = $this->ems_ws->get_ems_order_id($input);
            if ($ems_order_id) {
                $customer_data_res['custom_field_56'] = $ems_order_id;
            }

            //MATRIX get customer port
            $this->load->module('integrations/matrix_ws');
            if ($account_number) {
                $input = array('customer_no' => $account_number);
                $matrix_physical_data = $this->matrix_ws->get_customer_port($input);
            } else {
                $input = array('area_code' => $area_code, 'phone_no' => $phone_no);
                $matrix_physical_data = $this->matrix_ws->get_customer_port_by_phone($input);
            }

            if (is_array($matrix_physical_data)) {
                $customer_data_res = array_merge($customer_data_res, $matrix_physical_data);

                //MATRIX get exchange
                $input = array('pop_id' => $matrix_physical_data['custom_field_8']);
                $matrix_last_mile = $this->matrix_ws->get_exchange($input);
                if (is_array($matrix_last_mile)) {
                    $customer_data_res = array_merge($customer_data_res, $matrix_last_mile);
                    //get pop SLA && SDM
                    $this->load->module('pops/pops');
                    $input = array('columns' => '*', 'conditions' => array('POPName' => $matrix_last_mile['custom_field_31']));
                    $pop_res = $this->pops->_get_pop_info($input);
                    $customer_data_res['custom_field_52'] = $pop_res['SDM'];
                    // $customer_data_res['pop_sla'] = $customer_data_res['custom_field_62'] = $pop_res['sla'];
                    $customer_data_res['pop_sla'] = $pop_res['sla'];
                }
            }

            //MATRIX get configure speed
            $input = array('customer_no' => $customer_data_res['custom_field_22']);
            $matrix_speed = $this->matrix_ws->get_configure_speed($input);
            if (is_array($matrix_speed)) {
                $customer_data_res = array_merge($customer_data_res, $matrix_speed);
            }

            //ORDER get auto configuration date
            $this->load->module('integrations/order_ws');
            $input = array('customer_no' => $customer_data_res['custom_field_22']);
            $order_activation_date = $this->order_ws->get_automatic_configuration_date($input);
            if (is_array($order_activation_date)) {
                $customer_data_res = array_merge($customer_data_res, $order_activation_date);
            }

            exit(json_encode($customer_data_res));
        }
        exit(false);
    }

    /**
     * get Domain customer data
     * get customer info.
     *
     */
    public function ajax_get_customer_data_domain()
    {
        if ($this->input->is_ajax_request()) {
            //account number
            $account_number = $this->input->post('account_number');
            $domain_name = $this->input->post('domain_name');
            if (!empty($account_number) or !empty($domain_name)) {
                $this->load->module('integrations/simba_ws');
                $input = array('account_number' => $account_number, 'domain_name' => $domain_name);
                $input_bse = array('customer_no' => $account_number, 'domain_name' => $domain_name);
                $customer_data_res = $this->simba_ws->get_domain_customer_data($input);

                // BES DATA
                if ($customer_data_res === false) {

                    //BES data
                    $this->load->module('integrations/bes_ws');
                    $customer_data_res = $this->bes_ws->get_adsl_customer_data_BES($input_bse);

                    if ($customer_data_res == false) {
                        exit(json_encode(array('res' => '0', 'sys_type' => 'bes', 'msg' => 'No customer found')));
                    } else {
                        exit(json_encode(array('res' => '1', 'sys_type' => 'bes', 'msg' => 'its not allowed to create TT for this Account from TTS GUI')));
                    }
                }
                exit(json_encode($customer_data_res));
            }
        }
        exit(false);
    }

    /**
     * get EVDO customer data
     * get customer info.
     */
    public function ajax_get_customer_data_evdo()
    {
        if ($this->input->is_ajax_request()) {
            //account number
            $account_number = $this->input->post('account_number');
            $phone_no = $this->input->post('phone_no');

            $area_code = "";
            if (!empty($phone_no)) {
                $phone_no = explode("-", $phone_no);
                if ($phone_no != '-' && $phone_no != '') {
                    if (sizeof($phone_no) == "2") {
                        $area_code = $phone_no[0];
                        $phone_no = $phone_no[1];
                    } else {
                        $phone_no = $phone_no[0];
                    }
                }
            }

            if (!empty($phone_no) or !empty($account_number)) {
                $this->load->module('integrations/simba_ws');
                $input = array('account_number' => $account_number, 'phone_no' => $phone_no, 'area_code' => $area_code);
                $input_bes = array('customer_no' => $account_number, 'phone_no' => $phone_no, 'area_code' => $area_code);
                $customer_data_res = $this->simba_ws->get_evdo_customer_data($input);
                if ($customer_data_res === false) {

                    //BES data
                    $this->load->module('integrations/bes_ws');
                    $customer_data_res = $this->bes_ws->get_adsl_customer_data_BES($input_bes);

                    if ($customer_data_res == false) {
                        exit(json_encode(array('res' => '0', 'sys_type' => 'bes', 'msg' => 'No customer found')));
                    } else {
                        exit(json_encode(array('res' => '1', 'sys_type' => 'bes', 'msg' => 'its not allowed to create TT for this Account from TTS GUI')));
                    }
                }
                exit(json_encode($customer_data_res));
            }
        }
        exit(false);
    }

    /**
     * get WIFI customer data
     * get customer info.
     */
    public function ajax_get_Customer_data_wifi()
    {
        if ($this->input->is_ajax_request()) {

            //mobile
            $user_mobile = $this->input->post('user_mobile');
            //user name
            $user_name = $this->input->post('user_name');

            if (!empty($user_mobile) or !empty($user_name)) {
                $this->load->module('integrations/simba_ws');
                $input = array('user_name' => $user_name, 'mobile' => $user_mobile);
                $customer_data_res = $this->simba_ws->get_wifi_Customer_data($input);
                exit(json_encode($customer_data_res));
            }
        }
        exit(false);
    }

    /**
     * get ftth customer data
     * get customer info.
     */
    public function ajax_get_customer_data_ftth()
    {
        if ($this->input->is_ajax_request()) {
            //account number
            $account_number = $this->input->post('account_number');
            $phone_no = $this->input->post('phone_no');

            $area_code = "";
            if (!empty($phone_no)) {
                $phone_no = explode("-", $phone_no);
                if ($phone_no != '-' && $phone_no != '') {
                    if (sizeof($phone_no) == "2") {
                        $area_code = $phone_no[0];
                        $phone_no = $phone_no[1];
                    } else {
                        $phone_no = $phone_no[0];
                    }
                }
            }

            if (!empty($account_number) or !empty($phone_no)) {
                $this->load->module('integrations/simba_ws');
                $input = array('account_number' => $account_number, 'phone_no' => $phone_no, 'area_code' => $area_code);
                $input_bes = array('customer_no' => $account_number, 'phone_no' => $phone_no, 'area_code' => $area_code);
                $customer_data_res = $this->simba_ws->get_ftth_customer_data($input);
                if ($customer_data_res === false) {

                    //BES data
                    $this->load->module('integrations/bes_ws');
                    $customer_data_res = $this->bes_ws->get_adsl_customer_data_BES($input_bes);

                    if ($customer_data_res == false) {
                        exit(json_encode(array('res' => '0', 'sys_type' => 'bes', 'msg' => 'No customer found')));
                    } else {
                        exit(json_encode(array('res' => '1', 'sys_type' => 'bes', 'msg' => 'its not allowed to create TT for this Account from TTS GUI')));
                    }
                }
                exit(json_encode($customer_data_res));
            }
        }
        exit(false);
    }

    //get customer data offline ADSL
    public function ajax_get_customer_data_adsl_offline()
    {
        if ($this->input->is_ajax_request()) {

            $phone_no = $this->input->post('phone_no');
            $account_number = $this->input->post('account_number');
            $area_code = $this->input->post('area_code');
            $customer_data_res = array();

            $input['columns'] = "*";
            $conditions = array();

            if ($account_number) {
                $input['conditions']['customerid'] = $account_number;
            } elseif ($phone_no) {
                $input['conditions']["dslphone='$phone_no' OR dslphone="] = $area_code . "-" . $phone_no;
                $input['conditions']['areacode'] = $area_code;
            } else {
                return false;
            }

            $simba_db_res = $this->ticket_model->get_simba_adsl_data($input);
            if (!empty($simba_db_res)) {

                //offline search
                $customer_data_res['custom_field_22'] = $simba_db_res->customerid;
                if ($simba_db_res->dslphone == 'Local Loop') {
                    $dslPhone[0] = '2';
                    $dslPhone[1] = '0';
                } else {
                    $dslPhone = explode("-", $simba_db_res->dslphone);
                }
                $customer_data_res['areacode'] = $dslPhone[0]; //areacode
                $customer_data_res['custom_field_25'] = $dslPhone[1]; //dslphone
                $customer_data_res['custom_field_45'] = $simba_db_res->emailusername; //username
                $customer_data_res['custom_field_26'] = $simba_db_res->emailusername . "@tedata.net.eg"; //mail
                $customer_data_res['custom_field_27'] = $simba_db_res->name;
                $customer_data_res['custom_field_36'] = $simba_db_res->reseller_name; // reseller name
                if ($simba_db_res->vdsl == '1') {
                    $customer_data_res['custom_field_55'] = 1; //VDSL Value
                }

                if ($simba_db_res->segmentation_category) {
                    $customer_data_res['custom_field_23'] = 'YES';
                }
                //contact name
                $contPhone = explode("-", $simba_db_res->homephone);
                if (sizeof($contPhone) == "2") {
                    $customer_data_res['custom_field_29'] = $contPhone[1]; //contact phone
                } else {
                    $customer_data_res['custom_field_29'] = $contPhone[0]; //contact phone
                }
                $mobile = str_replace('-', '', $simba_db_res->mobile1);
                $customer_data_res['custom_field_28'] = $mobile; //mobile
                $customer_data_res['custom_field_32'] = $simba_db_res->lineowner; //line owner
                $customer_data_res[9] = $simba_db_res->model; //model
                $customer_data_res[10] = $simba_db_res->adslexchangeid;
            }

            //EMS data
            $this->load->module('integrations/ems_ws');
            $input = array('customer_no' => $account_number, 'phone_no' => $phone_no);
            $ems_order_id = $this->ems_ws->get_ems_order_id($input);
            if ($ems_order_id) {
                $customer_data_res['custom_field_56'] = $ems_order_id;
            }

            //MATRIX get customer port
            $this->load->module('integrations/matrix_ws');
            if ($account_number) {
                $input = array('customer_no' => $account_number);
                $matrix_physical_data = $this->matrix_ws->get_customer_port($input);
            } else {

                $input = array('area_code' => $area_code, 'phone_no' => $phone_no);
                $matrix_physical_data = $this->matrix_ws->get_customer_port_by_phone($input);
            }

            if (is_array($matrix_physical_data)) {
                $customer_data_res = array_merge($customer_data_res, $matrix_physical_data);

                //MATRIX get exchange
                $input = array('pop_id' => $matrix_physical_data['custom_field_8']);
                $matrix_last_mile = $this->matrix_ws->get_exchange($input);
                if (is_array($matrix_last_mile)) {
                    $customer_data_res = array_merge($customer_data_res, $matrix_last_mile);
                    //get pop SLA && SDM
                    $this->load->module('pops/pops');
                    $input = array('columns' => '*', 'conditions' => array('POPName' => $matrix_last_mile['custom_field_31']));
                    $pop_res = $this->pops->_get_pop_info($input);
                    $customer_data_res['custom_field_52'] = $pop_res['SDM'];
                    // $customer_data_res['pop_sla'] = $customer_data_res['custom_field_62'] = $pop_res['sla'];
                    $customer_data_res['pop_sla'] = $pop_res['sla'];
                }
            }

            //MATRIX get configure speed
            $input = array('customer_no' => $customer_data_res['custom_field_22']);
            $matrix_speed = $this->matrix_ws->get_configure_speed($input);
            if (is_array($matrix_speed)) {
                $customer_data_res = array_merge($customer_data_res, $matrix_speed);
            }

            //ORDER get auto configuration date
            $this->load->module('integrations/order_ws');
            $input = array('customer_no' => $customer_data_res['custom_field_22']);
            $order_activation_date = $this->order_ws->get_automatic_configuration_date($input);
            if (is_array($order_activation_date)) {
                $customer_data_res = array_merge($customer_data_res, $order_activation_date);
            }

            exit(json_encode($customer_data_res));
        }
        exit(false);
    }

    /**
     * get ftth customer data offline
     * get customer info.
     */
    public function ajax_get_customer_data_ftth_offline()
    {
        if ($this->input->is_ajax_request()) {
            //account number
            $account_number = $this->input->post('account_number');
            $phone_no = $this->input->post('phone_no');

            $where_conditions = array();
            if (!empty($account_number)) {
                $where_conditions['customerid'] = $account_number;
            } elseif (!empty($phone_no)) {

                $phone_no = explode("-", $phone_no);
                if ($phone_no != '-' && $phone_no != '') {
                    if (sizeof($phone_no) == "2") {
                        $where_conditions['areacode'] = $phone_no[0];
                        $where_conditions['phonenumber'] = $phone_no[1];
                    } else {
                        $where_conditions['phonenumber'] = $phone_no[0];
                    }
                }
            } else {
                return false;
            }

            $input = array('columns' => '*', 'conditions' => $where_conditions);
            $ftth_res = $this->ticket_model->get_simba_ftth_data($input);

            if ($ftth_res) {
                $customer_data_res = array(
                    'custom_field_22' => $ftth_res->customerid,
                    'areacode' => $ftth_res->areacode, //areacode
                    'custom_field_45' => '', //username
                    'custom_field_26' => '', //mail
                    'custom_field_27' => $ftth_res->name, //contact name
                    'custom_field_32' => $ftth_res->lineowner, //line owner
                    'custom_field_33' => $ftth_res->speed, //DSL speed
                    'custom_field_51' => $ftth_res->ftthinstallationbuildingnumber,
                    'custom_field_15' => $ftth_res->compoundname,
                );

                $mobile = str_replace('-', '', $ftth_res->mobile1);
                $customer_data_res['custom_field_28'] = $mobile; //mobile
                $contPhone = explode("-", $ftth_res->homephone);
                if (sizeof($contPhone) == "2") {
                    $customer_data_res['custom_field_29'] = $contPhone[1]; //contact phone
                } else {
                    $customer_data_res['custom_field_29'] = $contPhone[0]; //contact phone
                }

                $ftthPhone = explode("-", $ftth_res->ftthphone);
                if (sizeof($contPhone) == "2") {
                    $customer_data_res['custom_field_25'] = $ftthPhone[1]; //contact phone
                } else {
                    $customer_data_res['custom_field_25'] = $ftthPhone[0]; //contact phone
                }
                exit(json_encode($customer_data_res));
            }
        }
        exit(false);
    }

    //add new ticket
    public function add_ticket()
    {

        $group_security = $this->input->post('group_security');
        $platform = $this->input->post('custom_field_19');

        if ($group_security == 20 or $group_security == 40) {
            $this->form_validation->set_rules('custom_field_54', 'Secondary Mobile', function ($value) {
                if (!preg_match('/^\d{11}+$/', $value)) {
                    $this->form_validation->set_message('_secondary_mobile_check', 'Secondary Mobile Number Is Required With (11) digits length');
                    return false;
                } else {
                    return true;
                }
            });
        }

        $this->form_validation->set_rules('item_title', 'Item title', 'trim|required', array(
            'trim' => '%s is empty.',
            'required' => '%S is required',
        ));

        //platforms
        $this->load->module('platforms/platforms');
        $input = array('condition' => array('platform' => $platform));
        $platform_info = $this->platforms->_get_platform_by_name($input);
        $platform_id = $platform_info->id;

        //custom fields validation
        $this->load->module('custom_fields/custom_fields');
        $input = array(
            'cfp.platform_id' => $platform_id,
            'cfp.group_id' => $group_security,
            'cfp.required' => 'required',
        );
        $required_custom_fields = $this->custom_fields->get_custom_fields($input);
        $validation_rules = "trim|required";
        $validation_message = array('trim' => '%s is empty.', 'required' => '%s is required.');
        foreach ($required_custom_fields as $custom_field) {
            //validate max length of short description
            if ($custom_field['custom_field_id'] == '42') {
                $validation_rules .= "|max_length[2000]";
                $validation_message['max_length'] = "%s max char 2000.";
            }

            $this->form_validation->set_rules(
                'custom_field_' . $custom_field['custom_field_id'], $custom_field['custom_field_name'], $validation_rules, $validation_message);
        }

        if ($this->form_validation->run() == false) {
            $this->create_ticket();
        } else {

            $this->load->module('tickets/core/create_tickets');
            $post_params = $this->input->post();
            //remove userType in WIFI platform
            $post_params['creator_group'] = $post_params['my_group'];
            unset($post_params['my_group']);
            unset($post_params['userType']);
            $post_params['fun_name'] = 'create_ticket_view';
            $result_add = $this->create_tickets->_add_ticket($post_params);

            if ($result_add['type'] == 'success') {
                $this->session->set_flashdata('message', $result_add['detail']);
                redirect('tickets/edit_ticket?ticket_id=' . $result_add['item_id']);
            } else {
                $_POST['error_message'] = $result_add['detail'];
                $this->create_ticket();
            }
        }
    }

    //update new ticket
    public function update_ticket()
    {

        $ticket_id = $this->input->post('item_id');
        if (!empty($ticket_id)) {
            //get ticket data
            // $columns = array('*');
            // $condition = array('item_id' => $ticket_id);
            $data_ticket['columns'] = '*';
            $data_ticket['item_id'] = $ticket_id;
            $ticket_data = $this->ticket_model->get_ticket_data_by_id($data_ticket);
            //$ticket_data = $ticket_data[0];
            if (empty($ticket_data)) {
                return false;
            }

            //check if ticket closed
            if ($ticket_data['custom_field_3'] == 'Closed') {
                echo "ticket#<strong style='color:red'>" . $ticket_id . " was closed.<strong>";
                return false;
            }

            if ($ticket_data['group_security'] == 20 && $ticket_data['custom_field_3'] == "Pending FCC") {
                $status = "Pending FCC";
            } else {
                $status = $_POST['custom_field_3'];
            }

            $platform = $_POST['custom_field_19'];
            $creator = $ticket_data['creator_group'];
            $creator_group = trim($creator);
            $groups = array(trim('IU Maintenance'), trim('Maintenance Visits'), trim('Pending Fixing TE - IU'), trim('Pro-Active Project'), trim('FO-Fiber'));

            if ($ticket_data['group_security'] == "20" && $status == "Closed" && ($platform == "ADSL" || $platform == "VDSL") && !in_array($creator_group, $groups)) {
                $this->session->set_flashdata('danger', "Not allowed to close ticket");
                redirect('tickets/edit_ticket?ticket_id=' . $ticket_id);

                redirectPreviousPage();
                // return FALSE;

            }
            /******9-1-2021*** restriction ***/
            $ticket_platform = $ticket_data['custom_field_19'];
            $ticket_group_id = $ticket_data['group_security'];
            $status = $_POST['custom_field_3'];
            $group_security = $_POST['group_security'];
            $problem = $_POST['custom_field_18'];
            $this->load->model('workflows/group_statuses_model');
            $problems_res = $this->group_statuses_model->get_problems($ticket_group_id, $ticket_platform);
            $restrict_grops = $this->group_statuses_model->get_restricted_groups($ticket_group_id, $ticket_platform)->restricted_groups;
            $restrict_grop = (Array) json_decode($restrict_grops);
            $tkt_group_restricted = $this->group_statuses_model->is_restricted_groups($ticket_group_id, $ticket_platform);
            if ($tkt_group_restricted == true) {
                $this->load->module('groups/Groups');
                $user_id = $this->session->access_user_id;
                $group_id = $this->groups->get_user_group_ids($user_id);
                $fo_group = array('20', '40', '416', '426', '433');
                if ($_POST['close_code_id'] != $ticket_data['close_code_id']) {

                    if (!in_array($ticket_data['group_security'], $fo_group) || (!array_intersect($group_id, $fo_group))) {
                        $this->session->set_flashdata('danger', "Not allowed to make update on Ticket");
                        redirect('tickets/edit_ticket?ticket_id=' . $ticket_id);

                    }
                }

                $result = array_intersect($group_id, $restrict_grop);
                if (empty($result)) {
                    if ($ticket_data['group_security'] != $group_security || $ticket_data['custom_field_3'] != $status || $ticket_data['custom_field_18'] != $problem) {
                        $this->session->set_flashdata('danger', "Not allowed to make update on Ticket");
                        redirect('tickets/edit_ticket?ticket_id=' . $ticket_id);

                    }

                }
            }
            /*************end*******restricion************************/
/**** check cliecked iptv button**********/
            if (($ticket_data['custom_field_19'] == 'VDSL' or $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == "IPTV" && $_POST['iptv_check_data'] == '0') {
                $this->session->set_flashdata('danger', "Please click on [Get IPTV Data] button before updating the ticket");
                redirect('tickets/edit_ticket?ticket_id=' . $ticket_id);
            }

//update post data
            $post_params = $this->input->post();
            if(isset($post_params['msan_hostname'])){
                unset($post_params['msan_hostname']);
            }
            if(isset($post_params['msan_tedata_ip'])){
                unset($post_params['msan_tedata_ip']);
            }
            $second_mobile = $this->input->post('custom_field_54');
            //check if secondary mobile changed
            $group_security = $this->input->post('group_security');
            $platform = $this->input->post('custom_field_19');
            if ($group_security != $ticket_data['group_security'] and ($group_security == 20 or $group_security == 40)) {
                $this->form_validation->set_rules('custom_field_54', 'Secondary Mobile', function ($value) {
                    if (is_numeric($value)) {
                        $value = $value;
                    } else {
                        $value = $this->encryption->decrypt($value);
                    }
                    if (!preg_match('/^\d{11}+$/', $value)) {
                        $this->form_validation->set_message('_secondary_mobile_check', 'Secondary Mobile Number Is Required With (11) digits length');
                        return false;
                    } else {
                        return true;
                    }
                });
            }
            // check if secondry mobile empty or not whenn escalate ticket to  [CC-Second Level Support & Second Level Advanced ] added by tareq
            if (empty($second_mobile) && $group_security == 31 || $group_security == 428) {
                $this->form_validation->set_rules('custom_field_54', 'Secondary Mobile', 'required');

                if ($this->form_validation->run() == false) {
                    $this->form_validation->set_message('_secondary_mobile_check', 'Secondary Mobile Number Is Required ');
                }
            }
            $this->form_validation->set_rules('item_title', 'Item title', 'trim|required', array(
                'trim' => '%s is empty.',
                'required' => '%s is required',
            ));

            //validate max length of log entry
            $this->form_validation->set_rules('log_entry', 'Log Entry', 'max_length[2000]', array(
                'max_length' => '%s max char 2000.',
            ));

            //platforms
            $this->load->module('platforms/platforms');
            $input = array('condition' => array('platform' => $platform));
            $platform_info = $this->platforms->_get_platform_by_name($input);
            $platform_id = $platform_info->id;

            //custom fields validation
            $this->load->module('custom_fields/custom_fields');
            $input = array(
                'cfp.platform_id' => $platform_id,
                'cfp.group_id' => $group_security,
                'cfp.required' => 'required',
            );
            $required_custom_fields = $this->custom_fields->get_custom_fields($input);
            foreach ($required_custom_fields as $custom_field) {
                $this->form_validation->set_rules(
                    'custom_field_' . $custom_field['custom_field_id'], $custom_field['custom_field_name'], 'trim|required', array('trim' => '%s is empty.', 'required' => '%s is required.'));
            }

            if ($post_params['group_security'] != $ticket_data['group_security'] && $post_params['group_security'] == 4) {
                $this->form_validation->set_rules(
                    'custom_field_66', 'NOC Category', 'trim|required', array('trim' => '%s is empty.', 'required' => '%s is required.'));
            }
            $fo_group = array('20', '40', '416', '426', '433');
            if ($post_params['group_security'] != $ticket_data['group_security'] && $post_params['group_security'] == 49 && in_array($ticket_data['group_security'], $fo_group)) {
                $this->form_validation->set_rules(
                    'close_code_id', 'Close Code', 'trim|required', array('trim' => '%s is empty.', 'required' => '%s is required.'));
            }
            if ($this->form_validation->run() == false) {
                $message = validation_errors();
                $this->session->set_flashdata('danger', $message);
                redirect('tickets/edit_ticket?ticket_id=' . $ticket_id);
//                $_GET['ticket_id'] = $ticket_id;
                //                $this->edit_ticket();
            } else {

                $this->load->module('tickets/core/update_tickets');
                $result_update = $this->update_tickets->_update_ticket($post_params);
                if ($result_update['type'] == 'success') {
                    $this->session->set_flashdata('message', $result_update['detail']);
                    redirect('tickets/edit_ticket?ticket_id=' . $ticket_id);
                } else {
                    $this->session->set_flashdata('danger', $result_update['detail']);
                    redirect('tickets/edit_ticket?ticket_id=' . $ticket_id);
//                    $_GET['ticket_id'] = $ticket_id;
                    //                    $this->edit_ticket();
                }
            }
        }
        return false;
    }

    public function ajax_get_closing_reasons()
    {
        if ($this->input->is_ajax_request()) {

            //problem
            $problem = $this->input->post('problem');
            //platform
            $platform = $this->input->post('platform');
            //status
            $status = $this->input->post('status');
            $input['columns'] = "*";
            $input['conditions'] = "platform='" . $platform . "' and status='" . $status . "' and (problem='" . $problem . "' OR closing_reason_type = 2)";
            $closing_reasons = $this->ticket_model->getTicketClosingReasons($input);
            exit(json_encode($closing_reasons));
        }
        exit('false');
    }

    /* tickets fcc manual retry report */

    public function manual_fcc_retry_report()
    {

        $this->load->library('form_validation');
        $tickets = $this->input->post('action');

        if ($this->input->server('REQUEST_METHOD') == 'POST' && !empty($tickets)) {
 
            $columns = "*";
            $condition = "item_id = " . $tickets[0];
            foreach ($tickets as $key => $ticket_number) {
                $condition .= " OR item_id = " . $ticket_number;
            }
            $tickets_data = $this->ticket_model->get_ticket_data($columns, $condition);
            $tickets_res = array();
            foreach ($tickets_data as $ticket) {
                $new_customer_segment_name = "";
                if (!empty($ticket['customer_segment'])) {
                    $input_new_customer_segment = array('columns' =>array('customer_segment_name'), 'condition'=>array('active' => '1', 'customer_segment_id' => $ticket['customer_segment']));
                    $new_customer_segment_name = $this->ticket_model->get_customer_segment($input_new_customer_segment);
                    if(isset($new_customer_segment_name) && isset($new_customer_segment_name[0]))
                    {
                        $new_customer_segment_name = $new_customer_segment_name[0]['customer_segment_name'];
                    }
                }
                $input = array('item_id' => $ticket['item_id'], 'old_group' => '', 'old_status' => '',
                    'custom_field_19' => $ticket['custom_field_19'], 'custom_field_18' => $ticket['custom_field_18'], 'custom_field_8' => $ticket['custom_field_8'],
                    'areacode' => $ticket['areacode'], 'custom_field_25' => $ticket['custom_field_25'], 'custom_field_42' => $ticket['custom_field_42'],
                    'custom_field_37' => $ticket['custom_field_37'], 'custom_field_50' => $ticket['custom_field_50'], 'group_security' => $ticket['group_security'],
                    'custom_field_3' => $ticket['custom_field_3'], 'custom_field_54' => $ticket['custom_field_54'],
                    'custom_field_22' => $ticket['custom_field_22'], 
                    'customer_segment' => $new_customer_segment_name, 
                    'custom_field_2' => $ticket['custom_field_2']);
                //try to create ticket at FCC
                $this->load->module('tickets/core/integration');
                $res = $this->integration->_check_fcc_create_or_reopen($input);

                if (!empty($res)) {
                    //update info
                    $this->ticket_model->update_item($ticket['item_id'], $res);
                    //$columns = "*";
                    //$condition = "item_id = " . $ticket['item_id'];
                    $data_ticket['columns'] = '*';
                    $data_ticket['item_id'] = $ticket['item_id'];
                    $ticket = $this->ticket_model->get_ticket_data_by_id($data_ticket);
                    //$ticket = $ticket[0];
                }

                if (isset($res['custom_field_3']) && ($res['custom_field_3'] == "Pending FCC Not Created - Major Fault" || $res['custom_field_3'] == "Pending FCC Duplicated")) {
                    //major fault error or duplicated error
                    $ticket['success'] = 0;
                    $ticket['msg'] = "Ticket not created (" . $res['custom_field_3'] . ")";
                } elseif (isset($res['custom_field_3']) && $res['custom_field_3'] == "Pending FCC") {
                    //created successfully
                    $ticket['success'] = 1;
                    $ticket['msg'] = "Ticket created at fcc successfully.";
                } else {
                    //ticket failed to created on FCC
                    $ticket['success'] = 0;
                    $ticket['msg'] = "Ticket not created";
                }
                //list chosen tickets
                $tickets_res[] = $ticket;
            }
            $this->data['tickets'] = $tickets_res;
        } else {

            //condition for fcc criterias
            if ($this->input->post('platform')) {

                $platform = $this->input->post('platform');
            }

            if ($this->input->server('REQUEST_METHOD') == 'POST') {
                if ($_POST['status'] == 'ADSL' || $_POST['status'] == 'VDSL') {
                    $input['condition'] = "(`t1`.`group_security` = '20'  AND (`t1`.`custom_field_19` = '" . $_POST['status'] . "' )
                AND (((`t1`.`custom_field_3` = 'Open')AND(`t1`.`custom_field_18` = 'Data Down' OR `t1`.`custom_field_18` = 'Data and Voice Down'
                OR `t1`.`custom_field_18` = 'Voice Down' OR `t1`.`custom_field_18` = 'Voice Overlapping'
                OR `t1`.`custom_field_18` = 'Cross Connection' OR t1.custom_field_18 = 'Change Frame'))
                OR ((`t1`.`custom_field_3` = 'In Progress') AND (`t1`.`custom_field_18` = 'BLQ'  OR `t1`.`custom_field_18` = 'Physical Instability'
                OR `t1`.`custom_field_18` = 'Wrong Card and Port'))))";
                }
                if ($_POST['status'] == 'FTTH') {
                    $input['condition'] = "(t1.group_security = '433' AND
            t1.custom_field_19 = '" . $_POST['status'] . "' AND t1.custom_field_3 = 'Open'
            AND (t1.custom_field_18 = 'Data and Voice Down' OR t1.custom_field_18 = 'High Attenuation'
            OR t1.custom_field_18 = 'Customer Cable Cut' OR t1.custom_field_18 = 'Wrong Card and Port'
            ))";
                }

                // die('wwww');

                $this->data['selected_platform'] = $_POST['status'];
                // $this->data['tickets'] =$this->ticket_model->get_fcc_tickets($input);
                $this->data['tickets'] = $this->ticket_model->get_fcc_tickets($input);
            }
        }

        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'reports/js/get_report_search_form.js',
            'reports/js/show_report.js',
            'templates/partials/js/template_modal.js',
        );

        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css',
            'templates/partials/css/template_modal.css');

        $this->data['main_content'] = 'tickets/fcc_manual_retry';
        $this->data['title'] = 'Manual Retry FCC Create';
        $this->data['get_ticket_last_log_url'] = base_url() . "index.php/reports/ajax_get_ticket_last_log";
        $this->load->view('layouts/default', $this->data);
    }

    /*     * ***************run cron job Fcc retry  create tickets by fayrooooouz*********************** */

    public function crone_jobs_fcc_retry_report()
    {
        if ($this->input->post('platform')) {
            $platform = $this->input->post('platform');
        }
        $input['condition'] = "(`t1`.`group_security` = '20'  AND (`t1`.`custom_field_19` = 'ADSL' OR `t1`.`custom_field_19` = 'VDSL' )
                AND (((`t1`.`custom_field_3` = 'Open')AND(`t1`.`custom_field_18` = 'Data Down' OR `t1`.`custom_field_18` = 'Data and Voice Down'
                OR `t1`.`custom_field_18` = 'Voice Down' OR `t1`.`custom_field_18` = 'Voice Overlapping'
                OR `t1`.`custom_field_18` = 'Cross Connection' OR t1.custom_field_18 = 'Change Frame'))
                OR ((`t1`.`custom_field_3` = 'In Progress') AND (`t1`.`custom_field_18` = 'BLQ'  OR `t1`.`custom_field_18` = 'Physical Instability'
                OR `t1`.`custom_field_18` = 'Wrong Card and Port'))))

            OR (t1.group_security = '433' AND
            t1.custom_field_19 = 'FTTH' AND t1.custom_field_3 = 'Open'
            AND (t1.custom_field_18 = 'Data and Voice Down' OR t1.custom_field_18 = 'High Attenuation'
            OR t1.custom_field_18 = 'Customer Cable Cut' OR t1.custom_field_18 = 'Wrong Card and Port'
            ))";
        //get all tickets that match fcc criterias
        // $this->data['tickets'] =$this->ticket_model->get_fcc_tickets($input);
        $tickets = $this->ticket_model->get_fcc_tickets_by_cronjob($input);
        return $tickets;
    }

    //update new ticket
    public function _get_ticket_data_bes($ticket_id)
    {
        $ticket_data = $this->ticket_model->get_ticket_data_bes($ticket_id);
        return $ticket_data;
    }
    public function manual_fcc_retry_close()
    {
        $this->load->model("Ticket_model");
        $this->load->module('fcc/fcc');
        $this->load->model('fcc/fcc_model');

        $this->load->library('form_validation');

        $tickets = $this->input->post('action');

        if ($this->input->server('REQUEST_METHOD') == 'POST' && !empty($tickets)) {

            foreach ($tickets as $ticket) {
                $data['columns'] = array('close_code_id');
                $data['item_id'] = $ticket;
                $tickes_data = $this->ticket_model->get_ticket_data_by_id($data);
                $last_error_last_fcc = $this->fcc_model->get_last_error_code_last_fcc_id($ticket);
                $last_error_servic_id = $last_error_last_fcc->service_id;

                if ($last_error_servic_id == '4') {
                    $input['interruptFlag'] = '0';
                } elseif ($last_error_servic_id == '5') {
                    $input['interruptFlag'] = '1';
                }
                $input['item_id'] = $ticket;
                $input['close_code'] = $tickes_data['close_code_id'];

                $close = $this->fcc->close_fcc_ticket($input);
                //  die($close);
                $result['success'] = $close;
                if ($close == '1') {

                    $result['msg'] = "Ticket closed succsfully";
                } else {
                    $result['msg'] = "Ticket note closed";

                }
                $result['item_id'] = $ticket;
                $close_result[] = $result;

            }
            $this->data['tickets'] = $close_result;

        } else {
            $coulms = array('max(log.id)', 'item.custom_field_22', 'item.item_id', 'item.custom_field_19', 'item.custom_field_31', 'item.group_security', 'item.custom_field_3', 'item.custom_field_18', 'item.custom_field_25', 'item.areacode', 'item.close_code_id', 'log.service_id');
            $limit = 50;
            $tickets = $this->fcc_model->get_not_closed_interrupted_tickets($coulms, $limit);

            $result = array();
            foreach ($tickets as $ticket) {

                $last_fcc_last_service_id = $this->fcc->_get_last_service_last_fcc_id($ticket['item_id']);
                $transfer_ticket_date['fcc_id'] = $last_fcc_last_service_id->return_id;
                $last_service_id = $last_fcc_last_service_id->service_id;
                $last_error_last_fcc = $this->fcc_model->get_last_error_code_last_fcc_id($ticket['item_id']);
                $last_error_code = $last_error_last_fcc->services_status_code_id;

                if (isset($transfer_ticket_date['fcc_id']) && !in_array($last_error_code, array('-11', '-12', '-7')) && !in_array($last_service_id, array('5', '9'))) {
                    $result[] = $ticket;

                }

            }
            $this->data['tickets'] = $result;
        }

        $this->data['ajax_url'] = site_url('workflows/index');
        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/fcc_manual_retry.js');
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');

        $this->data['main_content'] = 'tickets/fcc_manual_retry_close';
        $this->data['title'] = 'FCC Manual Retry Close';
        $this->load->view('layouts/default', $this->data);
    }

    public function manual_fcc_retry_archive()
    {
        $this->load->model("Ticket_model");
        $this->load->module('fcc/fcc');
        $this->load->library('form_validation');
        $tickets = $this->input->post('action');
        $platform = $this->input->post('platform');
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            if (!empty($tickets)) {
                foreach ($tickets as $ticket) {
                    $data['condition'] = array("service_id" => '9', "item_id" => $ticket, "status" => '0');
                    $data['data'] = array("status" => '1', "modified" => time());
                    $fcc_id = $this->fcc->_update_services_error_logs($data);
                    $fcc_id = $this->fcc->_get_last_ticket_fcc($ticket);
                    $this->fcc->archive_fcc_ticket(array("item_id" => $ticket, "fcc_id" => $fcc_id));
                }
            }

            $get_failed_tickets_archiving_data['day'] = strtotime("-1 day", time());
            $get_failed_tickets_archiving_data['platform'] = $platform;
            $tickets_archive = $this->ticket_model->get_failed_tickets_archiving($get_failed_tickets_archiving_data);
            foreach ($tickets_archive as $ticket_archive) {
                //$columns = "*";
                // $condition = "item_id = " . $ticket_archive->item_id;
                $data_ticket['columns'] = '*';
                $data_ticket['item_id'] = $ticket_archive->item_id;
                $ticket_data = $this->ticket_model->get_ticket_data_by_id($data_ticket);

                $all = (array) $ticket_data;
                if ($ticket_data) {
                    $all_tickets[] = $all;
                }
            }
        }
        $this->data['selected_platform'] = $_POST['platform'];
        $this->data['tickets'] = $all_tickets;
        $this->data['ajax_url'] = site_url('workflows/index');
        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/fcc_manual_archive_retry.js');
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');

        $this->data['main_content'] = 'tickets/fcc_manual_retry_archive';
        $this->data['title'] = 'FCC Manual Retry Archive';
        $this->data['get_ticket_last_log_url'] = base_url() . "index.php/reports/ajax_get_ticket_last_log";
        $this->load->view('layouts/default', $this->data);
    }

    public function show_items()
    {
        $this->data['main_content'] = 'tickets/show_items';
        $this->load->view('layouts/default', $this->data);
    }

    public function get_ajax_mobile_value()
    {
        if ($this->input->is_ajax_request()) {
            $this->load->module('logs/core_log');
            $ticket_id = trim($this->input->get('ticket_num'));
            $data_ticket['columns'] = array('custom_field_28', 'custom_field_54', 'custom_field_22');
            $data_ticket['item_id'] = $ticket_id;
            $ticket_data = $this->ticket_model->get_ticket_data_by_id($data_ticket);
            $this->load->model('permissions/permission_model');
            $user_name = $this->permission_model->get_username($this->session->access_user_id);

            $log_text = "User  (" . $user_name . " ) displayed Mobile and Secondary Mobile";
            $input = array('item_id' => $ticket_id, 'item_identifier' => 1, 'log_text' => $log_text, 'create_date' => time());
            $this->core_log->add($input);
            /*** log user data */
            $log_data = array('item_id' => $ticket_id, 'user_name' => $user_name, 'account_number' => $ticket_data['custom_field_22'], 'created_at' => time());
            $this->ticket_model->add_display_mobile_log($log_data);
            /***end user data  */

            exit(json_encode($ticket_data));

        }
    }

    public function get_avaya_bulk_status()
    {

        if (isset($_POST['group_id'])) {
            $group_id = $_POST['group_id'];
            $problem = $_POST['problem'];
            $status = $_POST['status'];
            $item_id = 'item_id';
            $groups = array();
            $statuses = array();
            $avay_result = $this->ticket_model->get_avaya_bulkdata();

            foreach ($avay_result as $data) {
                $groups[] = $data['group_id'];
                $statuses[] = $data['status'];
            }
            if (in_array($group_id, $groups) && (in_array($status, $statuses))) {

                $conditions = array('group_security' => $group_id, 'custom_field_3' => $status, 'custom_field_18' => $problem);
                $tickets = $this->ticket_model->get_ticket_data($item_id, $conditions);
                $this->load->module('tickets/core/update_tickets');
                if (!empty($tickets)) {
                    foreach ($tickets as $ticket) {

                        $input['item_id'] = $ticket['item_id'];
                        $input['custom_field_3'] = "Pending Avaya Outreach";
                        $input['group_security'] = $group_id;           
                        $result_update = $this->update_tickets->_update_ticket($input);

                    }
                    if ($result_update) {
                        $this->session->set_flashdata('message', "Tickets Updated Successfully");
                        redirect('tickets/get_avaya_bulk_status');
                    }

                } else {
                    $this->session->set_flashdata('message', "No Data Found");
                    redirect('tickets/get_avaya_bulk_status');

                }

            } else {
                $this->session->set_flashdata('warning', "Invalid Data Try Again");
                redirect('tickets/get_avaya_bulk_status');

            }

        } else {

            $avay = $this->ticket_model->get_avaya_bulkdata();
            $this->data['main_content'] = 'tickets/avaya_bulk_status.php';
            $this->data['title'] = 'Avaya Status';
            $this->data['avaya_data'] = $avay;
            $this->load->module('problems/problems');
            $this->data['problems'] = $this->problems->_get_platform_problems("ADSL");
            $this->load->view('layouts/default', $this->data);
        }

    }
    
    
    public function ajax_get_ftth_sub_status()
    {
        if ($this->input->is_ajax_request()) {
            $this->output->enable_profiler(false);
            //problem
            $problem = $this->input->get('problem');
            //platform
            $platform = $this->input->get('platform');
            //status
            $status = $this->input->get('status');
            $input['columns'] = "*";
            $input['conditions'] = "platform='" . $platform . "' and status='" . $status . "' and problem='" . $problem . "'";
            //$data['ftth_sub_status'] = $this->ticket_model->getTicketFtthSubStatus($input);
            $ftth_sub_status= $this->ticket_model->getTicketFtthSubStatus($input);
            //exit(json_encode($ftth_sub_status));
             $option ="";

             if(count($ftth_sub_status) > 0){
                  foreach($ftth_sub_status as $item)
                  {
                     $option .= "<option value='".$item['sub_status']."' >".$item['sub_status']."</option>";
                  }
                  exit($option);
             }
            
        }
        exit('false');
    }
    
    public function get_ticket_journey()
    {
        $search = $this->input->post('search');
        $item_id = $this->input->post('item_id');
        $this->load->helper('form');
        if (isset($search) && !empty($item_id)) {
            $input['columns'] = array('igt.item_id', 'g1.group_name From_group','g2.group_name TO_group','FROM_UNIXTIME(transfareDate) transfer_date');
            $input['item_id'] = $item_id;
            $res_ticket_journey = $this->ticket_model->get_ticket_journey($input);
    //echo "<pre>"; print_r($res_ticket_journey);echo "</pre>";//die;
            if (!empty($res_ticket_journey)) {
                $this->data['tickets_journey'] = $res_ticket_journey;
                
            } else {
                $this->data['error_message'] = lang('tickets:ticket_number_not_exist');
            }
        }

        $this->data['main_content'] = 'tickets/get_ticket_journey';
        $this->data['title'] = 'Get Ticket Journey';
        $this->load->view('layouts/default', $this->data);
    }
    
    
    public function RPA_closure_code()
    {
        
         $this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js'
        );
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
    
        $data['columns'] = "id, close_code_name";
        $this->data['all_closure_code'] = $this->ticket_model->get_fcc_close_code($data);
        $this->data['list_closure_code'] = $this->ticket_model->get_rpa_closuer_code();
        $this->data['main_content'] = 'tickets/admin/rpa_closure_code';
        $this->data['title'] = 'Configure RPA Closure Code'; 
        $this->load->view('layouts/default', $this->data);
    }
    
     
    public function RPA_closure_code_add()
    {
        $post_data = $_POST['options'];
         if(! empty($post_data))
         {
             $input['data'] = array('rpa_closure' => 1 );
             $this->ticket_model->Update_closure_code_rpa($post_data, $input);
              redirect($this->config->item('tts_url') . 'new/index.php/tickets/RPA_closure_code/', 'refresh');
         }
         return false;
    }
    
    public function unconfigure_rpa()
    {
         $close_code_id = $_GET['id'];
        
        if(!empty($close_code_id))
        {
            
            $this->ticket_model->unconfigure_rpa($close_code_id);
            redirect($this->config->item('tts_url') . 'new/index.php/tickets/RPA_closure_code/', 'refresh');
        }
        return false;
    }
    
}
