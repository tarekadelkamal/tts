<?php defined('BASEPATH') OR exit('No direct script access allowed');


/** 
 * @author		TEData OSS Dev Team
 * @package		Modules\Pops\Models
 */

class Pops_model extends CI_Model {
	

    /**
     * update pop sla for ADSL platform
     * */
    
    public function pop_sla_update($popId, $sla)
    {
        $data = array('sla' => $sla);
        $res = $this->db->update('aims_Pops_Zone', $data, array('POPId' => $popId, 'pop_type' => '1'));
        if ($res)
        {
            return true;
        }
        else
        {
            return false;
        }
     }

    /**
     * get pop data for ADSL platform
     * */
    public function get_pop_data($popId)
    {
        $res = $this->db->select('*')
            ->from('aims_Pops_Zone')
            ->where('POPId', $popId)
            ->where('pop_type', '1')
            ->get()
            ->result();
        return $res;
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

        if ($platform == 'ADSL' || $platform == 'VDSL') {
            $condition["pop_type"] = '1';
        } elseif ($platform == 'FTTH') {
            $condition["pop_type"] = '2';
        }

        $this->db->select('POPId, POPName');
        $query = $this->db->get_where('aims_Pops_Zone', $condition);
        $result = $query->result();

        return $result;
    }

    public function get_pop_fcc($pop_id, $pop_type = '1')
    {
        $res = $this->db->select('FCC')
            ->from('aims_Pops_Zone')
            ->where('POPId', $pop_id)
            ->where('pop_type', $pop_type)
            ->limit('1')
            ->get()
            ->row();


        return $res->FCC;
    }

    // Check pop id is exist or not
    function check_pop_id_exist($pop_id)
    {
        $res = $this->db->select('POPId')
            ->from('aims_Pops_Zone')
            ->where('POPId', $pop_id)
            ->get()
            ->row();

        if (! empty($res->POPId))
        {
            return $res;
        }
        else
        {
            return FALSE;
        }
    }
    function check_pop_id_and_poptype_exist($pop_id,$poptype)
    {
        $res = $this->db->select('POPId')
            ->from('aims_Pops_Zone')
            ->where('POPId', $pop_id)
             ->where('pop_type', $poptype)
            ->get()
            ->row();

        if (! empty($res->POPId))
        {
            return $res;
        }
        else
        {
            return FALSE;
        }
    }

    public function update_pop($input_fun)
    {
        $this->db->where('POPId', $input_fun['pop_id']);
        $res = $this->db->update('aims_Pops_Zone', $input_fun['data']);
        return $res;
    }
    public function update_bypopid_poptype($input_fun)
    {
         $this->db->where('POPId', $input_fun['pop_id']);
         $this->db->where('pop_type',$input_fun['pop_type']);
        $res = $this->db->update('aims_Pops_Zone', $input_fun['data']);
       // var_dump($this->db->last_query());

        return $res;
    }

    public function add_pop($input_fun)
    {
        if ($this->db->insert('aims_Pops_Zone', $input_fun))
        {
            return $this->db->insert_id();
        }
        return FALSE;
    }

    public function get_pop_info($input_fun)
    {
        if(empty($input_fun))
        {
            return FALSE;
        }

        $res = $this->db->select($input_fun['columns'])
            ->from('aims_Pops_Zone')
            ->where($input_fun['conditions'])
            ->get()->row_array();

        return $res;
    }
	
	public function get_pop_by_platform($input_fun)
    {
        if(empty($input_fun))
        {
            return FALSE;
        }

        $res = $this->db->select($input_fun['columns'])
            ->from('aims_Pops_Zone')
            ->where($input_fun['conditions'])
            ->get()
            ->result();

        return $res;
    }
	
	 /**
     * get pop name by id
     * @param array
     * @return element
     * */
    public function get_name_by_id($pop_id, $pop_type = '1')
    {
        if (empty($pop_id))
        {
            return FALSE;
        }
        $res = $this->db->select('POPName')
            ->from('aims_Pops_Zone')
            ->where('POPId',$pop_id)
            ->where('pop_type', $pop_type)
            ->get()
            ->row();
        return $res->POPName;

    }
    public function list_pops()
    {
        $res = $this->db->select('POPId,Zone,POPName,IF (pop_type = 2, "FTTH", "ADSL") as Platform,SDM,FCC,area_code as Areacode, universal as Universal')
            ->from('aims_Pops_Zone')
            ->get()
            ->result_array();
            
        return $res;
    }
    public function delete_pop($popid,$poptype)
    {
        $this->db->where('POPId',$popid )
        ->where('pop_type',$poptype );

        $result=$this->db->delete('aims_Pops_Zone' );
        if($result)
        {
            return true;
        }
          else 
          {
          return false;
       }
      }

    public function get_pop_byid_platform($popId,$poptype)
    {
        $res = $this->db->select('POPId,Zone,POPName,IF (pop_type = 2, "FTTH", "ADSL") as Platform,SDM,FCC,area_code as Areacode, universal as Universal')
            ->from('aims_Pops_Zone')
            ->where('POPId', $popId)
            ->where('pop_type',$poptype )
            ->get()
            ->result_array();
        return $res;
    }


    public function get_universal_flag($pop_id) {
        $this->db->select('universal');
        $this->db->from('aims_Pops_Zone');
        $this->db->where('POPId', $pop_id);
        $query = $this->db->get();

        if ($query->num_rows() == 0) {
            return null;
        }

        return $query->row()->universal;
    }
    


}