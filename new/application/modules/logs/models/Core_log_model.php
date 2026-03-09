<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
  
/**
 * @author      OSS Dev Team
 * @package     TTS-Te\Modules\Tickets\Models
 */
class Core_log_model extends CI_Model {
 
 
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
            return $this->db->insert('aims_core_log', $data);
        }
    }

        public function add_multiple_log($data)
    {
        if (!empty($data))
        {
            return $this->db->insert_batch('aims_core_log', $data);
        }
    }

    public function get_ticket_last_log($ticket_id, $user_id)
    {
    	if($user_id != '')
		{
			$input_fun['condition'] = "log_text !='' AND security_id ='".$user_id."'";
		}
		else
		{
			$input_fun['condition'] = "log_text !=''";
		}
        if ($ticket_id > 0)
        {

            $res = $this->db->select("id,item_id,log_text")
                            ->from("aims_core_log")
                            ->where("item_id", $ticket_id)
                            ->where("log_text !=''")
			    ->where($input_fun['condition'])
                            ->order_by('id', 'DESC')
                            ->limit(1)->get()->result_array();
            return $res[0];
        }
        else
        {
            return false;
        }
    }

    public function get_last_create_date($input_fun)
    {
        $res = $this->db->select($input_fun['columns'])
                        ->from("aims_core_log")
                        ->where($input_fun['condition'])
                        ->order_by('create_date', 'DESC')
                        ->get()->row();
        return $res;
    }

    public function get_logs($input_fun) {
        $res = $this->db->select($input_fun['columns'])
                        ->from("aims_core_log l")
                        ->join('aims_users u', "l.security_id = u.user_id", 'left')
                        ->where($input_fun['condition'])
                        ->order_by('l.create_date', 'ASC')
                        ->get()->row();
        return $res;
    }

    public function get_all_comments($input_fun) {
        $res = $this->db->select($input_fun['columns'])
                        ->from("aims_item_comments aic")
                        ->join('aims_users au', "au.user_id = aic.user_id", 'left')
                        ->where($input_fun['condition'])
                        ->get()->result();
        return $res;
    }
    
        public function get_all_logs($input_fun) {
        $res = $this->db->select($input_fun['columns'])
                        ->from("aims_core_log l")
                        ->join('aims_users u', "l.security_id = u.user_id", 'left')
                        ->where($input_fun['condition'])
                        ->order_by('l.create_date', 'ASC')
                        ->get()->result();
        return $res;
    }

}
