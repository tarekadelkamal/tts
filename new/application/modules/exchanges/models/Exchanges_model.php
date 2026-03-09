<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @author		TEData OSS Dev Team
 * @package		Modules\Exchanges\Models
 */
class Exchanges_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    // get all pops by exchange
    function get_exchanges($zoneId = null, $SDM = null, $FCC = null, $platform = null) {
        $condition = array();

        if ($zoneId > 0) {
            $condition["Zone"] = $zoneId;
        }

        if ($SDM == '1' || $SDM == '0') {
            $condition["SDM"] = $SDM;
        }

        if ($FCC == '1' || $FCC == '0') {
            $condition["FCC"] = $FCC;
        }

        if ($platform == 'ADSL') {
            $condition["pop_type"] = '1';
        } elseif ($platform == 'FTTH') {
            $condition["pop_type"] = '2';
        }

        $this->db->select('POPId, POPName');
        $query = $this->db->get_where('aims_Pops_Zone', $condition);
        $result = $query->result();

        return $result;
    }

}