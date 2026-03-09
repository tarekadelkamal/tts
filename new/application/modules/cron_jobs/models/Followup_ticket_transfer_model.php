<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @author		OSS Dev Team
 * @package		TTS-Te\Modules\Bes_ManageTicketRq_retry_model\Models
 */
class Followup_ticket_transfer_model extends CI_Model
{

    public function __construct()
    {
        $this->load->database();
    }

    // Get all failure ticket with status 0 or 2 and retrial number less than 6.
	public function get_all()
	{
        $res = $this->db->select('*')
            ->from('followup_transfer_tickets')
            ->where('active',0)
            ->limit(1000)
			->get()
            ->result_array();
        return $res;
	}

	public function update($id,$active)
    {
    	$this->db->set('active', $active)
            ->where('id', $id)
            ->update('followup_transfer_tickets');
    }

}