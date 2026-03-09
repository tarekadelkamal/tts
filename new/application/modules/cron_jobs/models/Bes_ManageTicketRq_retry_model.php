<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @author		OSS Dev Team
 * @package		TTS-Te\Modules\Bes_ManageTicketRq_retry_model\Models
 */
class Bes_ManageTicketRq_retry_model extends CI_Model
{

    public function __construct()
    {
        $this->load->database();
    }

    // Get all failure ticket with status 0 or 2 and retrial number less than 6.
	public function get_failure_ticket()
	{
		$status = array('0','2');
        $res = $this->db->select('*')
            ->from('bes_service_error_logs')
            ->where_in('status',$status)
            ->where('attempt <','6')
            ->get()
            ->result_array();
        return $res;
	}


}