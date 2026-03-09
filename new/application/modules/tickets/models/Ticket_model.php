<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**  
 * @author      TEData OSS Dev Team
 * @package     Modules\Tickets\Models
 */ 
 
class Ticket_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function get_ticket_data_by_id($data) {
        if (empty($data['item_id'])) {
            return FALSE;
        }


        $result = $this->db
                ->select($data['columns'])
                ->from('aims_items')
                ->where('item_id', $data['item_id'])
                ->get()
                ->row_array();

        return $result;
    }
    public function get_ticket_data_($Ticket_ID) {
        $this->db->select('custom_field_3, custom_field_8');
        $this->db->from('aims_items');
        $this->db->where('item_id', $Ticket_ID);
        $query = $this->db->get();

        if ($query->num_rows() == 0) {
            return false;
        }

        return $query->row();
    }
    public function is_valid_action_source($Action_source) {
        $this->db->select('action_source');
        $this->db->from('scheduling_info_action_source');
        $this->db->where('action_source', $Action_source);
        $query = $this->db->get();

        return $query->num_rows() > 0;
    }
    public function insert_scheduling_info($scheduling_data) {
        $this->db->insert('amis_scheduling_info', $scheduling_data);

        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function get_supporter_name($supporter_id) {

        $result = $this->db
                ->select('user_name')
                ->from('aims_users')
                ->where('user_id', $supporter_id)
                ->get()
                ->row_array();

        return $result['user_name'];
    }

    public function update_item($item_id, $data) {
        if (is_array($item_id)) {
            $this->db->where($item_id);
        }
        else {
            $this->db->where('item_id', $item_id);
        }
        if(empty($data['custom_field_7']))
        {
            unset($data['custom_field_7']);
        }
        $this->db->update('aims_items', $data);
        if ($this->db->affected_rows() > 0) {
            return TRUE;
        }
        return FALSE;
    }

    public function update_batch_item($flag_tickets, $condition) {
        $this->db->update_batch('aims_items', $flag_tickets, $condition);
        if ($this->db->affected_rows() > 0) {
            return TRUE;
        }
        return FALSE;
    }

    public function get_pop_sla($pop_name) {
        $result = $this->db
                ->select('sla')
                ->from('aims_Pops_Zone')
                ->where('POPName', $pop_name)
                ->get()
                ->row_array();

        return $result['sla'];
    }

    public function get_group_sla($data) {
        $result = $this->db
                ->select('asr.sla sla')
                ->from('aims_sla_rules asr')
                ->join('aims_custom_field_menu_values platformtable', 'platformtable.menu_value_id = asr.platform_id', 'LEFT')
                ->join('aims_custom_field_menu_values Statustable', 'Statustable.menu_value_id = asr.Status_id', 'LEFT')
                ->where('platformtable.custom_field_id', '19')
                ->where('platformtable.menu_value', $data['platform'])
                ->where('Statustable.custom_field_id', '3')
                ->where('Statustable.menu_value', $data['status'])
                ->where('asr.group_id', $data['group'])
                ->limit(1)
                ->get()
                ->row_array();
        return $result['sla'];
    }

    public function get_ticket_logs($ticket_id) {
        if (empty($ticket_id)) {
            return FALSE;
        }
        $query = $this->db->query("SELECT u.user_id,tl.`old_value` ,tl.`new_value` ,tl.`created_by` ,u.`user_name`, lt.`type` AS `type` ,tl.`created_at`
            FROM `tickets_logs` AS tl
            JOIN `aims_users` AS u ON u.user_id = tl.created_by
            LEFT JOIN `log_type` AS lt ON lt.id = tl.log_type_id
            WHERE tl.`ticket_id` = $ticket_id
            ORDER BY created_at"
        );
        return $query->result();
    }

    public function get_ticket_data($columns, $condition, $limit, $source = 'null') {
        if (!empty($limit)) {
            $this->db->limit($limit);
        }
        if (in_array('group_name creator_supporter_group', $columns)) {
            $this->db->join('aims_groups', 'aims_groups.group_id = aims_items.group_security');
        }
        if ($source == 'ivr') {
            $this->db->group_start();
            $this->db->where('custom_field_65', '0')
                    ->or_where('custom_field_65 is null');
            $this->db->group_end();
        }
        $res = $this->db->select($columns)
                ->from('aims_items')
                ->where($condition)
                ->order_by('create_date', 'ASC')
                ->get()
                ->result_array();
        //echo $this->db->last_query();die("tttssara");
        return $res;
    }

    public function add($items_data) {
        if ($this->db->insert('aims_items', $items_data)) {
            return $this->db->insert_id();
        }
        return FALSE;
    }

    public function check_opened_tickets($customer_no, $platform = "") {
        if (empty($customer_no)) {
            return FALSE;
        }
        $query = $this->db->select('item_id')
                ->from('aims_items')
                ->where('custom_field_22', $customer_no);
        if (!empty($platform)) {
            $query->where('custom_field_19', $platform);
        }
        $res = $query->where('custom_field_3 <>', 'Closed')
                ->limit(1)
                ->get()
                ->row();
        if (isset($res)) {
            return $res->item_id;
        }
        return FALSE;
    }

    public function check_opened_tickets_by_phone_number($area_code, $phone_no) {
        if (empty($phone_no)) {
            return FALSE;
        }
        $res = $this->db->select('item_id')
                ->from('aims_items')
                ->where('areacode', $area_code)
                ->where('custom_field_25', $phone_no)
                ->where('custom_field_3 <>', 'Closed')
                ->limit(1)
                ->get()
                ->row();
        if (isset($res)) {
            return $res->item_id;
        }
        return FALSE;
    }

    /*
     * get data from SimbaADSL Table
     */

    public function get_simba_adsl_data($input_fun) {
        if (empty($input_fun)) {
            return FALSE;
        }

        $res = $this->db->select($input_fun['columns'])
                        ->from('SimbaADSL')
                        ->where($input_fun['conditions'])->get()->row();

        return $res;
    }

    /*
     * get data from SimbaFTTH Table
     */

    public function get_simba_ftth_data($input_fun) {
        if (empty($input_fun)) {
            return FALSE;
        }

        $res = $this->db->select($input_fun['columns'])
                        ->from('simbaFTTH')
                        ->where($input_fun['conditions'])->get()->row();

        return $res;
    }

    /* add new comment in comments table */

    public function addNewComment($input_fun) {
        if ($this->db->insert('aims_item_comments', $input_fun)) {
            return $this->db->insert_id();
        }
        return FALSE;
    }

    /* add new follow up in tickets_followup table */

    public function addNewFollowUp($input_fun) {
        if ($this->db->insert('aims_tickets_followup', $input_fun)) {
            return $this->db->insert_id();
        }
        return FALSE;
    }

    /* update ticket follow up table */

    public function updateTicketFollowUp($input_fun) {
        $this->db->where($input_fun['condition']);
        $this->db->update('aims_tickets_followup', $input_fun['column']);
    }

    /* get ticket closing reasons */

    public function getTicketClosingReasons($input_fun) {
        if (empty($input_fun)) {
            return FALSE;
        }

        $res = $this->db->select($input_fun['columns'])
                ->from('aims_closing_reason')
                ->where($input_fun['conditions'])
                ->get()
                ->result_array();

        return $res;
    }

    public function get_fcc_tickets($input_fun) {
        $res = $this->db->select('DISTINCT(`t1`.item_id), t1.*')
                ->from('aims_items t1')
                ->join('aims_Pops_Zone t2', 't1.custom_field_8 = t2.POPId', 'left')
                ->where('t2.FCC', '1')
                ->where($input_fun['condition'])
                ->order_by('t1.create_date', 'ASC')
                ->get()
                ->result_array();
        return $res;
    }

    public function get_fcc_tickets_by_cronjob($input_fun) {
        $res = $this->db->select('DISTINCT(`t1`.item_id), t1.*')
                ->from('aims_items t1')
                ->join('aims_Pops_Zone t2', 't1.custom_field_8 = t2.POPId', 'left')
                ->where('t2.FCC', '1')
                ->where($input_fun['condition'])
                ->order_by('t1.create_date', 'ASC')
                ->limit(200)
                ->get()
                ->result_array();
        return $res;
    }

    public function get_mapping_bes_data($problem, $status) {

        $result = $this->db
                ->select('group')
                ->from('bes_mapping_sr_type')
                ->where('problem', $problem)
                ->where('status', $status)
                ->where('active', '1')
                ->get()
                ->row_array();

        return $result['group'];
    }

    public function get_ticket_data_bes($ticket_id) {
        $result = $this->db
                ->select('i.item_id, g.group_name supporter_group,  u.user_name manager, i.custom_field_3 status,
                    i.custom_field_62 sla, MAX(igt.transfareDate) date_of_escalation')
                ->from('aims_items i')
                ->join('aims_item_group_transfare igt', 'igt.item_id = i.item_id AND igt.toGroupId = i.group_security')
                ->join('aims_users u', 'i.user_security = u.user_id')
                ->join('aims_groups g', 'i.group_security = g.group_id')
                ->where('i.item_id', $ticket_id)
                ->get()
                ->row_array();
        return $result;
    }

    public function insert_create_post_parameters($input_func) {
        $this->db->insert('create_post_parameters', $input_func);
    }

    // get rules from table ivr_configurations   /*  created by tarek */
 
    public function get_ivr_rule() {
        return $this->db->select('platform, group_id, status, problem')
                        ->from('ivr_configurations')
                        ->where('active', 1)
                        ->get()
                        ->result_array();
                        
    }
public function get_fcc_close_code($data) 
    {

        $result = $this->db
            ->select($data['columns'])
            ->from('fcc_error_close_codes')
            ->get()
            ->result_array();

        return $result;
    }
    
    public function get_fcc_close_code_by_id($data) 
    {

        $result = $this->db
            ->select($data['columns'])
            ->from('fcc_error_close_codes')
            ->where($data['condition'])
            ->get()
            ->row_array();
//echo $this->db->last_query();die; 
        return $result;
    }
public function get_ticket_data_with_join($data)
    {
        $result = $this->db
            ->select($data['columns'])
            ->from('aims_items i')
            ->join('aims_item_group_transfare igt','igt.item_id = i.item_id AND igt.toGroupId = i.group_security')
            ->join('aims_users u','i.user_security = u.user_id')
            ->join('aims_groups g','i.group_security = g.group_id')
            ->where('i.item_id', $data['item_id'])
            ->get()
            ->row_array();
        return $result;
    }

public function get_failed_tickets_archiving($data){
          $excloded_status_code_id = array('-7', '-11', '-10', '-12');
        $query = $this->db->select('DISTINCT(`trans`.`item_id`),error.return_id,error.status,error.service_id')
                ->from('transfer_ticket_date trans')
                ->where('trans.created_at >=' , $data['day'])
                ->join('aims_services_error_logs error', 'error.item_id  =  trans.item_id', 'right')
                ->where('error.service_id', '9')
                ->where('error.status', '0')
                ->where_not_in('error.services_status_code_id', $excloded_status_code_id);
        if (!empty($data['platform'])) {
            $query->join('aims_items items', 'error.item_id  =  items.item_id', 'right')
                ->where('items.custom_field_19', $data['platform']);
        }
        if (!empty($data['limit'])) {
            $query->limit($data['limit']);
        }
                //->limit(1)
        $result = $query->get()
                ->result();
//echo $this->db->last_query();die; 
        return $result;
    }

public function get_customer_segment($data) 
    {

        $result = $this->db
            ->select($data['columns'])
            ->from('customer_segment')
            ->where($data['condition'])
            ->get()
            ->result_array();
//echo $this->db->last_query();die; 
        return $result;
    }

    public function check_ivr_config($data) 
    {

        $result = $this->db
            ->select($data['columns'])
            ->from('ivr_configurations')
            ->where($data['condition'])
            ->get()
            ->row_array();
    //echo $this->db->last_query();die; 
        return $result;
    }
    public function get_avaya_bulkdata()
    {
        $result = $this->db
            ->from('avaya_bulkupdate_data')
            ->get()
            ->result_array();
            return $result;
    }
    public function add_display_mobile_log($data)
    {
        if (!empty($data))
        {
            return $this->db->insert('display_mobile_logs', $data);
        }
    }
    
    
     public function check_access_user($conditions) 
    {

        $result = $this->db
            ->select("id")
            ->from('access_users_data')
            ->where($conditions)
             ->get()
            ->row_array();
//  echo $this->db->last_query();die; 

            if($result)
            {
                return true;
            }
            else
            {
                return false;
            }
    }



    public function getTicketFtthSubStatus($input_fun) {
        if (empty($input_fun)) {
            return FALSE;
        }

        $res = $this->db->select($input_fun['columns'])
                ->from('aims_ftth_sub_status')
                ->where($input_fun['conditions'])
                ->get()
                ->result_array();

        return $res;
    }
    
    
    public function getTicketFtthSubStatusByValue($ftth_sub_status) {
        if (empty($ftth_sub_status)) {
            return FALSE;
        }
        
        $data = $this->db->select("*")
                ->from('aims_ftth_sub_status')
                ->where('sub_status', $ftth_sub_status)
                ->limit(1)
                ->get()
                ->row_array();
        if (empty($data)) {
            return FALSE;
        }       
        
        $problem = $data['problem'];
        $platform = $data['platform'];
        $status = $data['status'];
        $input['columns'] = "*";
        $input['conditions'] = "platform='" . $platform . "' and status='" . $status . "' and problem='" . $problem . "'";
        $res = $this->db->select($input['columns'])
                ->from('aims_ftth_sub_status')
                ->where($input['conditions'])
                ->get()
                ->result_array();
        return $res;
    }
    public function get_ticket_journey($data) {
        if (empty($data['item_id'])) {
            return FALSE;
        }


        $result = $this->db
                ->select($data['columns'])
                ->from('aims_item_group_transfare igt')
                ->join('aims_groups g1', 'g1.group_id = igt.fromGroupId', 'left')
                ->join('aims_groups g2', 'g2.group_id = igt.toGroupId', 'left')
                ->where('item_id', $data['item_id'])
                ->get()
                ->result_array();

        return $result;
    }
    
    public function get_rpa_closuer_code()
    {
         $result = $this->db
                ->select("*")
                ->from('fcc_error_close_codes rpa')
                ->where('rpa.rpa_closure', 1)
                ->get()
                ->result_array();

        return $result;
    }
    
    public function Update_closure_code_rpa($input, $data)
    {
        $this->db->where_in("id", $input);
        $result = $this->db->update('fcc_error_close_codes', $data['data'] );
        if($result)
        {
            return true;
        }
    }
    
    public function unconfigure_rpa($id)
    {
        $this->db->where("id", $id);
        $input['data'] = array('rpa_closure' => 0 );
        $result = $this->db->update('fcc_error_close_codes', $input['data'] );
        if($result)
        {
            return true;
        }
    }
    
     
public function last_schedualing_data($ticket_id)
{
    $res = $this->db->select("*")
            ->from('amis_scheduling_info')
            ->order_by('id', 'desc')
            ->where('ticket_id', $ticket_id)
            ->limit(1)
            ->get()
            ->row();
    //echo $this->db->last_query();die("last_schedualing_data");
    return $res;
}   


public function all_schedualing_data($ticket_id)
{
    $res = $this->db->select("*")
            ->from('amis_scheduling_info')
            ->where('ticket_id', $ticket_id)
            ->get()
            ->result_array();
    return $res;
}

    
}
