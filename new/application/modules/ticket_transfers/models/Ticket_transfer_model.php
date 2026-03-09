<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @author		OSS Dev Team
 * @package		New\Modules\Group_transfers\Models
 */
class Ticket_transfer_model extends CI_Model {
    /**
     * Get tickets assigned to groups.
     *
     * @param array $data.
     * @return Boolean 
     */
    public function add_or_update($data)
    {         
        if (!empty($data))
        {
            $input['columns'] = "current_group,previous_group,groups_transfer,status_transfer";
            $input['key'] = "item_id";
            $input['value'] = $data['item_id'];
            $transfer_ticket = $this->get_ticket_transfer_data($input);
            if($transfer_ticket)
            {
                $groups_transfer = json_decode($transfer_ticket['groups_transfer'], true);

                $data = $this->pasre_data($data,$groups_transfer);

                $data['previous_previous_group'] = $transfer_ticket['previous_group'];

                $this->db->where('item_id', $data['item_id']);
                
                return $this->db->update('aims_item_ticket_transfer', $data);
            }
            else
            {
                $data = $this->pasre_data($data);
                return $this->db->insert('aims_item_ticket_transfer', $data);
            }
            
            
        }
        return FALSE;
    }

    public function update_row($item_id,$data)
    {
        
        if (!empty($data) && !empty($item_id))
        {
            
            $this->db->where('item_id',$item_id);
            $this->db->update('aims_item_ticket_transfer', $data);
            return TRUE;
        }
        return FALSE;
    }


    public function get_ticket_transfer_data($data)
    {
        if (!empty($data))
        {
            $result = $this->db
                ->select($data['columns'])
                ->from('aims_item_ticket_transfer')
                ->where($data['key'], $data['value'])
                ->get()
                ->row_array();

            return $result;
        }
        return FALSE;
    }

    public function get_not_closed_ticket_transfer_data($data)
    {
        if (!empty($data))
        {
            $result = $this->db
                ->select($data['columns'])
                ->from('aims_item_ticket_transfer')
                ->where("status !=","Closed")
                ->get()
                ->result_array();

            return $result;
        }
        return FALSE;
    }

    public function get_not_closed_cron_ticket_transfer_data($data)
    {
        if (!empty($data))
        {
            $previous_previous_group = array('407', '437', '48', '443');
            $previous_group = array('4', '23', '20');
            $current_group = array('49', '31');
            $result = $this->db
                ->select($data['columns'])
                ->from('aims_item_ticket_transfer')
                ->where("status !=","Closed")
                ->where_in('previous_previous_group',$previous_previous_group)
                ->where_in('previous_group', $previous_group)
                ->where_in('current_group',$current_group)
                ->get()
                ->result_array();

            return $result;
        }
        return FALSE;
    }


    public function pasre_data($ticket_data,$groups_transfer=null)
    {
        
        $previous_group =$ticket_data['fromGroupId']; 

        if(isset($ticket_data['type']) && $ticket_data['type'] == "add")
        {
            $previous_group =$ticket_data['toGroupId']!=$ticket_data['fromGroupId'] && isset($ticket_data['creator_group'])?$ticket_data['fromGroupId']:$ticket_data['creator_group']; 
        }

        $groups_transfer_arr = array(
            "current_group" => $ticket_data['toGroupId'],
            "previous_group" => $previous_group,
        );
        $groups_transfer[] = $groups_transfer_arr;

        $status_arr = array(
            "current_status" => $ticket_data['status'],
        );
        $status_transfer[] = $status_arr;

        $data = array(
            'item_id'=>$ticket_data['item_id'],
            'current_group'=>$ticket_data['toGroupId'],
            'previous_group'=>$previous_group,
            'status'=>$ticket_data['status'],
            'transfareDate'=>$ticket_data['transfareDate'],
            'problem'=>$ticket_data['problem'],
            'groups_transfer'=>json_encode($groups_transfer),
            'status_transfer'=>json_encode($status_transfer),
        );
        return $data;
    }
    

}