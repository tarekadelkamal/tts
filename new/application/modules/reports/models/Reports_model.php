<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 *
 */
class Reports_model extends CI_Model {
	
	


    function get_report_total($group_id, $status, $zoneId = null, $exchangeId = null, $platform = null, $SDM = null, $FCC = null)
    {
        if (isset($zoneId) && $zoneId > 0)
        {
            $this->load->module('zones');
            $area_codes = $this->zones->get_area_codes_by_zone($zoneId);
                 }

        $this->db->select("items.item_id");
        $this->db->from('aims_items  items');
       // $this->db->join('aims_item_group_transfare  AIGT', 'items.item_id = AIGT.item_id and  AIGT.toGroupId =' . $group_id, 'left');
		$this->db->join('aims_Pops_Zone', 'POPId=custom_field_8', 'left');
        if (isset($zoneId) && $zoneId > 0 && empty($exchangeId))
        {
            
            if ($SDM == '1' || $SDM == '0')
            {
                $this->db->where('SDM', $SDM);
            }

            if ($FCC == '1' || $FCC == '0')
            {
                $this->db->where('FCC', $FCC);
            }
        }

        if (!empty($platform))
        {
            $this->db->where_in('custom_field_19', $platform);
        }

        if (!empty($exchangeId) and sizeof($exchangeId) > 0)
        {
            $this->db->where_in('custom_field_8', $exchangeId);
        }
        if (!empty($zoneId) and (sizeof($area_codes) > 0))
        {
            $this->db->where_in('areacode', $area_codes);
        }
        //get ticket created from year ago
        $limit_tickets_create_date = strtotime("-".$this->config->item('limit_tickets_create_date')." month", time());
        //$this->db->where('from_unixtime(items.create_date) >=', date('Y-m-d h:i:s', $limit_tickets_create_date));

        $this->db->where('items.group_security', $group_id);
        $this->db->where('custom_field_3 !=', 'Closed');
        $this->db->where_in('custom_field_3', $status);
		$this->db->group_by('items.item_id');
       // $this->db->order_by('items.item_id', 'DESC');
		
		$query = $this->db->get(); 
        return $query->num_rows();
    }

