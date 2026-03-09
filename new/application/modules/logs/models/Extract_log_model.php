<?php defined('BASEPATH') or exit('No direct script access allowed');



class Extract_log_model extends CI_Model
{
    public function get_ticket_searches($data)
    {
        

        $qu = $this->db->select('*')
            ->from('aims_saved_searches_action_logs')
            ->where('created_at >=', $data['start_date'])

            ->where('created_at <=', $data['end_date']);
        if (!empty($data['user_name'])) {
            $qu->where('user_name', $data['user_name']);
        }
        $res = $qu->get()->result();
        //return $this->db->last_query();
        return $res;
    }

    public function get_group_searches($data)
    {

        $qu = $this->db->select('*')
            ->from('search_groups_logs')
            ->where('created_at >=', $data['start_date'])

            ->where('created_at <=', $data['end_date']);
        if (!empty($data['user_name'])) {
            $qu->where('user_name', $data['user_name']);
        }
        $res = $qu->get()->result();

        //return $this->db->last_query();

        return $res;
    }
    public function get_quick_search($data)
    {

        $qu = $this->db->select('*')
            ->from('user_actions')
            ->where('created_at >=', $data['start_date'])
            ->where('created_at <=', $data['end_date']);
        if (!empty($data['user_name'])) {
            $qu->where('user_name', $data['user_name']);
        }

        $res = $qu->like('url', $data['report_url'], 'before')->get()->result();

        // return $qu->last_query();

        return $res;
    }
    public function get_mobile_log_result($data)
    {

        $qu = $this->db->select('*')
            ->from('display_mobile_logs')
            ->where('created_at >=', $data['start_date'])

            ->where('created_at <=', $data['end_date']);
        if (!empty($data['user_name'])) {
            $qu->where('user_name', $data['user_name']);
        }

        $res = $qu->get()->result();

        //return $this->db->last_query();

        return $res;
    }
}
