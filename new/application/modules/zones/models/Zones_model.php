<?php defined('BASEPATH') OR exit('No direct script access allowed'); 

/**
 * @author		TEData OSS Dev Team
 * @package		Modules\Zones\Models
 */
class Zones_model extends CI_Model {

    public function __construct()
    {
        $this->load->database();
    }

    // Get all Zones
    function get_all_zones($SDM = null)
    {
        $this->db->select('Id, zone');
        if ($SDM == '1')
        {
            $this->db->where_in('SDM', $SDM);
        }
        $query = $this->db->get('aims_Zones');
        return $query->result();
    }

    // Get all Zones
    function get_area_codes_by_zone($zone_id = null)
    {
        if ($zone_id > 0)
        {
            $this->db->select('area_codes');
            $this->db->where('Id', $zone_id);
            $query = $this->db->get('aims_Zones');
            return $query->result();
        }

        return false;
    }

}