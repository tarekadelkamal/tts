<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @author		OSS Dev Team
 * @package		New\Modules\Group_transfers\Models
 */
class Group_transfer_model extends CI_Model {
    /**
     * Get tickets assigned to groups.
     *
     * @param array $data.
     * @return Boolean 
     */
    public function add($data)
    {
        if (!empty($data))
        {
            return $this->db->insert('aims_item_group_transfare', $data);
        }
        return FALSE;
    }
    
        /**
     * get ticket previous group
     */
    public function get_ticket_previous_group($ticket_number) {
        if (empty($ticket_number)) {
            return false;
        }
        $result = $this->db
                ->select('fromGroupId')
                ->from('aims_item_group_transfare')
                ->where('item_id', $ticket_number)
                ->order_by('transfareDate', 'DESC')
                ->get()
                ->row_array();

        return $result['fromGroupId'];
    }
	
	public function get_escalation_date($input_fun)
    {

        $result = $this->db
            ->select('MAX(transfareDate)')
            ->from('aims_item_group_transfare')
            ->where('item_id', $input_fun['item_id'])
			->where('toGroupId', $input_fun['toGroupId'])
            ->get()
            ->row_array();

        return $result['MAX(transfareDate)'];
    }

}