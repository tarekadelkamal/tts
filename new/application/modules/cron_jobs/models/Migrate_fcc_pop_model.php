<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
/**
 * @author		OSS Dev Team
 * @package		TTS-Te\Modules\Migrate_fcc_pop_model\Models
 */
class Migrate_fcc_pop_model extends CI_Model
{

    public function __construct()
    {
        $this->load->database();
    }

    // Get all FCC exchanges need to be migrated tickets.
	public function get_fcc_pop_migrate()
	{
        $pop_ids = $this->db->select('POPId')
            ->from('aims_Pops_Zone')
            ->where('FCC','1')
            ->where('fcc_migrate','1')
            ->get()
            ->result_array();
        $res = array();
        foreach($pop_ids as $pop_id)
        {
            $res[] = $pop_id['POPId'];
        }
        return $res;
	}

    function update_fcc_pop_migrate($migrate_pops_ids)
    {
        $data = array('fcc_migrate' => '0');
        $this->db->where_in('POPId', $migrate_pops_ids);
        $this->db->where('FCC', '1');
        $this->db->update('aims_Pops_Zone', $data);
    }

}