
<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @author		OSS Dev Team
 * @package		TTS-Te\closed items log\Models
 */
class Transfered_closed_items_log_model extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }

    // Get all failure ticket with status 0 or 2 and retrial number less than 6.
	public function add($data)
	{
		$this->db->insert("aims_closed_items_log",$data);
	}

}