<?php defined('BASEPATH') OR exit('No direct script access allowed');
  
/**
 * @author		TEData OSS Dev Team
 * @package		Modules\Tickets\Models
 */
class Attach_model extends CI_Model
{

    public function __construct()
    {
        $this->load->database();
    }
	public function get_ticket_attach_by_id($ticket_id)
    {
        if (empty($ticket_id))
        {
            return FALSE;
        }

        $result = $this->db
            ->select('*')
            ->from('aims_files')
            ->where('ticket_id', $ticket_id)
			->where('active','1')
            ->get()
            ->result();

        return $result;
    }
	
	public function get_ticket_attach_by_id_old($ticket_id)
    {
        if (empty($ticket_id))
        {
            return FALSE;
        }

        $result = $this->db
            ->select('*')
            ->from('aims_item_attachments')
            ->where('item_id', $ticket_id)
            ->get()
            ->result();

        return $result;
    }
	public function deactive_attach($attach_id)
    {
        if (empty($attach_id))
        {
            return FALSE;
        }
		$data= array('active'=>'0');
		$this->db->where('id', $attach_id);
        $this->db->update('aims_files', $data);
	}
}