    function get_report($limit=50, $offset=0,$group_id, $status, $zoneId = null, $exchangeId = null, $platform = null, $SDM = null, $FCC = null)
    {
        if (isset($zoneId) && $zoneId > 0)
        {
            $this->load->module('zones');
            $area_codes = $this->zones->get_area_codes_by_zone($zoneId);
                 }

        $this->db->select("custom_field_22 'Account Number', custom_field_7 'transfer_date', `custom_field_25` `DSL`,
                           areacode 'Area Code', `custom_field_31` `Exchange`, `items`.`custom_field_28` `Mobile`,
                           `custom_field_37` `Frame`, `custom_field_38` `Dslam`, `custom_field_39` `Card`,
                           `custom_field_40` `Port`, `custom_field_18` `Category`, `items`.`item_id` `Ticket`,
                           aims_IUgroup_update_count 'IU Count', aims_MVgroup_update_count 'mv_count', custom_field_41 'Activation Date', custom_field_19 'platform',
                           `custom_field_2` `Priority`, `custom_field_43`, `aims_Pops_Zone.FCC`, `custom_field_3` `Status`, `sla_date`, 
                           `custom_field_54` secondary_mobile, `custom_field_64` scheduled_date    , `aims_Pops_Zone`.`universal` , `items`.`custom_field_15` ");
        $this->db->from('aims_items  items');
		$this->db->join('aims_Pops_Zone', 'POPId=custom_field_8', 'left');
        if (isset($zoneId) && $zoneId > 0 && empty($exchangeId))
        {
            
            if ($SDM == '1' || $SDM == '0')
            {
                $this->db->where('SDM', $SDM);
            }

            if ($FCC == '1' || $FCC == '0')
            {
                $this->db->where('FCC', $FCC);
            }
        }

        if (!empty($platform))
        {
            $this->db->where_in('custom_field_19', $platform);
        }

        if (!empty($exchangeId) and sizeof($exchangeId) > 0)
        {
            $this->db->where_in('custom_field_8', $exchangeId);
        }
        if (!empty($zoneId) and (sizeof($area_codes) > 0))
        {
            $this->db->where_in('areacode', $area_codes);
        }
        //get ticket created from year ago
        $limit_tickets_create_date = strtotime("-".$this->config->item('limit_tickets_create_date')." month", time());
        //$this->db->where('from_unixtime(items.create_date) >=', date('Y-m-d h:i:s', $limit_tickets_create_date));

        $this->db->where('items.group_security', $group_id);
        $this->db->where('custom_field_3 !=', 'Closed');
        $this->db->where_in('custom_field_3', $status);

        $this->db->group_by('items.item_id');
        $this->db->order_by('items.custom_field_7', 'ASC');
        if($limit > 0)
		{
			$start = 0 ; 
			if($offset > 0) $start = ($offset - 1) * $limit;
			$this->db->limit($limit, $start);
			//$this->db->limit($limit);
			//$this->db->offset($offset);
		}
        $query = $this->db->get(); 
        $r=$this->db->last_query();
       
   $this->session->set_userdata('last_query',$r);
        return $query->result_array();
    }

    public function get_report_parameters($report_id) {
        if (empty($report_id)) {
            return false;
        }

        $res = $this->db->query("SELECT * FROM report_parameters WHERE id='$report_id'")
            ->row_array();

        return $res;
    }

    // Number Of Transfered Tickets
    function no_of_transferred_tickets($input_fun)
    {

        $pop_type = '1';

        // Check conditions
        if (array_key_exists('start_date', $input_fun['condition'])) {
            $this->db->where('transfareDate >=' , (string)$input_fun['condition']['start_date']);
        }
        if (array_key_exists('end_date', $input_fun['condition'])) {
            $this->db->where('transfareDate <=' , (string)$input_fun['condition']['end_date']);
        }
        if (array_key_exists('status', $input_fun['condition'])) {
            $this->db->where('igt.status', $input_fun['condition']['status']);
        }
        if (array_key_exists('zone', $input_fun['condition'])) {
            $this->db->where('z.Id', $input_fun['condition']['zone']);
        }
        if (array_key_exists('platform', $input_fun['condition'])) {
            if($input_fun['condition']['platform'] == 'FTTH')
            {
                $pop_type = '2';
            }
            $this->db->where('i.custom_field_19', $input_fun['condition']['platform']);
        }
        if (array_key_exists('problem', $input_fun['condition'])) {
            $this->db->where('i.custom_field_18', $input_fun['condition']['problem']);
        }

        if (array_key_exists('to_all_group', $input_fun['condition'])) {
            $this->db->where_in('fromGroupId', $input_fun['condition']['to_all_group']);
        } else if (array_key_exists('to_my_group', $input_fun['condition'])){
            $this->db->where_in('toGroupId', $input_fun['condition']['to_my_group']);
        } else if (array_key_exists('from_group_id', $input_fun['condition']) && array_key_exists('to_group_id', $input_fun['condition'])) {
            $this->db->where('fromGroupId', $input_fun['condition']['from_group_id']);
            $this->db->where('toGroupId', $input_fun['condition']['to_group_id']);
        } else if (array_key_exists('all_to_one_group_id', $input_fun['condition'])) {
            $this->db->where('toGroupId', $input_fun['condition']['all_to_one_group_id']);
        } else if (array_key_exists('from_group_id_to_all', $input_fun['condition'])) {
            $this->db->where('fromGroupId', $input_fun['condition']['from_group_id_to_all']);
        }

        // Check 'group by' parameters and specific joined tables and specific selected parameters

        $selected_value = 'COUNT(igt.item_id) AS `Count` ';

        if (array_key_exists('group_by_group', $input_fun['group_by'])) {
            if ($input_fun['group_by']['group_by_group'] == 'toGroupId') {
                $join_group_paramters = 'toGroupId';
            } else if ($input_fun['group_by']['group_by_group'] == 'fromGroupId') {
                $join_group_paramters = 'fromGroupId';
            }
            $this->db->join('aims_groups AS g', 'g.group_id = igt.'.$join_group_paramters.'', 'left');
            $selected_value .= ',group_name AS `Group` ';
        }

        if (array_key_exists('igt.status', $input_fun['group_by'])) {
            $selected_value .= ',igt.status AS `Status`';
        }

        if (array_key_exists('igt.user_id', $input_fun['group_by'])) {
            $this->db->join('aims_users AS u', 'u.user_id = igt.user_id', 'left');
            $selected_value .= ',user_name AS `Agent`';
        }

        if (array_key_exists('transfareDate', $input_fun['group_by'])) {
            $selected_value .= ',DATE(FROM_UNIXTIME(transfareDate)) AS `Date` ';
        }

        if (array_key_exists('z.zone', $input_fun['group_by'])) {
            $selected_value .= ',z.zone AS `Zone`';
        }

        if (array_key_exists('i.custom_field_19', $input_fun['group_by'])) {
            $selected_value .= ',i.custom_field_19 AS `Platform`';
        }

        if (array_key_exists('i.custom_field_18', $input_fun['group_by'])) {
            $selected_value .= ',i.custom_field_18 AS `Problem`';
        }

        if (array_key_exists('igt.item_id', $input_fun['group_by'])) {
            $selected_value .= ',igt.item_id AS `Ticket Number`';
        }

        if (array_key_exists('i.custom_field_19', $input_fun['group_by']) || array_key_exists('i.custom_field_18', $input_fun['group_by'])
            || array_key_exists('platform', $input_fun['condition']) || array_key_exists('problem', $input_fun['condition'])
            || array_key_exists('z.zone', $input_fun['group_by']) || array_key_exists('zone', $input_fun['condition'])) {

            $this->db->join('aims_items AS i', 'i.item_id=igt.item_id', 'left');
            $this->db->join('aims_Pops_Zone AS pz', 'pz.POPId=i.custom_field_8 and pz.pop_type='.$pop_type, 'left');
            $this->db->join('aims_Zones AS z', 'pz.Zone=z.Id', 'left');
        }

        // Selected parameters
        $this->db->select($selected_value);

        // Group by parameters
        $this->db->group_by($input_fun['group_by']);

        $query = $this->db->get('aims_item_group_transfare AS igt');

        // Return query to generate automatic table by query.
        return $query;

    }

    public function get_ticket_fcc_id($input_fun) {

        if (empty($input_fun)) {
            return false;
        }

        $res =  $this->db->select("return_id")
            ->from('aims_services_items')
            ->where('item_id',$input_fun['item_id'])
            ->where('service_id', '3')
            ->order_by('id', 'DESC')
            ->get()
            ->row();
        return $res;
    }
	
	
	public function get_ticket_fcc_id_bulk($item_ids) {

        if (empty($item_ids)) {
            return false;
        }

        $res =  $this->db->select("return_id,item_id")
            ->from('aims_services_items')
            ->where_in('item_id',$item_ids)
            ->where('service_id', '3')
            ->order_by('id', 'DESC')
            ->get()
            ->result_array();
        return $res;
    }

    function get_report_status($report_id)
    {
        if ( ! empty($report_id))
        {
            $query = $this->db->select('status')
                    ->from('report_parameters')
                    ->where('id', $report_id)
                    ->get();

            return $query->row_array();
        }
    }
    public function get_all_reports()
    {

        $res = $this->db->select('id,name,url')
            ->from('report_parameters')
            ->where('active', '1')
            ->get()
            ->result();

        return $res;
    }
    

}
